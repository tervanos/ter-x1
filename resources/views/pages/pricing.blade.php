@extends('layouts.app')

@section('body_class', 'inner-page page-pricing')
@section('title', 'Pricing & Licensing — Tervanos')
@section('meta_description', 'Tervanos subscription packages scaled by inspection stations, team users, media evidence storage, reporting depth, and multi-facility governance.')

@section('content')
  <section class="head-three breadcrumb__area">
    <div class="container">
      <div class="frame breadcrumb__content">
        <nav class="head-three__crumb" aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pricing</li>
          </ol>
        </nav>
        <div class="row g-0 head-three__head">
          <div class="col-lg-7">
            <p class="head-three__tag fade-anim" data-on-scroll="0"><span class="mono">Licensing</span>Business Model</p>
            <h1 class="head-three__title title title-animation" data-on-scroll="0">Plans scaled by stations, <span>users, and media storage.</span></h1>
          </div>
          <div class="col-lg-5 head-three__side fade-anim" data-on-scroll="0" data-delay="0.2">
            <p class="head-three__text">Choose a deployment package matching your inspection station count, image and video retention requirements, quality reporting depth, and multi-facility governance needs.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="price-home section" id="plans">
    <div class="container">
      <div class="frame">
        @if (session('error'))
          <div class="cell pb-0">
            <div class="tv-alert tv-alert--error mb-0" role="alert">
              <i class="ri-error-warning-fill" aria-hidden="true"></i>
              <span>{{ session('error') }}</span>
            </div>
          </div>
        @endif
        <div class="row g-3 price-home__cards pt-4">
          @foreach ($brand['plans'] as $idx => $plan)
            <div class="col-md-4">
              <article class="plan-card pricing__item {{ $plan['featured'] ? 'is-featured' : '' }} fade-anim" @if($idx > 0) data-delay="{{ $idx * 0.08 }}" @endif>
                <p class="plan-card__top">
                  <b>{{ $plan['name'] }}</b>
                  @if ($plan['badge'])
                    <span class="plan-card__badge">{{ $plan['badge'] }}</span>
                  @endif
                </p>
                <p class="plan-card__price"><span>{{ $plan['price'] }}</span><small>{{ $plan['unit'] }}</small></p>
                <p class="plan-card__desc">{{ $plan['description'] }}</p>
                <form method="POST" action="{{ route('checkout.stripe') }}" class="d-grid">
                  @csrf
                  <input type="hidden" name="plan" value="{{ $plan['slug'] }}" />
                  <button type="submit" class="common-btn {{ $plan['featured'] ? 'is-light' : 'v2' }} justify-content-center w-100">
                    <span class="btn-text">{{ $plan['cta_label'] }}</span>
                    @if ($plan['featured'])
                      <span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span>
                    @endif
                  </button>
                </form>
                <ul class="plan-card__list">
                  @foreach ($plan['features'] as $feat)
                    <li><i class="ri-check-line" aria-hidden="true"></i>{{ $feat }}</li>
                  @endforeach
                </ul>
              </article>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="section" id="compare">
    <div class="container">
      <div class="frame">
        <div class="cell cell--head rule-bottom section__header">
          <p class="sec-label">Comparison</p>
          <h2 class="title title-animation">Compare packages side by side.</h2>
        </div>
        <div class="cell tv-table-wrap">
          <table class="tv-table">
            <thead>
              <tr>
                <th>Capability</th>
                <th>Starter</th>
                <th>Professional</th>
                <th>Enterprise</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>Facilities</strong></td>
                <td>Single facility</td>
                <td>Up to 3 facilities</td>
                <td>Multi-facility unlimited</td>
              </tr>
              <tr>
                <td><strong>Inspection Stations</strong></td>
                <td>Up to 5 stations</td>
                <td>Up to 25 stations</td>
                <td>Custom station capacity</td>
              </tr>
              <tr>
                <td><strong>Users &amp; Role Permissions</strong></td>
                <td>Standard roles</td>
                <td>Expanded seats &amp; RBAC</td>
                <td>Advanced permission governance</td>
              </tr>
              <tr>
                <td><strong>Visual Evidence Storage</strong></td>
                <td>Baseline image &amp; video quota</td>
                <td>Expanded retention quota</td>
                <td>Dedicated storage &amp; retention policy</td>
              </tr>
              <tr>
                <td><strong>Defect &amp; Disposition Workflows</strong></td>
                <td>Included</td>
                <td>Included + CAPA histories</td>
                <td>Included + custom audit templates</td>
              </tr>
              <tr>
                <td><strong>Quality Reporting</strong></td>
                <td>Standard summaries</td>
                <td>Expanded trend reporting</td>
                <td>Executive multi-plant analytics</td>
              </tr>
              <tr>
                <td><strong>Future NVIDIA CV Readiness</strong></td>
                <td>Structured evidence schema</td>
                <td>Structured evidence schema</td>
                <td>Architecture &amp; pilot alignment</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
@endsection
