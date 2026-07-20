<x-layouts.app title="Книжный магазин">
    <section class="bg-gradient-to-br from-stone-100 via-white to-emerald-50">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-14 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:px-8">
            <div class="flex flex-col justify-center">
                <h1 class="max-w-3xl text-4xl font-semibold tracking-normal text-stone-950 sm:text-5xl">Книжный магазин</h1>
                <p class="mt-4 max-w-2xl text-base leading-7 text-stone-700">
                    Каталог книг с возможностью покупки и аренды.
                </p>
                <div class="mt-6">
                    <x-link-button href="{{ route('catalog.index') }}">Перейти в каталог</x-link-button>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                @foreach($books->take(4) as $book)
                    <div class="rounded-md border border-stone-200 bg-white p-3 shadow-sm">
                        <div class="aspect-[3/4] overflow-hidden rounded bg-emerald-900">
                            @if($book->coverUrl())
                                <img class="h-full w-full object-cover" src="{{ $book->coverUrl() }}" alt="Обложка книги {{ $book->title }}">
                            @else
                                <div class="flex h-full items-center justify-center px-3 text-center text-sm font-semibold text-white">{{ $book->title }}</div>
                            @endif
                        </div>
                        <p class="mt-2 line-clamp-2 text-sm font-medium text-stone-900">{{ $book->title }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <x-page-title title="Доступные книги" />
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($books as $book)
                <x-book-card :book="$book" />
            @endforeach
        </div>
    </section>
</x-layouts.app>
