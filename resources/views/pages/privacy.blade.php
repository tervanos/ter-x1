@extends('layouts.app')

@section('body_class', 'inner-page page-privacy')
@section('title', 'Privacy Policy — Tervanos')
@section('meta_description', 'Privacy policy for Tervanos (PVT) LTD and Tervanos LLC (tervanos.net).')

@section('content')
  <section class="head-three breadcrumb__area">
    <div class="container">
      <div class="frame breadcrumb__content">
        <nav class="head-three__crumb" aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
          </ol>
        </nav>
        <div class="row g-0 head-three__head">
          <div class="col-lg-8">
            <p class="head-three__tag"><span class="mono">Legal</span>Updated {{ date('F Y') }}</p>
            <h1 class="head-three__title title">Privacy Policy</h1>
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
          <h2>1. Data Controllers</h2>
          <p>This website (<strong>{{ $brand['url'] }}</strong>) is operated jointly by <strong>{{ $brand['legal']['sri_lanka'] }}</strong> (No. 53, 2nd Floor, Peradeniya Road, Kandy, Sri Lanka) and <strong>{{ $brand['legal']['usa'] }}</strong> (150 East 42nd Street, Suite 1200, New York, NY 10017, United States).</p>

          <h2>2. Information We Collect</h2>
          <p>When you submit a demo or contact request through our website, we collect the information you provide: full name, work email address, company or facility name, optional phone number, team size, inquiry topic, optional preferred call date/time, message, consent confirmation, and basic request metadata such as IP address for abuse prevention.</p>

          <h2>3. How We Use Information</h2>
          <ul>
            <li>To respond to product inquiries, schedule platform walkthroughs, and prepare licensing quotes.</li>
            <li>To maintain audit records of consent and communication preferences.</li>
            <li>To improve the security and reliability of our web services.</li>
          </ul>

          <h2>4. Contact &amp; Data Requests</h2>
          <p>To request access, correction, or deletion of your inquiry data, contact us at <a href="mailto:{{ $brand['email'] }}">{{ $brand['email'] }}</a> or call +94 81 223 5916 (Sri Lanka) / +1 212-555-0183 (United States).</p>
        </div>
      </div>
    </div>
  </section>
@endsection
