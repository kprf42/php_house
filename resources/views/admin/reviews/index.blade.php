@extends('layouts.app')
@section('title', 'Модерация отзывов')
@section('content')
<h1>Модерация отзывов</h1>
<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>Пользователь</th>
            <th>Домик</th>
            <th>Оценка</th>
            <th>Комментарий</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
    @forelse($reviews as $review)
        <tr>
            <td>{{ $review->user->name }}</td>
            <td>{{ $review->house->name }}</td>
            <td>{{ $review->rating }} / 5</td>
            <td>{{ \Illuminate\Support\Str::limit($review->comment, 100) }}</td>
            <td>{{ $review->is_approved ? 'Одобрен' : 'На модерации' }}</td>
            <td class="actions">
                @if(!$review->is_approved)
                    <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">@csrf @method('PATCH')
                        <button class="btn secondary" type="submit">Одобрить</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('admin.reviews.reject', $review) }}" onsubmit="return confirm('Удалить отзыв?')">@csrf @method('DELETE')
                    <button class="btn danger" type="submit">Удалить</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Отзывов пока нет.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="pagination">{{ $reviews->links() }}</div>
@endsection