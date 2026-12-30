@extends('layouts.dashboard')

@section('title', 'Inspection Jobs')
@section('page_title', 'Inspection Jobs')
@section('page_subtitle', 'Schedule jobs, track workflow stages, and open evidence workbenches')

@section('page_actions')
  @if (auth()->user()->hasPermission('jobs.manage'))
    <button type="button" class="db-btn db-btn--primary db-btn--sm" data-bs-toggle="modal" data-bs-target="#newJobModal">
      <i class="ri-add-line"></i><span>New Inspection Job</span>
    </button>
  @endif
@endsection

@section('content')
  <div class="db-card">
    <form method="GET" action="{{ route('dashboard.jobs.index') }}" class="db-filters">
      <input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Search code, batch, product..." style="min-width:210px;" />
      <select name="facility_id" class="form-select">
        <option value="">All facilities</option>
        @foreach ($facilities as $fac)<option value="{{ $fac->id }}" @selected(request('facility_id') == $fac->id)>{{ $fac->code }}</option>@endforeach
      </select>
      <select name="station_id" class="form-select">
        <option value="">All stations</option>
        @foreach ($stations as $st)<option value="{{ $st->id }}" @selected(request('station_id') == $st->id)>{{ $st->code }}</option>@endforeach
      </select>
      <select name="stage" class="form-select">
        <option value="">All stages</option>
        @foreach (['scheduled', 'in_progress', 'evidence_uploaded', 'under_review', 'completed'] as $s)
          <option value="{{ $s }}" @selected(request('stage') === $s)>{{ ucwords(str_replace('_', ' ', $s)) }}</option>
        @endforeach
      </select>
      <select name="disposition" class="form-select">
        <option value="">All dispositions</option>
        @foreach (['pending', 'pass', 'fail', 'rework', 'review'] as $d)
          <option value="{{ $d }}" @selected(request('disposition') === $d)>{{ ucfirst($d) }}</option>
        @endforeach
      </select>
      <button type="submit" class="db-btn db-btn--sm">Filter</button>
      @if (request()->hasAny(['q', 'facility_id', 'station_id', 'stage', 'disposition']))
        <a href="{{ route('dashboard.jobs.index') }}" class="db-btn db-btn--sm">Reset</a>
      @endif
    </form>

    <div class="db-table-wrap">
      <table class="db-table">
        <thead>
          <tr>
            <th>Job Code</th>
            <th>Product &amp; Batch</th>
            <th>Facility / Station</th>
            <th>Inspector</th>
            <th>Records</th>
            <th>Stage</th>
            <th>Disposition</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($jobs as $job)
            @php
              $dBadge = match($job->disposition) {
                'pass' => 'db-badge--ok',
                'fail' => 'db-badge--bad',
                'rework' => 'db-badge--warn',
                'review' => 'db-badge--accent',
                default => 'db-badge--muted',
              };
            @endphp
            <tr>
              <td><a href="{{ route('dashboard.jobs.show', $job) }}" class="mono fw-semibold">{{ $job->job_code }}</a></td>
              <td>
                <div class="fw-medium">{{ $job->product?->name }}</div>
                <div class="mono text-muted" style="font-size:11.5px;">Batch {{ $job->batch?->batch_number }} · Sample {{ $job->sample_size }}</div>
              </td>
              <td><span class="mono">{{ $job->facility?->code }} / {{ $job->station?->code }}</span></td>
              <td>{{ $job->assignedInspector?->name ?? 'Unassigned' }}</td>
              <td class="mono" style="font-size:12px;">
                {{ $job->media_assets_count }} media · {{ $job->defects_count }} def · {{ $job->corrective_actions_count }} CAPA
              </td>
              <td><span class="db-badge db-badge--muted">{{ str_replace('_', ' ', $job->stage) }}</span></td>
              <td><span class="db-badge {{ $dBadge }}">{{ $job->disposition }}</span></td>
              <td class="text-end text-nowrap">
                <a href="{{ route('dashboard.jobs.show', $job) }}" class="db-btn db-btn--sm">Open</a>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="text-center text-muted py-4">No inspection jobs found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($jobs->hasPages())
      <div class="p-3 border-top">{{ $jobs->links() }}</div>
    @endif
  </div>

  @if (auth()->user()->hasPermission('jobs.manage'))
    <div class="modal fade" id="newJobModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <form action="{{ route('dashboard.jobs.store') }}" method="POST" class="modal-content">
          @csrf
          <div class="modal-header"><h5 class="modal-title">Create Inspection Job</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Facility</label>
                <select name="facility_id" class="form-select" required>
                  @foreach ($facilities as $f)<option value="{{ $f->id }}">{{ $f->code }} — {{ $f->name }}</option>@endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Inspection Station</label>
                <select name="station_id" class="form-select" required>
                  @foreach ($stations as $s)<option value="{{ $s->id }}">{{ $s->code }} — {{ $s->name }}</option>@endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Product</label>
                <select name="product_id" class="form-select" required>
                  @foreach ($products as $p)<option value="{{ $p->id }}">{{ $p->sku }} — {{ $p->name }}</option>@endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Production Batch</label>
                <select name="batch_id" class="form-select" required>
                  @foreach ($batches as $b)<option value="{{ $b->id }}">{{ $b->batch_number }} ({{ $b->product?->sku }})</option>@endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Assigned Inspector</label>
                <select name="assigned_inspector_id" class="form-select">
                  <option value="">Unassigned</option>
                  @foreach ($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Scheduled Date/Time</label>
                <input type="datetime-local" name="scheduled_at" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" />
              </div>
              <div class="col-md-4">
                <label class="form-label">Sample Size</label>
                <input type="number" name="sample_size" class="form-control" min="1" value="25" required />
              </div>
              <div class="col-12">
                <label class="form-label">Inspection Notes</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Describe visual inspection criteria or focus areas."></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer"><button type="button" class="db-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="db-btn db-btn--primary">Create Job</button></div>
        </form>
      </div>
    </div>
  @endif
@endsection
