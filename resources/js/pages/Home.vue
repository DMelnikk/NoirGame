<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    caseTitle: string;
}>();
</script>

<template>
    <Head title="Главная" />

    <div class="flex flex-col items-center justify-center gap-6 py-32">
        <h1 class="text-4xl font-bold text-red-600">{{ caseTitle }}</h1>

        <Link
            href="/briefing"
            class="rounded border border-zinc-700 px-4 py-2 text-zinc-300 transition hover:border-red-600 hover:text-red-500"
        >
            Открыть брифинг →
        </Link>
    </div>
</template>
