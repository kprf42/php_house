@extends('layouts.app')
@section('title', 'Все бронирования')
@section('content')
<h1>Все бронирования</h1>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Клиент</th>
                <th>Домик</th>
                <th>Даты</th>
                <th>Гости</th>
                <th>Цена</th>
                <th>Статус</th>
                <th>Изменить статус</th>
            </tr>
        </thead>
        <tbody>
        @forelse($bookings as $booking)
        <tr>
            <td>{{ $booking->user->name }}<br><span class="muted">{{ $booking->user->email }}</span></td>
            <td>{{ $booking->house->name }}</td>
            <td>
                {{ $booking->check_in->format('d.m.Y') }} 
                @if($booking->check_in_time) в {{ $booking->check_in_time }} @endif
                — 
                {{ $booking->check_out->format('d.m.Y') }} 
                @if($booking->check_out_time) в {{ $booking->check_out_time }} @endif
            </td>
            <td>{{ $booking->guests }}</td>
            <td>{{ number_format((float)$booking->total_price, 2, ',', ' ') }} ₽</td>
            <td>
                @if($booking->isCompleted())
                    <span class="badge" style="background:#e2e3e5; color:#383d41;">Завершено</span>
                @else
                    {{ ['pending'=>'Ожидает','confirmed'=>'Подтверждено','cancelled'=>'Отменено'][$booking->status] ?? $booking->status }}
                @endif
            </td>
            <td>
                @if(!$booking->isCompleted())
                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                        @csrf 
                        @method('PATCH')
                        <select name="status" aria-label="Статус">
                            <option value="pending" @selected($booking->status === 'pending')>Ожидает</option>
                            <option value="confirmed" @selected($booking->status === 'confirmed')>Подтверждено</option>
                            <option value="cancelled" @selected($booking->status === 'cancelled')>Отменено</option>
                        </select>
                        <button class="btn secondary" style="margin-top:6px" type="submit">Сохранить</button>
                    </form>
                @else
                    <span class="muted">Недоступно</span>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="7">Бронирований пока нет.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $bookings->links() }}</div>
@endsection