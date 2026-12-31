<div class="hamburger-area" data-lenis-prevent>
  <div class="hamburger_bg"></div>
  <div class="hamburger_wrapper" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="hamburger_top d-flex align-items-center justify-content-between">
      <div class="hamburger_logo">
        <a href="{{ route('home') }}" class="brand-logo mobile_logo" aria-label="Tervanos home">
          <img src="{{ asset('assets/images/logo/logo-tervanos.png') }}" alt="Tervanos" width="140" height="50" />
        </a>
      </div>
      <div class="hamburger_close">
        <button class="hamburger_close_btn" type="button" aria-label="Close menu">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12" /></svg>
        </button>
      </div>
    </div>

    <div class="hamburger_menu">
      <div class="mobile_menu"></div>
    </div>

    <div class="hamburger-infos">
      <h4 class="hamburger-title">Get in touch</h4>
      <div class="contact-item">
        <span class="icon-box"><i class="ri-mail-line" aria-hidden="true"></i></span>
        <a href="mailto:{{ config('tervanos.email') }}">{{ config('tervanos.email') }}</a>
      </div>
      <div class="contact-item">
        <span class="icon-box"><i class="ri-phone-line" aria-hidden="true"></i></span>
        <a href="tel:+94812235916">SL: +94 81 223 5916</a>
      </div>
      <div class="contact-item">
        <span class="icon-box"><i class="ri-phone-line" aria-hidden="true"></i></span>
        <a href="tel:+12125550183">US: +1 212-555-0183</a>
      </div>
    </div>

    <div class="mt-4 d-grid gap-2">
      <a href="{{ route('contact') }}#demo" class="common-btn justify-content-center"><span class="btn-text">Book a demo</span></a>
      <a href="{{ route('login') }}" class="common-btn v2 justify-content-center"><span class="btn-text">Sign in</span></a>
    </div>
  </div>
</div>
