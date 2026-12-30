@extends('layouts.app')

@section('body_class', 'inner-page page-contact')
@section('title', 'Contact & Request a Demo — Tervanos')
@section('meta_description', 'Schedule a walkthrough of Tervanos or contact our offices in Kandy, Sri Lanka (+94 81 223 5916) and New York, United States (+1 212-555-0183).')

@section('content')
  <section class="head-three breadcrumb__area">
    <div class="container">
      <div class="frame breadcrumb__content">
        <nav class="head-three__crumb" aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Contact</li>
          </ol>
        </nav>
        <div class="row g-0 head-three__head">
          <div class="col-lg-7">
            <p class="head-three__tag fade-anim" data-on-scroll="0"><span class="mono">Contact</span>Demos, Licensing &amp; Partnerships</p>
            <h1 class="head-three__title title title-animation" data-on-scroll="0">Talk with the team <span>building Tervanos.</span></h1>
          </div>
          <div class="col-lg-5 head-three__side fade-anim" data-on-scroll="0" data-delay="0.2">
            <p class="head-three__text">Request a tailored walkthrough for your facilities, production lines, visual evidence workflows, or multi-site quality reporting requirements.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="sec-three channels-three section">
    <div class="container">
      <div class="frame">
        <div class="row g-0 row-cols-1 row-cols-md-3 sec-three__grid">
          <div class="col sec-item">
            <i class="ri-mail-line item-icon" aria-hidden="true"></i>
            <h2 class="item-title">Email Inquiries</h2>
            <p class="item-text"><a href="mailto:{{ $brand['email'] }}">{{ $brand['email'] }}</a><br />For product demos, QA scope reviews, and enterprise licensing.</p>
          </div>
          <div class="col sec-item">
            <i class="ri-phone-line item-icon" aria-hidden="true"></i>
            <h2 class="item-title">Sri Lanka Office</h2>
            <p class="item-text"><a href="tel:+94812235916">+94 81 223 5916</a><br />{{ $brand['legal']['sri_lanka'] }} · Kandy</p>
          </div>
          <div class="col sec-item">
            <i class="ri-phone-line item-icon" aria-hidden="true"></i>
            <h2 class="item-title">United States Office</h2>
            <p class="item-text"><a href="tel:+12125550183">+1 212-555-0183</a><br />{{ $brand['legal']['usa'] }} · New York</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="reach-three section" id="demo">
    <div class="container">
      <div class="frame">
        <div class="row g-0">
          <div class="col-lg-5 cell">
            <p class="sec-label">Request a Demo</p>
            <h2 class="title title-animation">Tell us about your inspection operation.</h2>
            <p class="desc mt-3">Share your station count, defect tracking needs, and preferred schedule. Every submission is persisted securely in our Laravel backend for prompt follow-up.</p>
            <ul class="tv-check-list mt-4">
              <li><i class="ri-check-line" aria-hidden="true"></i><span>Station, facility &amp; production line modeling</span></li>
              <li><i class="ri-check-line" aria-hidden="true"></i><span>Image &amp; video evidence retention sizing</span></li>
              <li><i class="ri-check-line" aria-hidden="true"></i><span>Defect taxonomy &amp; disposition workflow walkthrough</span></li>
              <li><i class="ri-check-line" aria-hidden="true"></i><span>Future NVIDIA CV roadmap discussion</span></li>
            </ul>
          </div>

          <div class="col-lg-7 cell rule-split">
            <div class="form-wrap">
              @if (session('success'))
                <div class="tv-alert tv-alert--success" role="status">
                  <i class="ri-checkbox-circle-fill" aria-hidden="true"></i>
                  <span>{{ session('success') }}</span>
                </div>
              @endif

              @if ($errors->any())
                <div class="tv-alert tv-alert--error" role="alert">
                  <i class="ri-error-warning-fill" aria-hidden="true"></i>
                  <div>
                    <strong>Please review the highlighted fields below:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                </div>
              @endif

              <form action="{{ route('contact.store') }}" method="POST" novalidate>
                @csrf
                <div class="row g-3">
                  <div class="col-md-6 form-field">
                    <label class="form-label" for="c-name">Full name</label>
                    <input class="form-control @error('name') is-invalid @enderror" id="c-name" name="name" type="text" value="{{ old('name') }}" placeholder="Alex Perera" required />
                    @error('name')<p class="field-error is-visible">{{ $message }}</p>@enderror
                  </div>

                  <div class="col-md-6 form-field">
                    <label class="form-label" for="c-email">Work email</label>
                    <input class="form-control @error('email') is-invalid @enderror" id="c-email" name="email" type="email" value="{{ old('email') }}" placeholder="name@company.com" required />
                    @error('email')<p class="field-error is-visible">{{ $message }}</p>@enderror
                  </div>

                  <div class="col-md-6 form-field">
                    <label class="form-label" for="c-company">Company / Facility</label>
                    <input class="form-control @error('company') is-invalid @enderror" id="c-company" name="company" type="text" value="{{ old('company') }}" placeholder="Apex Precision Manufacturing" required />
                    @error('company')<p class="field-error is-visible">{{ $message }}</p>@enderror
                  </div>

                  <div class="col-md-6 form-field">
                    <label class="form-label" for="c-phone">Phone <span class="optional">(optional)</span></label>
                    <input class="form-control @error('phone') is-invalid @enderror" id="c-phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="+1 212 555 0100" />
                    @error('phone')<p class="field-error is-visible">{{ $message }}</p>@enderror
                  </div>

                  <div class="col-md-6 form-field">
                    <label class="form-label" for="c-size">Team size</label>
                    <select class="custom-select @error('team_size') is-invalid @enderror" id="c-size" name="team_size" required>
                      <option value="">Choose a range</option>
                      @foreach (['1-10' => '1 to 10 people', '11-50' => '11 to 50 people', '51-200' => '51 to 200 people', '201-1000' => '201 to 1,000 people', '1000+' => 'More than 1,000 people'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('team_size') === $val)>{{ $label }}</option>
                      @endforeach
                    </select>
                    @error('team_size')<p class="field-error is-visible">{{ $message }}</p>@enderror
                  </div>

                  <div class="col-md-6 form-field">
                    <label class="form-label" for="c-topic">Inquiry topic</label>
                    <select class="custom-select @error('topic') is-invalid @enderror" id="c-topic" name="topic" required>
                      <option value="">Choose a topic</option>
                      @foreach (['demo' => 'Platform demo for my team', 'pricing' => 'Licensing & station pricing', 'architecture' => 'Technical & NVIDIA CV roadmap', 'pilot' => 'Single-facility pilot', 'enterprise' => 'Multi-facility enterprise', 'other' => 'Other inquiry'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('topic') === $val)>{{ $label }}</option>
                      @endforeach
                    </select>
                    @error('topic')<p class="field-error is-visible">{{ $message }}</p>@enderror
                  </div>

                  <div class="col-md-6 form-field">
                    <label class="form-label" for="c-date">Preferred date <span class="optional">(optional)</span></label>
                    <input class="form-control @error('preferred_date') is-invalid @enderror" id="c-date" name="preferred_date" type="date" value="{{ old('preferred_date') }}" />
                    @error('preferred_date')<p class="field-error is-visible">{{ $message }}</p>@enderror
                  </div>

                  <div class="col-md-6 form-field">
                    <label class="form-label" for="c-time">Preferred time (UTC) <span class="optional">(optional)</span></label>
                    <select class="custom-select @error('preferred_time') is-invalid @enderror" id="c-time" name="preferred_time">
                      <option value="">Flexible</option>
                      @foreach (['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00', '17:00'] as $slot)
                        <option value="{{ $slot }}" @selected(old('preferred_time') === $slot)>{{ $slot }}</option>
                      @endforeach
                    </select>
                    @error('preferred_time')<p class="field-error is-visible">{{ $message }}</p>@enderror
                  </div>

                  <div class="col-12 form-field">
                    <label class="form-label" for="c-message">Message <span class="optional">(optional)</span></label>
                    <textarea class="form-control @error('message') is-invalid @enderror" id="c-message" name="message" rows="4" placeholder="Tell us about your inspection stations, media volume, or quality reporting goals.">{{ old('message') }}</textarea>
                    @error('message')<p class="field-error is-visible">{{ $message }}</p>@enderror
                  </div>

                  <div class="col-12 form-field">
                    <div class="form-check">
                      <input class="form-check-input @error('consent') is-invalid @enderror" type="checkbox" id="c-consent" name="consent" value="1" @checked(old('consent')) required />
                      <label class="form-check-label" for="c-consent">Tervanos may store these details to respond to my inquiry. View our <a href="{{ route('privacy') }}">privacy policy</a>.</label>
                    </div>
                    @error('consent')<p class="field-error is-visible">{{ $message }}</p>@enderror
                  </div>

                  <div class="col-12">
                    <x-turnstile />
                  </div>

                  <div class="col-12 form-foot-three">
                    <button type="submit" class="common-btn"><span class="btn-text">Submit request</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></button>
                    <span>We respond within one business day.</span>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="offices-three section" id="offices">
    <div class="container">
      <div class="frame">
        <div class="cell cell--head rule-bottom section__header">
          <h2 class="type-head title" data-type-head><span aria-hidden="true">Offices</span> Reach us in Sri Lanka or the United States.</h2>
        </div>
        <div class="row g-0">
          @foreach ($brand['offices'] as $idx => $office)
            <div class="col-lg-6 {{ $idx === 1 ? 'rule-split' : '' }}">
              <article class="offices-three__card {{ $idx === 0 ? 'is-first' : '' }}">
                <figure class="photo-three is-wide img-frame">
                  <img src="{{ asset($office['image']) }}" alt="{{ $office['image_alt'] }}" width="1600" height="900" loading="lazy" />
                  <figcaption><span class="mono">{{ $office['coords'] }}</span></figcaption>
                </figure>
                <div class="offices-three__top">
                  <h3 class="item-title">{{ $office['city'] }}, {{ $office['country'] }}</h3>
                  <span>{{ $office['legal_name'] }}</span>
                </div>
                <address>{{ $office['address_line_1'] }}<br />{{ $office['address_line_2'] }}</address>
                <ul class="offices-three__facts">
                  <li><span>Phone</span><a href="tel:{{ $office['phone_href'] }}">{{ $office['phone'] }}</a></li>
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
