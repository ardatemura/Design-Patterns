@extends('layouts.shop')
@section('title', 'Giriş')
@section('content')
<h1>Giriş yap</h1>
<form class="box" style="max-width:420px" method="POST" action="/login">
@csrf
<div class="field"><label for="e">E-posta</label><input id="e" type="email" name="email" value="{{ old('email') }}" required></div>
<div class="field"><label for="p">Şifre</label><input id="p" type="password" name="password" required></div>
<label class="opt"><input type="checkbox" name="remember" value="1"> Beni hatırla</label>
<button>Giriş yap</button>
<p class="muted">Hesabın yok mu? <a href="/register">Kayıt ol</a></p>
</form>
@endsection
