@extends('layouts.shop')
@section('title', 'Siparişlerim')
@section('content')
<h1>Siparişlerim</h1>
@forelse($orders as $o)
@php($actions = $o->state()->allowedActions())
<div class="box" style="margin-bottom:16px">
<div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px">
<strong>Sipariş #{{ $o->id }}</strong><span>{{ $labels[$o->status] }}</span>
</div>
<div class="muted">{{ $o->created_at->format('d.m.Y H:i') }}</div>
<ul>@foreach($o->items as $i)<li>{{ $i->quantity }} × {{ $i->name }}</li>@endforeach</ul>
<p>Toplam: <strong>{{ number_format($o->amount, 2, ',', '.') }} TL</strong>@if($o->discount > 0) (kupon {{ $o->coupon_code }}: -{{ number_format($o->discount, 2, ',', '.') }} TL)@endif</p>
<details><summary>Durum geçmişi</summary>
<ul>@foreach($o->histories as $h)<li>{{ $h->from_status ? $labels[$h->from_status].' → ' : '' }}{{ $labels[$h->to_status] }} <span class="muted">({{ $h->created_at->format('d.m.Y H:i') }})</span></li>@endforeach</ul>
</details>
<div style="display:flex;gap:8px;margin-top:8px">
@if(in_array('pay', $actions))<form method="POST" action="/account/orders/{{ $o->id }}/pay">@csrf<button>Şimdi öde</button></form>@endif
@if(in_array('cancel', $actions))<form method="POST" action="/account/orders/{{ $o->id }}/cancel" onsubmit="return confirm('Sipariş iptal edilsin mi?')">@csrf<button class="ghost">İptal et</button></form>@endif
</div>
</div>
@empty
<p>Henüz siparişin yok. <a href="/">Alışverişe başla</a></p>
@endforelse
@endsection
