@props(['title', 'message'])

<div class="rounded-md border border-dashed border-stone-300 bg-white p-8 text-center">
    <h2 class="text-base font-semibold text-stone-900">{{ $title }}</h2>
    <p class="mt-2 text-sm text-stone-600">{{ $message }}</p>
</div>
