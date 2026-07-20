<x-layouts.app title="Каталог книг">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <x-page-title title="Каталог книг" />

        <form class="mb-8 rounded-md border border-stone-200 bg-white p-4" method="GET" action="{{ route('catalog.index') }}">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="grid flex-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <x-form-select name="category" label="Категория">
                        <option value="">Все категории</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(($filters['category'] ?? '') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </x-form-select>
                    <x-form-select name="author" label="Автор">
                        <option value="">Все авторы</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" @selected(($filters['author'] ?? '') == $author->id)>{{ $author->name }}</option>
                        @endforeach
                    </x-form-select>
                    <x-form-select name="year" label="Год">
                        <option value="">Все годы</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" @selected(($filters['year'] ?? '') == $year)>{{ $year }}</option>
                        @endforeach
                    </x-form-select>
                    <x-form-select name="sort" label="Сортировка">
                        <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Сначала новые</option>
                        <option value="title" @selected(($filters['sort'] ?? '') === 'title')>По названию</option>
                        <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Цена по возрастанию</option>
                        <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Цена по убыванию</option>
                    </x-form-select>
                </div>
                <x-button type="submit">Применить</x-button>
                <x-link-button variant="secondary" href="{{ route('catalog.index') }}">Сбросить</x-link-button>
            </div>
        </form>

        @if($books->isEmpty())
            <x-empty-state title="Книги не найдены" message="Попробуйте изменить параметры фильтрации." />
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($books as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>
            <div class="mt-8">{{ $books->links() }}</div>
        @endif
    </section>
</x-layouts.app>
