@extends('layouts.app')

@section('body_class', 'inner-page page-signin')
@section('title', 'Sign In — Tervanos Inspection Dashboard')
@section('meta_description', 'Sign in to the Tervanos visual inspection and quality assurance management dashboard.')

@push('styles')
  <style>
    .tv-demo-creds { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
    @media (max-width: 575.98px) { .tv-demo-creds { grid-template-columns: 1fr; } }
    .tv-demo-pill { text-align: left; padding: 9px 11px; border-radius: 8px; border: 1px solid rgba(14,14,16,.12); background: #f6f5f2; cursor: pointer; transition: border-color .15s, background .15s; }
    .tv-demo-pill:hover { border-color: #2f55ff; background: #eef1ff; }
    .tv-demo-pill strong { display: block; font-size: 12px; color: #0e0e10; font-weight: 600; }
    .tv-demo-pill span { display: block; font-family: var(--ff-mono); font-size: 10.5px; color: #4f4e4a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .tv-google-btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 11px 16px; border-radius: 10px; border: 1px solid rgba(14,14,16,.16); background: #ffffff; color: #0e0e10; font-size: 14.5px; font-weight: 500; cursor: pointer; transition: background .15s, border-color .15s; }
    .tv-google-btn:hover { background: #f6f5f2; border-color: rgba(14,14,16,.28); }
    .tv-google-btn:disabled { opacity: 0.65; cursor: wait; }
    .tv-divider { display: flex; align-items: center; gap: 12px; color: var(--text-color3); font-family: var(--ff-mono); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; margin: 18px 0; }
    .tv-divider::before, .tv-divider::after { content: ""; flex: 1; height: 1px; background: rgba(14,14,16,.12); }
  </style>
@endpush

@section('content')
  <section class="section">
    <div class="container">
      <div class="frame">
        <div class="cell tv-login-wrap">
          <div class="tv-login-card">
            <div class="text-center mb-4">
              <img src="{{ asset('assets/images/logo/logo-tervanos.svg') }}" alt="Tervanos" width="256" height="56" class="mb-3" style="height:56px;width:auto;max-height:none;" />
              <h1 style="font-size: 28px; font-weight: 600; letter-spacing: -0.02em; margin-bottom: 6px;">Inspection Workspace</h1>
              <p style="color: var(--text-color2); font-size: 14.5px; margin: 0;">Sign in to manage stations, jobs, visual evidence, defects, and quality reports.</p>
            </div>

            @if (session('status'))
              <div class="tv-alert tv-alert--success" role="status">
                <i class="ri-checkbox-circle-fill" aria-hidden="true"></i>
                <span>{{ session('status') }}</span>
              </div>
            @endif

            @if ($errors->any())
              <div class="tv-alert tv-alert--error" role="alert">
                <i class="ri-error-warning-fill" aria-hidden="true"></i>
                <span>{{ $errors->first() }}</span>
              </div>
            @endif

            <div class="tv-alert tv-alert--error d-none" id="firebaseError" role="alert">
              <i class="ri-error-warning-fill" aria-hidden="true"></i>
              <span id="firebaseErrorText"></span>
            </div>

            @if (config('services.firebase.api_key'))
              <button type="button" class="tv-google-btn" id="googleSignInBtn">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                  <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                  <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                  <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                  <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                <span id="googleSignInLabel">Continue with Google</span>
              </button>
              <div class="tv-divider">or sign in with email</div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" novalidate>
              @csrf
              <div class="form-field mb-3">
                <label class="form-label" for="login-email">Work email</label>
                <input class="form-control @error('email') is-invalid @enderror" id="login-email" name="email" type="email" value="{{ old('email') }}" placeholder="admin@tervanos.net" required autofocus />
              </div>
              <div class="form-field mb-3">
                <label class="form-label" for="login-password">Password</label>
                <input class="form-control @error('password') is-invalid @enderror" id="login-password" name="password" type="password" placeholder="••••••••" required />
              </div>
              <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" />
                  <label class="form-check-label" for="remember" style="font-size: 13.5px;">Keep me signed in</label>
                </div>
                <a href="{{ route('contact') }}#demo" style="font-size: 13px;">Need access?</a>
              </div>

              <x-turnstile />

              <div class="d-grid gap-2 mt-2">
                <button type="submit" class="common-btn justify-content-center"><span class="btn-text">Sign in to dashboard</span><span class="btn-icon" aria-hidden="true"><i class="ri-arrow-right-s-line"></i><i class="ri-arrow-right-s-line"></i></span></button>
                <a href="{{ route('home') }}" class="common-btn v2 justify-content-center"><span class="btn-text">Back to landing site</span></a>
              </div>
            </form>

            <div class="mt-4 pt-3" style="border-top: 1px solid rgba(14,14,16,0.1);">
              <p class="mono mb-2" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.04em; color: var(--text-color3);">Demo Accounts (Password: <code>password</code>)</p>
              <div class="tv-demo-creds">
                <button type="button" class="tv-demo-pill" data-fill-email="admin@tervanos.net"><strong>Administrator</strong><span>admin@tervanos.net</span></button>
                <button type="button" class="tv-demo-pill" data-fill-email="qa.lead@tervanos.net"><strong>QA Lead</strong><span>qa.lead@tervanos.net</span></button>
                <button type="button" class="tv-demo-pill" data-fill-email="supervisor@tervanos.net"><strong>Supervisor</strong><span>supervisor@tervanos.net</span></button>
                <button type="button" class="tv-demo-pill" data-fill-email="inspector@tervanos.net"><strong>QC Inspector</strong><span>inspector@tervanos.net</span></button>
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
    document.querySelectorAll('[data-fill-email]').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.getElementById('login-email').value = btn.dataset.fillEmail;
        document.getElementById('login-password').value = 'password';
      });
    });
  </script>

  @if (config('services.firebase.api_key'))
    <script type="module">
      import { initializeApp } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-app.js";
      import { getAuth, GoogleAuthProvider, signInWithPopup } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-auth.js";

      const firebaseConfig = {
        apiKey: @json(config('services.firebase.api_key')),
        authDomain: @json(config('services.firebase.auth_domain')),
        projectId: @json(config('services.firebase.project_id')),
        storageBucket: @json(config('services.firebase.storage_bucket')),
        messagingSenderId: @json(config('services.firebase.messaging_sender_id')),
        appId: @json(config('services.firebase.app_id')),
      };

      const app = initializeApp(firebaseConfig);
      const auth = getAuth(app);
      const provider = new GoogleAuthProvider();

      const btn = document.getElementById('googleSignInBtn');
      const label = document.getElementById('googleSignInLabel');
      const errBox = document.getElementById('firebaseError');
      const errText = document.getElementById('firebaseErrorText');

      btn?.addEventListener('click', async () => {
        errBox.classList.add('d-none');
        btn.disabled = true;
        label.textContent = 'Connecting to Google...';

        try {
          const result = await signInWithPopup(auth, provider);
          const idToken = await result.user.getIdToken();

          const res = await fetch(@json(route('auth.firebase.google')), {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': @json(csrf_token()),
            },
            body: JSON.stringify({ id_token: idToken }),
          });

          const data = await res.json();
          if (!res.ok) {
            throw new Error(data.message || 'Google sign-in failed.');
          }

          window.location.href = data.redirect || @json(route('dashboard'));
        } catch (err) {
          errText.textContent = err?.message || 'Google sign-in was cancelled or failed.';
          errBox.classList.remove('d-none');
          btn.disabled = false;
          label.textContent = 'Continue with Google';
        }
      });
    </script>
  @endif
@endpush
