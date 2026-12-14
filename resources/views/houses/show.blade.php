@extends('layouts.app')
@section('title', $house->name)
@section('content')
<p><a href="{{ route('houses.index') }}">← Все домики</a></p>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr));align-items:start">
    <div class="card">
        <div class="cover" style="height:300px">@if($house->image_url)<img src="{{ $house->image_url }}" alt="{{ $house->name }}">@else<span>Фото домика</span>@endif</div>
        <div class="card-body"><h1>{{ $house->name }}</h1><p class="muted">{{ $house->location }}</p><p>{{ $house->description }}</p><p>Вместимость: до {{ $house->capacity }} гостей</p><p class="price">{{ $house->formatted_price }} / ночь</p></div>
    </div>
    <div class="panel">
        <h2>Забронировать</h2>
        @auth
        <form method="POST" action="{{ route('bookings.store', $house) }}">@csrf
            <div class="field">
                <label for="check_in">Дата заезда</label>
                <input id="check_in" name="check_in" type="date" min="{{ now()->toDateString() }}" value="{{ old('check_in') }}" required>
            </div>
            <div class="field">
                <label for="check_in_time">Время заезда</label>
                <input id="check_in_time" name="check_in_time" type="time" value="{{ old('check_in_time', '14:00') }}" required>
            </div>
            <div class="field">
                <label for="check_out">Дата выезда</label>
                <input id="check_out" name="check_out" type="date" min="{{ now()->addDay()->toDateString() }}" value="{{ old('check_out') }}" required>
            </div>
            <div class="field">
                <label for="check_out_time">Время выезда</label>
                <input id="check_out_time" name="check_out_time" type="time" value="{{ old('check_out_time', '12:00') }}" required>
            </div>
            <div class="field"><label for="guests">Количество гостей</label><input id="guests" name="guests" type="number" min="1" max="{{ $house->capacity }}" value="{{ old('guests', 1) }}" required></div>
            <div class="field"><label for="customer_comment">Комментарий (необязательно)</label><textarea id="customer_comment" name="customer_comment">{{ old('customer_comment') }}</textarea></div>
            <button class="btn" type="submit">Отправить заявку</button>
        </form>
        <p class="muted">После отправки заявка получит статус «Ожидает подтверждения».</p>
        @else
        <p>Чтобы забронировать домик, войдите в аккаунт или зарегистрируйтесь.</p>
        <div class="actions"><a class="btn" href="{{ route('login') }}">Войти</a><a class="btn secondary" href="{{ route('register') }}">Регистрация</a></div>
        @endauth
    </div>
</div>

<div style="margin-top: 30px; max-width: 800px;">
    <h2>Отзывы</h2>
    @forelse($reviews as $review)
        <div class="panel" style="margin-bottom:12px">
            <strong>{{ $review->user->name }}</strong>
            <span class="muted">— {{ $review->created_at->format('d.m.Y') }}</span>
            <p>Оценка: {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</p>
            @if($review->comment)<p>{{ $review->comment }}</p>@endif
        </div>
    @empty
        <p class="muted">Пока нет отзывов.</p>
    @endforelse
</div>

@endsection