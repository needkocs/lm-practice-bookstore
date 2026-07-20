<x-layouts.admin title="Редактировать автора">
    <x-page-title title="Редактировать автора" />
    <form class="max-w-2xl space-y-4 rounded-md border border-stone-200 bg-white p-5" method="POST" action="{{ route('admin.authors.update', $author) }}">
        @csrf @method('PUT')
        <x-form-field name="name" label="Имя" :value="$author->name" required />
        <x-form-textarea name="bio" label="Описание" :value="$author->bio" />
        <x-button type="submit">Сохранить</x-button>
    </form>
</x-layouts.admin>
