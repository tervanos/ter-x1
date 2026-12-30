<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CorrectiveAction;
use App\Models\DefectObservation;
use App\Models\Facility;
use App\Models\InspectionJob;
use App\Models\InspectionStation;
use App\Models\MediaAsset;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OverviewController extends Controller
{
    public function index(): View
    {
        $totalJobs = InspectionJob::count();
        $activeJobs = InspectionJob::whereNotIn('stage', ['completed'])->count();
        $reviewedJobs = InspectionJob::whereIn('disposition', ['pass', 'fail', 'rework'])->count();
        $passedJobs = InspectionJob::where('disposition', 'pass')->count();
        $firstPassYield = $reviewedJobs > 0 ? round(($passedJobs / $reviewedJobs) * 100, 1) : 100.0;

        $openDefects = DefectObservation::where('status', 'open')->sum('quantity');
        $pendingReviews = InspectionJob::whereIn('disposition', ['pending', 'review'])->count();
        $operationalStations = InspectionStation::where('status', 'operational')->count();
        $totalStations = InspectionStation::count();
        $mediaCount = MediaAsset::count();
        $openCapas = CorrectiveAction::whereIn('status', ['open', 'in_progress'])->count();
        $facilityCount = Facility::count();

        $dispositionCounts = InspectionJob::select('disposition', DB::raw('count(*) as total'))
            ->groupBy('disposition')
            ->pluck('total', 'disposition')
            ->all();

        $defectPareto = DefectObservation::join('defect_categories', 'defect_observations.defect_category_id', '=', 'defect_categories.id')
            ->select('defect_categories.name', 'defect_categories.code', DB::raw('sum(defect_observations.quantity) as total'))
            ->groupBy('defect_categories.id', 'defect_categories.name', 'defect_categories.code')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $stations = InspectionStation::with(['facility', 'productionLine', 'responsibleUser'])
            ->orderBy('code')
            ->get();

        $recentJobs = InspectionJob::with(['facility', 'station', 'batch', 'product', 'assignedInspector'])
            ->withCount(['mediaAssets', 'defects'])
            ->latest()
            ->limit(6)
            ->get();

        $recentLogs = AuditLog::with('user')
            ->latest('created_at')
            ->limit(7)
            ->get();

        return view('dashboard.overview', compact(
            'totalJobs',
            'activeJobs',
            'firstPassYield',
            'openDefects',
            'pendingReviews',
            'operationalStations',
            'totalStations',
            'mediaCount',
            'openCapas',
            'facilityCount',
            'dispositionCounts',
            'defectPareto',
            'stations',
            'recentJobs',
            'recentLogs'
        ));
    }
}
