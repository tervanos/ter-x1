@extends('layouts.app')

@section('body_class', 'inner-page page-integrations')
@section('title', 'Technology & NVIDIA Showcase — Tervanos')
@section('meta_description', 'Technical architecture, governance controls, initial implementation scope, and proposed NVIDIA computer vision showcase for Tervanos.')

@section('content')
  <section class="head-three breadcrumb__area">
    <div class="container">
      <div class="frame breadcrumb__content">
        <nav class="head-three__crumb" aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Technology</li>
          </ol>
        </nav>
        <div class="row g-0 head-three__head">
          <div class="col-lg-7">
            <p class="head-three__tag fade-anim" data-on-scroll="0"><span class="mono">Technical Showcase</span>Architecture &amp; CV Roadmap</p>
            <h1 class="head-three__title title title-animation" data-on-scroll="0">Solid Laravel core today. <span>NVIDIA CV readiness ahead.</span></h1>
          </div>
          <div class="col-lg-5 head-three__side fade-anim" data-on-scroll="0" data-delay="0.2">
            <p class="head-three__text">We maintain strict clarity between what runs in our initial release — Laravel, SQL, and managed evidence workflows — and the proposed NVIDIA computer vision technologies explored for future phases.</p>
            <div class="head-three__actions">
              <a href="{{ route('ter-x1') }}" class="common-btn"><span class="btn-text">Launch Ter X.1 Demo</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
              <a href="#nvidia" class="common-btn v2"><span class="btn-text">View NVIDIA stack</span></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="section" id="architecture">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end rule-bottom">
          <div class="col-lg-7 cell cell--head section__header">
            <p class="sec-label">3-Layer Architecture</p>
            <h2 class="title title-animation">Layered for reliability and future extension.</h2>
          </div>
          <div class="col-lg-5 cell cell--head">
            <p class="desc">Presentation, application/data, and proposed computer vision layers remain cleanly decoupled.</p>
          </div>
        </div>
        <div class="cell">
          <div class="row g-4">
            <div class="col-lg-4">
              <div class="tv-arch-layer">
                <span class="tv-badge tv-badge--active">Layer 01 · Active</span>
                <h3>Presentation Layer</h3>
                <p>Responsive web interfaces for inspection dashboards, station registries, media evidence libraries, defect records, quality review decisions, and reports.</p>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="tv-arch-layer">
                <span class="tv-badge tv-badge--active">Layer 02 · Active</span>
                <h3>Application &amp; Data Layer</h3>
                <p>PHP/Laravel backend with SQL relational storage handling inspection workflows, media uploads, validation, role-based access control, audit logs, and reporting.</p>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="tv-arch-layer is-dark">
                <span class="tv-badge tv-badge--roadmap">Layer 03 · Proposed</span>
                <h3>Proposed Computer Vision Layer</h3>
                <p>NVIDIA ecosystem technologies may be explored in future phases for automated visual inspection, streaming video analytics, and edge inference.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="section" id="nvidia">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end rule-bottom">
          <div class="col-lg-7 cell cell--head section__header">
            <p class="sec-label">Technology Foundation</p>
            <h2 class="title title-animation">Proposed NVIDIA technology showcase.</h2>
          </div>
          <div class="col-lg-5 cell cell--head">
            <p class="desc">All six technologies below are framed as proposed future capabilities — outside the initial Phase 1 Laravel implementation scope.</p>
          </div>
        </div>
        <div class="row g-0 row-cols-1 row-cols-md-2 row-cols-lg-3">
          @foreach ($brand['nvidia_stack'] as $nv)
            <div class="col">
              <article class="tv-module-card fade-anim">
                <div class="tv-module-card__head">
                  <span class="tv-module-card__icon"><i class="{{ $nv['icon'] }}" aria-hidden="true"></i></span>
                  <span class="tv-badge tv-badge--roadmap">CV Roadmap</span>
                </div>
                <h3>{{ $nv['name'] }}</h3>
                <p class="mono" style="font-size: 12px; color: var(--accent-color); text-transform: uppercase;">{{ $nv['category'] }}</p>
                <p>{{ $nv['summary'] }}</p>
              </article>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="section" id="scope">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end rule-bottom">
          <div class="col-lg-7 cell cell--head section__header">
            <p class="sec-label">Scope Transparency</p>
            <h2 class="title title-animation">What ships in Phase 1 vs future roadmap.</h2>
          </div>
          <div class="col-lg-5 cell cell--head">
            <p class="desc">Clear engineering scope prevents ambiguity during evaluation, procurement, and QA acceptance testing.</p>
          </div>
        </div>
        <div class="cell tv-table-wrap">
          <table class="tv-table">
            <thead>
              <tr>
                <th>Capability Area</th>
                <th>Phase Status</th>
                <th>Implementation Details</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>Facilities, Lines &amp; Inspection Stations</strong></td>
                <td><span class="tv-badge tv-badge--active">Initial Scope</span></td>
                <td>Register facilities, production lines, stations, equipment metadata, and responsible teams.</td>
              </tr>
              <tr>
                <td><strong>Inspection Jobs &amp; Batch Association</strong></td>
                <td><span class="tv-badge tv-badge--active">Initial Scope</span></td>
                <td>Create jobs linked to products, batches, dates, stages, and assigned inspectors.</td>
              </tr>
              <tr>
                <td><strong>Image &amp; Video Evidence Uploads</strong></td>
                <td><span class="tv-badge tv-badge--active">Initial Scope</span></td>
                <td>Upload visual assets with timestamps, file metadata, and station/batch references.</td>
              </tr>
              <tr>
                <td><strong>Manual Defect Classification &amp; Dispositions</strong></td>
                <td><span class="tv-badge tv-badge--active">Initial Scope</span></td>
                <td>Inspector-entered defect categories, severity levels, Pass/Fail/Rework/Review outcomes, and CAPA logs.</td>
              </tr>
              <tr>
                <td><strong>Quality Dashboards, Reports &amp; RBAC</strong></td>
                <td><span class="tv-badge tv-badge--active">Initial Scope</span></td>
                <td>Defect summaries, volume statistics, user roles, permissions, and audit histories.</td>
              </tr>
              <tr>
                <td><strong>Automated Defect Detection &amp; CV Inference</strong></td>
                <td><span class="tv-badge tv-badge--roadmap">Outside Initial Scope</span></td>
                <td>AI model inference, automated scoring, and training pipelines (Metropolis / TAO / TensorRT / Triton).</td>
              </tr>
              <tr>
                <td><strong>Real-Time Video Processing &amp; Edge Rejection</strong></td>
                <td><span class="tv-badge tv-badge--roadmap">Outside Initial Scope</span></td>
                <td>Live camera stream analytics, Jetson edge deployment, and automated line rejection hardware control.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="sec-three section" id="governance">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end sec-three__head rule-bottom">
          <div class="col-lg-7 section__header">
            <p class="sec-label">Enterprise Readiness</p>
            <h2 class="title title-animation">Governance built into every record.</h2>
          </div>
          <div class="col-lg-5 sec-three__side">
            <a href="{{ route('contact') }}#demo" class="text-link">Discuss enterprise deployment <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
          </div>
        </div>
        <div class="row g-0 row-cols-1 row-cols-md-2 row-cols-lg-4 sec-three__grid">
          <div class="col sec-item"><i class="ri-file-shield-2-line item-icon" aria-hidden="true"></i><h3 class="item-title">Inspection Governance</h3><p class="item-text">Maintain chronological inspection histories and standardized quality documentation.</p></div>
          <div class="col sec-item"><i class="ri-shield-user-line item-icon" aria-hidden="true"></i><h3 class="item-title">Access Management</h3><p class="item-text">Enforce role-based permissions across production lines, media, and approval workflows.</p></div>
          <div class="col sec-item"><i class="ri-links-line item-icon" aria-hidden="true"></i><h3 class="item-title">Traceability</h3><p class="item-text">Preserve linked evidence references, defect histories, and final disposition decisions.</p></div>
          <div class="col sec-item"><i class="ri-checkbox-multiple-line item-icon" aria-hidden="true"></i><h3 class="item-title">QA Verification</h3><p class="item-text">End-to-end validation covering uploads, permissions, reporting, and responsive UI.</p></div>
        </div>
      </div>
    </div>
  </section>
@endsection
