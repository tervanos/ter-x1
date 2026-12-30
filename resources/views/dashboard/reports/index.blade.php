@extends('layouts.dashboard')

@section('title', 'Quality Reports')
@section('page_title', 'Quality Inspection Reports')
@section('page_subtitle', 'Yield analytics, station performance, defect Pareto, and CSV export')

@section('page_actions')
  <button type="button" class="db-btn db-btn--sm no-print" onclick="window.print()"><i class="ri-printer-line"></i><span>Print Report</span></button>
  @if (auth()->user()->hasPermission('reports.export'))
    <a href="{{ route('dashboard.reports.export', request()->query()) }}" class="db-btn db-btn--primary db-btn--sm no-print"><i class="ri-download-2-line"></i><span>Export CSV</span></a>
  @endif
@endsection

@section('content')
  <div class="db-card mb-4">
    <form method="GET" action="{{ route('dashboard.reports.index') }}" class="db-filters">
      <select name="facility_id" class="form-select">
        <option value="">All facilities</option>
        @foreach ($facilities as $fac)<option value="{{ $fac->id }}" @selected(request('facility_id') == $fac->id)>{{ $fac->code }} — {{ $fac->name }}</option>@endforeach
      </select>
      <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" aria-label="From date" />
      <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" aria-label="To date" />
      <button type="submit" class="db-btn db-btn--sm">Apply Filters</button>
      @if (request()->hasAny(['facility_id', 'date_from', 'date_to']))
        <a href="{{ route('dashboard.reports.index') }}" class="db-btn db-btn--sm">Reset</a>
      @endif
    </form>
  </div>

  <div class="db-kpis">
    <div class="db-kpi">
      <div class="db-kpi__label"><span>Total Jobs</span><i class="ri-clipboard-line"></i></div>
      <div class="db-kpi__val">{{ $summary['total'] }}</div>
      <div class="db-kpi__meta">Filtered inspection volume</div>
    </div>
    <div class="db-kpi">
      <div class="db-kpi__label"><span>First-Pass Yield</span><i class="ri-checkbox-circle-line"></i></div>
      <div class="db-kpi__val">{{ number_format($summary['yield'], 1) }}%</div>
      <div class="db-kpi__meta">{{ $summary['pass'] }} passed of {{ $summary['pass'] + $summary['fail'] + $summary['rework'] }} decided</div>
    </div>
    <div class="db-kpi">
      <div class="db-kpi__label"><span>Fail / Rework</span><i class="ri-repeat-line"></i></div>
      <div class="db-kpi__val">{{ $summary['fail'] }} / {{ $summary['rework'] }}</div>
      <div class="db-kpi__meta">{{ $summary['review'] }} pending or in review</div>
    </div>
    <div class="db-kpi">
      <div class="db-kpi__label"><span>Total Defect Units</span><i class="ri-error-warning-line"></i></div>
      <div class="db-kpi__val">{{ $summary['defects'] }}</div>
      <div class="db-kpi__meta">Sum of logged defect quantities</div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-xl-7">
      <div class="db-card h-100">
        <div class="db-card__head"><h2 class="db-card__title">Performance by Inspection Station</h2></div>
        <div class="db-table-wrap">
          <table class="db-table">
            <thead><tr><th>Station</th><th>Jobs</th><th>Pass</th><th>Fail</th><th>Rework</th><th>Yield</th></tr></thead>
            <tbody>
              @forelse ($stationStats as $row)
                <tr>
                  <td><span class="mono fw-semibold">{{ $row['code'] }}</span> <span class="text-muted">{{ $row['name'] }}</span></td>
                  <td class="mono">{{ $row['jobs'] }}</td>
                  <td class="mono" style="color:var(--db-ok);">{{ $row['pass'] }}</td>
                  <td class="mono" style="color:var(--db-bad);">{{ $row['fail'] }}</td>
                  <td class="mono" style="color:var(--db-warn);">{{ $row['rework'] }}</td>
                  <td class="mono fw-semibold">{{ $row['yield'] !== null ? number_format($row['yield'], 1).'%' : '—' }}</td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No station data for selected window.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-xl-5">
      <div class="db-card h-100">
        <div class="db-card__head"><h2 class="db-card__title">Defect Category Summary</h2></div>
        <div class="db-card__body">
          @php $maxDef = max(1, (int) ($defectBreakdown->max('total_qty') ?? 1)); @endphp
          @forelse ($defectBreakdown as $d)
            <div class="db-bar-row">
              <div class="db-bar-row__head">
                <span><code class="me-1">{{ $d->code }}</code> {{ $d->name }}</span>
                <span class="mono">{{ $d->total_qty }} units ({{ $d->entries }} logs)</span>
              </div>
              <div class="db-bar-track"><div class="db-bar-fill db-bar-fill--warn" style="width: {{ round(($d->total_qty / $maxDef) * 100) }}%;"></div></div>
            </div>
          @empty
            <p class="text-muted mb-0">No defect observations in the selected period.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  <div class="db-card">
    <div class="db-card__head"><h2 class="db-card__title">Detailed Inspection Ledger</h2></div>
    <div class="db-table-wrap">
      <table class="db-table">
        <thead><tr><th>Job Code</th><th>Facility / Station</th><th>Batch / Product</th><th>Stage</th><th>Disposition</th><th>Evidence</th><th>Defects</th></tr></thead>
        <tbody>
          @forelse ($jobs as $job)
            <tr>
              <td class="mono fw-semibold">{{ $job->job_code }}</td>
              <td class="mono">{{ $job->facility?->code }} / {{ $job->station?->code }}</td>
              <td>{{ $job->batch?->batch_number }} · <span class="text-muted">{{ $job->product?->sku }}</span></td>
              <td>{{ str_replace('_', ' ', $job->stage) }}</td>
              <td><span class="db-badge {{ match($job->disposition) { 'pass' => 'db-badge--ok', 'fail' => 'db-badge--bad', 'rework' => 'db-badge--warn', 'review' => 'db-badge--accent', default => 'db-badge--muted' } }}">{{ $job->disposition }}</span></td>
              <td class="mono">{{ $job->media_assets_count }}</td>
              <td class="mono">{{ $job->defects_count }}</td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No inspection records found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
