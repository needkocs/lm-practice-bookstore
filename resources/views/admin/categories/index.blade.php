<x-layouts.admin title="Категории">
    <x-page-title title="Категории">
        <x-link-button href="{{ route('admin.categories.create') }}">Добавить категорию</x-link-button>
    </x-page-title>
    <div class="overflow-x-auto rounded-md border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-100 text-left text-stone-700"><tr><th class="px-4 py-3">Название</th><th class="px-4 py-3">Книг</th><th class="px-4 py-3"></th></tr></thead>
            <tbody class="divide-y divide-stone-200">
                @foreach($categories as $category)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                        <td class="px-4 py-3">{{ $category->books_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a class="text-emerald-800" href="{{ route('admin.categories.edit', $category) }}">Редактировать</a>
                            <form class="ml-3 inline" method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-700" type="submit">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $categories->links() }}</div>
</x-layouts.admin>
