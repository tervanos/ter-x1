@extends('layouts.app')

@section('body_class', 'inner-page page-about')
@section('title', 'About Tervanos — Visual Inspection & Quality Assurance')
@section('meta_description', 'Founded 11 December 2023 by Vithurshan Elankovan. Tervanos operates as Tervanos (PVT) LTD in Kandy, Sri Lanka and Tervanos LLC in New York, United States.')

@section('content')
  <section class="head-three breadcrumb__area">
    <div class="container">
      <div class="frame breadcrumb__content">
        <nav class="head-three__crumb" aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">About</li>
          </ol>
        </nav>
        <div class="row g-0 head-three__head">
          <div class="col-lg-7">
            <p class="head-three__tag fade-anim" data-on-scroll="0"><span class="mono">About</span>Kandy &amp; New York, since {{ $brand['founded_date'] }}</p>
            <h1 class="head-three__title title title-animation" data-on-scroll="0">Bringing clarity and traceability <span>to industrial visual inspection.</span></h1>
          </div>
          <div class="col-lg-5 head-three__side fade-anim" data-on-scroll="0" data-delay="0.2">
            <p class="head-three__text">Tervanos was founded on {{ $brand['founded_date'] }} by {{ $brand['founder'] }} to help manufacturing and quality teams organize visual evidence, defect records, and inspection decisions inside one unified platform.</p>
            <div class="head-three__actions">
              <a href="{{ route('contact') }}#demo" class="common-btn"><span class="btn-text">Contact our team</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
              <a href="{{ route('platform') }}" class="common-btn v2"><span class="btn-text">Explore platform</span></a>
            </div>
          </div>
        </div>
        <div class="head-three__stage">
          <figure class="head-three__photo img-frame img-reveal">
            <img src="{{ asset('assets/images/tervanos/hero-inspection-floor.jpg') }}" alt="Modern visual inspection lab and quality assurance engineers" width="1600" height="900" loading="lazy" />
          </figure>
          <p class="head-three__note is-left">
            <span class="tv-badge tv-badge--active">Founded</span>
            <span><b>{{ $brand['founded_date'] }}</b>Founder: {{ $brand['founder'] }}</span>
          </p>
          <p class="head-three__note is-right">
            <span class="head-three__num">2</span>
            <span><b>Legal Entities</b>Tervanos (PVT) LTD &amp; Tervanos LLC</span>
          </p>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="section">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end rule-bottom">
          <div class="col-lg-7 cell cell--head section__header">
            <p class="sec-label">Company Profile</p>
            <h2 class="title title-animation">Registered in Sri Lanka and the United States.</h2>
          </div>
          <div class="col-lg-5 cell cell--head">
            <p class="desc">Operating under <strong>{{ $brand['legal']['sri_lanka'] }}</strong> and <strong>{{ $brand['legal']['usa'] }}</strong> to support engineering delivery and enterprise customers globally.</p>
          </div>
        </div>
        <div class="row g-0 row-cols-1 row-cols-md-2 row-cols-lg-4 sec-three__grid">
          <div class="col sec-item"><span class="mono" style="font-size:12px;color:var(--text-color3);">Founder</span><h3 class="item-title mt-2">{{ $brand['founder'] }}</h3><p class="item-text">Leading product vision for centralized visual inspection and QA automation readiness.</p></div>
          <div class="col sec-item"><span class="mono" style="font-size:12px;color:var(--text-color3);">Founded Date</span><h3 class="item-title mt-2">{{ $brand['founded_date'] }}</h3><p class="item-text">Established with a focus on industrial quality assurance and traceable media workflows.</p></div>
          <div class="col sec-item"><span class="mono" style="font-size:12px;color:var(--text-color3);">Sri Lanka Entity</span><h3 class="item-title mt-2">{{ $brand['legal']['sri_lanka'] }}</h3><p class="item-text">Engineering, platform development, and QA systems hub in Kandy, Sri Lanka.</p></div>
          <div class="col sec-item"><span class="mono" style="font-size:12px;color:var(--text-color3);">USA Entity</span><h3 class="item-title mt-2">{{ $brand['legal']['usa'] }}</h3><p class="item-text">North American commercial and enterprise office in New York, United States.</p></div>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="offices-three section" id="offices">
    <div class="container">
      <div class="frame">
        <div class="cell cell--head rule-bottom section__header">
          <h2 class="type-head title" data-type-head><span aria-hidden="true">Offices</span> Two offices, one platform standard.</h2>
        </div>
        <div class="row g-0">
          @foreach ($brand['offices'] as $idx => $office)
            <div class="col-lg-6 {{ $idx === 1 ? 'rule-split' : '' }}">
              <article class="offices-three__card {{ $idx === 0 ? 'is-first' : '' }} fade-anim" @if($idx > 0) data-delay="0.08" @endif>
                <figure class="photo-three is-wide img-frame img-reveal">
                  <img src="{{ asset($office['image']) }}" alt="{{ $office['image_alt'] }}" width="1600" height="900" loading="lazy" />
                  <figcaption><span class="mono">{{ $office['coords'] }}</span></figcaption>
                </figure>
                <div class="offices-three__top">
                  <h3 class="item-title">{{ $office['city'] }}, {{ $office['country'] }}</h3>
                  <span>{{ $office['legal_name'] }}</span>
                </div>
                <address>
                  {{ $office['address_line_1'] }}<br />
                  {{ $office['address_line_2'] }}
                </address>
                <ul class="offices-three__facts">
                  <li><span>Phone</span><a href="tel:{{ $office['phone_href'] }}">{{ $office['phone'] }}</a></li>
                  <li><span>Teams</span>{{ $office['teams'] }}</li>
                  <li><span>Time zone</span>{{ $office['timezone'] }}</li>
                </ul>
              </article>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>
@endsection
