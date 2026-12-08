@extends('layouts.shop')
@section('title', 'Sepet')
@section('content')
<h1>Sepetim</h1>
@if($items->isEmpty())
<p>Sepetin boş. <a href="/">Ürünlere göz at</a></p>
@else
<div class="table"><table>
<thead><tr><th>Ürün</th><th>Fiyat</th><th>Adet</th><th>Tutar</th></tr></thead>
<tbody>
@foreach($items as $i)
<tr>
<td>{{ $i->product->name }}</td>
<td>{{ number_format($i->product->price, 2, ',', '.') }} TL</td>
<td><form method="POST" action="/cart/update/{{ $i->product->id }}" style="display:flex;gap:6px">@csrf
<input type="number" name="qty" min="0" max="{{ $i->product->stock }}" value="{{ $i->qty }}" style="width:70px" aria-label="Adet">
<button class="ghost">Güncelle</button></form></td>
<td>{{ number_format($i->line, 2, ',', '.') }} TL</td>
</tr>
@endforeach
</tbody></table></div>
<p class="muted">Adedi 0 yaparak ürünü sepetten çıkarabilirsin.</p>
<p><strong>Ara toplam: {{ number_format($subtotal, 2, ',', '.') }} TL</strong></p>
<a class="btn" href="/checkout">Ödemeye geç</a>
@endif
@endsection
