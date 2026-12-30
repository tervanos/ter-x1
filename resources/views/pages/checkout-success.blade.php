@extends('layouts.app')

@section('body_class', 'inner-page page-checkout')
@section('title', 'Subscription Confirmed — Tervanos')

@section('content')
  <section class="section">
    <div class="container">
      <div class="frame">
        <div class="cell tv-login-wrap">
          <div class="tv-login-card text-center">
            <div class="mb-3" style="width:52px;height:52px;border-radius:12px;background:rgba(23,144,90,0.1);color:#17905a;display:inline-flex;align-items:center;justify-content:center;font-size:26px;">
              <i class="ri-checkbox-circle-line" aria-hidden="true"></i>
            </div>
            <h1 style="font-size:28px;font-weight:600;letter-spacing:-0.02em;margin-bottom:8px;">Checkout Complete</h1>
            <p style="color:var(--text-color2);font-size:15px;">
              @if ($checkout)
                Your <strong>{{ $checkout->plan_name }}</strong> subscription (${{ number_format($checkout->amount_cents / 100, 0) }}/mo) has been received.
              @else
                Thank you for subscribing to Tervanos. Your payment session has been received.
              @endif
            </p>
            @if ($checkout && $checkout->customer_email)
              <p class="mono" style="font-size:12px;color:var(--text-color3);">Receipt email: {{ $checkout->customer_email }}</p>
            @endif
            <div class="d-grid gap-2 mt-4">
              <a href="{{ route('login') }}" class="common-btn justify-content-center"><span class="btn-text">Open Inspection Workspace</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></a>
              <a href="{{ route('home') }}" class="common-btn v2 justify-content-center"><span class="btn-text">Return to home</span></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
