<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

import {useTranslations} from "@/composables/useTranslations";


const { t } = useTranslations();

defineProps<{
    victim: string;
    location: string;
}>();
</script>

<template>
    <Head :title="t('Briefing')" />

    <div class="mx-auto flex max-w-xl flex-col gap-4 px-4 py-12 sm:px-6 sm:py-24">
        <h1 class="text-2xl font-semibold">Брифинг</h1>
        <p class="text-zinc-400">
            {{t('Victim')}}: <span class="text-zinc-100">{{ victim }}</span>
        </p>
        <p class="text-zinc-400">
            {{t('Location')}}: <span class="text-zinc-100">{{ location }}</span>
        </p>

        <Link href="/" class="text-red-500 hover:underline">← {{t('Back')}}</Link>
    </div>
</template>
