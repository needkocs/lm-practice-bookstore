@php($book = $book ?? null)
<div class="grid gap-5 lg:grid-cols-[1fr_220px]">
    <div class="space-y-5">
        <section class="space-y-4 rounded-md border border-stone-200 bg-white p-5">
            <h2 class="text-lg font-semibold">Основная информация</h2>
            <x-form-field name="title" label="Название" :value="$book?->title" required />
            <x-form-textarea name="description" label="Описание" :value="$book?->description" required />
            <x-form-field name="publication_year" label="Год написания" type="number" :value="$book?->publication_year" required />
        </section>
        <section class="space-y-4 rounded-md border border-stone-200 bg-white p-5">
            <h2 class="text-lg font-semibold">Автор и категория</h2>
            <x-form-select name="author_id" label="Автор" required>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}" @selected(old('author_id', $book?->author_id) == $author->id)>{{ $author->name }}</option>
                @endforeach
            </x-form-select>
            <x-form-select name="category_id" label="Категория" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $book?->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </x-form-select>
        </section>
        <section class="grid gap-4 rounded-md border border-stone-200 bg-white p-5 sm:grid-cols-2">
            <h2 class="sm:col-span-2 text-lg font-semibold">Цены</h2>
            <x-form-field name="purchase_price" label="Цена покупки" type="number" step="0.01" :value="$book?->purchase_price" required />
            <x-form-field name="rental_price_two_weeks" label="Аренда на 2 недели" type="number" step="0.01" :value="$book?->rental_price_two_weeks" required />
            <x-form-field name="rental_price_one_month" label="Аренда на 1 месяц" type="number" step="0.01" :value="$book?->rental_price_one_month" required />
            <x-form-field name="rental_price_three_months" label="Аренда на 3 месяца" type="number" step="0.01" :value="$book?->rental_price_three_months" required />
        </section>
        <section class="grid gap-4 rounded-md border border-stone-200 bg-white p-5 sm:grid-cols-2">
            <h2 class="sm:col-span-2 text-lg font-semibold">Наличие и статус</h2>
            <x-form-select name="status" label="Статус" required>
                @foreach(\App\Enums\BookStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $book?->status?->value ?? 'available') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </x-form-select>
            <x-form-field name="available_copies" label="Доступных экземпляров" type="number" :value="$book?->available_copies ?? 1" min="0" required />
        </section>
    </div>
    <section class="rounded-md border border-stone-200 bg-white p-5">
        <h2 class="text-lg font-semibold">Обложка</h2>
        <div class="mt-4" data-vue="CoverPreview" data-props='@json(['currentUrl' => $book?->coverUrl()])'></div>
    </section>
</div>
<div class="mt-5 flex gap-3">
    <x-button type="submit">Сохранить</x-button>
    <x-link-button variant="secondary" href="{{ route('admin.books.index') }}">Отмена</x-link-button>
</div>
