@extends('layouts.dashboard')

@section('title', 'Users & RBAC Roles')
@section('page_title', 'Users & Role-Based Access Control')
@section('page_subtitle', 'Manage accounts, facility assignments, and permission matrices')

@section('page_actions')
  <button type="button" class="db-btn db-btn--primary db-btn--sm" data-bs-toggle="modal" data-bs-target="#newUserModal"><i class="ri-user-add-line"></i><span>Add User</span></button>
@endsection

@section('content')
  <div class="db-card mb-4">
    <div class="db-card__head">
      <div>
        <h2 class="db-card__title">Platform Users</h2>
        <p class="db-card__sub">Assign roles and facility scopes across engineering and QA teams</p>
      </div>
    </div>
    <div class="db-table-wrap">
      <table class="db-table">
        <thead><tr><th>User</th><th>Role</th><th>Facility</th><th>Status</th><th class="text-end">Update Access</th></tr></thead>
        <tbody>
          @foreach ($users as $u)
            <tr>
              <td>
                <div class="fw-medium">{{ $u->name }}</div>
                <div class="mono text-muted" style="font-size:11.5px;">{{ $u->email }} · {{ $u->job_title ?? 'Team Member' }}</div>
              </td>
              <td><span class="db-badge db-badge--accent">{{ $u->role?->name ?? 'None' }}</span></td>
              <td class="mono">{{ $u->facility?->code ?? 'All' }}</td>
              <td><span class="db-badge {{ $u->is_active ? 'db-badge--ok' : 'db-badge--bad' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</span></td>
              <td class="text-end">
                <button type="button" class="db-btn db-btn--sm" data-bs-toggle="modal" data-bs-target="#editUser-{{ $u->id }}">Manage</button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="db-card">
    <div class="db-card__head">
      <div>
        <h2 class="db-card__title">Role Permissions Matrix</h2>
        <p class="db-card__sub">Active RBAC policies enforced by CheckPermission middleware</p>
      </div>
    </div>
    <div class="db-table-wrap">
      <table class="db-table">
        <thead><tr><th>Role</th><th>Users</th><th>Description</th><th>Permissions</th></tr></thead>
        <tbody>
          @foreach ($roles as $r)
            <tr>
              <td><div class="fw-semibold">{{ $r->name }}</div><div class="mono text-muted" style="font-size:11px;">{{ $r->slug }}</div></td>
              <td class="mono">{{ $r->users_count }}</td>
              <td style="max-width:260px;font-size:13px;">{{ $r->description }}</td>
              <td>
                <div class="d-flex flex-wrap gap-1">
                  @foreach ($r->permissions ?? [] as $perm)
                    <code style="font-size:11px;background:var(--db-surface-2);padding:2px 6px;border-radius:4px;">{{ $perm === '*' ? '* (all permissions)' : $perm }}</code>
                  @endforeach
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  @foreach ($users as $u)
    <div class="modal fade" id="editUser-{{ $u->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <form action="{{ route('dashboard.users.update', $u) }}" method="POST" class="modal-content">
          @csrf @method('PUT')
          <div class="modal-header"><h5 class="modal-title">Manage Access — {{ $u->name }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <div class="mb-3"><label class="form-label">Job Title</label><input type="text" name="job_title" class="form-control" value="{{ $u->job_title }}" /></div>
            <div class="mb-3">
              <label class="form-label">Role</label>
              <select name="role_id" class="form-select" required>
                @foreach ($roles as $r)<option value="{{ $r->id }}" @selected($u->role_id === $r->id)>{{ $r->name }}</option>@endforeach
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Primary Facility</label>
              <select name="facility_id" class="form-select">
                <option value="">All Facilities</option>
                @foreach ($facilities as $f)<option value="{{ $f->id }}" @selected($u->facility_id === $f->id)>{{ $f->code }} — {{ $f->name }}</option>@endforeach
              </select>
            </div>
            <div class="mb-0">
              <label class="form-label">Account Status</label>
              <select name="is_active" class="form-select" required>
                <option value="1" @selected($u->is_active)>Active</option>
                <option value="0" @selected(! $u->is_active)>Inactive</option>
              </select>
            </div>
          </div>
          <div class="modal-footer"><button type="button" class="db-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="db-btn db-btn--primary">Save Changes</button></div>
        </form>
      </div>
    </div>
  @endforeach

  <div class="modal fade" id="newUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form action="{{ route('dashboard.users.store') }}" method="POST" class="modal-content">
        @csrf
        <div class="modal-header"><h5 class="modal-title">Create Team Member</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" required /></div>
          <div class="mb-3"><label class="form-label">Work Email</label><input type="email" name="email" class="form-control" required /></div>
          <div class="mb-3"><label class="form-label">Job Title</label><input type="text" name="job_title" class="form-control" /></div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label">Role</label>
              <select name="role_id" class="form-select" required>@foreach ($roles as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach</select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Facility</label>
              <select name="facility_id" class="form-select"><option value="">All</option>@foreach ($facilities as $f)<option value="{{ $f->id }}">{{ $f->code }}</option>@endforeach</select>
            </div>
          </div>
          <div class="mb-0"><label class="form-label">Temporary Password (min 8 chars)</label><input type="password" name="password" class="form-control" minlength="8" required /></div>
        </div>
        <div class="modal-footer"><button type="button" class="db-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="db-btn db-btn--primary">Create User</button></div>
      </form>
    </div>
  </div>
@endsection
