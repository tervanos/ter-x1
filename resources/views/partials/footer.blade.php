<footer class="footer-three">
  <div class="container">
    <div class="frame">
      <div class="row g-0 footer-three__top">
        <div class="col-lg-4 footer-three__intro main-info">
          <a href="{{ route('home') }}" class="brand-logo" aria-label="Tervanos home">
            <img src="{{ asset('assets/images/logo/logo-tervanos.png') }}" alt="Tervanos" width="140" height="50" />
          </a>
          <p class="footer-three__line">Centralized visual inspection &amp; quality assurance management for industrial manufacturing.</p>
          <div class="footer-three__ctas">
            <a href="{{ route('contact') }}#demo" class="common-btn"><span class="btn-text">Book a demo</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
            <a href="{{ route('platform') }}" class="common-btn v2"><span class="btn-text">Explore platform</span></a>
          </div>
          <a href="{{ route('technology') }}" class="footer-three__status"><i aria-hidden="true"></i>Platform &amp; evidence workflows active</a>
        </div>
        <nav class="col-lg-8 footer-three__nav links-area" aria-label="Footer">
          <div class="row g-0 row-cols-2 row-cols-md-4">
            <div class="col footer-three__col links-group">
              <h2 class="footer-three__head link-title">Platform</h2>
              <ul class="link-list">
                <li><a href="{{ route('platform') }}#stations">Stations &amp; Lines</a></li>
                <li><a href="{{ route('platform') }}#jobs">Inspection Jobs</a></li>
                <li><a href="{{ route('platform') }}#evidence">Visual Evidence</a></li>
                <li><a href="{{ route('platform') }}#defects">Defect Records</a></li>
                <li><a href="{{ route('platform') }}#dispositions">Quality Dispositions</a></li>
                <li><a href="{{ route('pricing') }}">Pricing</a></li>
              </ul>
            </div>
            <div class="col footer-three__col links-group">
              <h2 class="footer-three__head link-title">Technology</h2>
              <ul class="link-list">
                <li><a href="{{ route('technology') }}#architecture">Technical Architecture</a></li>
                <li><a href="{{ route('technology') }}#nvidia">NVIDIA CV Showcase</a></li>
                <li><a href="{{ route('ter-x1') }}">Ter X.1 Vision Demo</a></li>
                <li><a href="{{ route('home') }}#governance">Governance &amp; RBAC</a></li>
                <li><a href="{{ route('technology') }}#scope">Implementation Scope</a></li>
              </ul>
            </div>
            <div class="col footer-three__col links-group">
              <h2 class="footer-three__head link-title">Company</h2>
              <ul class="link-list">
                <li><a href="{{ route('about') }}">About Tervanos</a></li>
                <li><a href="{{ route('about') }}#offices">Global Offices</a></li>
                <li><a href="{{ route('faq') }}">FAQ</a></li>
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
                <li><a href="{{ route('login') }}">Workspace Sign In</a></li>
              </ul>
            </div>
            <div class="col footer-three__col links-group">
              <h2 class="footer-three__head link-title">Legal</h2>
              <ul class="link-list">
                <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                <li><a href="{{ route('terms') }}">Terms of Service</a></li>
                <li><a href="{{ route('about') }}#offices">Kandy · +94 81 223 5916</a></li>
                <li><a href="{{ route('about') }}#offices">New York · +1 212-555-0183</a></li>
              </ul>
            </div>
          </div>
        </nav>
      </div>

      <div class="footer-three__stage">
        <canvas class="footer-three__dots" data-dot-wave aria-hidden="true"></canvas>
        <p class="footer-three__big">Trace every frame.<br />Prove every standard.</p>
        <div class="footer-three__mark" data-mark-rise aria-hidden="true"><i style="--h: 0.44"></i><i style="--h: 1"></i><i style="--h: 0.67"></i><i style="--h: 0.3"></i></div>
      </div>

      <div class="footer-three__bottom">
        <a href="{{ route('about') }}#offices" class="footer-three__region" aria-label="Global offices: Kandy Sri Lanka and New York USA"><i class="ri-global-line" aria-hidden="true"></i>Kandy, SL · New York, US</a>
        <ul class="footer-three__socials">
          <li><a href="https://tervanos.net" target="_blank" rel="noopener" aria-label="Tervanos Website"><i class="ri-global-line" aria-hidden="true"></i></a></li>
          <li><a href="mailto:{{ config('tervanos.email') }}" aria-label="Email Tervanos"><i class="ri-mail-line" aria-hidden="true"></i></a></li>
          <li><a href="{{ route('technology') }}" aria-label="Technical Architecture"><i class="ri-cpu-line" aria-hidden="true"></i></a></li>
          <li><a href="{{ route('contact') }}" aria-label="Contact Tervanos"><i class="ri-customer-service-2-line" aria-hidden="true"></i></a></li>
        </ul>
        <p>© {{ date('Y') }} Tervanos (PVT) LTD &amp; Tervanos LLC · Founded Dec 11, 2023</p>
      </div>
    </div>
  </div>
</footer>
