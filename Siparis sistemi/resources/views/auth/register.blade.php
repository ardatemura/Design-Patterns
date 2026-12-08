@extends('layouts.shop')
@section('title', 'Kayıt ol')
@section('content')
<h1>Kayıt ol</h1>
<form class="box" style="max-width:420px" method="POST" action="/register">
@csrf
<div class="field"><label for="n">Ad soyad</label><input id="n" name="name" value="{{ old('name') }}" required></div>
<div class="field"><label for="e">E-posta</label><input id="e" type="email" name="email" value="{{ old('email') }}" required></div>
<div class="field"><label for="p">Şifre (en az 6 karakter)</label><input id="p" type="password" name="password" required></div>
<div class="field"><label for="p2">Şifre tekrar</label><input id="p2" type="password" name="password_confirmation" required></div>
<button>Hesap oluştur</button>
<p class="muted">Zaten hesabın var mı? <a href="/login">Giriş yap</a></p>
</form>
@endsection
