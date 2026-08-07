{{-- Dark-luxury email, table-based for Outlook/Gmail. Matches emails/medaase.blade.php's style. --}}
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#060D1F;font-family:Arial,Helvetica,sans-serif">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#060D1F">
<tr><td align="center" style="padding:32px 16px">
  <table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%">
    <tr><td style="height:3px;background:linear-gradient(90deg,#E91E8C,#FF7A00,#00C853,#2979FF);font-size:0">&nbsp;</td></tr>
    <tr><td style="background:#0E1B3A;padding:36px 32px;text-align:center">
      <img src="{{ asset('images/crest.png') }}" width="100" alt="Okatakyie" style="margin-bottom:18px">
      <h1 style="color:#D2A442;font-size:24px;margin:0 0 8px">Enjoying your order?</h1>
      <p style="color:#F7F3E9;font-size:16px;margin:0 0 4px">
        Order <b style="color:#D2A442">{{ $order->number }}</b> was marked delivered.
      </p>
      <p style="color:#A79FC0;font-size:13px;margin:0 0 24px;max-width:420px;margin-left:auto;margin-right:auto">
        Confirm receipt to release payment to your vendor right away — or if
        something's wrong, open a dispute and we'll step in.
        @if ($order->escrow_release_due_at)
          Without either, it releases automatically
          {{ $order->escrow_release_due_at->diffForHumans() }}.
        @endif
      </p>
      <a href="{{ route('account.orders.show', $order) }}"
         style="display:inline-block;background:#D2A442;color:#241a00;font-size:13px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;text-decoration:none;padding:15px 34px;border-radius:999px">
        Confirm or Report an Issue
      </a>
    </td></tr>
    <tr><td style="height:3px;background:linear-gradient(90deg,#E91E8C,#FF7A00,#00C853,#2979FF);font-size:0">&nbsp;</td></tr>
    <tr><td style="padding:20px;text-align:center;color:#5e5680;font-size:11px">
      © {{ date('Y') }} Okatakyie.com · Accra, Ghana · Shop with Prestige
    </td></tr>
  </table>
</td></tr>
</table>
</body>
</html>
