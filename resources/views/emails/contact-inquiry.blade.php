<!doctype html>
<html lang="en">
  <body style="font-family: 'Rajdhani', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; color: #0e0e10; background: #f6f5f2; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e1dc; border-radius: 10px; padding: 28px;">
      <p style="font-family: monospace; font-size: 11px; letter-spacing: 0.06em; text-transform: uppercase; color: #2f55ff; margin: 0 0 8px;">Tervanos · Website Inquiry</p>
      <h1 style="font-size: 20px; margin: 0 0 18px;">New Demo / Contact Request</h1>

      <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <tr><td style="padding: 8px 0; color: #6b6a66; width: 150px;">Name</td><td style="padding: 8px 0; font-weight: 600;">{{ $inquiry->name }}</td></tr>
        <tr><td style="padding: 8px 0; color: #6b6a66;">Email</td><td style="padding: 8px 0;"><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></td></tr>
        <tr><td style="padding: 8px 0; color: #6b6a66;">Company</td><td style="padding: 8px 0;">{{ $inquiry->company }}</td></tr>
        <tr><td style="padding: 8px 0; color: #6b6a66;">Phone</td><td style="padding: 8px 0;">{{ $inquiry->phone ?: '—' }}</td></tr>
        <tr><td style="padding: 8px 0; color: #6b6a66;">Team Size</td><td style="padding: 8px 0;">{{ $inquiry->team_size }}</td></tr>
        <tr><td style="padding: 8px 0; color: #6b6a66;">Topic</td><td style="padding: 8px 0;">{{ $inquiry->topic }}</td></tr>
        <tr><td style="padding: 8px 0; color: #6b6a66;">Preferred Slot</td><td style="padding: 8px 0;">{{ $inquiry->preferred_date ?: '—' }} {{ $inquiry->preferred_time ?: '' }}</td></tr>
      </table>

      @if ($inquiry->message)
        <div style="margin-top: 18px; padding: 14px; background: #f6f5f2; border-radius: 8px; font-size: 14px; line-height: 1.55;">
          <strong style="display: block; margin-bottom: 4px; font-size: 12px; color: #6b6a66; text-transform: uppercase;">Message</strong>
          {{ $inquiry->message }}
        </div>
      @endif

      <p style="margin-top: 24px; font-size: 12px; color: #6b6a66;">
        Submitted from tervanos.net · {{ $inquiry->created_at?->toDayDateTimeString() }}
      </p>
    </div>
  </body>
</html>
