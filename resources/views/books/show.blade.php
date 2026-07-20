<x-layouts.app :title="$book->title">
    <section class="mx-auto grid max-w-7xl gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[360px_1fr] lg:px-8">
        <div class="overflow-hidden rounded-md border border-stone-200 bg-white p-4">
            <div class="aspect-[3/4] overflow-hidden rounded bg-emerald-900">
                @if($book->coverUrl())
                    <img class="h-full w-full object-cover" src="{{ $book->coverUrl() }}" alt="Обложка книги {{ $book->title }}">
                @else
                    <div class="flex h-full items-center justify-center px-6 text-center text-2xl font-semibold text-white">{{ $book->title }}</div>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-md border border-stone-200 bg-white p-6">
                <div class="flex flex-wrap items-center gap-2">
                    <x-status-badge :status="$book->status" />
                    <span class="rounded-md bg-stone-100 px-2 py-1 text-xs font-medium text-stone-700">В наличии: {{ $book->available_copies }}</span>
                </div>
                <h1 class="mt-4 text-3xl font-semibold tracking-normal text-stone-950">{{ $book->title }}</h1>
                <p class="mt-2 text-stone-700">{{ $book->description }}</p>
                <dl class="mt-5 grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="font-medium text-stone-900">Автор</dt><dd class="text-stone-600">{{ $book->author->name }}</dd></div>
                    <div><dt class="font-medium text-stone-900">Категория</dt><dd class="text-stone-600">{{ $book->category->name }}</dd></div>
                    <div><dt class="font-medium text-stone-900">Год</dt><dd class="text-stone-600">{{ $book->publication_year }}</dd></div>
                    <div><dt class="font-medium text-stone-900">Покупка</dt><dd class="text-stone-600">{{ number_format((float) $book->purchase_price, 0, ',', ' ') }} ₽</dd></div>
                </dl>
            </div>

            <div class="grid gap-5 lg:grid-cols-2">
                <section class="rounded-md border border-stone-200 bg-white p-5">
                    <h2 class="text-lg font-semibold text-stone-950">Покупка</h2>
                    <p class="mt-2 text-sm text-stone-600">После подтверждения будет создана запись о покупке и остаток уменьшится на один экземпляр.</p>
                    @auth
                        <form id="purchase-form" method="POST" action="{{ route('books.purchase', $book) }}">
                            @csrf
                            <input type="hidden" name="confirmed" value="1">
                            @if($book->isAvailable())
                                <x-button class="mt-4 w-full" type="button" data-confirm-form="purchase-form" data-confirm-title="{{ $book->title }}" data-confirm-action="Покупка книги" data-confirm-price="{{ number_format((float) $book->purchase_price, 0, ',', ' ') }} ₽">
                                    Купить
                                </x-button>
                            @else
                                <button class="mt-4 w-full rounded-md bg-stone-300 px-4 py-2 text-sm font-medium text-stone-600" type="button" disabled>Недоступна</button>
                            @endif
                        </form>
                    @else
                        <x-link-button class="mt-4 w-full" href="{{ route('login') }}">Войти для покупки</x-link-button>
                    @endauth
                </section>

                <section class="rounded-md border border-stone-200 bg-white p-5">
                    <h2 class="text-lg font-semibold text-stone-950">Аренда</h2>
                    <p class="mt-2 text-sm text-stone-600">Выберите срок аренды. Дата окончания будет рассчитана автоматически.</p>
                    @auth
                        @php
                            $rentalPeriodProps = [
                                'periods' => collect($rentalPeriods)
                                    ->map(fn ($period) => [
                                        'value' => $period->value,
                                        'label' => $period->label(),
                                        'price' => number_format((float) $book->rentalPriceFor($period), 0, ',', ' '),
                                    ])
                                    ->values(),
                            ];
                        @endphp
                        <form id="rental-form" class="mt-4 space-y-4" method="POST" action="{{ route('books.rent', $book) }}">
                            @csrf
                            <input type="hidden" name="confirmed" value="1">
                            <div data-vue="RentalPeriodSelector" data-props="{{ json_encode($rentalPeriodProps) }}"></div>
                            @if($book->isAvailable())
                                <x-button class="w-full" type="button" data-confirm-form="rental-form" data-confirm-title="{{ $book->title }}" data-confirm-action="Аренда книги" data-confirm-price="выбранный срок">
                                    Арендовать
                                </x-button>
                            @else
                                <button class="w-full rounded-md bg-stone-300 px-4 py-2 text-sm font-medium text-stone-600" type="button" disabled>Недоступна</button>
                            @endif
                        </form>
                    @else
                        <x-link-button class="mt-4 w-full" href="{{ route('login') }}">Войти для аренды</x-link-button>
                    @endauth
                </section>
            </div>
        </div>
    </section>
</x-layouts.app>
