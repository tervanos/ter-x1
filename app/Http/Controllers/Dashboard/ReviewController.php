<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\CorrectiveAction;
use App\Models\InspectionJob;
use App\Models\QualityReview;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $reviewsQuery = QualityReview::with(['job.batch', 'job.station', 'reviewer'])->latest('reviewed_at');
        if ($request->filled('decision')) {
            $reviewsQuery->where('decision', $request->string('decision'));
        }
        $reviews = $reviewsQuery->paginate(12)->withQueryString();

        $capas = CorrectiveAction::with(['job.batch', 'assignee'])
            ->latest()
            ->get();

        $pendingJobs = InspectionJob::with(['batch', 'station'])
            ->whereIn('disposition', ['pending', 'review'])
            ->latest()
            ->get();

        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('dashboard.reviews.index', compact('reviews', 'capas', 'pendingJobs', 'users'));
    }

    public function storeReview(Request $request, InspectionJob $job): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', 'in:pass,fail,rework,review'],
            'comments' => ['required', 'string', 'max:2000'],
        ]);

        $review = QualityReview::create([
            'inspection_job_id' => $job->id,
            'reviewer_id' => $request->user()->id,
            'decision' => $data['decision'],
            'comments' => $data['comments'],
            'reviewed_at' => now(),
        ]);

        $newStage = $data['decision'] === 'review' ? 'under_review' : 'completed';
        $job->update([
            'disposition' => $data['decision'],
            'stage' => $newStage,
            'completed_at' => $newStage === 'completed' ? now() : $job->completed_at,
        ]);

        if ($job->batch) {
            if ($data['decision'] === 'pass') {
                $job->batch->update(['status' => 'released']);
            } elseif ($data['decision'] === 'fail') {
                $job->batch->update(['status' => 'quarantined']);
            }
        }

        AuditLogger::log(
            'review.recorded',
            'QualityReview',
            $review->id,
            "Recorded ".strtoupper($data['decision'])." disposition for {$job->job_code}."
        );

        return back()->with('success', "Quality disposition '".strtoupper($data['decision'])."' recorded for {$job->job_code}.");
    }

    public function storeCapa(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'inspection_job_id' => ['required', 'exists:inspection_jobs,id'],
            'quality_review_id' => ['nullable', 'exists:quality_reviews,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:180'],
            'action_plan' => ['required', 'string', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
        ]);

        $nextNum = CorrectiveAction::max('id') + 1;
        $code = sprintf('CAPA-%s-%03d', now()->format('Y'), $nextNum);
        while (CorrectiveAction::where('capa_code', $code)->exists()) {
            $nextNum++;
            $code = sprintf('CAPA-%s-%03d', now()->format('Y'), $nextNum);
        }

        $capa = CorrectiveAction::create([
            ...$data,
            'capa_code' => $code,
            'status' => 'open',
        ]);

        AuditLogger::log('capa.created', 'CorrectiveAction', $capa->id, "Opened corrective action {$capa->capa_code}: {$capa->title}.");

        return back()->with('success', "Corrective action {$capa->capa_code} created.");
    }

    public function updateCapaStatus(Request $request, CorrectiveAction $capa): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,in_progress,verified,closed'],
        ]);

        $capa->update([
            'status' => $data['status'],
            'completed_at' => in_array($data['status'], ['verified', 'closed'], true) ? now() : null,
        ]);

        AuditLogger::log('capa.status_updated', 'CorrectiveAction', $capa->id, "Updated {$capa->capa_code} status to {$data['status']}.");

        return back()->with('success', "{$capa->capa_code} updated to {$data['status']}.");
    }
}
