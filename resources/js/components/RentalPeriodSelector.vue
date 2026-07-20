<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    periods: { type: Array, required: true },
});

const selected = ref(props.periods[0]?.value ?? '');
const current = computed(() => props.periods.find((period) => period.value === selected.value));
</script>

<template>
    <div class="space-y-3">
        <input type="hidden" name="period" :value="selected">
        <div class="grid gap-2 sm:grid-cols-3">
            <button
                v-for="period in periods"
                :key="period.value"
                class="rounded-md border px-3 py-2 text-left text-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-600"
                :class="selected === period.value ? 'border-emerald-700 bg-emerald-50 text-emerald-900' : 'border-stone-300 text-stone-700 hover:bg-stone-100'"
                type="button"
                @click="selected = period.value"
            >
                <span class="block font-medium">{{ period.label }}</span>
                <span class="text-stone-600">{{ period.price }} ₽</span>
            </button>
        </div>
        <p v-if="current" class="text-sm text-stone-600">Выбран срок: {{ current.label }}, цена {{ current.price }} ₽</p>
    </div>
</template>
