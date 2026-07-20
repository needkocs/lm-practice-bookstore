<script setup>
function resetFilters() {
    window.location.href = '/catalog';
}
</script>

<template>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
        <slot />
        <button class="rounded-md border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-100" type="button" @click="resetFilters">
            Сбросить
        </button>
    </div>
</template>
