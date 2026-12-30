@extends('layouts.app')

@section('body_class', 'inner-page page-features')
@section('title', 'Platform & Capabilities — Tervanos')
@section('meta_description', 'Detailed functional requirements and SQL data model entities powering the Tervanos visual inspection and quality management platform.')

@section('content')
  <section class="head-three breadcrumb__area">
    <div class="container">
      <div class="frame breadcrumb__content">
        <nav class="head-three__crumb" aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Platform</li>
          </ol>
        </nav>
        <div class="row g-0 head-three__head">
          <div class="col-lg-7">
            <p class="head-three__tag fade-anim" data-on-scroll="0"><span class="mono">Platform</span>Functional Requirements 3.1 – 3.6</p>
            <h1 class="head-three__title title title-animation" data-on-scroll="0">Centralized visual inspection <span>from station to report.</span></h1>
          </div>
          <div class="col-lg-5 head-three__side fade-anim" data-on-scroll="0" data-delay="0.2">
            <p class="head-three__text">Six integrated modules unify facility registries, inspection jobs, uploaded image and video evidence, defect records, quality dispositions, and reporting inside one auditable Laravel and SQL system.</p>
            <div class="head-three__actions">
              <a href="{{ route('contact') }}#demo" class="common-btn"><span class="btn-text">Book a demo</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
              <a href="{{ route('technology') }}" class="common-btn v2"><span class="btn-text">Technical showcase</span></a>
            </div>
          </div>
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
            <p class="sec-label">Core Modules</p>
            <h2 class="title title-animation">Six workspaces built for industrial QA teams.</h2>
          </div>
          <div class="col-lg-5 cell cell--head">
            <p class="desc">Every module shares one structured relational schema, preserving complete traceability from manufacturing line to final disposition sign-off.</p>
          </div>
        </div>
        <div class="row g-0 row-cols-1 row-cols-md-2">
          @foreach ($brand['modules'] as $module)
            <div class="col" id="{{ $module['slug'] }}">
              <article class="tv-module-card fade-anim">
                <div class="tv-module-card__head">
                  <span class="tv-module-card__icon"><i class="{{ $module['icon'] }}" aria-hidden="true"></i></span>
                  <span class="mono" style="color: var(--text-color3); font-size: 13px;">Module {{ $module['num'] }}</span>
                </div>
                <h3>{{ $module['title'] }}</h3>
                <p>{{ $module['description'] }}</p>
                <ul class="tv-check-list">
                  @foreach ($module['capabilities'] as $cap)
                    <li><i class="ri-check-line" aria-hidden="true"></i><span>{{ $cap }}</span></li>
                  @endforeach
                </ul>
                <div class="tv-entity-chips">
                  @foreach ($module['entities'] as $entity)
                    <code>{{ $entity }}</code>
                  @endforeach
                </div>
              </article>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="section" id="data-model">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end rule-bottom">
          <div class="col-lg-7 cell cell--head section__header">
            <p class="sec-label">Backend &amp; Database Scope</p>
            <h2 class="title title-animation">Structured SQL entities built for traceability.</h2>
          </div>
          <div class="col-lg-5 cell cell--head">
            <p class="desc">Laravel orchestrates validation, permissions, file uploads, and reporting over normalized relational tables.</p>
          </div>
        </div>
        <div class="cell">
          <div class="row g-4">
            <div class="col-lg-4">
              <div class="tv-arch-layer">
                <span class="tv-badge tv-badge--active">Core Management</span>
                <h3>Organizational Entities</h3>
                <p>Master records describing the manufacturing footprint, equipment, and responsible teams.</p>
                <ul class="tv-check-list">
                  <li><i class="ri-database-2-line" aria-hidden="true"></i><span>Users &amp; Roles</span></li>
                  <li><i class="ri-database-2-line" aria-hidden="true"></i><span>Facilities &amp; Production Lines</span></li>
                  <li><i class="ri-database-2-line" aria-hidden="true"></i><span>Inspection Stations &amp; Equipment</span></li>
                  <li><i class="ri-database-2-line" aria-hidden="true"></i><span>Products &amp; Production Batches</span></li>
                </ul>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="tv-arch-layer">
                <span class="tv-badge tv-badge--active">Inspection Operations</span>
                <h3>Evidence &amp; Defect Entities</h3>
                <p>Operational records captured during every visual inspection job across shifts.</p>
                <ul class="tv-check-list">
                  <li><i class="ri-database-2-line" aria-hidden="true"></i><span>Inspection Jobs</span></li>
                  <li><i class="ri-database-2-line" aria-hidden="true"></i><span>Media Assets (Images &amp; Video)</span></li>
                  <li><i class="ri-database-2-line" aria-hidden="true"></i><span>Defect Categories</span></li>
                  <li><i class="ri-database-2-line" aria-hidden="true"></i><span>Defect Observations &amp; Results</span></li>
                </ul>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="tv-arch-layer is-dark">
                <span class="tv-badge tv-badge--roadmap">Quality Governance</span>
                <h3>Audit &amp; Reporting Entities</h3>
                <p>Decisions, corrective actions, assignments, and audit trails that satisfy QA reviews.</p>
                <ul class="tv-check-list">
                  <li><i class="ri-database-2-line" aria-hidden="true"></i><span>Review Decisions (Pass/Fail/Rework/Review)</span></li>
                  <li><i class="ri-database-2-line" aria-hidden="true"></i><span>Corrective Actions</span></li>
                  <li><i class="ri-database-2-line" aria-hidden="true"></i><span>Inspector Assignments</span></li>
                  <li><i class="ri-database-2-line" aria-hidden="true"></i><span>Audit Logs &amp; Reports</span></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="cta-home section">
    <div class="container">
      <div class="frame">
        <div class="cell">
          <div class="cta-home__panel">
            <div class="row gy-4 align-items-center">
              <div class="col-lg-8">
                <h2 class="cta-home__title title">Ready to structure your visual inspection workflow?</h2>
                <p class="cta-home__text">Speak with the Tervanos team to map your facilities, station counts, evidence storage, and QA reporting requirements.</p>
              </div>
              <div class="col-lg-4 text-lg-end">
                <a href="{{ route('contact') }}#demo" class="common-btn"><span class="btn-text">Book a demo</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
