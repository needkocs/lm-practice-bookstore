<script setup>
import { onMounted, ref } from 'vue';

const props = defineProps({
    type: { type: String, required: true },
    message: { type: String, required: true },
});

const visible = ref(Boolean(props.message));

onMounted(() => {
    window.setTimeout(() => {
        visible.value = false;
    }, 5000);
});
</script>

<template>
    <div
        v-if="visible"
        class="fixed right-4 top-4 z-50 flex max-w-sm items-start gap-3 rounded-md border bg-white p-4 text-sm shadow-lg"
        :class="type === 'error' ? 'border-red-200 text-red-800' : 'border-emerald-200 text-emerald-800'"
        role="status"
    >
        <span class="pt-0.5 font-medium">{{ message }}</span>
        <button class="ml-auto text-stone-500 hover:text-stone-900" type="button" aria-label="Закрыть" @click="visible = false">x</button>
    </div>
</template>
