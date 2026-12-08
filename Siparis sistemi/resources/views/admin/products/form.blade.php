@extends('layouts.shop')
@section('title', 'Ürün formu')
@section('content')
<h1>{{ $product->exists ? 'Ürünü düzenle' : 'Yeni ürün' }}</h1>
<form class="box" style="max-width:560px" method="POST" action="{{ $product->exists ? '/admin/products/'.$product->id : '/admin/products' }}">
@csrf
@if($product->exists) @method('PUT') @endif
<div class="field"><label for="n">Ürün adı</label><input id="n" name="name" value="{{ old('name', $product->name) }}" required></div>
<div class="field"><label for="c">Kategori</label>
<input id="c" name="category" list="cats" value="{{ old('category', $product->category) }}" required>
<datalist id="cats">@foreach($categories as $c)<option value="{{ $c }}">@endforeach</datalist></div>
<div class="field"><label for="d">Açıklama</label><textarea id="d" name="description" rows="3">{{ old('description', $product->description) }}</textarea></div>
<div class="field"><label for="p">Fiyat (TL)</label><input id="p" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required></div>
<div class="field"><label for="s">Stok</label><input id="s" type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required></div>
<button>Kaydet</button> <a href="/admin/products">Vazgeç</a>
</form>
@endsection
