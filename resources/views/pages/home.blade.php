@extends('layouts.app')

@section('title', 'Tervanos — Visual Inspection & Quality Management Platform')
@section('meta_description', 'Centralize inspection stations, image and video evidence, defect records, quality dispositions, and audit reports across manufacturing facilities with Tervanos.')

@section('content')
  <!-- ================= hero area start here ================= -->
  <section class="hero-three section">
    <div class="container">
      <div class="frame">
        <div class="hero-three__head">
          <canvas class="hero-three__field" data-field aria-hidden="true"></canvas>
          <canvas class="hero-three__field" data-terrain aria-hidden="true"></canvas>
          <a href="{{ route('technology') }}" class="hero-three__news fade-anim" data-on-scroll="0">
            <span class="mono">Platform</span>Centralized Visual Inspection &amp; QA Management<i class="ri-arrow-right-line" aria-hidden="true"></i>
          </a>
          <h1 class="hero-three__title title title-animation" data-on-scroll="0">Centralize visual inspection. <span>Trace every quality decision.</span></h1>
          <p class="hero-three__text desc fade-anim" data-on-scroll="0" data-delay="0.15">Tervanos brings inspection stations, image and video evidence, defect classifications, and quality dispositions into one structured Laravel and SQL workspace for manufacturing teams.</p>
          <div class="hero-three__actions fade-anim" data-on-scroll="0" data-delay="0.25">
            <a href="{{ route('contact') }}#demo" class="common-btn"><span class="btn-text">Book a demo</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
            <a href="{{ route('platform') }}" class="common-btn v2"><span class="btn-text">Explore platform</span></a>
          </div>
          <p class="hero-three__works fade-anim" data-on-scroll="0" data-delay="0.3">
            <span class="tv-cap-pill"><i class="ri-building-4-line" aria-hidden="true"></i>Inspection Stations</span>
            <span class="tv-cap-pill"><i class="ri-image-2-line" aria-hidden="true"></i>Visual Evidence</span>
            <span class="tv-cap-pill"><i class="ri-error-warning-line" aria-hidden="true"></i>Defect Records</span>
            <span class="tv-cap-pill"><i class="ri-checkbox-circle-line" aria-hidden="true"></i>Dispositions</span>
            <span class="tv-cap-pill"><i class="ri-bar-chart-box-line" aria-hidden="true"></i>QA Reports</span>
          </p>
        </div>

        <ul class="row g-0 row-cols-2 row-cols-lg-4 hero-three__facts fade-anim" data-on-scroll="0" data-delay="0.35">
          <li class="col"><div class="hero-three__fact"><i class="ri-shield-check-line" aria-hidden="true"></i><p class="hero-three__fact-num"><span data-countup>100</span>%</p><p class="hero-three__fact-text">inspection traceability from batch to disposition</p></div></li>
          <li class="col"><div class="hero-three__fact"><i class="ri-stack-line" aria-hidden="true"></i><p class="hero-three__fact-num"><span data-countup>6</span></p><p class="hero-three__fact-text">core QA modules built on Laravel &amp; SQL</p></div></li>
          <li class="col"><div class="hero-three__fact"><i class="ri-git-branch-line" aria-hidden="true"></i><p class="hero-three__fact-num"><span data-countup>4</span></p><p class="hero-three__fact-text">structured dispositions: Pass, Fail, Rework, Review</p></div></li>
          <li class="col"><div class="hero-three__fact"><i class="ri-global-line" aria-hidden="true"></i><p class="hero-three__fact-num"><span data-countup>2</span></p><p class="hero-three__fact-text">global offices in Kandy &amp; New York</p></div></li>
        </ul>

        <div class="hero-three__switch fade-anim" data-on-scroll="0" data-delay="0.3">
          <span>What</span>
          <div class="view-switch" role="tablist" aria-label="Workspace role view" data-dash-switch>
            <button type="button" role="tab" class="is-active" aria-selected="true" aria-controls="dash-qa" data-dash-view="qa">QA &amp; QC Teams</button>
            <button type="button" role="tab" aria-selected="false" aria-controls="dash-supervisors" data-dash-view="supervisors" tabindex="-1">Production Supervisors</button>
            <button type="button" role="tab" aria-selected="false" aria-controls="dash-engineers" data-dash-view="engineers" tabindex="-1">Automation &amp; CV Engineers</button>
          </div>
          <span>review first</span>
        </div>

        <div class="hero-three__stage" data-dash>
          <figure class="hero-three__photo" aria-hidden="true">
            <img src="{{ asset('assets/images/tervanos/hero-inspection-floor.jpg') }}" alt="Industrial visual inspection laboratory with precision optical gantry camera" width="1600" height="900" fetchpriority="high" />
          </figure>
          <p class="hero-three__note is-left" aria-hidden="true">
            <span class="tv-badge tv-badge--active">Evidence Linked</span>
            <span><b>Batch #B-4108 flagged</b>Surface scratch attached to Station ST-04</span>
          </p>
          <p class="hero-three__note is-right" aria-hidden="true">
            <span class="is-up">96.4%</span>
            <span><b>First-pass yield</b>across 18 active stations</span>
          </p>

          <div class="dash">
            <div class="dash__bar">
              <span class="term__dots" aria-hidden="true"><i></i><i></i><i></i></span>
              <p class="dash__ws"><span class="dash__ws-logo tv-logo" aria-hidden="true">T</span>Tervanos<i class="ri-arrow-down-s-line" aria-hidden="true"></i></p>
              <p class="dash__crumb"><i class="ri-arrow-right-s-line" aria-hidden="true"></i><b data-dash-title>QA &amp; QC overview</b></p>
              <p class="dash__search"><i class="ri-search-line" aria-hidden="true"></i><span>Search batches, stations, defects</span><kbd>⌘K</kbd></p>
              <p class="dash__range" aria-label="Reporting window: last 30 days"><span>7d</span><span class="is-on">30d</span><span>90d</span></p>
              <p class="dash__live"><i aria-hidden="true"></i>Live preview</p>
            </div>

            <div class="dash__body">
              <nav class="dash__side" aria-label="Platform modules preview">
                <p class="dash__side-label">Inspection</p>
                <p class="is-on"><i class="ri-dashboard-line" aria-hidden="true"></i>Overview</p>
                <p><i class="ri-building-4-line" aria-hidden="true"></i>Stations</p>
                <p><i class="ri-clipboard-line" aria-hidden="true"></i>Jobs<em>42</em></p>
                <p><i class="ri-image-2-line" aria-hidden="true"></i>Evidence</p>
                <p class="dash__side-label">Quality</p>
                <p><i class="ri-error-warning-line" aria-hidden="true"></i>Defects<em>19</em></p>
                <p><i class="ri-checkbox-circle-line" aria-hidden="true"></i>Reviews<em>6</em></p>
                <p><i class="ri-file-chart-line" aria-hidden="true"></i>Reports</p>
                <div class="dash__usage">
                  <p><span>Evidence storage</span><b class="mono">64 GB / 100 GB</b></p>
                  <span class="g-track" data-graph="bars" data-delay="0.4" aria-hidden="true"><i style="--w: 64%"></i></span>
                </div>
              </nav>

              <div class="dash__views">
                <!-- QA & QC view -->
                <div class="dash__view is-active" id="dash-qa" role="tabpanel" data-view="qa" data-title="QA & QC overview">
                  <div class="dash__kpis">
                    <div class="kpi"><p class="kpi__label"><i class="ri-clipboard-line" aria-hidden="true"></i>Active jobs</p><b data-count="128">128</b><div class="kpi__foot"><span class="is-up"><i class="ri-arrow-right-up-line" aria-hidden="true"></i>14%</span><svg class="kpi__spark" viewBox="0 0 80 24" preserveAspectRatio="none" data-spark="88,92,95,99,102,108,112,118,124,128" aria-hidden="true"></svg></div></div>
                    <div class="kpi"><p class="kpi__label"><i class="ri-checkbox-circle-line" aria-hidden="true"></i>First-pass yield</p><b data-count="96.4" data-suffix="%">96.4%</b><div class="kpi__foot"><span class="is-up"><i class="ri-arrow-right-up-line" aria-hidden="true"></i>1.8 pts</span><svg class="kpi__spark" viewBox="0 0 80 24" preserveAspectRatio="none" data-spark="93.2,93.8,94.0,94.5,94.8,95.1,95.4,95.9,96.1,96.4" aria-hidden="true"></svg></div></div>
                    <div class="kpi"><p class="kpi__label"><i class="ri-error-warning-line" aria-hidden="true"></i>Open defects</p><b data-count="19">19</b><div class="kpi__foot"><span class="is-down"><i class="ri-arrow-right-down-line" aria-hidden="true"></i>22%</span><svg class="kpi__spark" viewBox="0 0 80 24" preserveAspectRatio="none" data-spark="31,29,28,27,25,24,22,21,20,19" aria-hidden="true"></svg></div></div>
                    <div class="kpi"><p class="kpi__label"><i class="ri-time-line" aria-hidden="true"></i>Pending reviews</p><b data-count="6">6</b><div class="kpi__foot"><span>awaiting sign-off</span><svg class="kpi__spark" viewBox="0 0 80 24" preserveAspectRatio="none" data-spark="12,11,10,9,9,8,8,7,7,6" aria-hidden="true"></svg></div></div>
                  </div>
                  <div class="dash__grid">
                    <div class="dash__card is-chart">
                      <div class="dash__card-head"><p>Batch pass rate (%)<small>96.4% current window</small></p><span class="dash__legend"><i class="is-a"></i>Current line<i class="is-b"></i>Baseline</span></div>
                      <svg class="dash-chart" viewBox="0 0 400 150" preserveAspectRatio="none" data-dash-chart data-a="91,92,92.5,93,93.8,94,94.4,94.9,95.2,95.5,95.8,96.0,96.2,96.4" data-b="89,89.4,89.8,90.1,90.0,90.5,90.8,91.0,91.2,91.3,91.6,91.8,92.0,92.1" data-from="2026-11-01" data-unit="%" data-la="Current line" data-lb="Baseline" aria-hidden="true"></svg>
                    </div>
                    <div class="dash__card">
                      <div class="dash__card-head"><p>Inspection stage funnel<small>Current batch cycle</small></p></div>
                      <ul class="funnel">
                        <li style="--w: 1"><span>Jobs registered</span><b class="mono">1,420</b></li>
                        <li style="--w: 0.94"><span>Evidence uploaded</span><b class="mono">94%</b><em>1,335</em></li>
                        <li style="--w: 0.89"><span>Defect classified</span><b class="mono">89%</b><em>1,264</em></li>
                        <li style="--w: 0.86"><span>Disposition closed</span><b class="mono">86%</b><em>1,221</em></li>
                      </ul>
                    </div>
                  </div>
                  <p class="dash__insight"><i class="ri-shield-check-line" aria-hidden="true"></i><span><b>100% of closed dispositions</b> carry linked visual evidence and reviewer timestamps.</span><em>Sample dashboard data<i class="ri-arrow-right-line" aria-hidden="true"></i></em></p>
                </div>

                <!-- Production Supervisors view -->
                <div class="dash__view" id="dash-supervisors" role="tabpanel" data-view="supervisors" data-title="Production supervisor view" hidden>
                  <div class="dash__kpis">
                    <div class="kpi"><p class="kpi__label"><i class="ri-building-4-line" aria-hidden="true"></i>Active stations</p><b data-count="18">18</b><div class="kpi__foot"><span class="is-up">3 lines online</span><svg class="kpi__spark" viewBox="0 0 80 24" preserveAspectRatio="none" data-spark="12,13,14,14,15,16,16,17,18,18" aria-hidden="true"></svg></div></div>
                    <div class="kpi"><p class="kpi__label"><i class="ri-archive-stack-line" aria-hidden="true"></i>Batches inspected</p><b data-count="284">284</b><div class="kpi__foot"><span class="is-up"><i class="ri-arrow-right-up-line" aria-hidden="true"></i>9.2%</span><svg class="kpi__spark" viewBox="0 0 80 24" preserveAspectRatio="none" data-spark="210,224,230,239,246,252,261,270,278,284" aria-hidden="true"></svg></div></div>
                    <div class="kpi"><p class="kpi__label"><i class="ri-repeat-line" aria-hidden="true"></i>Rework rate</p><b data-count="2.1" data-suffix="%">2.1%</b><div class="kpi__foot"><span class="is-down"><i class="ri-arrow-right-down-line" aria-hidden="true"></i>0.7 pts</span><svg class="kpi__spark" viewBox="0 0 80 24" preserveAspectRatio="none" data-spark="3.2,3.1,2.9,2.8,2.7,2.6,2.5,2.3,2.2,2.1" aria-hidden="true"></svg></div></div>
                    <div class="kpi"><p class="kpi__label"><i class="ri-timer-line" aria-hidden="true"></i>Avg review cycle</p><b data-count="14" data-suffix=" m">14 m</b><div class="kpi__foot"><span class="is-down"><i class="ri-arrow-right-down-line" aria-hidden="true"></i>6 min</span><svg class="kpi__spark" viewBox="0 0 80 24" preserveAspectRatio="none" data-spark="24,22,21,20,19,18,17,16,15,14" aria-hidden="true"></svg></div></div>
                  </div>
                  <div class="dash__grid">
                    <div class="dash__card is-chart">
                      <div class="dash__card-head"><p>Batches cleared per shift<small>Line A vs Line B</small></p><span class="dash__legend"><i class="is-a"></i>Line A<i class="is-b"></i>Line B</span></div>
                      <svg class="dash-chart" viewBox="0 0 400 150" preserveAspectRatio="none" data-dash-chart data-a="22,25,27,28,31,33,34,37,38,40,42,43,45,46" data-b="18,19,20,22,21,24,25,26,28,29,30,31,32,34" data-from="2026-11-01" data-unit="" data-la="Line A" data-lb="Line B" aria-hidden="true"></svg>
                    </div>
                    <div class="dash__card">
                      <div class="dash__card-head"><p>Station yield matrix<small>Rolling shift quality index</small></p></div>
                      <div class="cohort" data-cohort aria-hidden="true"></div>
                    </div>
                  </div>
                  <p class="dash__insight"><i class="ri-line-chart-line" aria-hidden="true"></i><span><b>Line A rework dropped 0.7 pts</b> after standardizing defect severity definitions across shifts.</span><em>Inspect station logs<i class="ri-arrow-right-line" aria-hidden="true"></i></em></p>
                </div>

                <!-- Automation & CV Engineers view -->
                <div class="dash__view" id="dash-engineers" role="tabpanel" data-view="engineers" data-title="Automation & CV view" hidden>
                  <div class="dash__kpis">
                    <div class="kpi"><p class="kpi__label"><i class="ri-image-2-line" aria-hidden="true"></i>Evidence assets</p><b data-count="12480">12,480</b><div class="kpi__foot"><span class="is-up">images &amp; video</span><svg class="kpi__spark" viewBox="0 0 80 24" preserveAspectRatio="none" data-spark="8900,9400,9800,10200,10600,11050,11420,11800,12150,12480" aria-hidden="true"></svg></div></div>
                    <div class="kpi"><p class="kpi__label"><i class="ri-database-2-line" aria-hidden="true"></i>Metadata integrity</p><b data-count="99.8" data-suffix="%">99.8%</b><div class="kpi__foot"><span class="is-up">timestamped</span><svg class="kpi__spark" viewBox="0 0 80 24" preserveAspectRatio="none" data-spark="98.9,99.0,99.1,99.3,99.4,99.5,99.6,99.7,99.7,99.8" aria-hidden="true"></svg></div></div>
                    <div class="kpi"><p class="kpi__label"><i class="ri-community-line" aria-hidden="true"></i>Facilities online</p><b data-count="4">4</b><div class="kpi__foot"><span>multi-site ready</span><svg class="kpi__spark" viewBox="0 0 80 24" preserveAspectRatio="none" data-spark="2,2,2,3,3,3,3,4,4,4" aria-hidden="true"></svg></div></div>
                    <div class="kpi"><p class="kpi__label"><i class="ri-cpu-line" aria-hidden="true"></i>CV roadmap stack</p><b data-count="6">6</b><div class="kpi__foot"><span>NVIDIA modules</span><svg class="kpi__spark" viewBox="0 0 80 24" preserveAspectRatio="none" data-spark="1,2,3,3,4,4,5,5,6,6" aria-hidden="true"></svg></div></div>
                  </div>
                  <div class="dash__grid">
                    <div class="dash__card is-chart">
                      <div class="dash__card-head"><p>Defects logged per 1k units<small>Manual baseline vs standard SOP</small></p><span class="dash__legend"><i class="is-a"></i>Standardized<i class="is-b"></i>Legacy logs</span></div>
                      <svg class="dash-chart" viewBox="0 0 400 150" preserveAspectRatio="none" data-dash-chart data-a="26,24,23,21,19,18,16,15,14,13,12,11,10,9" data-b="27,28,27,26,27,26,25,26,25,26,25,24,25,24" data-from="2026-11-01" data-unit="" data-la="Standardized" data-lb="Legacy logs" aria-hidden="true"></svg>
                    </div>
                    <div class="dash__card">
                      <div class="dash__card-head"><p>Top defect categories<small>Last 30 days</small></p></div>
                      <ul class="funnel is-list">
                        <li style="--w: 0.88"><span>Surface scratch</span><b class="mono">38%</b></li>
                        <li style="--w: 0.62"><span>Alignment offset</span><b class="mono">27%</b></li>
                        <li style="--w: 0.44"><span>Missing fastener</span><b class="mono">19%</b></li>
                        <li style="--w: 0.32"><span>Coating blemish</span><b class="mono">16%</b></li>
                      </ul>
                    </div>
                  </div>
                  <p class="dash__insight"><i class="ri-cpu-line" aria-hidden="true"></i><span><b>Structured evidence datasets</b> prepare future computer vision evaluation without blocking Phase 1 QA workflows.</span><em>View NVIDIA stack<i class="ri-arrow-right-line" aria-hidden="true"></i></em></p>
                </div>
              </div>

              <aside class="dash__feed" aria-hidden="true">
                <div class="dash__card-head"><p>Inspection log<small data-feed-count>42/hr</small></p></div>
                <div class="g-cols dash__rate" data-graph="cols" data-delay="0.3"><i style="--h: 48%"></i><i style="--h: 55%"></i><i style="--h: 52%"></i><i style="--h: 60%"></i><i style="--h: 58%"></i><i style="--h: 64%"></i><i style="--h: 62%"></i><i style="--h: 69%"></i><i style="--h: 66%"></i><i style="--h: 72%"></i><i style="--h: 70%"></i><i style="--h: 76%"></i><i style="--h: 74%"></i><i style="--h: 80%"></i><i style="--h: 77%"></i><i style="--h: 84%"></i><i style="--h: 82%"></i><i style="--h: 89%"></i><i style="--h: 86%"></i><i style="--h: 94%" class="is-now"></i></div>
                <ul data-dash-feed>
                  <li><span class="dash__ev" aria-hidden="true"><i class="ri-clipboard-line"></i></span><b class="mono">job_created</b><span class="dash__ev-meta">Batch #B-4108 · ST-04</span><time>now</time></li>
                  <li><span class="dash__ev" aria-hidden="true"><i class="ri-image-2-line"></i></span><b class="mono">evidence_uploaded</b><span class="dash__ev-meta">frame_019.jpg · 4.2 MB</span><time>12s</time></li>
                  <li><span class="dash__ev" aria-hidden="true"><i class="ri-error-warning-line"></i></span><b class="mono">defect_classified</b><span class="dash__ev-meta">scratch · minor</span><time>38s</time></li>
                  <li><span class="dash__ev" aria-hidden="true"><i class="ri-checkbox-circle-line"></i></span><b class="mono">disposition_pass</b><span class="dash__ev-meta">Batch #B-4107 · QA Lead</span><time>1m</time></li>
                </ul>
                <template data-feed-tpl>
                  <li><span class="dash__ev" aria-hidden="true"><i class="ri-repeat-line"></i></span><b class="mono">rework_assigned</b><span class="dash__ev-meta">Line A · ST-02</span><time>now</time></li>
                  <li><span class="dash__ev" aria-hidden="true"><i class="ri-file-chart-line"></i></span><b class="mono">report_exported</b><span class="dash__ev-meta">Shift summary · PDF</span><time>now</time></li>
                  <li><span class="dash__ev" aria-hidden="true"><i class="ri-vidicon-line"></i></span><b class="mono">evidence_uploaded</b><span class="dash__ev-meta">clip_04.mp4 · ST-07</span><time>now</time></li>
                  <li><span class="dash__ev" aria-hidden="true"><i class="ri-checkbox-circle-line"></i></span><b class="mono">disposition_pass</b><span class="dash__ev-meta">Batch #B-4109 · Line B</span><time>now</time></li>
                  <li><span class="dash__ev" aria-hidden="true"><i class="ri-shield-check-line"></i></span><b class="mono">audit_logged</b><span class="dash__ev-meta">Role: QA Reviewer</span><time>now</time></li>
                  <li><span class="dash__ev" aria-hidden="true"><i class="ri-building-4-line"></i></span><b class="mono">station_verified</b><span class="dash__ev-meta">ST-05 · Active</span><time>now</time></li>
                </template>
              </aside>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ================= hero area end here ================= -->

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- ================= sectors area start here ================= -->
  <section class="logos-three section" aria-label="Target manufacturing industries">
    <div class="container">
      <div class="frame">
        <ul class="row g-0 row-cols-2 row-cols-md-3 row-cols-lg-6 logos-three__grid">
          <li class="col logos-three__lead"><p>Built for industrial manufacturing and visual inspection teams.</p></li>
          <li class="col"><span class="wm"><i class="ri-settings-3-line" aria-hidden="true"></i>Precision CNC</span></li>
          <li class="col"><span class="wm is-serif">Electronics QA</span></li>
          <li class="col"><span class="wm"><i class="ri-car-line" aria-hidden="true"></i>Automotive Tier-1</span></li>
          <li class="col"><span class="wm"><i class="ri-cpu-line" aria-hidden="true"></i>PCB Assembly</span></li>
          <li class="col"><span class="wm is-italic">Medical Devices</span></li>
          <li class="col"><span class="wm"><i class="ri-hammer-line" aria-hidden="true"></i>Metal Fabrication</span></li>
          <li class="col"><span class="wm is-mono">optics/lab</span></li>
          <li class="col"><span class="wm"><i class="ri-box-3-line" aria-hidden="true"></i>Packaging Lines</span></li>
          <li class="col"><span class="wm is-serif">Aerospace Parts</span></li>
          <li class="col"><span class="wm"><i class="ri-robot-line" aria-hidden="true"></i>Robotics Cells</span></li>
          <li class="col"><span class="wm is-wide">Battery Modules</span></li>
        </ul>
        <p class="logos-three__quote">
          <i class="ri-double-quotes-l" aria-hidden="true"></i>
          <span>"When inspection images, defect observations, batch records, and quality dispositions live in one traceable system, audits become structured reviews instead of spreadsheet searches."</span>
          <span class="logos-three__who">Tervanos Platform Principle</span>
          <span class="tag-chip"><i class="ri-shield-check-line" aria-hidden="true"></i>Centralized QA</span>
        </p>
      </div>
    </div>
  </section>
  <!-- ================= sectors area end here ================= -->

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- ================= teams area start here ================= -->
  <section class="teams-three section" id="teams">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end rule-bottom">
          <div class="col-lg-7 cell cell--head section__header">
            <p class="sec-label">Target Users</p>
            <h2 class="title title-animation">One source of inspection truth for every team.</h2>
          </div>
          <div class="col-lg-5 cell cell--head teams-three__lead">
            <p class="desc">Quality assurance inspectors, production supervisors, automation engineers, and plant leadership review the exact same visual evidence and disposition history.</p>
          </div>
        </div>
        <div class="row g-0 row-cols-1 row-cols-md-2 row-cols-lg-4 teams-three__grid">
          <div class="col">
            <a href="{{ route('platform') }}#defects" class="team-tile fade-anim">
              <span class="team-tile__media item-thumb img-frame">
                <img src="{{ asset('assets/images/tervanos/team-qa.jpg') }}" alt="Quality assurance specialist inspecting a circuit board" width="600" height="800" loading="lazy" />
                <span class="team-tile__chip"><i class="ri-image-2-line" aria-hidden="true"></i>Evidence <b>Linked</b></span>
              </span>
              <span class="team-tile__body">
                <span class="team-tile__role item-meta mono">01 / QA &amp; QC Teams</span>
                <b class="item-title">Document defects with visual proof.</b>
                <span class="item-text">Upload images, assign severity, and record dispositions cleanly.</span>
              </span>
            </a>
          </div>
          <div class="col">
            <a href="{{ route('platform') }}#jobs" class="team-tile fade-anim" data-delay="0.06">
              <span class="team-tile__media item-thumb img-frame">
                <img src="{{ asset('assets/images/tervanos/team-supervisors.jpg') }}" alt="Manufacturing floor supervisor checking batch schedules" width="600" height="800" loading="lazy" />
                <span class="team-tile__chip"><i class="ri-clipboard-line" aria-hidden="true"></i>Batches <b>Tracked</b></span>
              </span>
              <span class="team-tile__body">
                <span class="team-tile__role item-meta mono">02 / Production Supervisors</span>
                <b class="item-title">Track inspection stages per shift.</b>
                <span class="item-text">Monitor station status, rework queues, and batch approvals.</span>
              </span>
            </a>
          </div>
          <div class="col">
            <a href="{{ route('technology') }}" class="team-tile fade-anim" data-delay="0.12">
              <span class="team-tile__media item-thumb img-frame">
                <img src="{{ asset('assets/images/tervanos/team-cv-engineers.jpg') }}" alt="Computer vision engineer calibrating an optical camera rig" width="600" height="800" loading="lazy" />
                <span class="team-tile__chip"><i class="ri-cpu-line" aria-hidden="true"></i>Roadmap <b>NVIDIA CV</b></span>
              </span>
              <span class="team-tile__body">
                <span class="team-tile__role item-meta mono">03 / Automation &amp; CV Engineers</span>
                <b class="item-title">Organize equipment &amp; labeled archives.</b>
                <span class="item-text">Maintain station metadata ready for future computer vision phases.</span>
              </span>
            </a>
          </div>
          <div class="col">
            <a href="{{ route('platform') }}#reporting" class="team-tile fade-anim" data-delay="0.18">
              <span class="team-tile__media item-thumb img-frame">
                <img src="{{ asset('assets/images/tervanos/team-leadership.jpg') }}" alt="Quality director reviewing inspection audit reports" width="600" height="800" loading="lazy" />
                <span class="team-tile__chip"><i class="ri-bar-chart-box-line" aria-hidden="true"></i>Audits <b>Ready</b></span>
              </span>
              <span class="team-tile__body">
                <span class="team-tile__role item-meta mono">04 / Quality Leadership</span>
                <b class="item-title">Review production quality trends.</b>
                <span class="item-text">Compare defect patterns across lines with auditable reports.</span>
              </span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ================= teams area end here ================= -->

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- ================= workflow area start here ================= -->
  <section class="setup-three section" id="workflow">
    <div class="container">
      <div class="frame">
        <div class="row g-0">
          <div class="col-lg-5 cell setup-three__side">
            <div class="section__header">
              <p class="sec-label">Operational Workflow</p>
              <h2 class="title title-animation">Structured from station setup to final disposition.</h2>
            </div>
            <p class="setup-three__lead fade-anim">Replace scattered spreadsheets and shared drives with a disciplined three-stage visual inspection lifecycle built for repeatable quality assurance.</p>
            <figure class="setup-three__photo img-frame img-reveal">
              <img src="{{ asset('assets/images/tervanos/architecture-station.jpg') }}" alt="Precision optical vision inspection station over a conveyor rail" width="1200" height="800" loading="lazy" />
            </figure>
          </div>
          <div class="col-lg-7 cell setup-three__main">
            <ol class="setup-steps">
              <li class="fade-anim">
                <p class="setup-steps__time"><b>01</b> step</p>
                <div class="setup-steps__body">
                  <h3>Register Facilities &amp; Inspection Stations</h3>
                  <p>Model your factories, production lines, inspection stations, and optical equipment. Assign responsible teams and track live operational status per station.</p>
                  <ul class="setup-steps__tags">
                    <li><i class="ri-building-4-line" aria-hidden="true"></i>Facilities</li>
                    <li><i class="ri-git-commit-line" aria-hidden="true"></i>Lines</li>
                    <li><i class="ri-camera-lens-line" aria-hidden="true"></i>Stations</li>
                    <li><i class="ri-user-settings-line" aria-hidden="true"></i>Teams</li>
                  </ul>
                </div>
              </li>
              <li class="fade-anim" data-delay="0.08">
                <p class="setup-steps__time"><b>02</b> step</p>
                <div class="setup-steps__body">
                  <h3>Create Jobs &amp; Upload Visual Evidence</h3>
                  <p>Launch inspection jobs tied to specific products and production batches. Upload images and video files indexed with timestamps, file metadata, and station references.</p>
                </div>
              </li>
              <li class="fade-anim" data-delay="0.16">
                <p class="setup-steps__time"><b class="pen-mark">03</b> step</p>
                <div class="setup-steps__body">
                  <h3>Classify Defects &amp; Record Quality Dispositions</h3>
                  <p>Categorize observed defects with severity levels and inspector notes. Finalize Pass, Fail, Rework, or Review decisions with approval histories and corrective actions.</p>
                </div>
              </li>
            </ol>
            <a href="{{ route('platform') }}" class="text-link setup-three__link">Explore full functional requirements <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ================= workflow area end here ================= -->

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- ================= capabilities area start here ================= -->
  <section class="feat-three section" id="platform">
    <div class="container">
      <div class="frame">
        <div class="row g-0">
          <div class="col-lg-6 cell cell--head section__header">
            <p class="sec-label">Platform Capabilities</p>
            <h2 class="title title-animation">Six core modules built for traceable quality control.</h2>
          </div>
          <div class="col-lg-6 cell d-none d-lg-block"></div>
        </div>
        <div class="row g-0 rule-top">
          <div class="col-lg-6 cell"><p class="feat-three__lead desc">Everything required to administer inspection workflows, organize visual evidence, classify defects, and audit dispositions across manufacturing lines.</p></div>
          <div class="col-lg-6 cell feat-three__ctas">
            <a href="{{ route('platform') }}" class="common-btn v3"><span class="btn-text">View all specifications</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
            <a href="{{ route('contact') }}#demo" class="common-btn v2"><span class="btn-text">Request demo</span></a>
          </div>
        </div>

        <div class="row g-0 rule-top">
          <div class="col-lg-5 feat-three__listcol">
            <div class="feat-list" role="tablist" aria-label="Tervanos platform modules" data-feat-list>
              @foreach ($brand['modules'] as $idx => $module)
                <button class="feat-list__item {{ $idx === 0 ? 'is-active' : '' }}" type="button" role="tab" id="feat-tab-{{ $idx }}" aria-controls="feat-pane-{{ $idx }}" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}" @if($idx !== 0) tabindex="-1" @endif data-feat="{{ $idx }}">
                  <span class="mono">{{ $module['num'] }}</span>
                  <span class="feat-list__name">{{ $module['short'] }}<small>{{ $module['subtitle'] }}</small></span>
                  <i class="ri-arrow-right-line" aria-hidden="true"></i>
                </button>
              @endforeach
            </div>
          </div>

          <div class="col-lg-7 cell feat-three__stage">
            <p class="feat-note" data-feat-note><b>Facility &amp; Stations.</b> Register plants, production lines, optical equipment, and assigned inspection teams.</p>
            <div class="feat-app">
              <div class="feat-app__bar" aria-hidden="true"><span class="term__dots"><i></i><i></i><i></i></span><b data-feat-title>Facility &amp; Stations</b><span>Tervanos · Workspace</span></div>
              <div class="feat-app__body">
                <!-- 01 Stations -->
                <div class="feat-pane is-active" id="feat-pane-0" role="tabpanel" aria-labelledby="feat-tab-0" data-feat-pane="0" data-title="Facility &amp; Stations" data-note="&lt;b&gt;Facility &amp;amp; Stations.&lt;/b&gt; Register plants, production lines, optical equipment, and assigned inspection teams.">
                  <ul class="tv-kv-list fx">
                    <li><div><strong>Station ST-01 · Optical Bench</strong><small>Plant A · Line 1 · Area-scan 12MP rig</small></div><span class="tv-badge tv-badge--active">Operational</span></li>
                    <li><div><strong>Station ST-04 · PCB Top-Side</strong><small>Plant A · Line 2 · Overhead ring-light</small></div><span class="tv-badge tv-badge--active">Operational</span></li>
                    <li><div><strong>Station ST-07 · Final Packaging</strong><small>Plant B · Line 1 · Dual-angle fixture</small></div><span class="tv-badge tv-badge--warn">Calibration</span></li>
                    <li><div><strong>Station ST-12 · Housing Finish</strong><small>Plant B · Line 3 · Assigned: QA Shift B</small></div><span class="tv-badge tv-badge--active">Operational</span></li>
                  </ul>
                  <p class="fv-foot fx"><i class="fv-live"></i>Illustrative station registry modeled in SQL</p>
                </div>

                <!-- 02 Inspection Jobs -->
                <div class="feat-pane" id="feat-pane-1" role="tabpanel" aria-labelledby="feat-tab-1" data-feat-pane="1" data-title="Inspection Jobs" data-note="&lt;b&gt;Inspection Jobs.&lt;/b&gt; Link every scheduled job directly to a product SKU, batch ID, station, and inspector." hidden>
                  <ul class="fv-funnel">
                    <li class="fx" style="--w: 1"><p><span>1</span>Registered &amp; Scheduled<b>142</b></p><span class="fv-track"><i></i></span></li>
                    <li class="fx" style="--w: 0.78"><p><span>2</span>Evidence Attached<b>111</b></p><span class="fv-track"><i></i></span><small>78% · linked to batch IDs</small></li>
                    <li class="fx" style="--w: 0.64"><p><span>3</span>Disposition Completed<b>91</b></p><span class="fv-track"><i></i></span><small>64% · signed off by QA lead</small></li>
                  </ul>
                  <p class="fv-foot fx"><i class="ri-clipboard-line"></i>Each job tracks inspection dates, stage history, and inspector ownership.</p>
                </div>

                <!-- 03 Visual Evidence -->
                <div class="feat-pane" id="feat-pane-2" role="tabpanel" aria-labelledby="feat-tab-2" data-feat-pane="2" data-title="Visual Evidence" data-note="&lt;b&gt;Visual Evidence.&lt;/b&gt; Upload inspection images and video clips indexed by product, batch, station, and timestamp." hidden>
                  <div class="tv-ev-grid fx">
                    <div class="tv-ev-card">
                      <div class="tv-ev-card__frame"><span class="tv-ev-card__tag">IMAGE · 4.2 MB</span><i class="ri-image-line" aria-hidden="true"></i></div>
                      <div class="tv-ev-card__meta"><span>frame_b4108_019.jpg</span><span class="mono">ST-04</span></div>
                      <div class="tv-ev-card__sub">Batch #B-4108 · 2026-12-30 09:14 UTC</div>
                    </div>
                    <div class="tv-ev-card">
                      <div class="tv-ev-card__frame"><span class="tv-ev-card__tag">VIDEO · 18.4 MB</span><i class="ri-vidicon-line" aria-hidden="true"></i></div>
                      <div class="tv-ev-card__meta"><span>sweep_b4108_04.mp4</span><span class="mono">ST-04</span></div>
                      <div class="tv-ev-card__sub">Batch #B-4108 · 00:42 duration</div>
                    </div>
                  </div>
                  <p class="fv-foot fx"><i class="ri-folder-image-line"></i>Immutable timestamps and file metadata tied to parent inspection jobs.</p>
                </div>

                <!-- 04 Defect Records -->
                <div class="feat-pane" id="feat-pane-3" role="tabpanel" aria-labelledby="feat-tab-3" data-feat-pane="3" data-title="Defect Records" data-note="&lt;b&gt;Defect Records.&lt;/b&gt; Maintain standardized categories, severity levels, and inspector-entered observations." hidden>
                  <ul class="tv-kv-list fx">
                    <li><div><strong>Surface Scratch · DEF-104</strong><small>Job #INS-904 · Anodized top casing</small></div><span class="tv-badge tv-badge--warn">Major</span></li>
                    <li><div><strong>Missing Fastener · DEF-208</strong><small>Job #INS-902 · Lower mounting bracket</small></div><span class="tv-badge tv-badge--bad">Critical</span></li>
                    <li><div><strong>Coating Variation · DEF-019</strong><small>Job #INS-899 · Non-cosmetic inner edge</small></div><span class="tv-badge tv-badge--neutral">Minor</span></li>
                    <li><div><strong>Alignment Offset · DEF-112</strong><small>Job #INS-895 · Connector seating +0.4mm</small></div><span class="tv-badge tv-badge--warn">Major</span></li>
                  </ul>
                  <p class="fv-foot fx"><i class="ri-error-warning-line"></i>Manual inspector classifications in Phase 1 — structured for auditability.</p>
                </div>

                <!-- 05 Dispositions -->
                <div class="feat-pane" id="feat-pane-4" role="tabpanel" aria-labelledby="feat-tab-4" data-feat-pane="4" data-title="Quality Dispositions" data-note="&lt;b&gt;Quality Dispositions.&lt;/b&gt; Record Pass, Fail, Rework, and Review decisions with reviewer comments and CAPA logs." hidden>
                  <ul class="tv-kv-list fx">
                    <li><div><strong>Pass</strong><small>Approved for release · reviewer signature recorded</small></div><span class="tv-badge tv-badge--active">Approved</span></li>
                    <li><div><strong>Rework</strong><small>Routed back to Line A · follow-up inspection required</small></div><span class="tv-badge tv-badge--warn">Action Open</span></li>
                    <li><div><strong>Fail</strong><small>Quarantined batch · corrective action initiated</small></div><span class="tv-badge tv-badge--bad">Quarantined</span></li>
                    <li><div><strong>Review</strong><small>Escalated to Quality Lead for secondary sign-off</small></div><span class="tv-badge tv-badge--roadmap">In Review</span></li>
                  </ul>
                  <p class="fv-foot fx"><i class="ri-history-line"></i>Complete approval history and corrective action trail retained per batch.</p>
                </div>

                <!-- 06 Reporting -->
                <div class="feat-pane" id="feat-pane-5" role="tabpanel" aria-labelledby="feat-tab-5" data-feat-pane="5" data-title="Quality Reporting" data-note="&lt;b&gt;Quality Reporting.&lt;/b&gt; Summarize inspection volumes, defect distributions, and user governance logs." hidden>
                  <ul class="syncs fx">
                    <li><i class="ri-file-chart-line"></i><b>Batch Yield Summary</b><span class="mono">pass / fail / rework</span><em><i class="ri-checkbox-circle-fill"></i>Ready</em></li>
                    <li><i class="ri-pie-chart-2-line"></i><b>Defect Pareto Report</b><span class="mono">by category &amp; station</span><em><i class="ri-checkbox-circle-fill"></i>Ready</em></li>
                    <li><i class="ri-shield-user-line"></i><b>Audit &amp; Access Log</b><span class="mono">users, roles, edits</span><em><i class="ri-checkbox-circle-fill"></i>Ready</em></li>
                  </ul>
                  <ul class="fv-tables fx"><li><b>6</b>core modules</li><li><b>4</b>dispositions</li><li><b>RBAC</b>permissions</li></ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ================= capabilities area end here ================= -->

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- ================= analytics sheet area start here ================= -->
  <section class="review-three section" id="analytics">
    <div class="container">
      <div class="frame">
        <div class="row g-0">
          <div class="col-lg-5 cell review-three__copy">
            <p class="sec-label">Quality Analytics</p>
            <h2 class="title title-animation">Pinpoint batch dips and trace the exact evidence.</h2>
            <p class="review-three__ask"><span>Shift Lead, Batch #B-4108</span>“Why did first-pass yield drop on Station ST-04?”</p>
            <p class="review-three__text">Because every defect observation links to its inspection job, timestamped photo, and reviewer comment, supervisors can investigate quality excursions without chasing disconnected files.</p>
            <a href="{{ route('contact') }}#demo" class="common-btn v3"><span class="btn-text">Walk through a sample report</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
            <p class="review-three__small">Illustrative sample report from the Tervanos data model.</p>
          </div>
          <div class="col-lg-7 cell review-three__desk">
            <figure class="review-sheet fade-anim">
              <div class="review-sheet__head">
                <p><b>First-Pass Yield · Line 2</b>Rolling batch inspection pass rate across 30 shifts</p>
                <span>Report #QR-2026-41</span>
              </div>
              <div class="review-sheet__chart">
                <div class="review-sheet__y" aria-hidden="true"><span style="--y: 85.71%">88%</span><span style="--y: 57.14%">93%</span><span style="--y: 28.57%">98%</span></div>
                <svg class="review-sheet__plot" viewBox="0 0 600 200" preserveAspectRatio="none" role="img" aria-label="First-pass yield holds near 96% before dipping to 89% on Batch B-4108, then recovers to 96%">
                  <g class="review-sheet__grid"><line x1="0" x2="600" y1="171.4" y2="171.4" /><line x1="0" x2="600" y1="114.3" y2="114.3" /><line x1="0" x2="600" y1="57.1" y2="57.1" /></g>
                  <polyline points="0.0,70.0 20.7,66.0 41.4,72.0 62.1,64.0 82.8,69.0 103.4,67.0 124.1,74.0 144.8,63.0 165.5,61.0 186.2,69.0 206.9,71.0 227.6,64.0 248.3,68.0 269.0,70.0 289.7,65.0 310.3,62.0 331.0,67.0 351.7,72.0 372.4,66.0 393.1,68.0 413.8,71.0 434.5,64.0 455.2,72.0 475.9,154.0 496.6,128.0 517.2,104.0 537.9,92.0 558.6,82.0 579.3,76.0 600.0,70.0" />
                </svg>
                <div class="review-sheet__dip" style="--x: 79.31%; --y: 77.14%"><svg class="pen-draw" viewBox="0 0 120 50" preserveAspectRatio="none" aria-hidden="true"><path pathLength="1" d="M86 8C68 2 30 3 14 13C2 21 6 38 30 44c28 6 70 2 82-12 8-10-4-22-32-25" /></svg><span>#B-4108, −6.4 pts</span></div>
              </div>
              <p class="review-sheet__x" aria-hidden="true"><span>Shift 01</span><span>Shift 15</span><span>Shift 30</span></p>
              <p class="review-sheet__label">Recorded defect drivers</p>
              <ol class="review-sheet__why">
                <li><span><b>Surface scratch (ST-04)</b>11 inspector-logged observations linked to handling fixture</span><em>−3.8 pts</em></li>
                <li><span><b>Alignment offset (Line 2)</b>5 rework dispositions awaiting fixture recalibration</span><em>−1.7 pts</em></li>
                <li><span><b>Missing fastener (Assembly)</b>3 quarantined units with corrective action opened</span><em>−0.9 pts</em></li>
              </ol>
              <figcaption class="review-sheet__foot"><span>19 evidence frames attached</span><span>CAPA #CA-204 assigned</span></figcaption>
            </figure>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ================= analytics sheet area end here ================= -->

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- ================= architecture & scope area start here ================= -->
  <section class="story-three section" id="architecture">
    <div class="container">
      <div class="frame">
        <div class="cell">
          <div class="story-three__panel">
            <div class="row g-0 align-items-stretch">
              <div class="col-lg-5">
                <figure class="story-three__photo img-reveal">
                  <img src="{{ asset('assets/images/tervanos/architecture-station.jpg') }}" alt="Industrial optical inspection station over conveyor line" width="1200" height="800" loading="lazy" />
                </figure>
              </div>
              <div class="col-lg-7 story-three__body">
                <p class="story-three__brand"><span class="wm is-mono">TERVANOS ARCHITECTURE</span><span>3-Layer Industrial Design</span></p>
                <blockquote class="story-three__quote title-animation">“A disciplined Laravel and SQL core powers inspection workflows today — while leaving a clean architectural seam for future NVIDIA computer vision layers.”</blockquote>
                <p class="story-three__who fade-anim">
                  <span><b>Presentation · Application &amp; Data · Proposed CV Layer</b>Transparent separation between initial implementation scope and future AI roadmap</span>
                </p>
                <dl class="story-three__stats">
                  <div class="fade-anim"><dt>Core QA modules</dt><dd><span class="pen-mark is-light"><span class="counter-item">6</span></span></dd></div>
                  <div class="fade-anim" data-delay="0.06"><dt>Disposition states</dt><dd><span class="counter-item">4</span></dd></div>
                  <div class="fade-anim" data-delay="0.12"><dt>SQL traceability</dt><dd><span class="counter-item">100</span>%</dd></div>
                </dl>
                <a href="{{ route('technology') }}" class="common-btn is-light"><span class="btn-text">Explore technical showcase</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
              </div>
            </div>
          </div>

          <div class="row g-3 story-three__more">
            <div class="col-md-6">
              <a href="{{ route('platform') }}" class="mini-story fade-anim">
                <span class="tv-badge tv-badge--active">Initial Release Scope</span>
                <p class="item-text">Inspection station management, jobs, image &amp; video uploads, manual defect classification, dispositions, RBAC, and reporting.</p>
                <b>Active</b><i class="ri-arrow-right-up-line" aria-hidden="true"></i>
              </a>
            </div>
            <div class="col-md-6">
              <a href="{{ route('technology') }}#scope" class="mini-story fade-anim" data-delay="0.08">
                <span class="tv-badge tv-badge--roadmap">Future Vision Scope</span>
                <p class="item-text">Automated defect detection, real-time video inference, edge-device deployment, and automated rejection remain outside Phase 1.</p>
                <b>Roadmap</b><i class="ri-arrow-right-up-line" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ================= architecture & scope area end here ================= -->

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- ================= technology foundation area start here ================= -->
  <section class="int-three section" id="technology">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end int-three__head rule-bottom">
          <div class="col-lg-7 section__header">
            <p class="sec-label">Technology Foundation</p>
            <h2 class="title title-animation">Core Laravel stack meets the proposed NVIDIA CV showcase.</h2>
          </div>
          <div class="col-lg-5 int-three__side">
            <p class="desc">Clear status badges distinguish the active Laravel/SQL platform from the six proposed NVIDIA technologies evaluated for future computer vision phases.</p>
            <a href="{{ route('technology') }}#nvidia" class="common-btn v2"><span class="btn-text">Full technology showcase</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
          </div>
        </div>
        <ul class="row g-0 row-cols-2 row-cols-md-3 row-cols-lg-6 int-three__grid">
          @foreach ($brand['nvidia_stack'] as $nv)
            <li class="col">
              <a href="{{ route('technology') }}#nvidia" class="int-tile">
                <div class="tv-tile-top">
                  <i class="{{ $nv['icon'] }}" aria-hidden="true"></i>
                  <span class="tv-tile-status is-roadmap">CV Roadmap</span>
                </div>
                <b class="item-title">{{ $nv['name'] }}</b>
                <span class="item-meta">{{ $nv['category'] }}</span>
              </a>
            </li>
          @endforeach
          @foreach ($brand['core_stack'] as $core)
            <li class="col">
              <a href="{{ route('technology') }}#architecture" class="int-tile">
                <div class="tv-tile-top">
                  <i class="{{ $core['icon'] }}" aria-hidden="true"></i>
                  <span class="tv-tile-status is-active">Active Core</span>
                </div>
                <b class="item-title">{{ $core['name'] }}</b>
                <span class="item-meta">{{ $core['category'] }}</span>
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>
  <!-- ================= technology foundation area end here ================= -->

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- ================= pricing area start here ================= -->
  <section class="price-home section" id="pricing">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end">
          <div class="col-lg-7 cell cell--head section__header">
            <p class="sec-label">Licensing &amp; Plans</p>
            <h2 class="title title-animation">Scaled by inspection stations, users, and storage.</h2>
          </div>
          <div class="col-lg-5 cell cell--head price-home__side">
            <p>Flexible subscription packages designed for single plants, multi-line QA operations, and enterprise multi-facility governance.</p>
            <a href="{{ route('pricing') }}" class="text-link">Compare plans in detail <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
          </div>
        </div>
        <div class="row g-3 price-home__cards">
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
        <div class="price-home__foot">
          <p><b>Multi-Facility Rollouts</b>Structured licensing across regional sites with unified governance and RBAC.</p>
          <p><b>Visual Evidence Retention</b>Custom media storage quotas tailored to high-resolution image and video workloads.</p>
          <a href="{{ route('contact') }}#demo" class="common-btn v2"><span class="btn-text">Talk to our team</span></a>
        </div>
      </div>
    </div>
  </section>
  <!-- ================= pricing area end here ================= -->

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- ================= governance area start here ================= -->
  <section class="sec-three section" id="governance">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end sec-three__head rule-bottom">
          <div class="col-lg-7 section__header">
            <p class="sec-label">Governance &amp; Readiness</p>
            <h2 class="title title-animation">Built for audit-ready quality operations.</h2>
          </div>
          <div class="col-lg-5 sec-three__side">
            <a href="{{ route('technology') }}#governance" class="text-link">Review governance controls <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
          </div>
        </div>
        <div class="row g-0 row-cols-1 row-cols-md-2 row-cols-lg-4 sec-three__grid">
          <div class="col sec-item fade-anim">
            <i class="ri-file-shield-2-line item-icon" aria-hidden="true"></i>
            <h3 class="item-title">Inspection Governance</h3>
            <p class="item-text">Maintain complete inspection histories, batch associations, and standardized quality documentation.</p>
          </div>
          <div class="col sec-item fade-anim" data-delay="0.06">
            <i class="ri-shield-user-line item-icon" aria-hidden="true"></i>
            <h3 class="item-title">Access Management</h3>
            <p class="item-text">Control access to production lines, media evidence, and approval decisions via structured user roles.</p>
          </div>
          <div class="col sec-item fade-anim" data-delay="0.12">
            <i class="ri-links-line item-icon" aria-hidden="true"></i>
            <h3 class="item-title">End-to-End Traceability</h3>
            <p class="item-text">Keep immutable references linking uploaded images and videos to defects, jobs, and stations.</p>
          </div>
          <div class="col sec-item fade-anim" data-delay="0.18">
            <i class="ri-history-line item-icon" aria-hidden="true"></i>
            <h3 class="item-title">Approval &amp; CAPA Histories</h3>
            <p class="item-text">Preserve reviewer commentary, disposition timestamps, audit logs, and corrective action records.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ================= governance area end here ================= -->

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- ================= faq area start here ================= -->
  <section class="faq-three section" id="faq">
    <div class="container">
      <div class="frame">
        <div class="row g-0">
          <div class="col-lg-4 cell faq-three__intro section__header">
            <h2 class="title">Questions, answered.</h2>
            <p class="desc">Clear answers on scope, workflows, visual evidence storage, and our NVIDIA computer vision roadmap. Need more detail? <a href="{{ route('faq') }}">Browse all FAQs</a> or <a href="{{ route('contact') }}#demo">contact our team</a>.</p>
          </div>
          <div class="col-lg-8">
            <div class="accordion faq-three__list faq__accordion" id="faqThree">
              @foreach ($brand['faqs'] as $idx => $faq)
                <div class="accordion-item">
                  <h3 class="accordion-header">
                    <button class="accordion-button {{ $idx === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#fq{{ $idx + 1 }}" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}" aria-controls="fq{{ $idx + 1 }}">
                      {{ $faq['q'] }}
                    </button>
                  </h3>
                  <div id="fq{{ $idx + 1 }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#faqThree">
                    <div class="accordion-body">{{ $faq['a'] }}</div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ================= faq area end here ================= -->

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- ================= final cta area start here ================= -->
  <section class="cta-home section">
    <div class="container">
      <div class="frame">
        <div class="cell">
          <div class="cta-home__panel">
            <div class="row gy-4 align-items-center">
              <div class="col-lg-7">
                <h2 class="cta-home__title title title-animation">Bring every visual inspection record under one roof.</h2>
                <p class="cta-home__text fade-anim">Schedule a walkthrough with Tervanos to map your facilities, inspection stations, evidence storage, and quality reporting requirements.</p>
                <div class="cta-home__actions fade-anim">
                  <a href="{{ route('contact') }}#demo" class="common-btn"><span class="btn-text">Book a demo</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
                  <a href="{{ route('platform') }}" class="common-btn is-ghost"><span class="btn-text">Explore platform</span></a>
                </div>
              </div>
              <div class="col-lg-5">
                <ol class="cta-home__day fade-anim" aria-label="Your first shift on Tervanos">
                  <li><time>08:00</time><span>Facilities, lines &amp; stations registered</span></li>
                  <li><time>09:30</time><span>Inspection jobs assigned to shift inspectors</span></li>
                  <li><time>11:00</time><span>Visual evidence uploaded &amp; defects classified</span></li>
                  <li><time>14:00</time><span>Dispositions approved &amp; quality report exported</span></li>
                </ol>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ================= final cta area end here ================= -->

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>
@endsection
