<x-layouts.admin title="Аренды">
    <x-page-title title="Аренды" />
    <div class="overflow-x-auto rounded-md border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-100 text-left text-stone-700"><tr><th class="px-4 py-3">Книга</th><th class="px-4 py-3">Пользователь</th><th class="px-4 py-3">Срок</th><th class="px-4 py-3">Статус</th><th class="px-4 py-3"></th></tr></thead>
            <tbody class="divide-y divide-stone-200">
                @foreach($rentals as $rental)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $rental->book->title }}</td>
                        <td class="px-4 py-3">{{ $rental->user->email }}</td>
                        <td class="px-4 py-3">{{ $rental->starts_at->format('d.m.Y') }} - {{ $rental->ends_at->format('d.m.Y') }}</td>
                        <td class="px-4 py-3"><x-status-badge :status="$rental->status" /></td>
                        <td class="px-4 py-3 text-right">
                            @if($rental->status !== \App\Enums\RentalStatus::Completed)
                                <form method="POST" action="{{ route('admin.rentals.complete', $rental) }}">
                                    @csrf @method('PATCH')
                                    <button class="text-emerald-800" type="submit">Завершить</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $rentals->links() }}</div>
</x-layouts.admin>
