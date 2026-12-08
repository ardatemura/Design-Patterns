@extends('layouts.shop')
@section('title', 'Yönetim paneli')
@section('content')
<h1>Yönetim paneli</h1>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;margin-bottom:24px">
<div class="box"><span class="muted">Ciro (ödenmiş)</span><div class="price">{{ number_format($revenue, 2, ',', '.') }} TL</div></div>
<div class="box"><span class="muted">Toplam sipariş</span><div class="price">{{ $orderCount }}</div></div>
<div class="box"><span class="muted">Ödeme bekleyen</span><div class="price">{{ $pending }}</div></div>
<div class="box"><span class="muted">Müşteri sayısı</span><div class="price">{{ $customers }}</div></div>
</div>
<div class="cols">
<div>
<h2>Son siparişler</h2>
<div class="table"><table>
<thead><tr><th>No</th><th>Müşteri</th><th>Tutar</th><th>Durum</th></tr></thead>
<tbody>@forelse($recent as $o)
<tr><td><a href="/orders/{{ $o->id }}">#{{ $o->id }}</a></td><td>{{ $o->customer_name }}</td><td>{{ number_format($o->amount, 2, ',', '.') }} TL</td><td>{{ $labels[$o->status] }}</td></tr>
@empty<tr><td colspan="4">Henüz sipariş yok.</td></tr>@endforelse</tbody></table></div>
</div>
<div>
<h2>Stoğu azalanlar (5 ve altı)</h2>
<div class="box">@forelse($lowStock as $p)<div>{{ $p->name }}: <strong>{{ $p->stock }}</strong></div>@empty Tüm ürünlerde stok yeterli.@endforelse</div>
<h2>En çok satanlar</h2>
<div class="box">@forelse($top as $t)<div>{{ $t->name }}: <strong>{{ $t->total }}</strong> adet</div>@empty Henüz satış yok.@endforelse</div>
</div>
</div>
@endsection
