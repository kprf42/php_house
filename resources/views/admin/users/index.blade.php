@extends('layouts.app')
@section('title', 'Управление пользователями')
@section('content')
<h1>Управление пользователями</h1>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Имя</th>
                <th>Email</th>
                <th>Текущая роль</th>
                <th>Изменить роль</th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                @if($user->role === 'admin') <span class="badge" style="background:#245b45;color:white">Администратор</span>
                @elseif($user->role === 'moderator') <span class="badge" style="background:#e8eee8;color:#245b45">Модератор</span>
                @else <span class="badge">Пользователь</span> @endif
            </td>
            <td>
                @if($user->id === auth()->id())
                    <span class="muted">Это вы</span>
                @else
                    <form method="POST" action="{{ route('admin.users.role', $user) }}">
                        @csrf 
                        @method('PATCH')
                        <select name="role" aria-label="Роль">
                            <option value="user" @selected($user->role === 'user')>Пользователь</option>
                            <option value="moderator" @selected($user->role === 'moderator')>Модератор</option>
                            <option value="admin" @selected($user->role === 'admin')>Администратор</option>
                        </select>
                        <button class="btn secondary" style="margin-top:6px" type="submit">Сохранить</button>
                    </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="4">Пользователей пока нет.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $users->links() }}</div>
@endsection