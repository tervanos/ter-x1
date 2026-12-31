<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Dashboard') — Tervanos QA</title>

    <link rel="icon" href="{{ asset('assets/images/logo/mark-tervanos.svg') }}" type="image/svg+xml" />
    <link rel="icon" href="{{ asset('assets/images/logo/favicon-tervanos.png') }}" type="image/png" />
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo/favicon-tervanos.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugins/remixicon/remixicon.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}" />
    @stack('styles')
  </head>

  <body>
    @php
      $currentUser = auth()->user();
      $initials = collect(explode(' ', $currentUser?->name ?? 'TV'))->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
      $openJobsBadge = \App\Models\InspectionJob::whereNotIn('stage', ['completed'])->count();
      $openDefectsBadge = \App\Models\DefectObservation::where('status', 'open')->count();
      $pendingReviewsBadge = \App\Models\InspectionJob::whereIn('disposition', ['pending', 'review'])->count();
    @endphp

    <div class="db-shell">
      <div class="db-backdrop" id="dbBackdrop"></div>

      <aside class="db-sidebar" id="dbSidebar" aria-label="Dashboard navigation">
        <div class="db-sidebar__brand">
          <a href="{{ route('dashboard') }}" aria-label="Tervanos Dashboard">
            <img src="{{ asset('assets/images/logo/logo-tervanos.svg') }}" alt="Tervanos" width="148" height="32" />
          </a>
          <button type="button" class="db-btn db-btn--sm d-lg-none" id="dbCloseSidebar" aria-label="Close menu"><i class="ri-close-line"></i></button>
        </div>

        <nav class="db-sidebar__nav">
          <div class="db-nav-group">
            <p class="db-nav-label">Workspace</p>
            <a href="{{ route('dashboard') }}" class="db-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
              <i class="ri-dashboard-line"></i><span>Overview</span>
            </a>
            @if ($currentUser->hasPermission('jobs.view'))
              <a href="{{ route('dashboard.jobs.index') }}" class="db-nav-link {{ request()->routeIs('dashboard.jobs.*') ? 'is-active' : '' }}">
                <i class="ri-clipboard-line"></i><span>Inspection Jobs</span>
                @if ($openJobsBadge > 0)<span class="db-nav-count">{{ $openJobsBadge }}</span>@endif
              </a>
            @endif
            @if ($currentUser->hasPermission('evidence.view'))
              <a href="{{ route('dashboard.evidence.index') }}" class="db-nav-link {{ request()->routeIs('dashboard.evidence.*') ? 'is-active' : '' }}">
                <i class="ri-image-2-line"></i><span>Visual Evidence</span>
              </a>
            @endif
            @if ($currentUser->hasPermission('defects.view'))
              <a href="{{ route('dashboard.defects.index') }}" class="db-nav-link {{ request()->routeIs('dashboard.defects.*') ? 'is-active' : '' }}">
                <i class="ri-error-warning-line"></i><span>Defects</span>
                @if ($openDefectsBadge > 0)<span class="db-nav-count">{{ $openDefectsBadge }}</span>@endif
              </a>
            @endif
            @if ($currentUser->hasPermission('reviews.view'))
              <a href="{{ route('dashboard.reviews.index') }}" class="db-nav-link {{ request()->routeIs('dashboard.reviews.*', 'dashboard.capas.*') ? 'is-active' : '' }}">
                <i class="ri-checkbox-circle-line"></i><span>Reviews &amp; CAPA</span>
                @if ($pendingReviewsBadge > 0)<span class="db-nav-count">{{ $pendingReviewsBadge }}</span>@endif
              </a>
            @endif
          </div>

          <div class="db-nav-group">
            <p class="db-nav-label">Operations</p>
            @if ($currentUser->hasPermission('facilities.view'))
              <a href="{{ route('dashboard.facilities.index') }}" class="db-nav-link {{ request()->routeIs('dashboard.facilities.*', 'dashboard.lines.*') ? 'is-active' : '' }}">
                <i class="ri-building-4-line"></i><span>Facilities &amp; Lines</span>
              </a>
            @endif
            @if ($currentUser->hasPermission('stations.view'))
              <a href="{{ route('dashboard.stations.index') }}" class="db-nav-link {{ request()->routeIs('dashboard.stations.*') ? 'is-active' : '' }}">
                <i class="ri-camera-lens-line"></i><span>Stations</span>
              </a>
            @endif
            @if ($currentUser->hasPermission('batches.view'))
              <a href="{{ route('dashboard.batches.index') }}" class="db-nav-link {{ request()->routeIs('dashboard.batches.*', 'dashboard.products.*') ? 'is-active' : '' }}">
                <i class="ri-archive-stack-line"></i><span>Products &amp; Batches</span>
              </a>
            @endif
            @if ($currentUser->hasPermission('reports.view'))
              <a href="{{ route('dashboard.reports.index') }}" class="db-nav-link {{ request()->routeIs('dashboard.reports.*') ? 'is-active' : '' }}">
                <i class="ri-file-chart-line"></i><span>Quality Reports</span>
              </a>
            @endif
          </div>

          @if ($currentUser->hasPermission('inquiries.manage') || $currentUser->hasPermission('users.manage') || $currentUser->hasPermission('audit.view'))
            <div class="db-nav-group">
              <p class="db-nav-label">Governance</p>
              @if ($currentUser->hasPermission('inquiries.manage'))
                <a href="{{ route('dashboard.inquiries.index') }}" class="db-nav-link {{ request()->routeIs('dashboard.inquiries.*') ? 'is-active' : '' }}">
                  <i class="ri-mail-open-line"></i><span>Demo Inquiries</span>
                </a>
              @endif
              @if ($currentUser->hasPermission('users.manage'))
                <a href="{{ route('dashboard.users.index') }}" class="db-nav-link {{ request()->routeIs('dashboard.users.*') ? 'is-active' : '' }}">
                  <i class="ri-shield-user-line"></i><span>Users &amp; Roles</span>
                </a>
              @endif
              @if ($currentUser->hasPermission('audit.view'))
                <a href="{{ route('dashboard.audit.index') }}" class="db-nav-link {{ request()->routeIs('dashboard.audit.*') ? 'is-active' : '' }}">
                  <i class="ri-history-line"></i><span>Audit Logs</span>
                </a>
              @endif
            </div>
          @endif
        </nav>

        <div class="db-sidebar__footer">
          @if ($currentUser->avatar_url)
            <img src="{{ $currentUser->avatar_url }}" alt="{{ $currentUser->name }}" width="34" height="34" style="border-radius:8px;object-fit:cover;flex-shrink:0;" referrerpolicy="no-referrer" />
          @else
            <span class="db-avatar db-avatar--cobalt">{{ $initials }}</span>
          @endif
          <div class="db-user-meta">
            <strong>{{ $currentUser->name }}</strong>
            <span>{{ $currentUser->role?->name ?? 'Member' }}</span>
          </div>
          <form action="{{ route('logout') }}" method="POST" class="ms-auto">
            @csrf
            <button type="submit" class="db-btn db-btn--sm" title="Sign out" aria-label="Sign out"><i class="ri-logout-box-r-line"></i></button>
          </form>
        </div>
      </aside>

      <div class="db-main">
        <header class="db-topbar">
          <div class="db-topbar__left">
            <button type="button" class="db-menu-btn" id="dbOpenSidebar" aria-label="Open menu"><i class="ri-menu-line"></i></button>
            <div>
              <h1 class="db-topbar__title">@yield('page_title', 'Overview')</h1>
              <div class="db-topbar__crumb">@yield('page_subtitle', 'Tervanos Visual Inspection & Quality Platform')</div>
            </div>
          </div>

          <div class="db-topbar__right">
            @yield('page_actions')
            <a href="{{ route('home') }}" class="db-btn db-btn--sm d-none d-md-inline-flex" target="_blank" rel="noopener">
              <i class="ri-external-link-line"></i><span>Public site</span>
            </a>
          </div>
        </header>

        <main class="db-content">
          @if (session('success'))
            <div class="db-alert db-alert--success" role="status">
              <i class="ri-checkbox-circle-fill"></i>
              <span>{{ session('success') }}</span>
            </div>
          @endif

          @if (session('error'))
            <div class="db-alert db-alert--error" role="alert">
              <i class="ri-error-warning-fill"></i>
              <span>{{ session('error') }}</span>
            </div>
          @endif

          @if ($errors->any())
            <div class="db-alert db-alert--error" role="alert">
              <i class="ri-error-warning-fill"></i>
              <div>
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-1 ps-3">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            </div>
          @endif

          @yield('content')
        </main>
      </div>
    </div>

    <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script>
      (function () {
        const sidebar = document.getElementById('dbSidebar');
        const backdrop = document.getElementById('dbBackdrop');
        const openBtn = document.getElementById('dbOpenSidebar');
        const closeBtn = document.getElementById('dbCloseSidebar');
        const toggle = (open) => {
          sidebar?.classList.toggle('is-open', open);
          backdrop?.classList.toggle('is-open', open);
        };
        openBtn?.addEventListener('click', () => toggle(true));
        closeBtn?.addEventListener('click', () => toggle(false));
        backdrop?.addEventListener('click', () => toggle(false));
      })();
    </script>
    @stack('scripts')
    @include('partials.tawk')
  </body>
</html>
