@extends('layouts.shop')
@section('title', 'Ürün yönetimi')
@section('content')
<h1>Ürün yönetimi</h1>
<p><a class="btn" href="/admin/products/create">Yeni ürün ekle</a></p>
<div class="table"><table>
<thead><tr><th>Ürün</th><th>Kategori</th><th>Fiyat</th><th>Stok</th><th>İşlem</th></tr></thead>
<tbody>
@forelse($products as $p)
<tr>
<td>{{ $p->name }}</td><td>{{ $p->category }}</td>
<td>{{ number_format($p->price, 2, ',', '.') }} TL</td><td>{{ $p->stock }}</td>
<td style="display:flex;gap:6px">
<a href="/admin/products/{{ $p->id }}/edit">Düzenle</a>
<form method="POST" action="/admin/products/{{ $p->id }}" onsubmit="return confirm('Ürün silinsin mi?')">@csrf @method('DELETE')<button class="ghost">Sil</button></form>
</td>
</tr>
@empty
<tr><td colspan="5">Henüz ürün yok.</td></tr>
@endforelse
</tbody></table></div>
@endsection
