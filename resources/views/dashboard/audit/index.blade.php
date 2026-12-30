@extends('layouts.dashboard')

@section('title', 'Audit Logs')
@section('page_title', 'Audit Trail')
@section('page_subtitle', 'Immutable record of user actions, evidence uploads, and quality decisions')

@section('content')
  <div class="db-card">
    <form method="GET" action="{{ route('dashboard.audit.index') }}" class="db-filters">
      <input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Search summary or action..." style="min-width:220px;" />
      <select name="entity_type" class="form-select">
        <option value="">All entity types</option>
        @foreach ($entityTypes as $type)
          <option value="{{ $type }}" @selected(request('entity_type') === $type)>{{ $type }}</option>
        @endforeach
      </select>
      <button type="submit" class="db-btn db-btn--sm">Filter</button>
      @if (request()->hasAny(['q', 'entity_type']))
        <a href="{{ route('dashboard.audit.index') }}" class="db-btn db-btn--sm">Reset</a>
      @endif
    </form>

    <div class="db-table-wrap">
      <table class="db-table">
        <thead><tr><th>Timestamp</th><th>Actor</th><th>Action</th><th>Entity</th><th>Summary</th><th>IP</th></tr></thead>
        <tbody>
          @forelse ($logs as $log)
            <tr>
              <td class="mono text-muted" style="font-size:11.5px;white-space:nowrap;">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
              <td>{{ $log->user?->name ?? 'System' }}</td>
              <td><code style="font-size:11.5px;color:var(--db-accent);">{{ $log->action }}</code></td>
              <td class="mono" style="font-size:12px;">{{ $log->entity_type }}@if($log->entity_id)#{{ $log->entity_id }}@endif</td>
              <td style="font-size:13px;">{{ $log->summary }}</td>
              <td class="mono text-muted" style="font-size:11.5px;">{{ $log->ip_address ?? '—' }}</td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No audit entries found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($logs->hasPages())<div class="p-3 border-top">{{ $logs->links() }}</div>@endif
  </div>
@endsection
