<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sipariş #{{ $order->id }}</title>
<style>
:root{--ink:#1d2b36;--paper:#f7f8f6;--line:#d9ded8;--accent:#0f766e}
*{box-sizing:border-box}
body{margin:0;font:16px/1.5 Georgia,serif;color:var(--ink);background:var(--paper)}
main{max-width:720px;margin:0 auto;padding:32px 20px}
h1{margin:8px 0 16px} h2{font-size:1.2rem;margin:28px 0 10px}
dl{display:grid;grid-template-columns:140px 1fr;gap:6px 12px;background:#fff;border:1px solid var(--line);padding:16px;margin:0}
dt{color:#52616b} dd{margin:0}
button{font:inherit;padding:8px 14px;border:1px solid var(--ink);background:var(--ink);color:#fff;cursor:pointer}
button.ghost{background:transparent;color:var(--ink)}
button:focus-visible,a:focus-visible{outline:3px solid var(--accent);outline-offset:2px}
form{display:inline}
.msg{padding:10px 14px;margin:16px 0;border-left:4px solid var(--accent);background:#e3f1ef}
.err{border-color:#b42318;background:#fbe9e7}
ol{list-style:none;margin:0;padding:0;border-left:2px solid var(--line)}
li{padding:6px 0 6px 16px}
li small{color:#52616b;display:block}
</style>
</head>
<body>
<main>
<a href="/orders">Siparişlere dön</a>
<h1>Sipariş #{{ $order->id }}</h1>

@if(session('ok'))<div class="msg">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="msg err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

<dl>
<dt>Müşteri</dt><dd>{{ $order->customer_name }} ({{ $order->customer_email }})</dd>
<dt>Adres</dt><dd>{{ $order->address }}</dd>
<dt>Kargo</dt><dd>{{ app(\App\Patterns\Strategy\ShippingService::class)->all()[$order->shipping_method]->label() }} ({{ number_format($order->shipping_cost, 2, ',', '.') }} TL)</dd>
<dt>Tutar</dt><dd>{{ number_format($order->amount, 2, ',', '.') }} TL</dd>
@if($order->discount > 0)<dt>İndirim</dt><dd>-{{ number_format($order->discount, 2, ',', '.') }} TL ({{ $order->coupon_code }})</dd>@endif
<dt>Ödeme yöntemi</dt><dd>{{ $methods[$order->payment_method] ?? $order->payment_method }}</dd>
<dt>Ödeme referansı</dt><dd>{{ $order->payment_reference ?? 'Henüz ödenmedi' }}</dd>
<dt>Durum</dt><dd><strong>{{ $labels[$order->status] }}</strong></dd>
</dl>

<h2>Ürünler</h2>
<ul>@foreach($order->items as $i)<li>{{ $i->quantity }} × {{ $i->name }} ({{ number_format($i->price, 2, ',', '.') }} TL)</li>@endforeach</ul>

<h2>İşlemler</h2>
@forelse($order->state()->allowedActions() as $a)
<form method="POST" action="/orders/{{ $order->id }}/{{ $a }}">@csrf
<button class="{{ $a === 'cancel' ? 'ghost' : '' }}">{{ ['pay'=>'Öde','ship'=>'Kargola','deliver'=>'Teslim et','cancel'=>'İptal et'][$a] }}</button></form>
@empty
<p>Bu sipariş kapandı, yeni işlem yapılamaz.</p>
@endforelse

<h2>Durum geçmişi</h2>
<ol>
@foreach($order->histories as $h)
<li>{{ $h->from_status ? $labels[$h->from_status].' → ' : 'Oluşturuldu: ' }}{{ $labels[$h->to_status] }}<small>{{ $h->created_at->format('d.m.Y H:i') }}</small></li>
@endforeach
</ol>
</main>
</body>
</html>
