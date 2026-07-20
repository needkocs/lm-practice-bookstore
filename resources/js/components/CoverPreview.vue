<script setup>
import { ref } from 'vue';

const props = defineProps({
    currentUrl: { type: String, default: '' },
});

const preview = ref(props.currentUrl);

function updatePreview(event) {
    const file = event.target.files?.[0];

    if (!file) {
        preview.value = props.currentUrl;
        return;
    }

    preview.value = URL.createObjectURL(file);
}
</script>

<template>
    <div class="space-y-3">
        <input
            class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm"
            name="cover"
            type="file"
            accept="image/jpeg,image/png,image/webp"
            @change="updatePreview"
        >
        <div class="flex h-56 w-40 items-center justify-center overflow-hidden rounded-md border border-stone-200 bg-stone-100">
            <img v-if="preview" :src="preview" class="h-full w-full object-cover" alt="Предварительный просмотр обложки">
            <span v-else class="px-4 text-center text-sm text-stone-500">Обложка не выбрана</span>
        </div>
    </div>
</template>
