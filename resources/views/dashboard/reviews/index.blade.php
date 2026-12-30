@extends('layouts.dashboard')

@section('title', 'Quality Reviews & CAPA')
@section('page_title', 'Quality Reviews & CAPA')
@section('page_subtitle', 'Authoritative disposition history and corrective action tracking')

@section('page_actions')
  @if (auth()->user()->hasPermission('reviews.manage'))
    <button type="button" class="db-btn db-btn--primary db-btn--sm" data-bs-toggle="modal" data-bs-target="#newCapaModal"><i class="ri-add-line"></i><span>New CAPA</span></button>
  @endif
@endsection

@section('content')
  <div class="row g-4">
    <div class="col-xl-7">
      <div class="db-card mb-4">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Jobs Awaiting Disposition ({{ $pendingJobs->count() }})</h2>
            <p class="db-card__sub">Open a job workbench to record Pass, Fail, Rework, or Review</p>
          </div>
        </div>
        <div class="db-table-wrap">
          <table class="db-table">
            <thead><tr><th>Job</th><th>Batch / Station</th><th>Stage</th><th>Status</th><th></th></tr></thead>
            <tbody>
              @forelse ($pendingJobs as $pj)
                <tr>
                  <td><a href="{{ route('dashboard.jobs.show', $pj) }}" class="mono fw-semibold">{{ $pj->job_code }}</a></td>
                  <td class="mono">{{ $pj->batch?->batch_number }} · {{ $pj->station?->code }}</td>
                  <td><span class="db-badge db-badge--muted">{{ str_replace('_', ' ', $pj->stage) }}</span></td>
                  <td><span class="db-badge {{ $pj->disposition === 'review' ? 'db-badge--accent' : 'db-badge--muted' }}">{{ $pj->disposition }}</span></td>
                  <td class="text-end"><a href="{{ route('dashboard.jobs.show', $pj) }}" class="db-btn db-btn--sm">Review</a></td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-muted py-3">All jobs have final dispositions.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="db-card">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Disposition History</h2>
            <p class="db-card__sub">Chronological quality sign-offs and reviewer comments</p>
          </div>
          <form method="GET" class="d-flex gap-2">
            <select name="decision" class="form-select form-select-sm" onchange="this.form.submit()">
              <option value="">All decisions</option>
              @foreach (['pass', 'fail', 'rework', 'review'] as $d)
                <option value="{{ $d }}" @selected(request('decision') === $d)>{{ ucfirst($d) }}</option>
              @endforeach
            </select>
          </form>
        </div>
        <div class="db-table-wrap">
          <table class="db-table">
            <thead><tr><th>Job</th><th>Decision</th><th>Reviewer</th><th>Comments</th><th>Timestamp</th></tr></thead>
            <tbody>
              @forelse ($reviews as $rev)
                <tr>
                  <td>@if($rev->job)<a href="{{ route('dashboard.jobs.show', $rev->job) }}" class="mono fw-semibold">{{ $rev->job->job_code }}</a>@endif</td>
                  <td><span class="db-badge {{ match($rev->decision) { 'pass' => 'db-badge--ok', 'fail' => 'db-badge--bad', 'rework' => 'db-badge--warn', default => 'db-badge--accent' } }}">{{ $rev->decision }}</span></td>
                  <td>{{ $rev->reviewer?->name ?? '—' }}</td>
                  <td style="font-size:13px;">{{ $rev->comments }}</td>
                  <td class="mono text-muted" style="font-size:11.5px;">{{ $rev->reviewed_at?->format('Y-m-d H:i') }}</td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No review records yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @if ($reviews->hasPages())<div class="p-3 border-top">{{ $reviews->links() }}</div>@endif
      </div>
    </div>

    <div class="col-xl-5">
      <div class="db-card">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Corrective Actions (CAPA)</h2>
            <p class="db-card__sub">Preventive and remediation follow-ups</p>
          </div>
        </div>
        <div class="db-card__body">
          @forelse ($capas as $capa)
            <div class="border rounded p-3 mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="mono fw-semibold" style="color:var(--db-accent);font-size:12px;">{{ $capa->capa_code }}</span>
                <span class="db-badge {{ $capa->priority === 'high' ? 'db-badge--bad' : ($capa->priority === 'medium' ? 'db-badge--warn' : 'db-badge--muted') }}">{{ $capa->priority }}</span>
              </div>
              <div class="fw-semibold mb-1">{{ $capa->title }}</div>
              <p class="text-muted mb-2" style="font-size:12.5px;">{{ $capa->action_plan }}</p>
              <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                <div class="mono text-muted" style="font-size:11px;">
                  @if($capa->job)<a href="{{ route('dashboard.jobs.show', $capa->job) }}">{{ $capa->job->job_code }}</a> · @endif
                  {{ $capa->assignee?->name ?? 'Unassigned' }} · Due {{ $capa->due_date?->format('Y-m-d') ?? '—' }}
                </div>
                @if (auth()->user()->hasPermission('reviews.manage'))
                  <form action="{{ route('dashboard.capas.status', $capa) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select form-select-sm" style="font-size:11.5px;" onchange="this.form.submit()">
                      @foreach (['open' => 'Open', 'in_progress' => 'In Progress', 'verified' => 'Verified', 'closed' => 'Closed'] as $sv => $sl)
                        <option value="{{ $sv }}" @selected($capa->status === $sv)>{{ $sl }}</option>
                      @endforeach
                    </select>
                  </form>
                @else
                  <span class="db-badge db-badge--muted">{{ str_replace('_', ' ', $capa->status) }}</span>
                @endif
              </div>
            </div>
          @empty
            <p class="text-muted mb-0">No CAPAs created yet.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  @if (auth()->user()->hasPermission('reviews.manage'))
    <div class="modal fade" id="newCapaModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <form action="{{ route('dashboard.capas.store') }}" method="POST" class="modal-content">
          @csrf
          <div class="modal-header"><h5 class="modal-title">Open Corrective Action (CAPA)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Inspection Job</label>
              <select name="inspection_job_id" class="form-select" required>
                @foreach (\App\Models\InspectionJob::latest()->get() as $j)
                  <option value="{{ $j->id }}">{{ $j->job_code }} ({{ $j->disposition }})</option>
                @endforeach
              </select>
            </div>
            <div class="mb-3"><label class="form-label">Title</label><input type="text" name="title" class="form-control" required /></div>
            <div class="mb-3"><label class="form-label">Action Plan</label><textarea name="action_plan" class="form-control" rows="3" required></textarea></div>
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">Priority</label>
                <select name="priority" class="form-select" required><option value="low">Low</option><option value="medium" selected>Medium</option><option value="high">High</option></select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Assign To</label>
                <select name="assigned_to" class="form-select"><option value="">Unassigned</option>@foreach ($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select>
              </div>
              <div class="col-md-4"><label class="form-label">Due Date</label><input type="date" name="due_date" class="form-control" /></div>
            </div>
          </div>
          <div class="modal-footer"><button type="button" class="db-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="db-btn db-btn--primary">Create CAPA</button></div>
        </form>
      </div>
    </div>
  @endif
@endsection
