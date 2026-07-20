<x-layouts.app title="Личный кабинет">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <x-page-title title="Личный кабинет" subtitle="{{ $user->name }} · {{ $user->email }}" />

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-md border border-stone-200 bg-white p-5">
                <h2 class="text-lg font-semibold text-stone-950">Покупки</h2>
                <div class="mt-4 space-y-3">
                    @forelse($user->purchases->sortByDesc('purchased_at') as $purchase)
                        <div class="rounded-md border border-stone-200 p-4">
                            <p class="font-medium text-stone-950">{{ $purchase->book->title }}</p>
                            <p class="text-sm text-stone-600">{{ $purchase->purchased_at->format('d.m.Y') }} · {{ number_format((float) $purchase->price, 0, ',', ' ') }} ₽</p>
                        </div>
                    @empty
                        <p class="text-sm text-stone-600">Покупок пока нет.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-md border border-stone-200 bg-white p-5">
                <h2 class="text-lg font-semibold text-stone-950">Аренды</h2>
                <div class="mt-4 space-y-3">
                    @forelse($user->rentals->sortByDesc('starts_at') as $rental)
                        <div class="rounded-md border border-stone-200 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="font-medium text-stone-950">{{ $rental->book->title }}</p>
                                <x-status-badge :status="$rental->status" />
                            </div>
                            <p class="mt-1 text-sm text-stone-600">{{ $rental->period->label() }} · до {{ $rental->ends_at->format('d.m.Y') }} · {{ number_format((float) $rental->price, 0, ',', ' ') }} ₽</p>
                        </div>
                    @empty
                        <p class="text-sm text-stone-600">Аренд пока нет.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </section>
</x-layouts.app>
