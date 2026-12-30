@extends('layouts.dashboard')

@section('title', 'Demo Inquiries')
@section('page_title', 'Website Demo & Contact Inquiries')
@section('page_subtitle', 'Leads submitted via the public /contact page')

@section('content')
  <div class="db-card">
    <div class="db-table-wrap">
      <table class="db-table">
        <thead><tr><th>Contact</th><th>Company &amp; Size</th><th>Topic</th><th>Preferred Slot</th><th>Message</th><th>Received</th><th></th></tr></thead>
        <tbody>
          @forelse ($inquiries as $inq)
            <tr>
              <td>
                <div class="fw-medium">{{ $inq->name }}</div>
                <div class="mono text-muted" style="font-size:11.5px;">{{ $inq->email }} @if($inq->phone) · {{ $inq->phone }} @endif</div>
              </td>
              <td>
                <div>{{ $inq->company }}</div>
                <div class="mono text-muted" style="font-size:11.5px;">{{ $inq->team_size }} people</div>
              </td>
              <td><span class="db-badge db-badge--accent">{{ $inq->topic }}</span></td>
              <td class="mono" style="font-size:12px;">{{ $inq->preferred_date ?? '—' }} {{ $inq->preferred_time ?? '' }}</td>
              <td style="max-width:260px;font-size:13px;">{{ $inq->message ?: '—' }}</td>
              <td class="mono text-muted" style="font-size:11.5px;">{{ $inq->created_at?->format('Y-m-d H:i') }}</td>
              <td class="text-end">
                <form action="{{ route('dashboard.inquiries.destroy', $inq) }}" method="POST" onsubmit="return confirm('Delete this inquiry?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="db-btn db-btn--danger db-btn--sm"><i class="ri-delete-bin-line"></i></button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No inquiries submitted yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($inquiries->hasPages())<div class="p-3 border-top">{{ $inquiries->links() }}</div>@endif
  </div>
@endsection
