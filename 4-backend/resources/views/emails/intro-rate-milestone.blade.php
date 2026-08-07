{{-- Dark-luxury email, table-based for Outlook/Gmail. Matches emails/medaase.blade.php's style. --}}
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#060D1F;font-family:Arial,Helvetica,sans-serif">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#060D1F">
<tr><td align="center" style="padding:32px 16px">
  <table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%">
    <tr><td style="height:3px;background:linear-gradient(90deg,#E91E8C,#FF7A00,#00C853,#2979FF);font-size:0">&nbsp;</td></tr>
    <tr><td style="background:#0E1B3A;padding:36px 32px;text-align:center">
      <img src="{{ asset('images/crest.png') }}" width="120" alt="Okatakyie" style="margin-bottom:18px">
      <h1 style="color:#D2A442;font-size:26px;margin:0 0 8px">🏆 Founding Vendor Milestone</h1>
      @php($remaining = $threshold - $released)
      <p style="color:#F7F3E9;font-size:16px;margin:0 0 4px">
        Your introductory 10% commission rate is running out.
      </p>
      <p style="color:#A79FC0;font-size:13px;margin:0 0 24px">
        {{ $released }} of {{ $threshold }} platform-wide released orders used —
        <b style="color:#D2A442">{{ $remaining }}</b> {{ \Illuminate\Support\Str::plural('order', $remaining) }} remaining
        before the standard commission rate applies.
      </p>
      <a href="{{ route('vendor.dashboard') }}"
         style="display:inline-block;background:#D2A442;color:#241a00;font-size:13px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;text-decoration:none;padding:15px 34px;border-radius:999px">
        View My Dashboard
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
