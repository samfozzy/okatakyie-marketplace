{{-- Dark-luxury email, table-based for Outlook/Gmail. Matches emails/medaase.blade.php's style. --}}
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#060D1F;font-family:Arial,Helvetica,sans-serif">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#060D1F">
<tr><td align="center" style="padding:32px 16px">
  <table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%">
    <tr><td style="height:3px;background:linear-gradient(90deg,#E91E8C,#FF7A00,#00C853,#2979FF);font-size:0">&nbsp;</td></tr>
    <tr><td style="background:#0E1B3A;padding:36px 32px">
      <div style="text-align:center;margin-bottom:24px">
        <img src="{{ asset('images/crest.png') }}" width="100" alt="Okatakyie" style="margin-bottom:14px">
        <h1 style="color:#D2A442;font-size:24px;margin:0 0 6px">Picked for you this week ✨</h1>
        <p style="color:#A79FC0;font-size:13px;margin:0">Hi {{ $user->name }}, these caught our eye based on what you've been browsing.</p>
      </div>

      @foreach ($picks as $product)
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-top:1px solid #2a1d4d">
        <tr>
          <td width="64" style="padding:14px 0">
            @if ($product->images->first())
              <img src="{{ asset('storage/'.$product->images->first()->path) }}" width="56" height="56" style="border-radius:8px;object-fit:cover" alt="">
            @endif
          </td>
          <td style="padding:14px 0 14px 12px;color:#F7F3E9;font-size:14px">
            <a href="{{ route('product.show', $product->slug) }}" style="color:#F7F3E9;text-decoration:none">{{ $product->name }}</a>
          </td>
          <td style="padding:14px 0;color:#D2A442;font-size:14px;text-align:right">GH₵ {{ number_format($product->price_pesewas / 100, 2) }}</td>
        </tr>
      </table>
      @endforeach

      <div style="text-align:center;margin-top:24px">
        <a href="{{ route('home') }}"
           style="display:inline-block;background:#D2A442;color:#241a00;font-size:13px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;text-decoration:none;padding:15px 34px;border-radius:999px">
          Shop Okatakyie
        </a>
      </div>
    </td></tr>
    <tr><td style="height:3px;background:linear-gradient(90deg,#E91E8C,#FF7A00,#00C853,#2979FF);font-size:0">&nbsp;</td></tr>
    <tr><td style="padding:20px;text-align:center;color:#5e5680;font-size:11px">
      © {{ date('Y') }} Okatakyie.com · Accra, Ghana · Shop with Prestige<br>
      <a href="{{ route('marketing.unsubscribe', $user->id) }}" style="color:#5e5680">Unsubscribe from marketing</a>
    </td></tr>
  </table>
</td></tr>
</table>
</body>
</html>
