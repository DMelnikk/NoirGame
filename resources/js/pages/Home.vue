<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {useTranslations} from "@/composables/useTranslations";


const { t } = useTranslations();

defineProps<{
    caseTitle: string;
}>();
</script>

<template>
    <Head :title="t('Home')" />

    <div class="flex flex-col items-center justify-center gap-6 px-4 py-16 text-center sm:py-32">
        <h1 class="text-2xl font-bold text-balance text-red-600 sm:text-4xl">
            {{ caseTitle }}
        </h1>

        <Link
            href="/briefing"
            class="rounded border border-zinc-700 px-4 py-2 text-zinc-300 transition hover:border-red-600 hover:text-red-500"
        >
            {{ t('Open briefing') }} →
        </Link>
    </div>
</template>
