<x-layouts.admin title="Добавить категорию">
    <x-page-title title="Добавить категорию" />
    <form class="max-w-2xl space-y-4 rounded-md border border-stone-200 bg-white p-5" method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <x-form-field name="name" label="Название" required />
        <x-form-textarea name="description" label="Описание" />
        <x-button type="submit">Сохранить</x-button>
    </form>
</x-layouts.admin>
