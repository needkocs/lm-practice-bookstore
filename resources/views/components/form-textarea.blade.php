@props(['name', 'label', 'value' => null])

<div class="space-y-1.5">
    <label class="block text-sm font-medium text-stone-800" for="{{ $name }}">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="5" {{ $attributes->merge(['class' => 'w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20']) }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
