@extends('layouts.app')

@section('body_class', 'inner-page page-faq')
@section('title', 'Frequently Asked Questions — Tervanos')
@section('meta_description', 'Answers about the Tervanos visual inspection platform, initial implementation scope, visual evidence uploads, quality dispositions, and NVIDIA roadmap.')

@section('content')
  <section class="head-three breadcrumb__area">
    <div class="container">
      <div class="frame breadcrumb__content">
        <nav class="head-three__crumb" aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">FAQ</li>
          </ol>
        </nav>
        <div class="row g-0 head-three__head">
          <div class="col-lg-7">
            <p class="head-three__tag fade-anim" data-on-scroll="0"><span class="mono">FAQ</span>Product, Scope &amp; Technology</p>
            <h1 class="head-three__title title title-animation" data-on-scroll="0">Frequently asked <span>questions.</span></h1>
          </div>
          <div class="col-lg-5 head-three__side fade-anim" data-on-scroll="0" data-delay="0.2">
            <p class="head-three__text">Everything manufacturing supervisors, QA leads, and automation engineers ask about Tervanos before launching their first facility workspace.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true"><div class="container"><div class="frame"></div></div></div>

  <section class="faq-three section">
    <div class="container">
      <div class="frame">
        <div class="row g-0">
          <div class="col-lg-4 cell faq-three__intro section__header">
            <h2 class="title">Clear answers.</h2>
            <p class="desc">Still have a question about your inspection lines or media storage? <a href="{{ route('contact') }}#demo">Send us a message</a>.</p>
          </div>
          <div class="col-lg-8">
            <div class="accordion faq-three__list faq__accordion" id="faqPageAccordion">
              @foreach ($brand['faqs'] as $idx => $faq)
                <div class="accordion-item">
                  <h3 class="accordion-header">
                    <button class="accordion-button {{ $idx === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#fqp{{ $idx + 1 }}" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}" aria-controls="fqp{{ $idx + 1 }}">
                      <span class="mono me-3" style="font-size:11px;color:var(--accent-color);text-transform:uppercase;">{{ $faq['category'] }}</span>
                      {{ $faq['q'] }}
                    </button>
                  </h3>
                  <div id="fqp{{ $idx + 1 }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#faqPageAccordion">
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
@endsection
