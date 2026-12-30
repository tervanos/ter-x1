@if (config('services.turnstile.enabled') && config('services.turnstile.site_key'))
  <div class="my-3">
    <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="light"></div>
    @error('cf-turnstile-response')
      <p class="field-error is-visible mt-1">{{ $message }}</p>
    @enderror
  </div>
@endif
