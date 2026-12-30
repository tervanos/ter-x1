<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\DefectCategory;
use App\Models\Facility;
use App\Models\InspectionJob;
use App\Models\InspectionStation;
use App\Models\Product;
use App\Models\ProductionBatch;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InspectionJobController extends Controller
{
    public function index(Request $request): View
    {
        $query = InspectionJob::with(['facility', 'station', 'product', 'batch', 'assignedInspector'])
            ->withCount(['mediaAssets', 'defects', 'correctiveActions']);

        if ($request->filled('facility_id')) {
            $query->where('facility_id', $request->integer('facility_id'));
        }
        if ($request->filled('station_id')) {
            $query->where('station_id', $request->integer('station_id'));
        }
        if ($request->filled('stage')) {
            $query->where('stage', $request->string('stage'));
        }
        if ($request->filled('disposition')) {
            $query->where('disposition', $request->string('disposition'));
        }
        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->trim().'%';
            $query->where(function ($sub) use ($term) {
                $sub->where('job_code', 'like', $term)
                    ->orWhereHas('batch', fn ($b) => $b->where('batch_number', 'like', $term))
                    ->orWhereHas('product', fn ($p) => $p->where('name', 'like', $term)->orWhere('sku', 'like', $term));
            });
        }

        $jobs = $query->latest()->paginate(15)->withQueryString();
        $facilities = Facility::orderBy('name')->get();
        $stations = InspectionStation::orderBy('code')->get();
        $products = Product::orderBy('sku')->get();
        $batches = ProductionBatch::with('product')->latest()->get();
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('dashboard.jobs.index', compact('jobs', 'facilities', 'stations', 'products', 'batches', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'facility_id' => ['required', 'exists:facilities,id'],
            'station_id' => ['required', 'exists:inspection_stations,id'],
            'product_id' => ['required', 'exists:products,id'],
            'batch_id' => ['required', 'exists:production_batches,id'],
            'assigned_inspector_id' => ['nullable', 'exists:users,id'],
            'scheduled_at' => ['nullable', 'date'],
            'sample_size' => ['required', 'integer', 'min:1', 'max:100000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $nextNumber = InspectionJob::max('id') + 1;
        $code = sprintf('INS-%s-%03d', now()->format('Y'), $nextNumber);
        while (InspectionJob::where('job_code', $code)->exists()) {
            $nextNumber++;
            $code = sprintf('INS-%s-%03d', now()->format('Y'), $nextNumber);
        }

        $job = InspectionJob::create([
            ...$data,
            'job_code' => $code,
            'created_by' => $request->user()->id,
            'stage' => 'scheduled',
            'disposition' => 'pending',
        ]);

        AuditLogger::log('job.created', 'InspectionJob', $job->id, "Created inspection job {$job->job_code}.");

        return redirect()->route('dashboard.jobs.show', $job)->with('success', "Inspection job {$job->job_code} created.");
    }

    public function show(InspectionJob $job): View
    {
        $job->load([
            'facility',
            'station.productionLine',
            'product',
            'batch',
            'assignedInspector',
            'creator',
            'mediaAssets.uploader',
            'defects.category',
            'defects.mediaAsset',
            'defects.reporter',
            'reviews.reviewer',
            'correctiveActions.assignee',
        ]);

        $defectCategories = DefectCategory::where('is_active', true)->orderBy('name')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('dashboard.jobs.show', compact('job', 'defectCategories', 'users'));
    }

    public function updateStage(Request $request, InspectionJob $job): RedirectResponse
    {
        $data = $request->validate([
            'stage' => ['required', 'in:scheduled,in_progress,evidence_uploaded,under_review,completed'],
        ]);

        $updates = ['stage' => $data['stage']];
        if ($data['stage'] === 'in_progress' && ! $job->started_at) {
            $updates['started_at'] = now();
        }
        if ($data['stage'] === 'completed' && ! $job->completed_at) {
            $updates['completed_at'] = now();
        }

        $job->update($updates);
        AuditLogger::log('job.stage_updated', 'InspectionJob', $job->id, "Moved {$job->job_code} to stage '{$data['stage']}'.");

        return back()->with('success', "Stage updated to ".str_replace('_', ' ', $data['stage']).'.');
    }

    public function destroy(InspectionJob $job): RedirectResponse
    {
        $code = $job->job_code;
        $job->delete();
        AuditLogger::log('job.deleted', 'InspectionJob', null, "Deleted inspection job {$code}.");

        return redirect()->route('dashboard.jobs.index')->with('success', "Inspection job {$code} deleted.");
    }
}
