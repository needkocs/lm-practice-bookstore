<x-layouts.admin title="Авторы">
    <x-page-title title="Авторы">
        <x-link-button href="{{ route('admin.authors.create') }}">Добавить автора</x-link-button>
    </x-page-title>
    <div class="overflow-x-auto rounded-md border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-100 text-left text-stone-700"><tr><th class="px-4 py-3">Имя</th><th class="px-4 py-3">Книг</th><th class="px-4 py-3"></th></tr></thead>
            <tbody class="divide-y divide-stone-200">
                @foreach($authors as $author)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $author->name }}</td>
                        <td class="px-4 py-3">{{ $author->books_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a class="text-emerald-800" href="{{ route('admin.authors.edit', $author) }}">Редактировать</a>
                            <form class="ml-3 inline" method="POST" action="{{ route('admin.authors.destroy', $author) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-700" type="submit">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $authors->links() }}</div>
</x-layouts.admin>
