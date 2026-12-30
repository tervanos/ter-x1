@extends('layouts.dashboard')

@section('title', 'Facilities & Production Lines')
@section('page_title', 'Facilities & Production Lines')
@section('page_subtitle', 'Register manufacturing sites and nested assembly lines')

@section('page_actions')
  @if (auth()->user()->hasPermission('facilities.manage'))
    <button type="button" class="db-btn db-btn--primary db-btn--sm" data-bs-toggle="modal" data-bs-target="#addFacilityModal">
      <i class="ri-add-line"></i><span>Add Facility</span>
    </button>
  @endif
@endsection

@section('content')
  <div class="row g-4">
    @forelse ($facilities as $facility)
      <div class="col-xl-6">
        <div class="db-card h-100">
          <div class="db-card__head">
            <div>
              <div class="d-flex align-items-center gap-2 mb-1">
                <span class="mono fw-semibold" style="color:var(--db-accent);">{{ $facility->code }}</span>
                <span class="db-badge {{ $facility->status === 'active' ? 'db-badge--ok' : ($facility->status === 'maintenance' ? 'db-badge--warn' : 'db-badge--muted') }}">{{ $facility->status }}</span>
              </div>
              <h2 class="db-card__title">{{ $facility->name }}</h2>
              <p class="db-card__sub">{{ $facility->location }}, {{ $facility->country }} · Manager: {{ $facility->manager_name ?? 'TBD' }}</p>
            </div>
            @if (auth()->user()->hasPermission('facilities.manage'))
              <div class="d-flex gap-2">
                <button type="button" class="db-btn db-btn--sm" data-bs-toggle="modal" data-bs-target="#addLineModal-{{ $facility->id }}"><i class="ri-add-line"></i>Line</button>
                <form action="{{ route('dashboard.facilities.destroy', $facility) }}" method="POST" onsubmit="return confirm('Delete facility {{ $facility->code }} and all related records?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="db-btn db-btn--danger db-btn--sm" title="Delete"><i class="ri-delete-bin-line"></i></button>
                </form>
              </div>
            @endif
          </div>

          <div class="db-card__body">
            <div class="d-flex flex-wrap gap-3 mb-3 mono" style="font-size:12px;color:var(--db-ink-2);">
              <span><strong>{{ $facility->production_lines_count }}</strong> lines</span>
              <span><strong>{{ $facility->stations_count }}</strong> stations</span>
              <span><strong>{{ $facility->batches_count }}</strong> batches</span>
              <span><strong>{{ $facility->inspection_jobs_count }}</strong> jobs</span>
            </div>

            @if ($facility->notes)
              <p class="text-muted mb-3" style="font-size:13px;">{{ $facility->notes }}</p>
            @endif

            <h3 class="db-nav-label px-0 mb-2">Production Lines</h3>
            <div class="db-table-wrap border rounded">
              <table class="db-table mb-0">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Line Name</th>
                    <th>Shift Pattern</th>
                    <th>Status</th>
                    @if (auth()->user()->hasPermission('facilities.manage'))<th></th>@endif
                  </tr>
                </thead>
                <tbody>
                  @forelse ($facility->productionLines as $line)
                    <tr>
                      <td class="mono fw-semibold">{{ $line->code }}</td>
                      <td>{{ $line->name }}</td>
                      <td class="text-muted" style="font-size:12px;">{{ $line->shift_pattern ?? '—' }}</td>
                      <td><span class="db-badge {{ $line->status === 'active' ? 'db-badge--ok' : 'db-badge--warn' }}">{{ $line->status }}</span></td>
                      @if (auth()->user()->hasPermission('facilities.manage'))
                        <td class="text-end">
                          <form action="{{ route('dashboard.lines.destroy', $line) }}" method="POST" onsubmit="return confirm('Remove production line {{ $line->code }}?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="db-btn db-btn--danger db-btn--sm"><i class="ri-close-line"></i></button>
                          </form>
                        </td>
                      @endif
                    </tr>
                  @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">No production lines registered yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      @if (auth()->user()->hasPermission('facilities.manage'))
        <div class="modal fade" id="addLineModal-{{ $facility->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <form action="{{ route('dashboard.lines.store', $facility) }}" method="POST" class="modal-content">
              @csrf
              <div class="modal-header">
                <h5 class="modal-title">Add Production Line — {{ $facility->code }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3"><label class="form-label">Line Code</label><input type="text" name="code" class="form-control" placeholder="LINE-E" required /></div>
                <div class="mb-3"><label class="form-label">Line Name</label><input type="text" name="name" class="form-control" placeholder="Sub-Assembly Line E" required /></div>
                <div class="mb-3"><label class="form-label">Shift Pattern</label><input type="text" name="shift_pattern" class="form-control" placeholder="2 Shifts (06:00 – 22:00)" /></div>
                <div class="mb-0">
                  <label class="form-label">Status</label>
                  <select name="status" class="form-select" required>
                    <option value="active">Active</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="inactive">Inactive</option>
                  </select>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="db-btn" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="db-btn db-btn--primary">Save Line</button>
              </div>
            </form>
          </div>
        </div>
      @endif
    @empty
      <div class="col-12"><div class="db-card p-5 text-center text-muted">No facilities registered yet.</div></div>
    @endforelse
  </div>

  @if (auth()->user()->hasPermission('facilities.manage'))
    <div class="modal fade" id="addFacilityModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <form action="{{ route('dashboard.facilities.store') }}" method="POST" class="modal-content">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Register New Facility</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-4"><label class="form-label">Facility Code</label><input type="text" name="code" class="form-control" placeholder="FAC-COL-01" required /></div>
              <div class="col-md-8"><label class="form-label">Facility Name</label><input type="text" name="name" class="form-control" placeholder="Colombo Precision Optics Plant" required /></div>
              <div class="col-md-6"><label class="form-label">Location / Address</label><input type="text" name="location" class="form-control" required /></div>
              <div class="col-md-6"><label class="form-label">Country</label><input type="text" name="country" class="form-control" required /></div>
              <div class="col-md-6"><label class="form-label">Facility Manager</label><input type="text" name="manager_name" class="form-control" /></div>
              <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                  <option value="active">Active</option>
                  <option value="maintenance">Maintenance</option>
                  <option value="inactive">Inactive</option>
                </select>
              </div>
              <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="db-btn" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="db-btn db-btn--primary">Register Facility</button>
          </div>
        </form>
      </div>
    </div>
  @endif
@endsection
