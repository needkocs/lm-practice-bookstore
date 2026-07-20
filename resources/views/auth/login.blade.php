<x-layouts.app title="Вход">
    <section class="mx-auto flex max-w-md px-4 py-12">
        <form class="w-full rounded-md border border-stone-200 bg-white p-6 shadow-sm" method="POST" action="{{ route('login.store') }}">
            @csrf
            <h1 class="text-2xl font-semibold text-stone-950">Вход</h1>
            <div class="mt-6 space-y-4">
                <x-form-field name="email" label="Email" type="email" required autofocus />
                <x-form-field name="password" label="Пароль" type="password" required />
            </div>
            <x-button class="mt-6 w-full" type="submit">Войти</x-button>
            <p class="mt-4 text-center text-sm text-stone-600">Нет аккаунта? <a class="font-medium text-emerald-800" href="{{ route('register') }}">Зарегистрироваться</a></p>
        </form>
    </section>
</x-layouts.app>
