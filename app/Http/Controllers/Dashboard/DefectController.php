<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\DefectCategory;
use App\Models\DefectObservation;
use App\Models\InspectionJob;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DefectController extends Controller
{
    public function index(Request $request): View
    {
        $query = DefectObservation::with(['job.batch', 'job.station', 'category', 'mediaAsset', 'reporter']);

        if ($request->filled('severity')) {
            $query->where('severity', $request->string('severity'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('defect_category_id')) {
            $query->where('defect_category_id', $request->integer('defect_category_id'));
        }

        $observations = $query->latest()->paginate(15)->withQueryString();
        $categories = DefectCategory::withCount('observations')->orderBy('code')->get();
        $jobs = InspectionJob::with('batch')->latest()->get();

        return view('dashboard.defects.index', compact('observations', 'categories', 'jobs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'inspection_job_id' => ['required', 'exists:inspection_jobs,id'],
            'defect_category_id' => ['required', 'exists:defect_categories,id'],
            'media_asset_id' => ['nullable', 'exists:media_assets,id'],
            'severity' => ['required', 'in:minor,major,critical'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'location_note' => ['nullable', 'string', 'max:160'],
            'observation_notes' => ['required', 'string', 'max:2000'],
        ]);

        $observation = DefectObservation::create([
            ...$data,
            'reported_by' => $request->user()->id,
            'status' => 'open',
        ]);

        $job = InspectionJob::find($data['inspection_job_id']);
        $category = DefectCategory::find($data['defect_category_id']);

        AuditLogger::log(
            'defect.logged',
            'DefectObservation',
            $observation->id,
            "Logged {$data['severity']} defect '{$category?->name}' (qty {$data['quantity']}) on {$job?->job_code}."
        );

        return back()->with('success', 'Defect observation logged.');
    }

    public function updateStatus(Request $request, DefectObservation $observation): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,verified,resolved'],
        ]);

        $observation->update($data);
        AuditLogger::log('defect.status_updated', 'DefectObservation', $observation->id, "Marked defect #{$observation->id} as {$data['status']}.");

        return back()->with('success', 'Defect status updated.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:defect_categories,code'],
            'name' => ['required', 'string', 'max:120'],
            'default_severity' => ['required', 'in:minor,major,critical'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $category = DefectCategory::create([...$data, 'is_active' => true]);
        AuditLogger::log('defect_category.created', 'DefectCategory', $category->id, "Added defect category {$category->code} ({$category->name}).");

        return back()->with('success', "Defect category {$category->code} created.");
    }
}
