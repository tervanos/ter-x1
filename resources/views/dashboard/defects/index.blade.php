@extends('layouts.dashboard')

@section('title', 'Defects & Categories')
@section('page_title', 'Defect Records & Taxonomy')
@section('page_subtitle', 'Standardized defect classifications, severities, and observations')

@section('page_actions')
  @if (auth()->user()->hasPermission('defects.manage'))
    <button type="button" class="db-btn db-btn--sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal"><i class="ri-add-line"></i><span>New Category</span></button>
    <button type="button" class="db-btn db-btn--primary db-btn--sm" data-bs-toggle="modal" data-bs-target="#logDefectModal"><i class="ri-add-line"></i><span>Log Defect</span></button>
  @endif
@endsection

@section('content')
  <div class="row g-4">
    <div class="col-xl-8">
      <div class="db-card">
        <form method="GET" action="{{ route('dashboard.defects.index') }}" class="db-filters">
          <select name="severity" class="form-select">
            <option value="">All severities</option>
            <option value="minor" @selected(request('severity') === 'minor')>Minor</option>
            <option value="major" @selected(request('severity') === 'major')>Major</option>
            <option value="critical" @selected(request('severity') === 'critical')>Critical</option>
          </select>
          <select name="status" class="form-select">
            <option value="">All statuses</option>
            <option value="open" @selected(request('status') === 'open')>Open</option>
            <option value="verified" @selected(request('status') === 'verified')>Verified</option>
            <option value="resolved" @selected(request('status') === 'resolved')>Resolved</option>
          </select>
          <select name="defect_category_id" class="form-select">
            <option value="">All categories</option>
            @foreach ($categories as $cat)
              <option value="{{ $cat->id }}" @selected(request('defect_category_id') == $cat->id)>{{ $cat->code }} — {{ $cat->name }}</option>
            @endforeach
          </select>
          <button type="submit" class="db-btn db-btn--sm">Filter</button>
          @if (request()->hasAny(['severity', 'status', 'defect_category_id']))
            <a href="{{ route('dashboard.defects.index') }}" class="db-btn db-btn--sm">Reset</a>
          @endif
        </form>

        <div class="db-table-wrap">
          <table class="db-table">
            <thead><tr><th>Job / Batch</th><th>Category</th><th>Severity</th><th>Qty</th><th>Notes</th><th>Status</th></tr></thead>
            <tbody>
              @forelse ($observations as $obs)
                @php $sevBadge = match($obs->severity) { 'critical' => 'db-badge--bad', 'major' => 'db-badge--warn', default => 'db-badge--muted' }; @endphp
                <tr>
                  <td>
                    @if ($obs->job)<a href="{{ route('dashboard.jobs.show', $obs->job) }}" class="mono fw-semibold">{{ $obs->job->job_code }}</a>@endif
                    <div class="mono text-muted" style="font-size:11px;">{{ $obs->job?->batch?->batch_number }} · {{ $obs->job?->station?->code }}</div>
                  </td>
                  <td>
                    <div class="fw-medium">{{ $obs->category?->name }}</div>
                    <div class="mono text-muted" style="font-size:11px;">{{ $obs->category?->code }}</div>
                  </td>
                  <td><span class="db-badge {{ $sevBadge }}">{{ $obs->severity }}</span></td>
                  <td class="mono fw-semibold">{{ $obs->quantity }}</td>
                  <td>
                    <div style="font-size:13px;">{{ $obs->observation_notes }}</div>
                    <div class="text-muted" style="font-size:11.5px;">{{ $obs->location_note ?? '—' }} · {{ $obs->reporter?->name ?? 'Inspector' }}</div>
                  </td>
                  <td>
                    @if (auth()->user()->hasPermission('defects.manage'))
                      <form action="{{ route('dashboard.defects.status', $obs) }}" method="POST">
                        @csrf @method('PATCH')
                        <select name="status" class="form-select form-select-sm" style="font-size:12px;" onchange="this.form.submit()">
                          <option value="open" @selected($obs->status === 'open')>Open</option>
                          <option value="verified" @selected($obs->status === 'verified')>Verified</option>
                          <option value="resolved" @selected($obs->status === 'resolved')>Resolved</option>
                        </select>
                      </form>
                    @else
                      <span class="db-badge db-badge--muted">{{ $obs->status }}</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No defect observations recorded.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @if ($observations->hasPages())<div class="p-3 border-top">{{ $observations->links() }}</div>@endif
      </div>
    </div>

    <div class="col-xl-4">
      <div class="db-card">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Defect Categories</h2>
            <p class="db-card__sub">Standard taxonomy codes</p>
          </div>
        </div>
        <div class="db-table-wrap">
          <table class="db-table">
            <thead><tr><th>Code</th><th>Category</th><th>Logs</th></tr></thead>
            <tbody>
              @foreach ($categories as $cat)
                <tr>
                  <td class="mono fw-semibold" style="color:var(--db-accent);">{{ $cat->code }}</td>
                  <td>
                    <div class="fw-medium">{{ $cat->name }}</div>
                    <div class="text-muted" style="font-size:11.5px;">Default: {{ $cat->default_severity }}</div>
                  </td>
                  <td class="mono">{{ $cat->observations_count }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  @if (auth()->user()->hasPermission('defects.manage'))
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <form action="{{ route('dashboard.defect-categories.store') }}" method="POST" class="modal-content">
          @csrf
          <div class="modal-header"><h5 class="modal-title">New Defect Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <div class="mb-3"><label class="form-label">Code</label><input type="text" name="code" class="form-control" placeholder="DEF-LBL" required /></div>
            <div class="mb-3"><label class="form-label">Category Name</label><input type="text" name="name" class="form-control" placeholder="Label Misprint" required /></div>
            <div class="mb-3">
              <label class="form-label">Default Severity</label>
              <select name="default_severity" class="form-select" required>
                <option value="minor">Minor</option><option value="major">Major</option><option value="critical">Critical</option>
              </select>
            </div>
            <div class="mb-0"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
          </div>
          <div class="modal-footer"><button type="button" class="db-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="db-btn db-btn--primary">Create Category</button></div>
        </form>
      </div>
    </div>

    <div class="modal fade" id="logDefectModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <form action="{{ route('dashboard.defects.store') }}" method="POST" class="modal-content">
          @csrf
          <div class="modal-header"><h5 class="modal-title">Log Defect Observation</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Inspection Job</label>
              <select name="inspection_job_id" class="form-select" required>
                @foreach ($jobs as $j)<option value="{{ $j->id }}">{{ $j->job_code }} — Batch {{ $j->batch?->batch_number }}</option>@endforeach
              </select>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-md-8">
                <label class="form-label">Category</label>
                <select name="defect_category_id" class="form-select" required>
                  @foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->code }} — {{ $c->name }}</option>@endforeach
                </select>
              </div>
              <div class="col-md-4"><label class="form-label">Quantity</label><input type="number" name="quantity" class="form-control" min="1" value="1" required /></div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label">Severity</label>
                <select name="severity" class="form-select" required>
                  <option value="minor">Minor</option><option value="major" selected>Major</option><option value="critical">Critical</option>
                </select>
              </div>
              <div class="col-md-6"><label class="form-label">Location Note</label><input type="text" name="location_note" class="form-control" placeholder="Upper flange" /></div>
            </div>
            <div class="mb-0"><label class="form-label">Observation Notes</label><textarea name="observation_notes" class="form-control" rows="3" required></textarea></div>
          </div>
          <div class="modal-footer"><button type="button" class="db-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="db-btn db-btn--primary">Log Defect</button></div>
        </form>
      </div>
    </div>
  @endif
@endsection
