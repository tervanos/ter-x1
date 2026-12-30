@extends('layouts.app')

@section('body_class', 'inner-page page-ter-x1')
@section('title', 'Ter X.1 — Visual Defect Inspection Demo Powered by Free NVIDIA SDKs')
@section('meta_description', 'Explore Ter X.1, a standalone visual inspection demo architecture combining NVIDIA DeepStream, CV-CUDA, TAO Toolkit, TensorRT, Triton Inference Server, and Metropolis.')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/ter-x1.css') }}" />
@endpush

@section('content')
  <!-- Hero -->
  <section class="head-three breadcrumb__area">
    <div class="container">
      <div class="frame breadcrumb__content">
        <nav class="head-three__crumb" aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('technology') }}">Technology</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ter X.1</li>
          </ol>
        </nav>

        <div class="row g-0 head-three__head">
          <div class="col-lg-7">
            <div class="tx-hero-mark fade-anim" data-on-scroll="0">
              <img src="{{ asset('assets/images/logo/mark-ter-x1.svg') }}" alt="Ter X.1 mark" width="34" height="34" />
              <span>Ter X.1 · Standalone Vision Demo Solution</span>
            </div>
            <h1 class="head-three__title title title-animation" data-on-scroll="0">Ter X.1 — Visual defect inspection <span>powered by free NVIDIA SDKs.</span></h1>
          </div>
          <div class="col-lg-5 head-three__side fade-anim" data-on-scroll="0" data-delay="0.15">
            <p class="head-three__text">A dedicated reference demo showcasing how Tervanos pairs its Laravel QA records with free, production-grade NVIDIA computer vision SDKs — running independently from the core dashboard.</p>
            <div class="head-three__actions">
              <a href="#live-inspector" class="common-btn"><span class="btn-text">Try Interactive Inspector</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
              <a href="#sdk-pipeline" class="common-btn v2"><span class="btn-text">Free SDK Stack</span></a>
            </div>
          </div>
        </div>

        <ul class="row g-0 row-cols-2 row-cols-lg-4 hero-three__facts mt-4 fade-anim" data-on-scroll="0" data-delay="0.25">
          <li class="col"><div class="hero-three__fact"><i class="ri-cpu-line" aria-hidden="true"></i><p class="hero-three__fact-num">6</p><p class="hero-three__fact-text">free &amp; open-source NVIDIA vision SDKs</p></div></li>
          <li class="col"><div class="hero-three__fact"><i class="ri-speed-up-line" aria-hidden="true"></i><p class="hero-three__fact-num">&lt;8 ms</p><p class="hero-three__fact-text">target TensorRT inference latency</p></div></li>
          <li class="col"><div class="hero-three__fact"><i class="ri-equalizer-line" aria-hidden="true"></i><p class="hero-three__fact-num">FP16/INT8</p><p class="hero-three__fact-text">quantized edge &amp; server execution</p></div></li>
          <li class="col"><div class="hero-three__fact"><i class="ri-price-tag-3-line" aria-hidden="true"></i><p class="hero-three__fact-num">$0</p><p class="hero-three__fact-text">NVIDIA developer SDK licensing cost</p></div></li>
        </ul>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- Interactive Browser Visual Inspector -->
  <section class="section" id="live-inspector">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end rule-bottom">
          <div class="col-lg-7 cell cell--head section__header">
            <p class="sec-label">Interactive Demo</p>
            <h2 class="title title-animation">Inspect a sample station frame or upload your own.</h2>
          </div>
          <div class="col-lg-5 cell cell--head">
            <p class="desc">Adjust the confidence threshold, switch NVIDIA runtime targets, click bounding boxes, or upload any part photo to run live client-side contrast-anomaly scanning.</p>
          </div>
        </div>

        <div class="cell">
          <div class="tx-workbench" id="txWorkbench">
            <div class="tx-workbench__bar">
              <div class="tx-wb-title">
                <span class="tx-wb-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                <span>TER-X1 // VISUAL DEFECT INSPECTOR</span>
              </div>
              <span class="tx-status-pill" id="txRuntimeBadge">Jetson Orin Nano · FP16</span>
            </div>

            <div class="tx-wb-controls">
              <div class="tx-preset-tabs" role="tablist" aria-label="Sample frames">
                <button type="button" class="tx-preset-btn is-active" data-preset="housing"><i class="ri-settings-3-line"></i>Machined Housing</button>
                <button type="button" class="tx-preset-btn" data-preset="pcb"><i class="ri-cpu-line"></i>PCB Assembly</button>
                <button type="button" class="tx-preset-btn" data-preset="gantry"><i class="ri-camera-lens-line"></i>Gantry Lab Line</button>
                <label class="tx-preset-btn tx-upload-btn" for="txFileInput">
                  <i class="ri-upload-2-line"></i><span>Upload Image</span>
                  <input id="txFileInput" type="file" accept="image/*" hidden />
                </label>
              </div>

              <div class="tx-wb-options">
                <label class="tx-opt" for="txRuntimeSelect">
                  <span>Runtime</span>
                  <select id="txRuntimeSelect">
                    <option value="orin-nano">Jetson Orin Nano (FP16)</option>
                    <option value="l4">NVIDIA L4 PCIe (INT8)</option>
                    <option value="triton">Triton Multi-Stream (gRPC)</option>
                  </select>
                </label>

                <label class="tx-opt" for="txConfSlider">
                  <span>Conf</span>
                  <input id="txConfSlider" type="range" min="50" max="95" value="65" step="1" />
                  <strong id="txConfValue" style="color:#fff;min-width:34px;">0.65</strong>
                </label>

                <button type="button" class="tx-action-btn" id="txGridToggle"><i class="ri-grid-line"></i>Grid</button>
                <button type="button" class="tx-action-btn" id="txRescanBtn"><i class="ri-radar-line"></i>Re-scan</button>
              </div>
            </div>

            <div class="tx-wb-body">
              <div class="tx-stage-wrap">
                <div class="tx-viewport" id="txViewport">
                  <img id="txStageImg" src="{{ asset('assets/images/tervanos/architecture-station.jpg') }}" alt="Ter X.1 inspection frame" />
                  <canvas id="txStageCanvas" class="is-hidden" aria-hidden="true"></canvas>
                  <div class="tx-grid-overlay" id="txGridOverlay" aria-hidden="true"></div>
                  <div class="tx-scanline" id="txScanline" aria-hidden="true"></div>
                  <div class="tx-boxes-layer" id="txBoxesLayer"></div>
                </div>
                <div class="tx-stage-meta">
                  <span id="txSourceInfo">SOURCE: ST-01 // architecture-station.jpg · 1280×800</span>
                  <span>Interactive browser demonstrator modeling the Ter X.1 NVIDIA SDK pipeline</span>
                </div>
              </div>

              <div class="tx-panel">
                <div class="tx-disp-card">
                  <div>
                    <span class="mono" style="font-size:10.5px;color:rgba(246,245,242,0.55);display:block;text-transform:uppercase;">Computed Disposition</span>
                    <strong id="txDetCount" style="font-size:15px;">3 detections above threshold</strong>
                  </div>
                  <span class="tx-disp-badge is-fail" id="txDispBadge">FAIL</span>
                </div>

                <div class="tx-lat-grid">
                  <div class="tx-lat-box"><span>DeepStream Decode</span><strong id="txLatDecode">1.4 ms</strong></div>
                  <div class="tx-lat-box"><span>CV-CUDA Prep</span><strong id="txLatPrep">0.9 ms</strong></div>
                  <div class="tx-lat-box"><span>TensorRT Infer</span><strong id="txLatInfer">7.8 ms</strong></div>
                  <div class="tx-lat-box"><span>Throughput</span><strong id="txLatFps">98 FPS</strong></div>
                </div>

                <div>
                  <span class="mono" style="font-size:10.5px;color:rgba(246,245,242,0.55);display:block;text-transform:uppercase;margin-bottom:6px;">Detected Regions</span>
                  <ul class="tx-det-list" id="txDetList"></ul>
                </div>

                <div class="tx-json-box">
                  <div class="tx-json-head">
                    <span>inspection_payload.json</span>
                    <button type="button" class="tx-action-btn" id="txCopyJsonBtn" style="padding:2px 8px;font-size:10.5px;"><i class="ri-file-copy-line"></i>Copy</button>
                  </div>
                  <pre class="tx-json-pre" id="txJsonPre"></pre>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- 6-Stage Pipeline -->
  <section class="section" id="sdk-pipeline">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end">
          <div class="col-lg-7 cell cell--head section__header">
            <p class="sec-label">End-to-End Architecture</p>
            <h2 class="title title-animation">Six-stage pipeline built purely on free NVIDIA SDKs.</h2>
          </div>
          <div class="col-lg-5 cell cell--head">
            <p class="desc">From live industrial camera feeds to structured JSON quality payloads ready for storage inside Tervanos.</p>
          </div>
        </div>
        <div class="tx-pipeline">
          @foreach ($brand['ter_x1']['pipeline'] as $step)
            <article class="tx-pipe-step fade-anim">
              <span class="tx-pipe-num">STAGE {{ $step['num'] }}</span>
              <h3>{{ $step['stage'] }}</h3>
              <span class="tx-pipe-sdk">{{ $step['sdk'] }}</span>
              <p>{{ $step['summary'] }}</p>
            </article>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- Free SDK Stack Deep-Dive -->
  <section class="section" id="sdk-stack">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end rule-bottom">
          <div class="col-lg-7 cell cell--head section__header">
            <p class="sec-label">SDK Breakdown</p>
            <h2 class="title title-animation">Every SDK in Ter X.1 is free to build and evaluate.</h2>
          </div>
          <div class="col-lg-5 cell cell--head">
            <p class="desc">No proprietary vision licensing fees — standard NVIDIA developer SDKs and Apache/BSD open-source runtimes.</p>
          </div>
        </div>
        <div class="row g-0 row-cols-1 row-cols-md-2 row-cols-lg-3">
          @foreach ($brand['ter_x1']['sdks'] as $sdk)
            <div class="col">
              <article class="tv-module-card fade-anim">
                <div class="tv-module-card__head">
                  <span class="tv-module-card__icon"><i class="{{ $sdk['icon'] }}" aria-hidden="true"></i></span>
                  <span class="tx-license-pill">{{ $sdk['license'] }}</span>
                </div>
                <h3>{{ $sdk['name'] }}</h3>
                <p class="mono" style="font-size:11.5px;color:var(--accent-color);text-transform:uppercase;">{{ $sdk['role'] }}</p>
                <p>{{ $sdk['summary'] }}</p>
                <div class="tv-entity-chips">
                  <code>{{ $sdk['hardware'] }}</code>
                </div>
              </article>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- Developer Reference Snippets -->
  <section class="section" id="reference-code">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end rule-bottom">
          <div class="col-lg-7 cell cell--head section__header">
            <p class="sec-label">Developer Reference</p>
            <h2 class="title title-animation">Real configuration &amp; inference snippets.</h2>
          </div>
          <div class="col-lg-5 cell cell--head">
            <p class="desc">Drop-in starting points for DeepStream pipelines, TAO fine-tuning, TensorRT FP16/INT8 compilation, and Triton gRPC clients.</p>
          </div>
        </div>

        <div class="cell">
          <div class="tx-code-card">
            <div class="tx-code-tabs">
              <div class="tx-code-tab-list" role="tablist" aria-label="Ter X.1 code examples">
                @foreach ($brand['ter_x1']['snippets'] as $idx => $snip)
                  <button type="button" class="tx-code-tab {{ $idx === 0 ? 'is-active' : '' }}" data-code-tab="{{ $snip['id'] }}" role="tab" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}">
                    {{ $snip['label'] }}
                  </button>
                @endforeach
              </div>
              <button type="button" class="tx-action-btn" id="txCopyCodeBtn"><i class="ri-file-copy-line"></i><span>Copy snippet</span></button>
            </div>
            @foreach ($brand['ter_x1']['snippets'] as $idx => $snip)
              <pre class="tx-code-pane" data-code-pane="{{ $snip['id'] }}" @if($idx !== 0) hidden @endif><code>{{ $snip['code'] }}</code></pre>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- Hardware Matrix -->
  <section class="section" id="hardware">
    <div class="container">
      <div class="frame">
        <div class="row g-0 align-items-end rule-bottom">
          <div class="col-lg-7 cell cell--head section__header">
            <p class="sec-label">Hardware Targets</p>
            <h2 class="title title-animation">Target throughput across Jetson &amp; data-center GPUs.</h2>
          </div>
          <div class="col-lg-5 cell cell--head">
            <p class="desc">Scale from a single optical bench to multi-facility camera clusters using the exact same ONNX/TensorRT artifact.</p>
          </div>
        </div>
        <div class="cell tv-table-wrap">
          <table class="tv-table">
            <thead>
              <tr>
                <th>Hardware Profile</th>
                <th>Precision</th>
                <th>Target Latency</th>
                <th>Camera Capacity</th>
                <th>Best Fit</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($brand['ter_x1']['hardware'] as $hw)
                <tr>
                  <td><strong>{{ $hw['profile'] }}</strong></td>
                  <td><code style="font-family:var(--ff-mono);font-size:12px;">{{ $hw['precision'] }}</code></td>
                  <td class="mono" style="color:var(--tv-accent);font-weight:600;">{{ $hw['latency'] }}</td>
                  <td>{{ $hw['streams'] }}</td>
                  <td>{{ $hw['fit'] }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <!-- Final CTA -->
  <section class="cta-home section">
    <div class="container">
      <div class="frame">
        <div class="cell">
          <div class="cta-home__panel">
            <div class="row gy-4 align-items-center">
              <div class="col-lg-7">
                <h2 class="cta-home__title title title-animation">Ready to pilot Ter X.1 on your own inspection line?</h2>
                <p class="cta-home__text fade-anim">Pair Ter X.1 edge vision inference with the Tervanos QA workspace for complete traceability from frame capture to batch disposition.</p>
                <div class="cta-home__actions fade-anim">
                  <a href="{{ route('contact') }}#demo" class="common-btn"><span class="btn-text">Request Custom Pilot</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
                  <a href="{{ route('platform') }}" class="common-btn is-ghost"><span class="btn-text">View Core Platform</span></a>
                </div>
              </div>
              <div class="col-lg-5">
                <ol class="cta-home__day fade-anim" aria-label="Ter X.1 pilot path">
                  <li><time>Phase 01</time><span>Collect labeled frames in Tervanos</span></li>
                  <li><time>Phase 02</time><span>Fine-tune detector with TAO Toolkit</span></li>
                  <li><time>Phase 03</time><span>Compile FP16/INT8 TensorRT engine</span></li>
                  <li><time>Phase 04</time><span>Deploy via DeepStream &amp; Triton</span></li>
                </ol>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    (function () {
      const presets = {
        housing: {
          label: 'ST-01 // architecture-station.jpg · 1280×800',
          src: @json(asset('assets/images/tervanos/architecture-station.jpg')),
          detections: [
            { id: 'h1', code: 'DEF-SCR', label: 'Surface Scratch', severity: 'major', conf: 0.91, x: 34, y: 42, w: 18, h: 15 },
            { id: 'h2', code: 'DEF-ALN', label: 'Clamp Offset', severity: 'critical', conf: 0.84, x: 58, y: 54, w: 16, h: 20 },
            { id: 'h3', code: 'DEF-CTG', label: 'Finish Variance', severity: 'minor', conf: 0.68, x: 18, y: 60, w: 14, h: 16 },
          ],
        },
        pcb: {
          label: 'ST-03 // team-qa.jpg · 960×1200',
          src: @json(asset('assets/images/tervanos/team-qa.jpg')),
          detections: [
            { id: 'p1', code: 'DEF-SLD', label: 'Solder Bridge Check', severity: 'critical', conf: 0.88, x: 42, y: 52, w: 20, h: 16 },
            { id: 'p2', code: 'DEF-ALN', label: 'Component Seating', severity: 'major', conf: 0.74, x: 24, y: 63, w: 17, h: 14 },
          ],
        },
        gantry: {
          label: 'ST-04 // hero-inspection-floor.jpg · 1600×900',
          src: @json(asset('assets/images/tervanos/hero-inspection-floor.jpg')),
          detections: [
            { id: 'g1', code: 'DEF-FST', label: 'Fastener Inspection ROI', severity: 'minor', conf: 0.72, x: 39, y: 49, w: 16, h: 18 },
            { id: 'g2', code: 'DEF-DIM', label: 'Edge Chamfer Check', severity: 'major', conf: 0.61, x: 61, y: 45, w: 15, h: 17 },
          ],
        },
      };

      const runtimes = {
        'orin-nano': { badge: 'Jetson Orin Nano · FP16', decode: '1.4 ms', prep: '0.9 ms', infer: '7.8 ms', fps: '98 FPS' },
        'l4': { badge: 'NVIDIA L4 PCIe · INT8', decode: '0.6 ms', prep: '0.3 ms', infer: '2.1 ms', fps: '330 FPS' },
        'triton': { badge: 'Triton Server · Multi-Stream gRPC', decode: '0.5 ms', prep: '0.4 ms', infer: '1.8 ms', fps: '410 FPS' },
      };

      let activePresetKey = 'housing';
      let currentDetections = presets.housing.detections;
      let selectedId = null;

      const stageImg = document.getElementById('txStageImg');
      const stageCanvas = document.getElementById('txStageCanvas');
      const boxesLayer = document.getElementById('txBoxesLayer');
      const detList = document.getElementById('txDetList');
      const detCount = document.getElementById('txDetCount');
      const dispBadge = document.getElementById('txDispBadge');
      const jsonPre = document.getElementById('txJsonPre');
      const sourceInfo = document.getElementById('txSourceInfo');
      const confSlider = document.getElementById('txConfSlider');
      const confValue = document.getElementById('txConfValue');
      const runtimeSelect = document.getElementById('txRuntimeSelect');
      const runtimeBadge = document.getElementById('txRuntimeBadge');
      const scanline = document.getElementById('txScanline');
      const gridOverlay = document.getElementById('txGridOverlay');

      function triggerScan() {
        scanline.classList.remove('is-scanning');
        void scanline.offsetWidth;
        scanline.classList.add('is-scanning');
      }

      function render() {
        const threshold = Number(confSlider.value) / 100;
        confValue.textContent = threshold.toFixed(2);

        const rt = runtimes[runtimeSelect.value];
        runtimeBadge.textContent = rt.badge;
        document.getElementById('txLatDecode').textContent = rt.decode;
        document.getElementById('txLatPrep').textContent = rt.prep;
        document.getElementById('txLatInfer').textContent = rt.infer;
        document.getElementById('txLatFps').textContent = rt.fps;

        const filtered = currentDetections.filter((d) => d.conf >= threshold);
        const hasCritical = filtered.some((d) => d.severity === 'critical');
        const disposition = filtered.length === 0 ? 'PASS' : (hasCritical ? 'FAIL' : 'REWORK');

        dispBadge.textContent = disposition;
        dispBadge.className = 'tx-disp-badge ' + (disposition === 'PASS' ? 'is-pass' : (disposition === 'FAIL' ? 'is-fail' : 'is-rework'));
        detCount.textContent = `${filtered.length} detection${filtered.length === 1 ? '' : 's'} above ${threshold.toFixed(2)}`;

        boxesLayer.innerHTML = '';
        detList.innerHTML = '';

        filtered.forEach((d) => {
          const box = document.createElement('div');
          box.className = `tx-bbox tx-bbox--${d.severity}` + (selectedId === d.id ? ' is-selected' : '');
          box.style.left = `${d.x}%`;
          box.style.top = `${d.y}%`;
          box.style.width = `${d.w}%`;
          box.style.height = `${d.h}%`;
          box.innerHTML = `<span class="tx-bbox__label">${d.code} · ${(d.conf * 100).toFixed(0)}%</span>`;
          box.addEventListener('click', () => {
            selectedId = selectedId === d.id ? null : d.id;
            render();
          });
          boxesLayer.appendChild(box);

          const li = document.createElement('li');
          li.className = 'tx-det-item' + (selectedId === d.id ? ' is-selected' : '');
          li.innerHTML = `<div><strong>${d.label}</strong><small>${d.code} · ${d.severity.toUpperCase()}</small></div><span class="mono" style="color:#fff;">${(d.conf * 100).toFixed(1)}%</span>`;
          li.addEventListener('click', () => {
            selectedId = selectedId === d.id ? null : d.id;
            render();
          });
          detList.appendChild(li);
        });

        if (filtered.length === 0) {
          detList.innerHTML = '<li class="tx-det-item" style="cursor:default;color:rgba(246,245,242,0.6);">No anomalies exceed current confidence threshold.</li>';
        }

        const payload = {
          model: 'ter_x1_defect_v1',
          runtime: rt.badge,
          confidence_threshold: Number(threshold.toFixed(2)),
          disposition,
          latency_ms: { decode: rt.decode, cv_cuda_prep: rt.prep, tensorrt_infer: rt.infer },
          detections: filtered.map((d) => ({
            code: d.code,
            class: d.label,
            severity: d.severity,
            confidence: Number(d.conf.toFixed(2)),
            bbox_pct: { x: d.x, y: d.y, w: d.w, h: d.h },
          })),
        };
        jsonPre.textContent = JSON.stringify(payload, null, 2);
      }

      document.querySelectorAll('[data-preset]').forEach((btn) => {
        btn.addEventListener('click', () => {
          document.querySelectorAll('[data-preset]').forEach((b) => b.classList.remove('is-active'));
          btn.classList.add('is-active');
          activePresetKey = btn.dataset.preset;
          const p = presets[activePresetKey];
          stageCanvas.classList.add('is-hidden');
          stageImg.style.display = 'block';
          stageImg.src = p.src;
          sourceInfo.textContent = 'SOURCE: ' + p.label;
          currentDetections = p.detections;
          selectedId = null;
          triggerScan();
          render();
        });
      });

      // Genuine client-side canvas luminance-gradient anomaly scanner for user uploads
      document.getElementById('txFileInput')?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
          const img = new Image();
          img.onload = () => {
            const cw = 640;
            const ch = 400;
            stageCanvas.width = cw;
            stageCanvas.height = ch;
            const ctx = stageCanvas.getContext('2d');
            ctx.drawImage(img, 0, 0, cw, ch);

            // Compute grid cell luminance variance to detect top 3 high-contrast anomaly zones
            const cols = 8, rows = 5;
            const cellW = cw / cols, cellH = ch / rows;
            const data = ctx.getImageData(0, 0, cw, ch).data;
            const scores = [];
            for (let r = 0; r < rows; r++) {
              for (let c = 0; c < cols; c++) {
                let sum = 0, sumSq = 0, n = 0;
                for (let y = Math.floor(r * cellH); y < Math.floor((r + 1) * cellH); y += 2) {
                  for (let x = Math.floor(c * cellW); x < Math.floor((c + 1) * cellW); x += 2) {
                    const idx = (y * cw + x) * 4;
                    const lum = 0.299 * data[idx] + 0.587 * data[idx + 1] + 0.114 * data[idx + 2];
                    sum += lum;
                    sumSq += lum * lum;
                    n++;
                  }
                }
                const mean = sum / n;
                const variance = Math.max(0, sumSq / n - mean * mean);
                scores.push({ r, c, variance });
              }
            }
            scores.sort((a, b) => b.variance - a.variance);
            const maxVar = Math.max(1, scores[0]?.variance || 1);
            const top = scores.slice(0, 3);
            const meta = [
              { code: 'ANOM-01', label: 'High-Contrast Region', severity: 'major' },
              { code: 'ANOM-02', label: 'Edge Gradient Cluster', severity: 'minor' },
              { code: 'ANOM-03', label: 'Surface Variance Zone', severity: 'minor' },
            ];
            currentDetections = top.map((s, i) => ({
              id: 'u' + i,
              code: meta[i].code,
              label: meta[i].label,
              severity: meta[i].severity,
              conf: Math.min(0.94, Math.max(0.55, 0.58 + (s.variance / maxVar) * 0.34)),
              x: Math.round((s.c / cols) * 100),
              y: Math.round((s.r / rows) * 100),
              w: Math.round(100 / cols + 2),
              h: Math.round(100 / rows + 2),
            }));

            document.querySelectorAll('[data-preset]').forEach((b) => b.classList.remove('is-active'));
            stageImg.style.display = 'none';
            stageCanvas.classList.remove('is-hidden');
            sourceInfo.textContent = `SOURCE: UPLOAD // ${file.name} · ${img.naturalWidth}×${img.naturalHeight}`;
            selectedId = null;
            triggerScan();
            render();
          };
          img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
      });

      confSlider.addEventListener('input', render);
      runtimeSelect.addEventListener('change', () => { triggerScan(); render(); });
      document.getElementById('txRescanBtn').addEventListener('click', () => { triggerScan(); render(); });
      document.getElementById('txGridToggle').addEventListener('click', function () {
        gridOverlay.classList.toggle('is-visible');
        this.classList.toggle('is-on');
      });

      document.getElementById('txCopyJsonBtn').addEventListener('click', function () {
        navigator.clipboard?.writeText(jsonPre.textContent);
        const orig = this.innerHTML;
        this.innerHTML = '<i class="ri-check-line"></i>Copied';
        setTimeout(() => { this.innerHTML = orig; }, 1400);
      });

      // Code tabs
      const codeTabs = document.querySelectorAll('[data-code-tab]');
      const codePanes = document.querySelectorAll('[data-code-pane]');
      codeTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
          const target = tab.dataset.codeTab;
          codeTabs.forEach((t) => {
            const active = t === tab;
            t.classList.toggle('is-active', active);
            t.setAttribute('aria-selected', active ? 'true' : 'false');
          });
          codePanes.forEach((p) => { p.hidden = p.dataset.codePane !== target; });
        });
      });

      document.getElementById('txCopyCodeBtn').addEventListener('click', function () {
        const activePane = Array.from(codePanes).find((p) => !p.hidden);
        if (!activePane) return;
        navigator.clipboard?.writeText(activePane.innerText);
        const span = this.querySelector('span');
        if (span) {
          span.textContent = 'Copied!';
          setTimeout(() => { span.textContent = 'Copy snippet'; }, 1400);
        }
      });

      triggerScan();
      render();
    })();
  </script>
@endpush
