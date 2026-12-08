@extends('layouts.shop')
@section('title', 'Ürünler')
@section('content')
<h1>Ürünler</h1>
<form class="filters" method="GET" action="/">
<input name="q" value="{{ request('q') }}" placeholder="Ürün ara" aria-label="Ürün ara">
<select name="category" aria-label="Kategori">
<option value="">Tüm kategoriler</option>
@foreach($categories as $c)<option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>@endforeach
</select>
<button>Filtrele</button>
</form>
@php($colors = ['Elektronik'=>'#1d4ed8','Giyim'=>'#9a3412','Ev'=>'#166534','Kitap'=>'#6b21a8'])
<div class="grid">
@forelse($products as $p)
<div class="card">
<div class="thumb" style="background:{{ $colors[$p->category] ?? '#475569' }}">{{ $p->category }}</div>
<div class="body">
<strong>{{ $p->name }}</strong>
<span class="muted">{{ $p->stock > 0 ? $p->stock.' adet stokta' : 'Stokta yok' }}</span>
<span class="price">{{ number_format($p->price, 2, ',', '.') }} TL</span>
<form method="POST" action="/cart/add/{{ $p->id }}" style="margin-top:auto">@csrf
<button @disabled($p->stock < 1)>Sepete ekle</button></form>
</div>
</div>
@empty
<p>Aramana uyan ürün bulunamadı.</p>
@endforelse
</div>
@endsection
