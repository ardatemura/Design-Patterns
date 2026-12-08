@extends('layouts.shop')
@section('title', 'Ödeme')
@section('content')
<h1>Siparişi tamamla</h1>
<form method="POST" action="/checkout" class="cols">
@csrf
<div class="box">
<div class="field"><label for="n">Ad soyad</label><input id="n" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required></div>
<div class="field"><label for="e">E-posta</label><input id="e" type="email" name="customer_email" value="{{ old('customer_email', auth()->user()->email) }}" required></div>
<div class="field"><label for="a">Teslimat adresi</label><textarea id="a" name="address" rows="3" required>{{ old('address') }}</textarea></div>
<strong>Kargo yöntemi</strong>
@foreach($shipping as $key => $s)
<label class="opt"><input type="radio" name="shipping_method" value="{{ $key }}" @checked(old('shipping_method', 'standard') === $key)>
{{ $s->label() }}, {{ $s->eta() }}: {{ $s->cost($subtotal) > 0 ? number_format($s->cost($subtotal), 2, ',', '.').' TL' : 'Ücretsiz' }}</label>
@endforeach
<div class="field" style="margin-top:12px"><label for="p">Ödeme yöntemi</label>
<select id="p" name="payment_method">@foreach($payments as $k => $l)<option value="{{ $k }}" @selected(old('payment_method') === $k)>{{ $l }}</option>@endforeach</select></div>
</div>
<div class="box">
<strong>Sipariş özeti</strong>
@foreach($items as $i)<div class="muted">{{ $i->qty }} × {{ $i->product->name }}</div>@endforeach
<p>Ara toplam: <strong>{{ number_format($subtotal, 2, ',', '.') }} TL</strong></p>
<p class="muted">Kargo ücreti seçime göre sipariş toplamına eklenir.</p>
<div class="field"><label for="c">Kupon kodu (isteğe bağlı)</label><input id="c" name="coupon_code" value="{{ old('coupon_code') }}"></div>
<button>Siparişi ver</button>
</div>
</form>
@endsection
