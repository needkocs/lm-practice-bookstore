<script setup>
import { ref } from 'vue';

defineProps({
    authenticated: { type: Boolean, default: false },
    admin: { type: Boolean, default: false },
    csrf: { type: String, required: true },
    routes: { type: Object, required: true },
});

const open = ref(false);
</script>

<template>
    <button
        class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-stone-300 text-stone-700 transition hover:bg-stone-100 focus:outline-none focus:ring-2 focus:ring-emerald-600 md:hidden"
        type="button"
        aria-label="Открыть меню"
        @click="open = !open"
    >
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
        </svg>
    </button>
    <div v-if="open" class="absolute left-4 right-4 top-16 z-40 rounded-md border border-stone-200 bg-white p-3 shadow-lg md:hidden">
        <nav class="grid gap-1 text-sm font-medium text-stone-700">
            <a class="rounded-md px-3 py-2 hover:bg-stone-100" :href="routes.catalog">Каталог</a>
            <template v-if="authenticated">
                <a class="rounded-md px-3 py-2 hover:bg-stone-100" :href="routes.profile">Личный кабинет</a>
                <a v-if="admin" class="rounded-md px-3 py-2 hover:bg-stone-100" :href="routes.admin">Админка</a>
                <form method="POST" :action="routes.logout">
                    <input type="hidden" name="_token" :value="csrf">
                    <button class="w-full rounded-md px-3 py-2 text-left hover:bg-stone-100" type="submit">Выход</button>
                </form>
            </template>
            <template v-else>
                <a class="rounded-md px-3 py-2 hover:bg-stone-100" :href="routes.login">Вход</a>
                <a class="rounded-md px-3 py-2 hover:bg-stone-100" :href="routes.register">Регистрация</a>
            </template>
        </nav>
    </div>
</template>
