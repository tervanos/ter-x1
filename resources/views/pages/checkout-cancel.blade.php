@extends('layouts.app')

@section('body_class', 'inner-page page-checkout')
@section('title', 'Checkout Cancelled — Tervanos')

@section('content')
  <section class="section">
    <div class="container">
      <div class="frame">
        <div class="cell tv-login-wrap">
          <div class="tv-login-card text-center">
            <div class="mb-3" style="width:52px;height:52px;border-radius:12px;background:rgba(180,83,9,0.1);color:#b45309;display:inline-flex;align-items:center;justify-content:center;font-size:26px;">
              <i class="ri-close-circle-line" aria-hidden="true"></i>
            </div>
            <h1 style="font-size:28px;font-weight:600;letter-spacing:-0.02em;margin-bottom:8px;">Checkout Cancelled</h1>
            <p style="color:var(--text-color2);font-size:15px;">No payment was charged. You can choose a plan again anytime or speak with our team for a custom deployment.</p>
            <div class="d-grid gap-2 mt-4">
              <a href="{{ route('pricing') }}" class="common-btn justify-content-center"><span class="btn-text">View Pricing Plans</span></a>
              <a href="{{ route('contact') }}#demo" class="common-btn v2 justify-content-center"><span class="btn-text">Contact Sales</span></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
