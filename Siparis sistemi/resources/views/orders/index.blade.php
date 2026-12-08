<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sipariş Yönetimi</title>
<style>
:root{--ink:#1d2b36;--paper:#f7f8f6;--line:#d9ded8;--accent:#0f766e}
*{box-sizing:border-box}
body{margin:0;font:16px/1.5 Georgia,serif;color:var(--ink);background:var(--paper)}
main{max-width:980px;margin:0 auto;padding:32px 20px}
h1{font-size:2rem;margin:0 0 4px} h2{font-size:1.2rem;margin:32px 0 12px}
p.sub{margin:0;color:#52616b}
form.new{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;background:#fff;border:1px solid var(--line);padding:16px}
label{display:flex;flex-direction:column;font-size:.9rem;gap:4px}
input,select{font:inherit;padding:8px;border:1px solid var(--line);background:var(--paper)}
button{font:inherit;padding:8px 14px;border:1px solid var(--ink);background:var(--ink);color:#fff;cursor:pointer}
button.ghost{background:transparent;color:var(--ink)}
button:focus-visible,input:focus-visible,select:focus-visible{outline:3px solid var(--accent);outline-offset:2px}
.msg{padding:10px 14px;margin:16px 0;border-left:4px solid var(--accent);background:#e3f1ef}
.err{border-color:#b42318;background:#fbe9e7}
.stats{display:flex;flex-wrap:wrap;gap:8px;margin:20px 0 0}.stats span{border:1px solid var(--line);background:#fff;padding:4px 12px;font-size:.9rem}
.table{overflow-x:auto}
table{width:100%;border-collapse:collapse;background:#fff}
th,td{text-align:left;padding:10px;border-bottom:1px solid var(--line);vertical-align:middle}
.badge{padding:2px 10px;border:1px solid currentColor;font-size:.85rem;white-space:nowrap}
.pending{color:#9a6700}.paid{color:#0f766e}.shipped{color:#1d4ed8}.delivered{color:#166534}.cancelled{color:#b42318}
td form{display:inline}
</style>
</head>
<body>
<main>
<h1>Sipariş Yönetimi</h1>
<p><a href="/">Mağazaya git</a> · <a href="/admin/products">Ürünleri yönet</a> · <a href="/admin/coupons">Kuponlar</a></p>
<p class="sub">Strategy, State ve Observer desenleriyle çalışan örnek Laravel uygulaması</p>

@if(session('ok'))<div class="msg">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="msg err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

<div class="stats">@foreach($labels as $k => $l)<span>{{ $l }}: <strong>{{ $counts[$k] ?? 0 }}</strong></span>@endforeach</div>

<h2>Siparişler</h2>
<div class="table">
<table>
<thead><tr><th>No</th><th>Müşteri</th><th>Ürünler</th><th>Tutar</th><th>Ödeme</th><th>Durum</th><th>İşlem</th></tr></thead>
<tbody>
@forelse($orders as $o)
@php($state = $o->state())
<tr>
<td><a href="/orders/{{ $o->id }}">#{{ $o->id }}</a></td>
<td>{{ $o->customer_name }}</td>
<td>{{ $o->items->sum('quantity') }} adet</td>
<td>{{ number_format($o->amount, 2, ',', '.') }} TL</td>
<td>{{ $methods[$o->payment_method] ?? $o->payment_method }}@if($o->payment_reference)<br><small>{{ $o->payment_reference }}</small>@endif</td>
<td><span class="badge {{ $o->status }}">{{ $labels[$o->status] }}</span></td>
<td>
@forelse($state->allowedActions() as $a)
<form method="POST" action="/orders/{{ $o->id }}/{{ $a }}">@csrf
<button class="{{ $a === 'cancel' ? 'ghost' : '' }}">{{ ['pay'=>'Öde','ship'=>'Kargola','deliver'=>'Teslim et','cancel'=>'İptal et'][$a] }}</button></form>
@empty — @endforelse
</td>
</tr>
@empty
<tr><td colspan="7">Henüz sipariş yok. Mağazadan ilk siparişi oluştur.</td></tr>
@endforelse
</tbody>
</table>
</div>
</main>
</body>
</html>
