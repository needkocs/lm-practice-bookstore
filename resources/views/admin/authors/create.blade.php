<x-layouts.admin title="Добавить автора">
    <x-page-title title="Добавить автора" />
    <form class="max-w-2xl space-y-4 rounded-md border border-stone-200 bg-white p-5" method="POST" action="{{ route('admin.authors.store') }}">
        @csrf
        <x-form-field name="name" label="Имя" required />
        <x-form-textarea name="bio" label="Описание" />
        <x-button type="submit">Сохранить</x-button>
    </form>
</x-layouts.admin>
