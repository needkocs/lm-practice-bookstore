<x-layouts.admin title="Редактировать категорию">
    <x-page-title title="Редактировать категорию" />
    <form class="max-w-2xl space-y-4 rounded-md border border-stone-200 bg-white p-5" method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf @method('PUT')
        <x-form-field name="name" label="Название" :value="$category->name" required />
        <x-form-textarea name="description" label="Описание" :value="$category->description" />
        <x-button type="submit">Сохранить</x-button>
    </form>
</x-layouts.admin>
