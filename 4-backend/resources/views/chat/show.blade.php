<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $conversation->product->name ?? 'Conversation' }} — Okatakyie</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Manrope:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
<style>
:root{--void:#060D1F;--nebula:#0E1B3A;--gold:#D2A442;--gold-soft:#F9E9A2;--magenta:#E91E8C;
--green:#00C853;--blue:#2979FF;--glow:#6B9BE8;--ivory:#F7F3E9;--muted:#A79FC0;
--body:'Manrope',sans-serif;--num:'Space Grotesk',monospace}
*{margin:0;padding:0;box-sizing:border-box}
body{background:var(--void);color:var(--ivory);font-family:var(--body)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;font-family:var(--num);font-weight:700;
font-size:13px;padding:10px 18px;border-radius:999px;border:1px solid rgba(255,255,255,.2);color:var(--ivory);text-decoration:none;cursor:pointer}
.btn-gold{background:linear-gradient(135deg,var(--gold-soft),var(--gold));color:#241a00;border:0}
</style>
<style>

:root{--void:#060D1F;--nebula:#0E1B3A;--nebula-2:#241543;--gold:#D2A442;--gold-soft:#F9E9A2;
--magenta:#E91E8C;--orange:#FF7A00;--green:#00C853;--blue:#2979FF;--glow:#6B9BE8;--ivory:#F7F3E9;--muted:#A79FC0;
--disp:'Unbounded',sans-serif;--body:'Manrope',sans-serif;--num:'Space Grotesk',monospace;
--spectrum:linear-gradient(90deg,var(--magenta),var(--orange),var(--green),var(--blue),var(--magenta))}
*{margin:0;padding:0;box-sizing:border-box}
body{background:var(--void);color:var(--ivory);font-family:var(--body);line-height:1.6;overflow-x:hidden}
body::before{content:"";position:fixed;inset:0;pointer-events:none;z-index:0;
background:radial-gradient(900px 500px at 85% -10%,rgba(107,155,232,.14),transparent 60%),
radial-gradient(700px 420px at -10% 40%,rgba(41,121,255,.10),transparent 60%),
radial-gradient(800px 600px at 60% 110%,rgba(210,164,66,.07),transparent 60%)}
main,header,footer{position:relative;z-index:1}

::selection{background:var(--gold);color:var(--void)}
::-webkit-scrollbar{width:10px}::-webkit-scrollbar-track{background:var(--void)}
::-webkit-scrollbar-thumb{background:linear-gradient(180deg,var(--gold),#7A5410);border-radius:8px;border:2px solid var(--void)}
::-webkit-scrollbar-thumb:hover{background:linear-gradient(180deg,var(--magenta),var(--orange),var(--green),var(--blue))}
a{color:inherit;text-decoration:none}
.wrap{max-width:1280px;margin:0 auto;padding:0 24px}
.hairline{height:2px;background:var(--spectrum);background-size:300% 100%;animation:spec 20s linear infinite}
@keyframes spec{to{background-position:300% 0}}
.announce{background:#040A18;font-family:var(--num);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--gold-soft);text-align:center;padding:9px 16px}
.announce b{color:var(--ivory)}
header{position:sticky;top:0;z-index:50;background:rgba(6,13,31,.82);backdrop-filter:blur(14px);border-bottom:1px solid rgba(210,164,66,.15)}
.nav{display:flex;align-items:center;gap:28px;height:72px}
.logo{display:flex;align-items:center;gap:12px}
.logo-word{font-family:'Cinzel',serif;font-weight:800;font-size:19px;letter-spacing:.1em;background:linear-gradient(180deg,#FDF9CB 0%,#F9E9A2 28%,#D2A442 58%,#A47621 82%,#603C08 100%);-webkit-background-clip:text;background-clip:text;color:transparent}
.logo-word small{display:block;font-family:'Cinzel',serif;font-weight:600;font-size:9px;letter-spacing:.4em;color:#D2A442;-webkit-text-fill-color:#D2A442;text-transform:uppercase;margin-top:2px}
.menu{display:flex;gap:26px;font-size:14px;font-weight:600;color:var(--muted)}
.menu a{position:relative;padding:6px 0;transition:color .25s}
.menu a:hover{color:var(--ivory)}
.menu a::after{content:"";position:absolute;left:0;bottom:0;width:0;height:2px;background:var(--spectrum);transition:width .3s}
.menu a:hover::after{width:100%}
.icons{display:flex;gap:8px;margin-left:auto}
.icon-btn{position:relative;width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:var(--nebula);border:1px solid rgba(107,155,232,.18);cursor:pointer;transition:.3s;color:var(--ivory)}
.icon-btn:hover{border-color:var(--gold);box-shadow:0 0 16px rgba(210,164,66,.45)}
.badge{position:absolute;top:-5px;right:-5px;background:var(--magenta);font-family:var(--num);font-size:10px;font-weight:700;min-width:17px;height:17px;border-radius:9px;display:grid;place-items:center;box-shadow:0 0 10px rgba(233,30,140,.7)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;font-family:var(--num);font-weight:700;font-size:13px;letter-spacing:.12em;text-transform:uppercase;padding:15px 30px;border-radius:999px;border:1px solid transparent;cursor:pointer;transition:.3s}
.btn-gold{background:linear-gradient(135deg,var(--gold-soft),var(--gold));color:#241a00}
.btn-gold:hover{box-shadow:0 0 26px rgba(210,164,66,.75),0 0 60px rgba(210,164,66,.3);transform:translateY(-2px)}
.btn-ghost{background:transparent;color:var(--ivory);border-color:rgba(107,155,232,.4)}
.btn-ghost:hover{border-color:var(--glow);box-shadow:0 0 22px rgba(107,155,232,.5)}
.eyebrow{font-family:var(--num);font-size:12px;letter-spacing:.36em;text-transform:uppercase;color:var(--gold);margin-bottom:14px}
.crumbs{font-family:var(--num);font-size:12px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);padding:22px 0 0}
.crumbs a:hover{color:var(--gold)}
.price{font-family:var(--num);font-weight:700;color:var(--gold)}
.stars{color:var(--orange);letter-spacing:1.5px}
.tag{font-family:var(--num);font-size:10.5px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;padding:5px 11px;border-radius:999px}
.tag-hot{background:var(--magenta);box-shadow:0 0 14px rgba(233,30,140,.7)}
.tag-esc{background:rgba(0,200,83,.18);color:var(--green);border:1px solid rgba(0,200,83,.5)}
.card{position:relative;background:var(--nebula);border-radius:18px;overflow:hidden;border:1px solid rgba(107,155,232,.14);transition:transform .35s,box-shadow .35s}
.card::before{content:"";position:absolute;top:0;left:0;right:0;height:2px;background:var(--spectrum);background-size:300% 100%;animation:spec 20s linear infinite;z-index:2}
.card:hover{transform:translateY(-5px);box-shadow:0 14px 40px rgba(0,0,0,.5),0 0 24px rgba(107,155,232,.28)}
.thumb{height:190px;display:grid;place-items:center;position:relative}
.thumb svg{width:70px;height:70px;filter:drop-shadow(0 0 14px rgba(210,164,66,.5))}
.cbody{padding:16px 18px 20px}
.cbody .vendor{font-family:var(--num);font-size:10.5px;letter-spacing:.16em;text-transform:uppercase;color:var(--muted)}
.cbody h3{font-size:15px;font-weight:700;margin:6px 0 10px;line-height:1.35}
footer{background:#040A18;padding:40px 0 26px;margin-top:60px}
.copy{color:#5e5680;font-family:var(--num);font-size:11.5px;letter-spacing:.14em;text-transform:uppercase;text-align:center}
.reveal{opacity:0;transform:translateY(22px);transition:opacity .7s,transform .7s}
.reveal.in{opacity:1;transform:none}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}}
@media(max-width:1020px){.menu{display:none}}

.chatapp{display:grid;grid-template-columns:320px 1fr;height:calc(100vh - 0px);position:relative;z-index:1}
.clist{background:#040A18;border-right:1px solid rgba(210,164,66,.18);padding:20px 14px;overflow-y:auto}
.csearch{width:100%;background:var(--nebula);border:1px solid rgba(107,155,232,.22);border-radius:999px;color:var(--ivory);font-family:var(--body);font-size:13px;padding:10px 16px;outline:0;margin-bottom:12px}
.conv{display:flex;gap:12px;align-items:center;padding:12px 10px;border-radius:14px;cursor:pointer;transition:.25s;border:1px solid transparent}
.conv:hover{background:rgba(107,155,232,.07)}
.conv.on{background:rgba(210,164,66,.08);border-color:rgba(210,164,66,.35)}
.vava{width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,var(--gold-soft),var(--gold));color:#241a00;font-family:var(--num);font-weight:700;font-size:13px;display:grid;place-items:center;flex-shrink:0}
.cmeta{flex:1;min-width:0}
.cmeta b{font-size:13.5px;display:block}
.cmeta span{font-size:12px;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block}
.cend{text-align:right}
.cend i{font-style:normal;font-family:var(--num);font-size:10.5px;color:var(--muted);display:block}
.cend em{font-style:normal;display:inline-grid;place-items:center;background:var(--magenta);font-family:var(--num);font-size:10px;font-weight:700;min-width:17px;height:17px;border-radius:9px;margin-top:4px;box-shadow:0 0 10px rgba(233,30,140,.7)}
.thread{display:flex;flex-direction:column;min-width:0}
.thead{display:flex;align-items:center;gap:12px;padding:14px 22px;border-bottom:1px solid rgba(107,155,232,.14);background:rgba(6,13,31,.7);backdrop-filter:blur(10px)}
.icon-btn{width:38px;height:38px;border-radius:11px;display:grid;place-items:center;background:var(--nebula);border:1px solid rgba(107,155,232,.18);cursor:pointer;color:var(--ivory);transition:.3s}
.icon-btn:hover{border-color:var(--gold);box-shadow:0 0 14px rgba(210,164,66,.4)}
.pinp{display:flex;align-items:center;gap:12px;margin:14px 22px 0;background:var(--nebula);border:1px solid rgba(210,164,66,.4);border-radius:14px;padding:10px 14px;position:relative;overflow:hidden}
.pinp::before{content:"";position:absolute;top:0;left:0;right:0;height:2px;background:var(--spectrum);background-size:300% 100%;animation:spec 20s linear infinite}
.pthumb{width:48px;height:48px;border-radius:10px;display:grid;place-items:center;background:radial-gradient(80px 50px at 50% 45%,rgba(210,164,66,.5),transparent 70%),#0E1B3A;flex-shrink:0}
.msgs{flex:1;overflow-y:auto;padding:20px 22px;display:flex;flex-direction:column;gap:12px}
.sys{align-self:center;font-family:var(--num);font-size:11px;letter-spacing:.06em;color:var(--glow);background:rgba(107,155,232,.1);border:1px solid rgba(107,155,232,.3);border-radius:999px;padding:6px 16px;text-align:center}
.m{max-width:68%;display:flex;flex-direction:column}
.m i{font-style:normal;font-family:var(--num);font-size:10px;color:var(--muted);margin-top:4px}
.m.them{align-self:flex-start}
.m.me{align-self:flex-end;align-items:flex-end}
.bub{padding:12px 16px;border-radius:16px;font-size:14px;line-height:1.5}
.them .bub{background:var(--nebula);border:1px solid rgba(107,155,232,.2);border-bottom-left-radius:4px}
.me .bub{background:linear-gradient(135deg,rgba(210,164,66,.25),rgba(210,164,66,.12));border:1px solid rgba(210,164,66,.45);border-bottom-right-radius:4px;box-shadow:0 0 14px rgba(210,164,66,.15)}
.mask{background:rgba(233,30,140,.2);border:1px solid rgba(233,30,140,.5);color:var(--magenta);font-family:var(--num);font-size:10.5px;border-radius:6px;padding:2px 8px;margin-left:4px}
.qreps{display:flex;gap:8px;padding:10px 22px 0;flex-wrap:wrap}
.qr{font-family:var(--num);font-size:11.5px;padding:8px 15px;border-radius:999px;background:var(--nebula);border:1px solid rgba(107,155,232,.25);color:var(--muted);cursor:pointer;transition:.3s}
.qr:hover{color:var(--gold);border-color:var(--gold);box-shadow:0 0 12px rgba(210,164,66,.35)}
.ibar{display:flex;gap:10px;align-items:center;padding:14px 22px 18px}
.ibar input{flex:1;background:var(--nebula);border:1px solid rgba(107,155,232,.25);border-radius:999px;color:var(--ivory);font-family:var(--body);font-size:14px;padding:13px 20px;outline:0;transition:.3s}
.ibar input:focus{border-color:var(--glow);box-shadow:0 0 16px rgba(107,155,232,.35)}
@media(max-width:900px){.chatapp{grid-template-columns:1fr}.clist{display:none}.m{max-width:84%}}

</style>
</head>
<body><div class="chatapp">
<aside class="clist">
  <div class="brand" style="display:flex;align-items:center;gap:10px;padding:0 6px 16px;border-bottom:1px solid rgba(107,155,232,.12);margin-bottom:12px">
    <img src="{{ asset('images/crest.png') }}" alt="crest" style="height:34px;width:auto">
    <span><b style="font-family:'Cinzel',serif;font-weight:800;font-size:13px;color:var(--gold)">{{ __('MY MESSAGES') }}</b></span>
  </div>
  <a href="{{ route('chat.index') }}" class="btn" style="width:100%;margin-bottom:14px">← {{ __('All Conversations') }}</a>
</aside>

<div class="thread">
  @php($isVendorViewer = auth()->user()->isVendor())
  @php($otherName = $isVendorViewer ? ($conversation->customer->name ?? __('Customer')) : ($conversation->vendorProfile->shop_name ?? __('Vendor')))
  <div class="thead">
    <div class="vava">{{ strtoupper(substr($otherName, 0, 2)) }}</div>
    <b>{{ $otherName }}</b>
  </div>

  @if ($conversation->product)
    <div class="pinp">
      @if ($conversation->product->images->first())
        <div class="pthumb"><img src="{{ asset('storage/'.$conversation->product->images->first()->path) }}" style="width:34px;height:34px;object-fit:cover;border-radius:6px"></div>
      @endif
      <div style="flex:1"><b style="font-size:13px">{{ $conversation->product->name }}</b>
        @if ($conversation->order)
          <div style="font-size:11.5px;color:var(--muted)">{{ __('Order') }} #{{ $conversation->order->number }} · 🛡 {{ ucfirst(str_replace('_',' ',$conversation->order->status)) }}</div>
        @endif
      </div>
      @if ($conversation->order)
        <a href="{{ route('account.orders.show', $conversation->order) }}" class="btn" style="padding:8px 14px;font-size:11px">{{ __('View Order') }}</a>
      @endif
    </div>
  @endif

  <div class="msgs" id="msgs">
    @foreach ($conversation->messages as $message)
      @if ($message->kind === 'system')
        <div class="sys">{{ $message->body }} · {{ $message->created_at->format('H:i') }}</div>
      @else
        <div class="m {{ $message->sender_id === auth()->id() ? 'me' : 'them' }}">
          <div class="bub">{{ $message->body }}</div><i>{{ $message->created_at->format('H:i') }}</i>
        </div>
      @endif
    @endforeach
  </div>

  <div class="ibar">
    <form id="sendForm" style="display:flex;gap:10px;flex:1">
      <input type="text" id="msgInput" placeholder="{{ __('Type a message…') }}" maxlength="4000" required
        style="flex:1;background:var(--nebula);border:1px solid rgba(107,155,232,.25);border-radius:999px;color:var(--ivory);padding:12px 18px;outline:0">
      <button type="submit" class="btn btn-gold">{{ __('Send') }}</button>
    </form>
  </div>
</div>
</div>

<script>
const CSRF = @json(csrf_token());
const MSGS = document.getElementById('msgs');
const ME = @json(auth()->id());

function bubble(m) {
  if (m.kind === 'system') {
    return '<div class="sys">' + m.body + ' · ' + new Date(m.created_at).toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'}) + '</div>';
  }
  const mine = m.sender_id === ME;
  return '<div class="m ' + (mine ? 'me' : 'them') + '"><div class="bub">' + m.body + '</div><i>' +
    new Date(m.created_at).toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'}) + '</i></div>';
}

document.getElementById('sendForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const input = document.getElementById('msgInput');
  const body = input.value.trim();
  if (!body) return;
  input.value = '';

  const res = await fetch('{{ route('chat.send', $conversation) }}', {
    method: 'POST',
    headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json'},
    body: JSON.stringify({ body: body })
  });
  const r = await res.json().catch(() => ({}));
  if (r.message) {
    MSGS.insertAdjacentHTML('beforeend', bubble(r.message));
    MSGS.scrollTop = MSGS.scrollHeight;
  }
});

MSGS.scrollTop = MSGS.scrollHeight;
</script>
</body>
</html>
