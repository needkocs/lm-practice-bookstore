<x-layouts.admin title="Книги">
    <x-page-title title="Книги">
        <x-link-button href="{{ route('admin.books.create') }}">Добавить книгу</x-link-button>
    </x-page-title>
    <div class="overflow-x-auto rounded-md border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-100 text-left text-stone-700"><tr><th class="px-4 py-3">Книга</th><th class="px-4 py-3">Автор</th><th class="px-4 py-3">Статус</th><th class="px-4 py-3">Остаток</th><th class="px-4 py-3"></th></tr></thead>
            <tbody class="divide-y divide-stone-200">
                @foreach($books as $book)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $book->title }}</td>
                        <td class="px-4 py-3">{{ $book->author->name }}</td>
                        <td class="px-4 py-3"><x-status-badge :status="$book->status" /></td>
                        <td class="px-4 py-3">{{ $book->available_copies }}</td>
                        <td class="px-4 py-3 text-right">
                            <a class="text-emerald-800" href="{{ route('admin.books.edit', $book) }}">Редактировать</a>
                            <form class="ml-3 inline" method="POST" action="{{ route('admin.books.destroy', $book) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-700" type="submit">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $books->links() }}</div>
</x-layouts.admin>
