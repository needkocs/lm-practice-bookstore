<x-layouts.app title="Регистрация">
    <section class="mx-auto flex max-w-md px-4 py-12">
        <form class="w-full rounded-md border border-stone-200 bg-white p-6 shadow-sm" method="POST" action="{{ route('register.store') }}">
            @csrf
            <h1 class="text-2xl font-semibold text-stone-950">Регистрация</h1>
            <div class="mt-6 space-y-4">
                <x-form-field name="name" label="Имя" required autofocus />
                <x-form-field name="email" label="Email" type="email" required />
                <x-form-field name="password" label="Пароль" type="password" required />
                <x-form-field name="password_confirmation" label="Повторите пароль" type="password" required />
            </div>
            <x-button class="mt-6 w-full" type="submit">Зарегистрироваться</x-button>
            <p class="mt-4 text-center text-sm text-stone-600">Уже есть аккаунт? <a class="font-medium text-emerald-800" href="{{ route('login') }}">Войти</a></p>
        </form>
    </section>
</x-layouts.app>
