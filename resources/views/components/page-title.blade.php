@props(['title', 'subtitle' => null])

<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-semibold tracking-normal text-stone-950">{{ $title }}</h1>
        @if($subtitle)
            <p class="mt-1 max-w-2xl text-sm text-stone-600">{{ $subtitle }}</p>
        @endif
    </div>
    @if($slot->isNotEmpty())
        <div>{{ $slot }}</div>
    @endif
</div>
