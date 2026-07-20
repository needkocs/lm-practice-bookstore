@props(['name', 'label', 'type' => 'text', 'value' => null])

<div class="space-y-1.5">
    <label class="block text-sm font-medium text-stone-800" for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" {{ $attributes->merge(['class' => 'w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20']) }}>
    @error($name)
        <p class="text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
