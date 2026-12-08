<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Mağaza')</title>
<style>
:root{--ink:#1d2b36;--paper:#f7f8f6;--line:#d9ded8;--accent:#0f766e}
*{box-sizing:border-box}
body{margin:0;font:16px/1.5 Georgia,serif;color:var(--ink);background:var(--paper)}
header{background:var(--ink);color:#fff}
header div{max-width:1040px;margin:0 auto;padding:14px 20px;display:flex;gap:20px;align-items:center;flex-wrap:wrap}
header a{color:#fff;text-decoration:none} header .brand{font-size:1.3rem;margin-right:auto}
main{max-width:1040px;margin:0 auto;padding:28px 20px}
h1{margin:0 0 16px} a{color:var(--accent)}
.msg{padding:10px 14px;margin:0 0 16px;border-left:4px solid var(--accent);background:#e3f1ef}
.err{border-color:#b42318;background:#fbe9e7}
input,select,textarea{font:inherit;padding:8px;border:1px solid var(--line);background:#fff;max-width:100%}
button,.btn{font:inherit;padding:8px 14px;border:1px solid var(--ink);background:var(--ink);color:#fff;cursor:pointer;text-decoration:none;display:inline-block}
button:disabled{opacity:.4;cursor:not-allowed} button.ghost{background:transparent;color:var(--ink)}
a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:3px solid var(--accent);outline-offset:2px}
.filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px}
.card{background:#fff;border:1px solid var(--line);display:flex;flex-direction:column}
.card .thumb{height:90px;display:flex;align-items:end;padding:8px 12px;color:#fff;font-size:.85rem}
.card .body{padding:12px;display:flex;flex-direction:column;gap:6px;flex:1}
.price{font-size:1.15rem;font-weight:bold}.muted{color:#52616b;font-size:.9rem}
table{width:100%;border-collapse:collapse;background:#fff}
th,td{text-align:left;padding:10px;border-bottom:1px solid var(--line)}
.table{overflow-x:auto}
.cols{display:grid;grid-template-columns:2fr 1fr;gap:24px}
@media(max-width:760px){.cols{grid-template-columns:1fr}}
.box{background:#fff;border:1px solid var(--line);padding:16px}
.field{display:flex;flex-direction:column;gap:4px;margin-bottom:12px}
.opt{display:flex;gap:8px;align-items:baseline;margin-bottom:6px}
</style>
</head>
<body>
<header><div>
<a class="brand" href="/">Mağaza</a>
<a href="/">Ürünler</a>
<a href="/cart">Sepet ({{ app(\App\Services\CartService::class)->count() }})</a>
@auth
@if(auth()->user()->is_admin)
<a href="/admin">Panel</a><a href="/orders">Siparişler</a><a href="/admin/products">Ürün yönetimi</a><a href="/admin/coupons">Kuponlar</a>
@else
<a href="/account/orders">Siparişlerim</a>
@endif
<form method="POST" action="/logout" style="margin:0">@csrf<button style="background:transparent;border-color:#fff;padding:4px 10px">Çıkış ({{ auth()->user()->name }})</button></form>
@else
<a href="/login">Giriş</a><a href="/register">Kayıt ol</a>
@endauth
</div></header>
<main>
@if(session('ok'))<div class="msg">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="msg err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
@yield('content')
</main>
</body>
</html>
