<x-layouts.admin title="Панель администратора">
    <x-page-title title="Панель администратора" subtitle="Краткая сводка по магазину." />
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach([
            'Книги' => $booksCount,
            'Авторы' => $authorsCount,
            'Категории' => $categoriesCount,
            'Покупки' => $purchasesCount,
            'Активные аренды' => $activeRentalsCount,
            'Просроченные аренды' => $overdueRentalsCount,
        ] as $label => $value)
            <div class="rounded-md border border-stone-200 bg-white p-5">
                <p class="text-sm text-stone-600">{{ $label }}</p>
                <p class="mt-2 text-3xl font-semibold text-stone-950">{{ $value }}</p>
            </div>
        @endforeach
    </div>
</x-layouts.admin>
