<x-layouts.app :title="$title ?? 'Панель администратора'">
    <div class="mx-auto grid max-w-7xl gap-6 px-4 py-8 sm:px-6 lg:grid-cols-[240px_1fr] lg:px-8">
        <aside class="rounded-md border border-stone-200 bg-white p-4">
            <nav class="grid gap-2 text-sm font-medium text-stone-700">
                <a class="rounded-md px-3 py-2 hover:bg-stone-100" href="{{ route('admin.dashboard') }}">Панель</a>
                <a class="rounded-md px-3 py-2 hover:bg-stone-100" href="{{ route('admin.books.index') }}">Книги</a>
                <a class="rounded-md px-3 py-2 hover:bg-stone-100" href="{{ route('admin.authors.index') }}">Авторы</a>
                <a class="rounded-md px-3 py-2 hover:bg-stone-100" href="{{ route('admin.categories.index') }}">Категории</a>
                <a class="rounded-md px-3 py-2 hover:bg-stone-100" href="{{ route('admin.rentals.index') }}">Аренды</a>
            </nav>
        </aside>
        <section class="min-w-0">
            {{ $slot }}
        </section>
    </div>
</x-layouts.app>
