@extends('layouts.app')
@section('title', 'Вход')
@section('content')
<div class="panel" style="max-width:520px;margin:auto">
<h1>Вход в аккаунт</h1>
<form method="POST" action="{{ route('login.store') }}">@csrf
<div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus></div>
<div class="field"><label for="password">Пароль</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
<label style="font-weight:400"><input style="width:auto" type="checkbox" name="remember" value="1"> Запомнить меня</label>
<button class="btn" type="submit">Войти</button>
</form><p>Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
</div>
@endsection
