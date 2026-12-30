<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\DefectObservation;
use App\Models\Facility;
use App\Models\InspectionJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = InspectionJob::with(['facility', 'station', 'batch', 'product', 'assignedInspector'])
            ->withCount(['mediaAssets', 'defects']);

        if ($request->filled('facility_id')) {
            $query->where('facility_id', $request->integer('facility_id'));
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date('date_to'));
        }

        $jobs = $query->latest()->get();
        $jobIds = $jobs->pluck('id');

        $summary = [
            'total' => $jobs->count(),
            'pass' => $jobs->where('disposition', 'pass')->count(),
            'fail' => $jobs->where('disposition', 'fail')->count(),
            'rework' => $jobs->where('disposition', 'rework')->count(),
            'review' => $jobs->whereIn('disposition', ['review', 'pending'])->count(),
            'defects' => DefectObservation::whereIn('inspection_job_id', $jobIds)->sum('quantity'),
        ];

        $decided = $summary['pass'] + $summary['fail'] + $summary['rework'];
        $summary['yield'] = $decided > 0 ? round(($summary['pass'] / $decided) * 100, 1) : 100.0;

        $defectBreakdown = DefectObservation::whereIn('inspection_job_id', $jobIds)
            ->join('defect_categories', 'defect_observations.defect_category_id', '=', 'defect_categories.id')
            ->select(
                'defect_categories.code',
                'defect_categories.name',
                DB::raw('sum(defect_observations.quantity) as total_qty'),
                DB::raw('count(defect_observations.id) as entries')
            )
            ->groupBy('defect_categories.id', 'defect_categories.code', 'defect_categories.name')
            ->orderByDesc('total_qty')
            ->get();

        $stationStats = $jobs->groupBy('station_id')->map(function ($group) {
            $station = $group->first()->station;
            $pass = $group->where('disposition', 'pass')->count();
            $dec = $group->whereIn('disposition', ['pass', 'fail', 'rework'])->count();

            return [
                'code' => $station?->code ?? '—',
                'name' => $station?->name ?? 'Unassigned',
                'jobs' => $group->count(),
                'pass' => $pass,
                'fail' => $group->where('disposition', 'fail')->count(),
                'rework' => $group->where('disposition', 'rework')->count(),
                'yield' => $dec > 0 ? round(($pass / $dec) * 100, 1) : null,
            ];
        })->values();

        $facilities = Facility::orderBy('name')->get();

        return view('dashboard.reports.index', compact('jobs', 'summary', 'defectBreakdown', 'stationStats', 'facilities'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = InspectionJob::with(['facility', 'station', 'product', 'batch', 'assignedInspector'])
            ->withCount(['mediaAssets', 'defects']);

        if ($request->filled('facility_id')) {
            $query->where('facility_id', $request->integer('facility_id'));
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date('date_to'));
        }

        $jobs = $query->latest()->get();
        $filename = 'tervanos-quality-report-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($jobs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Job Code', 'Facility', 'Station', 'Product SKU', 'Product Name',
                'Batch Number', 'Inspector', 'Stage', 'Disposition',
                'Sample Size', 'Evidence Count', 'Defect Observations', 'Created At',
            ]);

            foreach ($jobs as $job) {
                fputcsv($handle, [
                    $job->job_code,
                    $job->facility?->code.' - '.$job->facility?->name,
                    $job->station?->code,
                    $job->product?->sku,
                    $job->product?->name,
                    $job->batch?->batch_number,
                    $job->assignedInspector?->name ?? 'Unassigned',
                    $job->stage,
                    $job->disposition,
                    $job->sample_size,
                    $job->media_assets_count,
                    $job->defects_count,
                    $job->created_at?->toDateTimeString(),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
