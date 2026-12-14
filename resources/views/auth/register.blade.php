@extends('layouts.app')
@section('title', 'Регистрация')
@section('content')
<div class="panel" style="max-width:520px;margin:auto">
<h1>Создать аккаунт</h1>
<form method="POST" action="{{ route('register.store') }}">@csrf
<div class="field"><label for="name">Имя</label><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required></div>
<div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></div>
<div class="field"><label for="password">Пароль (не менее 8 символов)</label><input id="password" name="password" type="password" autocomplete="new-password" required></div>
<div class="field"><label for="password_confirmation">Повторите пароль</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
<button class="btn" type="submit">Зарегистрироваться</button>
</form>
</div>
@endsection
