@extends('layouts.shop')
@section('title', 'Kuponlar')
@section('content')
<h1>Kuponlar</h1>
<form class="box" style="max-width:560px;margin-bottom:24px" method="POST" action="/admin/coupons">
@csrf
<div class="field"><label for="k">Kupon kodu</label><input id="k" name="code" value="{{ old('code') }}" required></div>
<div class="field"><label for="t">Tür</label>
<select id="t" name="type">@foreach($types as $k => $l)<option value="{{ $k }}" @selected(old('type') === $k)>{{ $l }}</option>@endforeach</select></div>
<div class="field"><label for="v">Değer (yüzde veya TL, ücretsiz kargoda boş bırak)</label><input id="v" type="number" step="0.01" min="0" name="value" value="{{ old('value') }}"></div>
<div class="field"><label for="m">En az sepet tutarı (TL)</label><input id="m" type="number" step="0.01" min="0" name="min_total" value="{{ old('min_total') }}"></div>
<button>Kupon ekle</button>
</form>
<div class="table"><table>
<thead><tr><th>Kod</th><th>Tür</th><th>Değer</th><th>Min. tutar</th><th></th></tr></thead>
<tbody>
@forelse($coupons as $c)
<tr><td><strong>{{ $c->code }}</strong></td><td>{{ $types[$c->type] ?? $c->type }}</td><td>{{ $c->type === 'free_shipping' ? '-' : $c->value }}</td><td>{{ $c->min_total }}</td>
<td><form method="POST" action="/admin/coupons/{{ $c->id }}">@csrf @method('DELETE')<button class="ghost">Sil</button></form></td></tr>
@empty
<tr><td colspan="5">Henüz kupon yok.</td></tr>
@endforelse
</tbody></table></div>
@endsection
