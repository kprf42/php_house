@extends('layouts.app')
@section('title', $house->exists ? 'Редактировать домик' : 'Новый домик')
@section('content')
<div class="panel" style="max-width:760px;margin:auto">
<h1>{{ $house->exists ? 'Редактировать домик' : 'Добавить домик' }}</h1>
<form method="POST" action="{{ $house->exists ? route('admin.houses.update', $house) : route('admin.houses.store') }}">
@csrf @if($house->exists) @method('PUT') @endif
<div class="field"><label for="name">Название</label><input id="name" name="name" value="{{ old('name', $house->name) }}" required maxlength="150"></div>
<div class="field"><label for="location">Расположение</label><input id="location" name="location" value="{{ old('location', $house->location) }}" required maxlength="255"></div>
<div class="field"><label for="description">Описание</label><textarea id="description" name="description" required>{{ old('description', $house->description) }}</textarea></div>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr))">
<div class="field"><label for="price_per_night">Цена за ночь (₽)</label><input id="price_per_night" name="price_per_night" type="number" min="0.01" step="0.01" value="{{ old('price_per_night', $house->price_per_night) }}" required></div>
<div class="field"><label for="capacity">Вместимость</label><input id="capacity" name="capacity" type="number" min="1" max="50" value="{{ old('capacity', $house->capacity ?: 2) }}" required></div>
</div>
<div class="field"><label for="image_url">Ссылка на изображение (необязательно)</label><input id="image_url" name="image_url" type="url" value="{{ old('image_url', $house->image_url) }}"></div>
<label style="font-weight:400"><input style="width:auto" type="checkbox" name="is_active" value="1" @checked(old('is_active', $house->exists ? $house->is_active : true))> Показывать в каталоге</label>
<div class="actions" style="margin-top:18px"><button class="btn" type="submit">Сохранить</button><a class="btn secondary" href="{{ route('admin.houses.index') }}">Назад</a></div>
</form>
</div>
@endsection
