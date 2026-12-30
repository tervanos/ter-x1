<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\InspectionJob;
use App\Models\InspectionStation;
use App\Models\MediaAsset;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EvidenceController extends Controller
{
    public function index(Request $request): View
    {
        $query = MediaAsset::with(['job.batch', 'job.product', 'station', 'uploader']);

        if ($request->filled('media_type')) {
            $query->where('media_type', $request->string('media_type'));
        }
        if ($request->filled('station_id')) {
            $query->where('station_id', $request->integer('station_id'));
        }
        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->trim().'%';
            $query->where(function ($sub) use ($term) {
                $sub->where('title', 'like', $term)
                    ->orWhere('original_filename', 'like', $term)
                    ->orWhereHas('job', fn ($j) => $j->where('job_code', 'like', $term));
            });
        }

        $assets = $query->latest()->paginate(12)->withQueryString();
        $jobs = InspectionJob::with('batch')->latest()->get();
        $stations = InspectionStation::orderBy('code')->get();
        $totalBytes = MediaAsset::sum('file_size');

        return view('dashboard.evidence.index', compact('assets', 'jobs', 'stations', 'totalBytes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'inspection_job_id' => ['required', 'exists:inspection_jobs,id'],
            'title' => ['required', 'string', 'max:160'],
            'media_file' => [
                'required',
                'file',
                'max:51200',
                'mimes:jpg,jpeg,png,webp,gif,mp4,mov,webm,avi',
            ],
            'captured_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $job = InspectionJob::findOrFail($data['inspection_job_id']);
        $file = $request->file('media_file');
        $mime = $file->getMimeType() ?? 'application/octet-stream';
        $mediaType = str_starts_with($mime, 'video/') ? 'video' : 'image';
        $dir = 'evidence/'.now()->format('Y/m');
        $path = $file->store($dir, 'public');

        $asset = MediaAsset::create([
            'inspection_job_id' => $job->id,
            'station_id' => $job->station_id,
            'uploaded_by' => $request->user()->id,
            'title' => $data['title'],
            'media_type' => $mediaType,
            'file_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'mime_type' => $mime,
            'file_size' => $file->getSize(),
            'captured_at' => $data['captured_at'] ?? now(),
            'notes' => $data['notes'] ?? null,
        ]);

        if (in_array($job->stage, ['scheduled', 'in_progress'], true)) {
            $job->update([
                'stage' => 'evidence_uploaded',
                'started_at' => $job->started_at ?? now(),
            ]);
        }

        AuditLogger::log(
            'evidence.uploaded',
            'MediaAsset',
            $asset->id,
            "Uploaded {$mediaType} evidence '{$asset->title}' ({$asset->original_filename}) to {$job->job_code}."
        );

        return back()->with('success', "Evidence '{$asset->title}' uploaded successfully.");
    }

    public function download(MediaAsset $asset): StreamedResponse
    {
        abort_unless(Storage::disk('public')->exists($asset->file_path), 404, 'File not found.');

        return Storage::disk('public')->download($asset->file_path, $asset->original_filename);
    }

    public function destroy(MediaAsset $asset): RedirectResponse
    {
        $title = $asset->title;
        if (! str_starts_with($asset->file_path, 'evidence/samples/')) {
            Storage::disk('public')->delete($asset->file_path);
        }
        $asset->delete();

        AuditLogger::log('evidence.deleted', 'MediaAsset', null, "Deleted visual evidence '{$title}'.");

        return back()->with('success', "Evidence '{$title}' deleted.");
    }
}
