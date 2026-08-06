@extends('layouts.admin')
@section('title', 'Conversation')

@section('content')
<div class="topbar">
  <div>
    <h1>{{ $conversation->customer->name ?? __('Customer') }} ↔ {{ $conversation->vendorProfile->shop_name ?? __('Vendor') }}</h1>
    <div class="sub">
      @if ($conversation->order)
        #{{ $conversation->order->number }}
        @if ($conversation->order->dispute)
          <span style="color:var(--magenta)">⚠ {{ __('Dispute open') }}</span>
        @endif
      @endif
    </div>
  </div>
  <div class="ava"><a href="{{ route('admin.chats.index') }}" class="btn btn-ghost mini">{{ __('← All Conversations') }}</a></div>
</div>

<div class="panelbox reveal" style="background:var(--void);border-color:rgba(233,30,140,.35)">
  @if ($messages->isEmpty())
    <p style="color:var(--muted);padding:14px 0">{{ __('No messages in this conversation yet.') }}</p>
  @else
    <div style="font-size:13px;color:var(--muted);line-height:2">
      @foreach ($messages as $message)
        <div>
          @if ($message->kind === 'system')
            ⚙ <i>{{ __('System') }}: {{ $message->body }}</i>
          @else
            {{ $message->sender_id === $conversation->customer_id ? '🟡' : '🟣' }}
            <b style="color:var(--ivory)">{{ $message->sender->name ?? __('Unknown') }}:</b>
            "{{ $message->body }}"
          @endif
          <span style="color:var(--muted);font-size:11px;margin-left:6px">{{ $message->created_at->format('j M, H:i') }}</span>
        </div>
      @endforeach
    </div>
  @endif

  @if ($conversation->order?->dispute && $conversation->order->dispute->status === 'open')
    <div style="display:flex;gap:8px;margin-top:16px">
      <form method="POST" action="{{ route('admin.disputes.release', $conversation->order->dispute) }}" onsubmit="return promptNote(this)">
        @csrf
        <input type="hidden" name="note" class="note-input">
        <button type="submit" class="qbtn" style="border-color:#D2A442;color:#D2A442">{{ __('Resolve → Release') }}</button>
      </form>
      <form method="POST" action="{{ route('admin.disputes.refund', $conversation->order->dispute) }}" onsubmit="return promptNote(this)">
        @csrf
        <input type="hidden" name="note" class="note-input">
        <button type="submit" class="qbtn" style="border-color:var(--green);color:var(--green)">{{ __('Resolve → Refund') }}</button>
      </form>
    </div>
  @endif

  <div style="font-size:11px;color:var(--muted);margin-top:10px">{{ __('Read-only access · every admin view is audit-logged · disclosed in the Privacy Policy') }}</div>
</div>

@push('scripts')
<script>
function promptNote(form) {
  const note = prompt('{{ __('Resolution note (required):') }}');
  if (!note) return false;
  form.querySelector('.note-input').value = note;
  return true;
}
</script>
@endpush
@endsection
