@extends('layouts.shop')
@section('title', 'Sipariş alındı')
@section('content')
<h1>Siparişin alındı</h1>
<div class="box">
<p>Sipariş no: <strong>#{{ $order->id }}</strong>. Onay e-postası {{ $order->customer_email }} adresine gönderildi.</p>
<ul>@foreach($order->items as $i)<li>{{ $i->quantity }} × {{ $i->name }}</li>@endforeach</ul>
<p>Kargo: {{ number_format($order->shipping_cost, 2, ',', '.') }} TL<br>
@if($order->discount > 0)İndirim ({{ $order->coupon_code }}): -{{ number_format($order->discount, 2, ',', '.') }} TL<br>@endif
Toplam: <strong>{{ number_format($order->amount, 2, ',', '.') }} TL</strong></p>
<p><a href="/account/orders">Siparişlerim</a> sayfasından durumunu takip edebilirsin.</p>
<a class="btn" href="/">Alışverişe devam et</a>
</div>
@endsection
