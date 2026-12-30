@extends('layouts.dashboard')

@section('title', 'Inspection Stations')
@section('page_title', 'Inspection Stations')
@section('page_subtitle', 'Optical equipment, cameras, lighting setups, and assigned leads')

@section('page_actions')
  @if (auth()->user()->hasPermission('stations.manage'))
    <button type="button" class="db-btn db-btn--primary db-btn--sm" data-bs-toggle="modal" data-bs-target="#addStationModal">
      <i class="ri-add-line"></i><span>Register Station</span>
    </button>
  @endif
@endsection

@section('content')
  <div class="db-card">
    <form method="GET" action="{{ route('dashboard.stations.index') }}" class="db-filters">
      <select name="facility_id" class="form-select">
        <option value="">All facilities</option>
        @foreach ($facilities as $fac)
          <option value="{{ $fac->id }}" @selected(request('facility_id') == $fac->id)>{{ $fac->code }} — {{ $fac->name }}</option>
        @endforeach
      </select>
      <select name="status" class="form-select">
        <option value="">All statuses</option>
        @foreach (['operational' => 'Operational', 'calibration' => 'Calibration', 'offline' => 'Offline'] as $val => $lbl)
          <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
        @endforeach
      </select>
      <button type="submit" class="db-btn db-btn--sm">Filter</button>
      @if (request()->hasAny(['facility_id', 'status']))
        <a href="{{ route('dashboard.stations.index') }}" class="db-btn db-btn--sm">Reset</a>
      @endif
    </form>

    <div class="db-table-wrap">
      <table class="db-table">
        <thead>
          <tr>
            <th>Code</th>
            <th>Station &amp; Line</th>
            <th>Equipment / Camera</th>
            <th>Responsible</th>
            <th>Calibrated</th>
            <th>Jobs / Media</th>
            <th>Status</th>
            @if (auth()->user()->hasPermission('stations.manage'))<th></th>@endif
          </tr>
        </thead>
        <tbody>
          @forelse ($stations as $st)
            @php
              $badge = match($st->status) {
                'operational' => 'db-badge--ok',
                'calibration' => 'db-badge--warn',
                default => 'db-badge--bad',
              };
            @endphp
            <tr>
              <td class="mono fw-semibold" style="color:var(--db-accent);">{{ $st->code }}</td>
              <td>
                <div class="fw-medium">{{ $st->name }}</div>
                <div class="text-muted" style="font-size:12px;">{{ $st->facility?->code }} · {{ $st->productionLine?->name ?? 'Unassigned line' }}</div>
              </td>
              <td>
                <div>{{ $st->equipment_type }}</div>
                <div class="mono text-muted" style="font-size:11.5px;">{{ $st->camera_model ?? '—' }} · {{ $st->lighting_setup ?? '—' }}</div>
              </td>
              <td>{{ $st->responsibleUser?->name ?? 'Unassigned' }}</td>
              <td class="mono" style="font-size:12px;">{{ $st->last_calibrated_at?->format('Y-m-d') ?? '—' }}</td>
              <td class="mono">{{ $st->inspection_jobs_count }} / {{ $st->media_assets_count }}</td>
              <td><span class="db-badge {{ $badge }}">{{ $st->status }}</span></td>
              @if (auth()->user()->hasPermission('stations.manage'))
                <td class="text-end text-nowrap">
                  <button type="button" class="db-btn db-btn--sm" data-bs-toggle="modal" data-bs-target="#editStation-{{ $st->id }}">Edit</button>
                  <form action="{{ route('dashboard.stations.destroy', $st) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete station {{ $st->code }}?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="db-btn db-btn--danger db-btn--sm"><i class="ri-delete-bin-line"></i></button>
                  </form>
                </td>
              @endif
            </tr>
          @empty
            <tr><td colspan="8" class="text-center text-muted py-4">No stations match the selected filters.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if (auth()->user()->hasPermission('stations.manage'))
    @foreach ($stations as $st)
      <div class="modal fade" id="editStation-{{ $st->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <form action="{{ route('dashboard.stations.update', $st) }}" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header">
              <h5 class="modal-title">Edit Station — {{ $st->code }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="{{ $st->name }}" required /></div>
                <div class="col-md-6">
                  <label class="form-label">Status</label>
                  <select name="status" class="form-select" required>
                    <option value="operational" @selected($st->status === 'operational')>Operational</option>
                    <option value="calibration" @selected($st->status === 'calibration')>Calibration</option>
                    <option value="offline" @selected($st->status === 'offline')>Offline</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Facility</label>
                  <select name="facility_id" class="form-select" required>
                    @foreach ($facilities as $fac)
                      <option value="{{ $fac->id }}" @selected($st->facility_id === $fac->id)>{{ $fac->code }} — {{ $fac->name }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Production Line</label>
                  <select name="production_line_id" class="form-select">
                    <option value="">None</option>
                    @foreach ($lines as $ln)
                      <option value="{{ $ln->id }}" @selected($st->production_line_id === $ln->id)>{{ $ln->code }} — {{ $ln->name }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-4"><label class="form-label">Equipment Type</label><input type="text" name="equipment_type" class="form-control" value="{{ $st->equipment_type }}" required /></div>
                <div class="col-md-4"><label class="form-label">Camera Model</label><input type="text" name="camera_model" class="form-control" value="{{ $st->camera_model }}" /></div>
                <div class="col-md-4"><label class="form-label">Lighting Setup</label><input type="text" name="lighting_setup" class="form-control" value="{{ $st->lighting_setup }}" /></div>
                <div class="col-md-6">
                  <label class="form-label">Responsible User</label>
                  <select name="responsible_user_id" class="form-select">
                    <option value="">Unassigned</option>
                    @foreach ($users as $u)
                      <option value="{{ $u->id }}" @selected($st->responsible_user_id === $u->id)>{{ $u->name }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-6"><label class="form-label">Last Calibrated</label><input type="date" name="last_calibrated_at" class="form-control" value="{{ $st->last_calibrated_at?->format('Y-m-d') }}" /></div>
                <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2">{{ $st->notes }}</textarea></div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="db-btn" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="db-btn db-btn--primary">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    @endforeach

    <div class="modal fade" id="addStationModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <form action="{{ route('dashboard.stations.store') }}" method="POST" class="modal-content">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Register Inspection Station</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-4"><label class="form-label">Station Code</label><input type="text" name="code" class="form-control" placeholder="ST-07" required /></div>
              <div class="col-md-8"><label class="form-label">Station Name</label><input type="text" name="name" class="form-control" placeholder="Side Profile Inspection Rig" required /></div>
              <div class="col-md-6">
                <label class="form-label">Facility</label>
                <select name="facility_id" class="form-select" required>
                  @foreach ($facilities as $fac)
                    <option value="{{ $fac->id }}">{{ $fac->code }} — {{ $fac->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Production Line</label>
                <select name="production_line_id" class="form-select">
                  <option value="">None</option>
                  @foreach ($lines as $ln)
                    <option value="{{ $ln->id }}">{{ $ln->code }} — {{ $ln->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4"><label class="form-label">Equipment Type</label><input type="text" name="equipment_type" class="form-control" placeholder="Optical Bench" required /></div>
              <div class="col-md-4"><label class="form-label">Camera Model</label><input type="text" name="camera_model" class="form-control" placeholder="Basler ace 2 · 12MP" /></div>
              <div class="col-md-4"><label class="form-label">Lighting Setup</label><input type="text" name="lighting_setup" class="form-control" placeholder="Ring LED" /></div>
              <div class="col-md-4">
                <label class="form-label">Responsible User</label>
                <select name="responsible_user_id" class="form-select">
                  <option value="">Unassigned</option>
                  @foreach ($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                  <option value="operational">Operational</option>
                  <option value="calibration">Calibration</option>
                  <option value="offline">Offline</option>
                </select>
              </div>
              <div class="col-md-4"><label class="form-label">Last Calibrated</label><input type="date" name="last_calibrated_at" class="form-control" /></div>
              <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="db-btn" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="db-btn db-btn--primary">Register Station</button>
          </div>
        </form>
      </div>
    </div>
  @endif
@endsection
