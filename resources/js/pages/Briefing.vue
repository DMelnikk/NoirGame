<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    victim: string;
    location: string;
}>();
</script>

<template>
    <Head title="Брифинг" />

    <div class="mx-auto flex max-w-xl flex-col gap-4 px-6 py-24">
        <h1 class="text-2xl font-semibold">Брифинг</h1>
        <p class="text-zinc-400">
            Жертва: <span class="text-zinc-100">{{ victim }}</span>
        </p>
        <p class="text-zinc-400">
            Место: <span class="text-zinc-100">{{ location }}</span>
        </p>

        <Link href="/" class="text-red-500 hover:underline">← Назад</Link>
    </div>
</template>
