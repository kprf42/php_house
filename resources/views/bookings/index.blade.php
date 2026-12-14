@extends('layouts.app')
@section('title', 'Мои бронирования')
@section('content')
<h1>Мои бронирования</h1>

@if($activeBookings->count())
    <div class="grid" style="margin-bottom: 40px;">
    @foreach($activeBookings as $booking)
        @include('bookings._card', ['booking' => $booking])
    @endforeach
    </div>
@else
    <div class="panel" style="margin-bottom: 40px;">У вас пока нет активных бронирований. <a href="{{ route('houses.index') }}">Выбрать домик</a></div>
@endif

@if($completedBookings->count())
    <h2 style="margin-top: 40px; margin-bottom: 20px; color: #68736b;">Завершенные бронирования</h2>
    <div class="grid">
    @foreach($completedBookings as $booking)
        @include('bookings._card', ['booking' => $booking])
    @endforeach
    </div>
@endif

@endsection