{{-- Dark-luxury email, table-based for Outlook/Gmail. Spectrum hairline + gold CTA. --}}
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#060D1F;font-family:Arial,Helvetica,sans-serif">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#060D1F">
<tr><td align="center" style="padding:32px 16px">
  <table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%">
    <tr><td style="height:3px;background:linear-gradient(90deg,#E91E8C,#FF7A00,#00C853,#2979FF);font-size:0">&nbsp;</td></tr>
    <tr><td style="background:#0E1B3A;padding:36px 32px;text-align:center">
      <img src="{{ asset('images/crest.png') }}" width="120" alt="Okatakyie" style="margin-bottom:18px">
      <h1 style="color:#D2A442;font-size:30px;margin:0 0 8px">Medaase!</h1>
      <p style="color:#F7F3E9;font-size:16px;margin:0 0 4px">Thank you — your order is confirmed.</p>
      <p style="color:#A79FC0;font-size:13px;margin:0 0 24px">
        Order <b style="color:#D2A442">{{ $order->number }}</b> · {{ $order->totalCedis() }}<br>
        🛡 Held safely in escrow — vendors are paid only when you confirm receipt.
      </p>

      @foreach ($order->children->flatMap->items as $item)
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-top:1px solid #2a1d4d">
        <tr>
          <td style="padding:12px 0;color:#F7F3E9;font-size:14px;text-align:left">{{ $item->name }} × {{ $item->qty }}</td>
          <td style="padding:12px 0;color:#D2A442;font-size:14px;text-align:right">GH₵ {{ number_format($item->line_total_pesewas / 100, 2) }}</td>
        </tr>
      </table>
      @endforeach

      <a href="{{ route('account.orders.show', $order) }}"
         style="display:inline-block;margin-top:24px;background:#D2A442;color:#241a00;font-size:13px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;text-decoration:none;padding:15px 34px;border-radius:999px">
        Track My Order
      </a>
    </td></tr>
    <tr><td style="height:3px;background:linear-gradient(90deg,#E91E8C,#FF7A00,#00C853,#2979FF);font-size:0">&nbsp;</td></tr>
    <tr><td style="padding:20px;text-align:center;color:#5e5680;font-size:11px">
      © {{ date('Y') }} Okatakyie.com · Accra, Ghana · Shop with Prestige<br>
      <a href="{{ route('marketing.unsubscribe', $order->user_id) }}" style="color:#5e5680">Unsubscribe from marketing</a>
    </td></tr>
  </table>
</td></tr>
</table>
</body>
</html>
