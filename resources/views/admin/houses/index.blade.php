@extends('layouts.app')
@section('title', 'Управление домиками')
@section('content')
<div class="actions" style="justify-content:space-between"><h1>Управление домиками</h1><a class="btn" href="{{ route('admin.houses.create') }}">Добавить домик</a></div>
<div class="table-wrap"><table><thead><tr><th>Домик</th><th>Цена/ночь</th><th>Гостей</th><th>Статус</th><th>Действия</th></tr></thead><tbody>
@forelse($houses as $house)
<tr><td><a href="{{ route('houses.show', $house) }}">{{ $house->name }}</a><br><span class="muted">{{ $house->location }}</span></td><td>{{ $house->formatted_price }}</td><td>{{ $house->capacity }}</td><td>{{ $house->is_active ? 'Активен' : 'Скрыт' }}</td>
<td><div class="actions"><a class="btn secondary" href="{{ route('admin.houses.edit', $house) }}">Изменить</a>
<form method="POST" action="{{ route('admin.houses.destroy', $house) }}" onsubmit="return confirm('Удалить домик?')">@csrf @method('DELETE')<button class="btn danger" type="submit">Удалить</button></form></div></td></tr>
@empty<tr><td colspan="5">Домиков пока нет.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $houses->links() }}</div>
@endsection
