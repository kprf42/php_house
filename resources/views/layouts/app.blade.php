<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Уютные домики')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<nav class="nav">
    <div class="nav-inner">
        <!-- Логотип слева -->
        <a class="brand" href="{{ route('home') }}">Аренда домов</a>
        
        <!-- Ссылки по центру (сразу после логотипа) -->
        <div class="nav-links">
            <a href="{{ route('houses.index') }}">Каталог</a>
            @auth
                <a href="{{ route('bookings.index') }}">Мои бронирования</a>
                
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.houses.index') }}">Управление домиками</a>
                @endif

                @if(auth()->user()->isModerator())
                    <a href="{{ route('admin.bookings.index') }}">Все бронирования</a>
                    <a href="{{ route('admin.reviews.index') }}">Модерация отзывов</a>
                @endif

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}">Пользователи</a>
                @endif
            @endauth
        </div>

        <!-- Пользователь справа -->
        <div class="user-menu">
            @auth
                <span class="user-name">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn secondary" type="submit">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}">Войти</a>
                <a class="btn" href="{{ route('register') }}">Регистрация</a>
            @endauth
        </div>
    </div>
</nav>
<main class="container">
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert errorbox">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert errorbox"><strong>Проверьте данные:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
<footer class="footer">Аренда домов · Отдых на природе</footer>
</body>
</html>