@extends('layouts.app')

@section('body_class', 'inner-page page-terms')
@section('title', 'Terms of Service — Tervanos')
@section('meta_description', 'Terms of service governing use of tervanos.net operated by Tervanos (PVT) LTD and Tervanos LLC.')

@section('content')
  <section class="head-three breadcrumb__area">
    <div class="container">
      <div class="frame breadcrumb__content">
        <nav class="head-three__crumb" aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Terms of Service</li>
          </ol>
        </nav>
        <div class="row g-0 head-three__head">
          <div class="col-lg-8">
            <p class="head-three__tag"><span class="mono">Legal</span>Updated {{ date('F Y') }}</p>
            <h1 class="head-three__title title">Terms of Service</h1>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="section">
    <div class="container">
      <div class="frame">
        <div class="cell tv-prose">
          <h2>1. Operator Information</h2>
          <p>The Tervanos website (<strong>{{ $brand['url'] }}</strong>) is published by <strong>{{ $brand['legal']['sri_lanka'] }}</strong> (No. 53, 2nd Floor, Peradeniya Road, Kandy, Sri Lanka) and <strong>{{ $brand['legal']['usa'] }}</strong> (150 East 42nd Street, Suite 1200, New York, NY 10017, United States), founded on {{ $brand['founded_date'] }}.</p>

          <h2>2. Website Purpose &amp; Scope Notice</h2>
          <p>This site presents product information, functional scope, and architectural roadmaps for the Tervanos visual inspection and quality management platform. Proposed computer vision technologies (including NVIDIA Metropolis, DeepStream, TAO Toolkit, TensorRT, Triton, and Jetson) are showcased strictly as future roadmap possibilities and do not constitute commitments within the initial release scope.</p>

          <h2>3. Illustrative Metrics &amp; Mockups</h2>
          <p>Dashboard previews, sample batch IDs, chart trajectories, and inspection logs displayed on this landing site are illustrative examples demonstrating the structure of the Tervanos application.</p>

          <h2>4. Contact</h2>
          <p>Questions regarding these terms may be sent to <a href="mailto:{{ $brand['email'] }}">{{ $brand['email'] }}</a>.</p>
        </div>
      </div>
    </div>
  </section>
@endsection
