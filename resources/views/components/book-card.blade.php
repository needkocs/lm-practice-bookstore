@props(['book'])

<article class="flex h-full flex-col overflow-hidden rounded-md border border-stone-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <a class="block aspect-[3/4] bg-stone-100" href="{{ route('books.show', $book) }}">
        @if($book->coverUrl())
            <img class="h-full w-full object-cover" src="{{ $book->coverUrl() }}" alt="Обложка книги {{ $book->title }}">
        @else
            <div class="flex h-full items-center justify-center bg-emerald-900 px-6 text-center text-lg font-semibold text-white">{{ $book->title }}</div>
        @endif
    </a>
    <div class="flex flex-1 flex-col gap-3 p-4">
        <div class="space-y-1">
            <x-status-badge :status="$book->status" />
            <h2 class="line-clamp-2 min-h-12 text-base font-semibold text-stone-950">{{ $book->title }}</h2>
            <p class="text-sm text-stone-600">{{ $book->author->name }}</p>
            <p class="text-xs text-stone-500">{{ $book->category->name }} · {{ $book->publication_year }}</p>
        </div>
        <div class="mt-auto space-y-1 text-sm text-stone-700">
            <p>Покупка: <span class="font-medium">{{ number_format((float) $book->purchase_price, 0, ',', ' ') }} ₽</span></p>
            <p>Аренда от: <span class="font-medium">{{ number_format((float) $book->minimumRentalPrice(), 0, ',', ' ') }} ₽</span></p>
        </div>
        <x-link-button class="w-full" href="{{ route('books.show', $book) }}">Смотреть</x-link-button>
    </div>
</article>
