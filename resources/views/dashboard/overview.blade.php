@extends('layouts.dashboard')

@section('title', 'Overview')
@section('page_title', 'Quality Overview')
@section('page_subtitle', 'Live inspection operations across '.$facilityCount.' facilities · '.$totalStations.' stations')

@section('page_actions')
  @if (auth()->user()->hasPermission('jobs.manage'))
    <a href="{{ route('dashboard.jobs.index') }}#newJobModal" class="db-btn db-btn--cobalt db-btn--sm" data-bs-toggle="modal" data-bs-target="#quickNewJobModal" style="display:none;"></a>
    <a href="{{ route('dashboard.jobs.index') }}" class="db-btn db-btn--primary db-btn--sm"><i class="ri-add-line"></i><span>Inspection Jobs</span></a>
  @endif
  @if (auth()->user()->hasPermission('reports.export'))
    <a href="{{ route('dashboard.reports.export') }}" class="db-btn db-btn--sm"><i class="ri-download-2-line"></i><span>Export CSV</span></a>
  @endif
@endsection

@section('content')
  <div class="db-kpis">
    <div class="db-kpi">
      <div class="db-kpi__label"><span>Active Inspection Jobs</span><i class="ri-clipboard-line"></i></div>
      <div class="db-kpi__val">{{ $activeJobs }}</div>
      <div class="db-kpi__meta">{{ $totalJobs }} total registered jobs</div>
    </div>
    <div class="db-kpi">
      <div class="db-kpi__label"><span>First-Pass Yield</span><i class="ri-checkbox-circle-line"></i></div>
      <div class="db-kpi__val">{{ number_format($firstPassYield, 1) }}%</div>
      <div class="db-kpi__meta">{{ $dispositionCounts['pass'] ?? 0 }} pass · {{ $dispositionCounts['fail'] ?? 0 }} fail · {{ $dispositionCounts['rework'] ?? 0 }} rework</div>
    </div>
    <div class="db-kpi">
      <div class="db-kpi__label"><span>Open Defect Units</span><i class="ri-error-warning-line"></i></div>
      <div class="db-kpi__val">{{ $openDefects }}</div>
      <div class="db-kpi__meta">{{ $openCapas }} open/in-progress CAPAs</div>
    </div>
    <div class="db-kpi">
      <div class="db-kpi__label"><span>Stations Operational</span><i class="ri-camera-lens-line"></i></div>
      <div class="db-kpi__val">{{ $operationalStations }}/{{ $totalStations }}</div>
      <div class="db-kpi__meta">{{ $mediaCount }} visual evidence assets stored</div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-xl-7">
      <div class="db-card h-100">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Disposition Breakdown</h2>
            <p class="db-card__sub">Distribution of inspection job outcomes across all stations</p>
          </div>
          <a href="{{ route('dashboard.reports.index') }}" class="db-btn db-btn--sm">Full report</a>
        </div>
        <div class="db-card__body">
          @php
            $bars = [
              ['label' => 'Pass', 'count' => $dispositionCounts['pass'] ?? 0, 'cls' => 'db-bar-fill--ok', 'badge' => 'db-badge--ok'],
              ['label' => 'Rework', 'count' => $dispositionCounts['rework'] ?? 0, 'cls' => 'db-bar-fill--warn', 'badge' => 'db-badge--warn'],
              ['label' => 'Fail (Quarantined)', 'count' => $dispositionCounts['fail'] ?? 0, 'cls' => 'db-bar-fill--bad', 'badge' => 'db-badge--bad'],
              ['label' => 'Under Review', 'count' => $dispositionCounts['review'] ?? 0, 'cls' => '', 'badge' => 'db-badge--accent'],
              ['label' => 'Pending Decision', 'count' => $dispositionCounts['pending'] ?? 0, 'cls' => '', 'badge' => 'db-badge--muted'],
            ];
            $denom = max(1, $totalJobs);
          @endphp
          @foreach ($bars as $bar)
            <div class="db-bar-row">
              <div class="db-bar-row__head">
                <span class="fw-medium">{{ $bar['label'] }}</span>
                <span class="mono">{{ $bar['count'] }} ({{ round(($bar['count'] / $denom) * 100) }}%)</span>
              </div>
              <div class="db-bar-track">
                <div class="db-bar-fill {{ $bar['cls'] }}" style="width: {{ round(($bar['count'] / $denom) * 100) }}%;"></div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="col-xl-5">
      <div class="db-card h-100">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Defect Pareto</h2>
            <p class="db-card__sub">Most frequently recorded defect quantities</p>
          </div>
          <a href="{{ route('dashboard.defects.index') }}" class="db-btn db-btn--sm">All defects</a>
        </div>
        <div class="db-card__body">
          @php $maxDefect = max(1, (int) ($defectPareto->max('total') ?? 1)); @endphp
          @forelse ($defectPareto as $item)
            <div class="db-bar-row">
              <div class="db-bar-row__head">
                <span><code class="me-1" style="color:var(--db-ink-3);">{{ $item->code }}</code> {{ $item->name }}</span>
                <span class="mono fw-semibold">{{ $item->total }}</span>
              </div>
              <div class="db-bar-track">
                <div class="db-bar-fill db-bar-fill--warn" style="width: {{ round(($item->total / $maxDefect) * 100) }}%;"></div>
              </div>
            </div>
          @empty
            <p class="text-muted mb-0">No defect observations recorded yet.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-xl-8">
      <div class="db-card">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Recent Inspection Jobs</h2>
            <p class="db-card__sub">Latest batches moving through visual inspection</p>
          </div>
          <a href="{{ route('dashboard.jobs.index') }}" class="db-btn db-btn--sm">View all jobs</a>
        </div>
        <div class="db-table-wrap">
          <table class="db-table">
            <thead>
              <tr>
                <th>Job</th>
                <th>Batch / Product</th>
                <th>Station</th>
                <th>Evidence</th>
                <th>Stage</th>
                <th>Disposition</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($recentJobs as $job)
                @php
                  $dispClass = match($job->disposition) {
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
                    <div class="fw-medium">{{ $job->batch?->batch_number }}</div>
                    <div class="text-muted" style="font-size:12px;">{{ $job->product?->name }}</div>
                  </td>
                  <td><span class="mono">{{ $job->station?->code }}</span></td>
                  <td><span class="mono">{{ $job->media_assets_count }}</span> files · <span class="mono">{{ $job->defects_count }}</span> def</td>
                  <td><span class="db-badge db-badge--muted">{{ str_replace('_', ' ', $job->stage) }}</span></td>
                  <td><span class="db-badge {{ $dispClass }}">{{ $job->disposition }}</span></td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No inspection jobs registered.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-xl-4">
      <div class="db-card h-100">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Audit Activity</h2>
            <p class="db-card__sub">Latest traceable system actions</p>
          </div>
          @if (auth()->user()->hasPermission('audit.view'))
            <a href="{{ route('dashboard.audit.index') }}" class="db-btn db-btn--sm">Logs</a>
          @endif
        </div>
        <div class="db-card__body">
          <ul class="db-timeline">
            @forelse ($recentLogs as $log)
              <li>
                <div style="font-size:13px;font-weight:500;">{{ $log->summary }}</div>
                <div class="mono text-muted" style="font-size:11px;">{{ $log->user?->name ?? 'System' }} · {{ $log->created_at?->diffForHumans() }}</div>
              </li>
            @empty
              <li class="text-muted">No audit activity yet.</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="db-card">
    <div class="db-card__head">
      <div>
        <h2 class="db-card__title">Inspection Station Status</h2>
        <p class="db-card__sub">Registered optical rigs and assigned responsibility across plants</p>
      </div>
      <a href="{{ route('dashboard.stations.index') }}" class="db-btn db-btn--sm">Manage stations</a>
    </div>
    <div class="db-table-wrap">
      <table class="db-table">
        <thead>
          <tr>
            <th>Code</th>
            <th>Station Name</th>
            <th>Facility / Line</th>
            <th>Equipment</th>
            <th>Responsible</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($stations as $st)
            @php
              $stBadge = match($st->status) {
                'operational' => 'db-badge--ok',
                'calibration' => 'db-badge--warn',
                default => 'db-badge--bad',
              };
            @endphp
            <tr>
              <td class="mono fw-semibold">{{ $st->code }}</td>
              <td>{{ $st->name }}</td>
              <td>{{ $st->facility?->code }} · <span class="text-muted">{{ $st->productionLine?->name ?? 'General' }}</span></td>
              <td>{{ $st->equipment_type }}</td>
              <td>{{ $st->responsibleUser?->name ?? 'Unassigned' }}</td>
              <td><span class="db-badge {{ $stBadge }}">{{ $st->status }}</span></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
