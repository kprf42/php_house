@extends('layouts.app')
@section('title', 'Каталог домиков')
@section('content')
<h2>Выберите домик</h2>
@if($houses->count())
<div class="grid">
@foreach($houses as $house)
    <article class="card">
        <div class="cover">@if($house->image_url)<img src="{{ $house->image_url }}" alt="{{ $house->name }}">@else<span>Фото домика</span>@endif</div>
        <div class="card-body">
            <h3>{{ $house->name }}</h3><p class="muted">{{ $house->location }}</p>
            <p>{{ \Illuminate\Support\Str::limit($house->description, 120) }}</p>
            <p class="muted">До {{ $house->capacity }} гостей</p>
            <p class="price">{{ $house->formatted_price }} <span class="muted" style="font-size:.85rem;font-weight:400">/ ночь</span></p>
            <a class="btn" href="{{ route('houses.show', $house) }}">Подробнее</a>
        </div>
    </article>
@endforeach
</div>
<div class="pagination">{{ $houses->links() }}</div>
@else
<div class="panel">Пока нет доступных домиков. Загляните позже.</div>
@endif
@endsection
