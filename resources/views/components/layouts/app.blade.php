<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Книжный магазин' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 font-sans text-stone-900 antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <a class="text-lg font-semibold tracking-normal text-stone-950" href="{{ route('home') }}">Книжный магазин</a>
                <nav class="ml-auto hidden items-center gap-5 text-sm font-medium text-stone-700 md:flex">
                    <a class="hover:text-emerald-800" href="{{ route('catalog.index') }}">Каталог</a>
                    @auth
                        <a class="hover:text-emerald-800" href="{{ route('profile') }}">Личный кабинет</a>
                        @if(auth()->user()->isAdmin())
                            <a class="hover:text-emerald-800" href="{{ route('admin.dashboard') }}">Панель администратора</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="hover:text-emerald-800" type="submit">Выход</button>
                        </form>
                    @else
                        <a class="hover:text-emerald-800" href="{{ route('login') }}">Вход</a>
                        <a class="rounded-md bg-emerald-700 px-3 py-2 text-white hover:bg-emerald-800" href="{{ route('register') }}">Регистрация</a>
                    @endauth
                </nav>
                @php
                    $mobileMenuProps = [
                        'authenticated' => auth()->check(),
                        'admin' => auth()->user()?->isAdmin() ?? false,
                        'csrf' => csrf_token(),
                        'routes' => [
                            'catalog' => route('catalog.index'),
                            'profile' => route('profile'),
                            'admin' => route('admin.dashboard'),
                            'login' => route('login'),
                            'register' => route('register'),
                            'logout' => route('logout'),
                        ],
                    ];
                @endphp
                <div class="md:hidden" data-vue="MobileMenu" data-props="{{ json_encode($mobileMenuProps) }}"></div>
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="border-t border-stone-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-6 text-sm text-stone-600 sm:px-6 lg:px-8">
                Книжный магазин, {{ now()->year }}
            </div>
        </footer>
    </div>

    @if(session('success'))
        <div data-vue="FlashMessage" data-props='@json(['type' => 'success', 'message' => session('success')])'></div>
    @endif
    @if(session('error'))
        <div data-vue="FlashMessage" data-props='@json(['type' => 'error', 'message' => session('error')])'></div>
    @endif
    <div data-vue="ConfirmModal"></div>
</body>
</html>
