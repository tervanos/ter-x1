<header class="header-common header-common__style-one">
  <div class="container">
    <div class="header-common__wrapper">
      <a href="{{ route('home') }}" class="brand-logo logo" aria-label="Tervanos home">
        <img src="{{ asset('assets/images/logo/logo-tervanos.svg') }}" alt="Tervanos" width="148" height="32" />
      </a>

      <nav class="mainmenu d-none d-lg-block" aria-label="Main">
        <ul>
          <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
            <a href="{{ route('home') }}">Home</a>
          </li>
          <li class="has-dropdown {{ request()->routeIs('platform') ? 'active' : '' }}">
            <a href="{{ route('platform') }}">Platform <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg></a>
            <ul class="submenu">
              <li class="{{ request()->routeIs('platform') ? 'active' : '' }}"><a href="{{ route('platform') }}">Overview &amp; Capabilities</a></li>
              <li><a href="{{ route('home') }}#workflow">Inspection Workflow</a></li>
              <li><a href="{{ route('home') }}#analytics">Quality Analytics</a></li>
              <li><a href="{{ route('home') }}#governance">Governance &amp; Traceability</a></li>
            </ul>
          </li>
          <li class="{{ request()->routeIs('technology') ? 'active' : '' }}">
            <a href="{{ route('technology') }}">Technology</a>
          </li>
          <li class="{{ request()->routeIs('ter-x1') ? 'active' : '' }}">
            <a href="{{ route('ter-x1') }}">Ter X.1</a>
          </li>
          <li class="{{ request()->routeIs('pricing') ? 'active' : '' }}">
            <a href="{{ route('pricing') }}">Pricing</a>
          </li>
          <li class="has-dropdown {{ request()->routeIs('about', 'faq', 'contact') ? 'active' : '' }}">
            <a href="{{ route('about') }}">Company <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg></a>
            <ul class="submenu">
              <li class="{{ request()->routeIs('about') ? 'active' : '' }}"><a href="{{ route('about') }}">About Tervanos</a></li>
              <li class="{{ request()->routeIs('faq') ? 'active' : '' }}"><a href="{{ route('faq') }}">FAQ</a></li>
              <li class="{{ request()->routeIs('contact') ? 'active' : '' }}"><a href="{{ route('contact') }}">Contact &amp; Demo</a></li>
            </ul>
          </li>
        </ul>
      </nav>

      <div class="header-common__right">
        <a href="{{ route('login') }}" class="login-link d-none d-md-inline">Sign in</a>
        <a href="{{ route('contact') }}#demo" class="common-btn btn-sm d-none d-sm-inline-flex">
          <span class="btn-text">Book a demo</span>
        </a>
        <button class="header__right-hamburger d-lg-none" type="button" aria-label="Open menu" aria-expanded="false">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" /></svg>
        </button>
      </div>
    </div>
  </div>
</header>
