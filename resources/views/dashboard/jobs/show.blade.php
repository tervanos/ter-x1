@extends('layouts.dashboard')

@section('title', $job->job_code)
@section('page_title', $job->job_code)
@section('page_subtitle', ($job->product?->name ?? 'Product').' · Batch '.($job->batch?->batch_number ?? '—').' · Station '.($job->station?->code ?? '—'))

@section('page_actions')
  <a href="{{ route('dashboard.jobs.index') }}" class="db-btn db-btn--sm"><i class="ri-arrow-left-line"></i><span>All Jobs</span></a>
  @if (auth()->user()->hasPermission('jobs.manage'))
    <form action="{{ route('dashboard.jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Delete inspection job {{ $job->job_code }} and its linked records?');">
      @csrf @method('DELETE')
      <button type="submit" class="db-btn db-btn--danger db-btn--sm"><i class="ri-delete-bin-line"></i><span>Delete</span></button>
    </form>
  @endif
@endsection

@section('content')
  @php
    $dispClass = match($job->disposition) {
      'pass' => 'db-badge--ok',
      'fail' => 'db-badge--bad',
      'rework' => 'db-badge--warn',
      'review' => 'db-badge--accent',
      default => 'db-badge--muted',
    };
  @endphp

  <!-- Summary Header Card -->
  <div class="db-card mb-4">
    <div class="db-card__body">
      <div class="row g-3 align-items-center">
        <div class="col-lg-8">
          <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <span class="db-badge {{ $dispClass }}">Disposition: {{ $job->disposition }}</span>
            <span class="db-badge db-badge--muted">Stage: {{ str_replace('_', ' ', $job->stage) }}</span>
            <span class="db-badge db-badge--accent">Sample: {{ $job->sample_size }} units</span>
          </div>
          <div class="row g-2 mono" style="font-size:12.5px;color:var(--db-ink-2);">
            <div class="col-sm-6 col-md-4"><strong>Facility:</strong> {{ $job->facility?->code }}</div>
            <div class="col-sm-6 col-md-4"><strong>Station:</strong> {{ $job->station?->code }} ({{ $job->station?->productionLine?->code ?? '—' }})</div>
            <div class="col-sm-6 col-md-4"><strong>Inspector:</strong> {{ $job->assignedInspector?->name ?? 'Unassigned' }}</div>
            <div class="col-sm-6 col-md-4"><strong>SKU:</strong> {{ $job->product?->sku }}</div>
            <div class="col-sm-6 col-md-4"><strong>Batch:</strong> {{ $job->batch?->batch_number }}</div>
            <div class="col-sm-6 col-md-4"><strong>Scheduled:</strong> {{ $job->scheduled_at?->format('Y-m-d H:i') ?? '—' }}</div>
          </div>
          @if ($job->notes)
            <p class="mt-2 mb-0 text-muted" style="font-size:13.5px;">{{ $job->notes }}</p>
          @endif
        </div>
        <div class="col-lg-4">
          <form action="{{ route('dashboard.jobs.stage', $job) }}" method="POST" class="d-flex gap-2 justify-content-lg-end align-items-end">
            @csrf @method('PATCH')
            <div>
              <label class="form-label mb-1">Update Workflow Stage</label>
              <select name="stage" class="form-select form-select-sm" style="min-width:170px;">
                @foreach (['scheduled' => 'Scheduled', 'in_progress' => 'In Progress', 'evidence_uploaded' => 'Evidence Uploaded', 'under_review' => 'Under Review', 'completed' => 'Completed'] as $val => $lbl)
                  <option value="{{ $val }}" @selected($job->stage === $val)>{{ $lbl }}</option>
                @endforeach
              </select>
            </div>
            <button type="submit" class="db-btn db-btn--primary db-btn--sm">Update</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- Left Column: Visual Evidence & Defect Observations -->
    <div class="col-xl-7">
      <!-- Visual Evidence -->
      <div class="db-card mb-4" id="evidence">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Visual Evidence ({{ $job->mediaAssets->count() }})</h2>
            <p class="db-card__sub">Inspection images and video files tied to {{ $job->job_code }}</p>
          </div>
          @if (auth()->user()->hasPermission('evidence.manage'))
            <button type="button" class="db-btn db-btn--cobalt db-btn--sm" data-bs-toggle="collapse" data-bs-target="#uploadEvidenceForm">
              <i class="ri-upload-2-line"></i><span>Upload Evidence</span>
            </button>
          @endif
        </div>

        @if (auth()->user()->hasPermission('evidence.manage'))
          <div class="collapse border-bottom bg-light p-3" id="uploadEvidenceForm">
            <form action="{{ route('dashboard.evidence.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="inspection_job_id" value="{{ $job->id }}" />
              <div class="row g-2">
                <div class="col-md-6"><label class="form-label">Title</label><input type="text" name="title" class="form-control form-control-sm" placeholder="Top surface capture #04" required /></div>
                <div class="col-md-6"><label class="form-label">Image or Video File (max 50MB)</label><input type="file" name="media_file" class="form-control form-control-sm" accept="image/*,video/*" required /></div>
                <div class="col-md-6"><label class="form-label">Captured At</label><input type="datetime-local" name="captured_at" class="form-control form-control-sm" value="{{ now()->format('Y-m-d\TH:i') }}" /></div>
                <div class="col-md-6"><label class="form-label">Notes</label><input type="text" name="notes" class="form-control form-control-sm" placeholder="Lighting angle or observation context" /></div>
                <div class="col-12 text-end mt-2"><button type="submit" class="db-btn db-btn--primary db-btn--sm"><i class="ri-upload-cloud-line"></i>Upload Asset</button></div>
              </div>
            </form>
          </div>
        @endif

        <div class="db-card__body">
          @if ($job->mediaAssets->isEmpty())
            <p class="text-muted mb-0">No visual evidence uploaded for this job yet.</p>
          @else
            <div class="db-media-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));">
              @foreach ($job->mediaAssets as $asset)
                <div class="db-media-card">
                  <div class="db-media-card__preview">
                    <span class="db-media-card__tag">{{ $asset->media_type }} · {{ $asset->formatted_size }}</span>
                    @if ($asset->media_type === 'video')
                      <video src="{{ $asset->url }}" controls preload="metadata"></video>
                    @else
                      <img src="{{ $asset->url }}" alt="{{ $asset->title }}" />
                    @endif
                  </div>
                  <div class="db-media-card__body">
                    <strong style="font-size:13px;">{{ $asset->title }}</strong>
                    <span class="mono text-muted" style="font-size:11px;">{{ $asset->original_filename }}</span>
                    @if ($asset->notes)<span class="text-muted" style="font-size:12px;">{{ $asset->notes }}</span>@endif
                  </div>
                  <div class="db-media-card__foot">
                    <a href="{{ route('dashboard.evidence.download', $asset) }}" class="db-btn db-btn--sm"><i class="ri-download-line"></i></a>
                    @if (auth()->user()->hasPermission('evidence.manage'))
                      <form action="{{ route('dashboard.evidence.destroy', $asset) }}" method="POST" onsubmit="return confirm('Delete this evidence file?');">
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
      </div>

      <!-- Defect Observations -->
      <div class="db-card" id="defects">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Defect Observations ({{ $job->defects->count() }})</h2>
            <p class="db-card__sub">Inspector-classified defects tied to this job and evidence files</p>
          </div>
          @if (auth()->user()->hasPermission('defects.manage'))
            <button type="button" class="db-btn db-btn--sm" data-bs-toggle="collapse" data-bs-target="#logDefectForm"><i class="ri-add-line"></i>Log Defect</button>
          @endif
        </div>

        @if (auth()->user()->hasPermission('defects.manage'))
          <div class="collapse border-bottom bg-light p-3" id="logDefectForm">
            <form action="{{ route('dashboard.defects.store') }}" method="POST">
              @csrf
              <input type="hidden" name="inspection_job_id" value="{{ $job->id }}" />
              <div class="row g-2">
                <div class="col-md-5">
                  <label class="form-label">Defect Category</label>
                  <select name="defect_category_id" class="form-select form-select-sm" required>
                    @foreach ($defectCategories as $cat)<option value="{{ $cat->id }}">{{ $cat->code }} — {{ $cat->name }}</option>@endforeach
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label">Severity</label>
                  <select name="severity" class="form-select form-select-sm" required>
                    <option value="minor">Minor</option>
                    <option value="major" selected>Major</option>
                    <option value="critical">Critical</option>
                  </select>
                </div>
                <div class="col-md-4"><label class="form-label">Quantity</label><input type="number" name="quantity" class="form-control form-control-sm" value="1" min="1" required /></div>
                <div class="col-md-6">
                  <label class="form-label">Linked Evidence (optional)</label>
                  <select name="media_asset_id" class="form-select form-select-sm">
                    <option value="">None</option>
                    @foreach ($job->mediaAssets as $m)<option value="{{ $m->id }}">{{ $m->title }}</option>@endforeach
                  </select>
                </div>
                <div class="col-md-6"><label class="form-label">Location Note</label><input type="text" name="location_note" class="form-control form-control-sm" placeholder="e.g., Top-left corner" /></div>
                <div class="col-12"><label class="form-label">Observation Notes</label><textarea name="observation_notes" class="form-control form-control-sm" rows="2" required></textarea></div>
                <div class="col-12 text-end mt-2"><button type="submit" class="db-btn db-btn--primary db-btn--sm">Record Defect</button></div>
              </div>
            </form>
          </div>
        @endif

        <div class="db-table-wrap">
          <table class="db-table">
            <thead><tr><th>Category</th><th>Severity</th><th>Qty</th><th>Notes / Evidence</th><th>Status</th></tr></thead>
            <tbody>
              @forelse ($job->defects as $def)
                @php
                  $sevCls = match($def->severity) { 'critical' => 'db-badge--bad', 'major' => 'db-badge--warn', default => 'db-badge--muted' };
                @endphp
                <tr>
                  <td><div class="fw-medium">{{ $def->category?->name }}</div><div class="mono text-muted" style="font-size:11px;">{{ $def->category?->code }}</div></td>
                  <td><span class="db-badge {{ $sevCls }}">{{ $def->severity }}</span></td>
                  <td class="mono fw-semibold">{{ $def->quantity }}</td>
                  <td>
                    <div style="font-size:13px;">{{ $def->observation_notes }}</div>
                    <div class="mono text-muted" style="font-size:11px;">{{ $def->location_note ?? '—' }} @if($def->mediaAsset) · Linked: {{ $def->mediaAsset->title }} @endif</div>
                  </td>
                  <td>
                    @if (auth()->user()->hasPermission('defects.manage'))
                      <form action="{{ route('dashboard.defects.status', $def) }}" method="POST">
                        @csrf @method('PATCH')
                        <select name="status" class="form-select form-select-sm" style="font-size:12px;" onchange="this.form.submit()">
                          <option value="open" @selected($def->status === 'open')>Open</option>
                          <option value="verified" @selected($def->status === 'verified')>Verified</option>
                          <option value="resolved" @selected($def->status === 'resolved')>Resolved</option>
                        </select>
                      </form>
                    @else
                      <span class="db-badge db-badge--muted">{{ $def->status }}</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No defects recorded for this job.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Right Column: Quality Review Dispositions & CAPA -->
    <div class="col-xl-5">
      <div class="db-card mb-4">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Quality Review &amp; Disposition</h2>
            <p class="db-card__sub">Record Pass, Fail, Rework, or Review sign-off</p>
          </div>
        </div>
        <div class="db-card__body">
          @if (auth()->user()->hasPermission('reviews.manage'))
            <form action="{{ route('dashboard.reviews.store', $job) }}" method="POST" class="mb-4 pb-3 border-bottom">
              @csrf
              <div class="mb-2">
                <label class="form-label">Decision</label>
                <select name="decision" class="form-select form-select-sm" required>
                  <option value="pass">Pass — Release Batch</option>
                  <option value="rework">Rework — Route Back for Correction</option>
                  <option value="fail">Fail — Quarantine Batch</option>
                  <option value="review">Review — Escalate for Secondary Sign-off</option>
                </select>
              </div>
              <div class="mb-2">
                <label class="form-label">Reviewer Comments</label>
                <textarea name="comments" class="form-control form-control-sm" rows="3" placeholder="Document inspection justification and approval rationale." required></textarea>
              </div>
              <button type="submit" class="db-btn db-btn--primary db-btn--sm w-100">Record Quality Decision</button>
            </form>
          @endif

          <h3 class="db-nav-label px-0 mb-2">Approval History</h3>
          <ul class="db-timeline">
            @forelse ($job->reviews as $rev)
              <li>
                <div class="d-flex align-items-center gap-2 mb-1">
                  <span class="db-badge {{ match($rev->decision) { 'pass' => 'db-badge--ok', 'fail' => 'db-badge--bad', 'rework' => 'db-badge--warn', default => 'db-badge--accent' } }}">{{ $rev->decision }}</span>
                  <span class="mono text-muted" style="font-size:11px;">{{ $rev->reviewed_at?->format('Y-m-d H:i') }}</span>
                </div>
                <div style="font-size:13px;">{{ $rev->comments }}</div>
                <div class="text-muted" style="font-size:12px;">— {{ $rev->reviewer?->name ?? 'Reviewer' }}</div>
              </li>
            @empty
              <li class="text-muted">No review decisions recorded yet.</li>
            @endforelse
          </ul>
        </div>
      </div>

      <div class="db-card">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Corrective Actions (CAPA)</h2>
            <p class="db-card__sub">Track remediation plans for this job</p>
          </div>
          @if (auth()->user()->hasPermission('reviews.manage'))
            <button type="button" class="db-btn db-btn--sm" data-bs-toggle="collapse" data-bs-target="#newCapaForm"><i class="ri-add-line"></i>Add</button>
          @endif
        </div>

        @if (auth()->user()->hasPermission('reviews.manage'))
          <div class="collapse border-bottom bg-light p-3" id="newCapaForm">
            <form action="{{ route('dashboard.capas.store') }}" method="POST">
              @csrf
              <input type="hidden" name="inspection_job_id" value="{{ $job->id }}" />
              <div class="mb-2"><label class="form-label">Title</label><input type="text" name="title" class="form-control form-control-sm" required /></div>
              <div class="mb-2"><label class="form-label">Action Plan</label><textarea name="action_plan" class="form-control form-control-sm" rows="2" required></textarea></div>
              <div class="row g-2 mb-2">
                <div class="col-6">
                  <label class="form-label">Assign To</label>
                  <select name="assigned_to" class="form-select form-select-sm">
                    <option value="">Unassigned</option>
                    @foreach ($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach
                  </select>
                </div>
                <div class="col-6">
                  <label class="form-label">Priority</label>
                  <select name="priority" class="form-select form-select-sm" required>
                    <option value="low">Low</option><option value="medium" selected>Medium</option><option value="high">High</option>
                  </select>
                </div>
              </div>
              <div class="mb-2"><label class="form-label">Due Date</label><input type="date" name="due_date" class="form-control form-control-sm" /></div>
              <button type="submit" class="db-btn db-btn--primary db-btn--sm w-100">Create CAPA</button>
            </form>
          </div>
        @endif

        <div class="db-card__body">
          @forelse ($job->correctiveActions as $capa)
            <div class="border rounded p-3 mb-2">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="mono fw-semibold" style="font-size:12px;color:var(--db-accent);">{{ $capa->capa_code }}</span>
                <span class="db-badge {{ $capa->priority === 'high' ? 'db-badge--bad' : ($capa->priority === 'medium' ? 'db-badge--warn' : 'db-badge--muted') }}">{{ $capa->priority }}</span>
              </div>
              <div class="fw-medium mb-1" style="font-size:13.5px;">{{ $capa->title }}</div>
              <p class="text-muted mb-2" style="font-size:12.5px;">{{ $capa->action_plan }}</p>
              <div class="d-flex justify-content-between align-items-center gap-2">
                <span class="mono text-muted" style="font-size:11px;">{{ $capa->assignee?->name ?? 'Unassigned' }} · Due {{ $capa->due_date?->format('Y-m-d') ?? '—' }}</span>
                @if (auth()->user()->hasPermission('reviews.manage'))
                  <form action="{{ route('dashboard.capas.status', $capa) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select form-select-sm" style="font-size:11.5px;padding:2px 8px;" onchange="this.form.submit()">
                      @foreach (['open' => 'Open', 'in_progress' => 'In Progress', 'verified' => 'Verified', 'closed' => 'Closed'] as $sv => $sl)
                        <option value="{{ $sv }}" @selected($capa->status === $sv)>{{ $sl }}</option>
                      @endforeach
                    </select>
                  </form>
                @endif
              </div>
            </div>
          @empty
            <p class="text-muted mb-0">No corrective actions opened for this job.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
@endsection
