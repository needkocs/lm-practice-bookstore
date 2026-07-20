<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';

const open = ref(false);
const title = ref('');
const action = ref('');
const price = ref('');
const formId = ref('');

function show(event) {
    const trigger = event.target.closest('[data-confirm-form]');

    if (!trigger) {
        return;
    }

    event.preventDefault();
    title.value = trigger.dataset.confirmTitle;
    action.value = trigger.dataset.confirmAction;
    price.value = trigger.dataset.confirmPrice;
    formId.value = trigger.dataset.confirmForm;
    open.value = true;
    document.body.style.overflow = 'hidden';
}

function close() {
    open.value = false;
    document.body.style.overflow = '';
}

function submit() {
    document.getElementById(formId.value)?.submit();
}

function onKeydown(event) {
    if (event.key === 'Escape') {
        close();
    }
}

onMounted(() => {
    document.addEventListener('click', show);
    document.addEventListener('keydown', onKeydown);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', show);
    document.removeEventListener('keydown', onKeydown);
    document.body.style.overflow = '';
});
</script>

<template>
    <div v-if="open" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/50 p-4" role="dialog" aria-modal="true">
        <div class="w-full max-w-md rounded-md bg-white p-6 shadow-xl">
            <h2 class="text-lg font-semibold text-stone-950">{{ action }}</h2>
            <div class="mt-4 space-y-2 text-sm text-stone-700">
                <p><span class="font-medium">Книга:</span> {{ title }}</p>
                <p><span class="font-medium">Цена:</span> {{ price }}</p>
            </div>
            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button class="rounded-md border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-100" type="button" @click="close">Отмена</button>
                <button class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800" type="button" @click="submit">Подтвердить</button>
            </div>
        </div>
    </div>
</template>
