<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="@yield('meta_description', 'Tervanos is a centralized visual inspection and quality assurance management platform for industrial manufacturing teams.')" />
    <meta name="author" content="Tervanos" />
    <meta property="og:title" content="@yield('title', 'Tervanos — Visual Inspection & Quality Management Platform')" />
    <meta property="og:description" content="@yield('meta_description', 'Centralize inspection stations, image and video evidence, defect records, quality dispositions, and audit reports.')" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <title>@yield('title', 'Tervanos — Visual Inspection & Quality Management Platform')</title>

    <link rel="icon" href="{{ asset('assets/images/logo/mark-tervanos.svg') }}" type="image/svg+xml" />
    <link rel="icon" href="{{ asset('assets/images/logo/favicon-tervanos.png') }}" type="image/png" />
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo/favicon-tervanos.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/tervanos.css') }}" />
    @if (config('services.turnstile.enabled') && config('services.turnstile.site_key'))
      <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
    @stack('styles')
  </head>

  <body class="home-three @yield('body_class')">
    <a class="skip-link" href="#main">Skip to content</a>

    <div class="preloader" aria-hidden="true">
      <div class="spinner-wrap">
        <div class="preloader-logo">
          <img src="{{ asset('assets/images/logo/mark-tervanos.svg') }}" alt="" width="44" height="44" class="img-fluid" />
        </div>
        <div class="spinner"></div>
      </div>
    </div>

    <div class="progress-wrap">
      <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102" aria-hidden="true">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"></path>
      </svg>
    </div>

    @include('partials.sidebar')
    @include('partials.header')

    <main id="main">
      @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('assets/js/vendor/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/marquee.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/jquery.meanmenu.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/ScrollToPlugin.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/SplitText.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/lenis.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @stack('scripts')
    @include('partials.tawk')
  </body>
</html>
