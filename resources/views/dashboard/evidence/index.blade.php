@extends('layouts.dashboard')

@section('title', 'Visual Evidence Library')
@section('page_title', 'Visual Evidence Library')
@section('page_subtitle', number_format($totalBytes / 1048576, 1).' MB stored · Indexed images and video clips')

@section('page_actions')
  @if (auth()->user()->hasPermission('evidence.manage'))
    <button type="button" class="db-btn db-btn--primary db-btn--sm" data-bs-toggle="modal" data-bs-target="#uploadLibraryModal">
      <i class="ri-upload-2-line"></i><span>Upload Evidence</span>
    </button>
  @endif
@endsection

@section('content')
  <div class="db-card">
    <form method="GET" action="{{ route('dashboard.evidence.index') }}" class="db-filters">
      <input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Search title, filename, job..." style="min-width:210px;" />
      <select name="media_type" class="form-select">
        <option value="">All media types</option>
        <option value="image" @selected(request('media_type') === 'image')>Images</option>
        <option value="video" @selected(request('media_type') === 'video')>Videos</option>
      </select>
      <select name="station_id" class="form-select">
        <option value="">All stations</option>
        @foreach ($stations as $st)<option value="{{ $st->id }}" @selected(request('station_id') == $st->id)>{{ $st->code }}</option>@endforeach
      </select>
      <button type="submit" class="db-btn db-btn--sm">Filter</button>
      @if (request()->hasAny(['q', 'media_type', 'station_id']))
        <a href="{{ route('dashboard.evidence.index') }}" class="db-btn db-btn--sm">Reset</a>
      @endif
    </form>

    <div class="db-card__body">
      @if ($assets->isEmpty())
        <p class="text-center text-muted py-5 mb-0">No visual evidence assets match the current filters.</p>
      @else
        <div class="db-media-grid">
          @foreach ($assets as $asset)
            <div class="db-media-card">
              <div class="db-media-card__preview">
                <span class="db-media-card__tag">{{ $asset->media_type }} · {{ $asset->formatted_size }}</span>
                @if ($asset->media_type === 'video')
                  <video src="{{ $asset->url }}" controls preload="metadata"></video>
                @else
                  <img src="{{ $asset->url }}" alt="{{ $asset->title }}" loading="lazy" />
                @endif
              </div>
              <div class="db-media-card__body">
                <strong style="font-size:13.5px;">{{ $asset->title }}</strong>
                <div class="mono text-muted" style="font-size:11px;">
                  @if($asset->job)<a href="{{ route('dashboard.jobs.show', $asset->job) }}">{{ $asset->job->job_code }}</a>@endif
                  · Batch {{ $asset->job?->batch?->batch_number ?? '—' }} · {{ $asset->station?->code ?? '—' }}
                </div>
                <div class="mono text-muted" style="font-size:11px;">{{ $asset->captured_at?->format('Y-m-d H:i') ?? $asset->created_at?->format('Y-m-d H:i') }}</div>
              </div>
              <div class="db-media-card__foot">
                <a href="{{ route('dashboard.evidence.download', $asset) }}" class="db-btn db-btn--sm"><i class="ri-download-line"></i>Download</a>
                @if (auth()->user()->hasPermission('evidence.manage'))
                  <form action="{{ route('dashboard.evidence.destroy', $asset) }}" method="POST" onsubmit="return confirm('Delete this evidence asset?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="db-btn db-btn--danger db-btn--sm"><i class="ri-delete-bin-line"></i></button>
                  </form>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>

    @if ($assets->hasPages())
      <div class="p-3 border-top">{{ $assets->links() }}</div>
    @endif
  </div>

  @if (auth()->user()->hasPermission('evidence.manage'))
    <div class="modal fade" id="uploadLibraryModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <form action="{{ route('dashboard.evidence.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
          @csrf
          <div class="modal-header"><h5 class="modal-title">Upload Visual Evidence</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Inspection Job</label>
              <select name="inspection_job_id" class="form-select" required>
                @foreach ($jobs as $j)<option value="{{ $j->id }}">{{ $j->job_code }} — Batch {{ $j->batch?->batch_number }}</option>@endforeach
              </select>
            </div>
            <div class="mb-3"><label class="form-label">Evidence Title</label><input type="text" name="title" class="form-control" placeholder="Side flange capture #02" required /></div>
            <div class="mb-3"><label class="form-label">Image or Video File (max 50MB)</label><input type="file" name="media_file" class="form-control" accept="image/*,video/*" required /></div>
            <div class="mb-3"><label class="form-label">Captured Timestamp</label><input type="datetime-local" name="captured_at" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" /></div>
            <div class="mb-0"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
          </div>
          <div class="modal-footer"><button type="button" class="db-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="db-btn db-btn--primary">Upload</button></div>
        </form>
      </div>
    </div>
  @endif
@endsection
