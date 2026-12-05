<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import {useTranslations} from "@/composables/useTranslations";
import LocaleSwitcher from "@/components/LocaleSwitcher.vue";

const page = usePage();

const { t } = useTranslations();

const appName = computed(() => page.props.appName);
const isActive = (url: string) => page.url === url;

// Demonstration of a persistent layout: the value survives page transitions
const detectiveNote = ref('');
</script>

<template>
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-zinc-800">
            <div
                class="mx-auto grid max-w-5xl grid-cols-[1fr_auto] items-center gap-x-6 gap-y-3 px-4 py-3 sm:px-6 sm:py-4 md:grid-cols-[1fr_auto_1fr]"
            >
                <Link href="/" class="justify-self-start font-semibold uppercase tracking-[0.3em] text-red-600">
                    {{ appName }}
                </Link>

                <nav class="order-last col-span-2 flex items-center justify-center gap-6 text-sm md:order-none md:col-span-1">
                    <Link
                        href="/"
                        :class="isActive('/') ? 'text-zinc-100' : 'text-zinc-500 hover:text-zinc-300'"
                    >
                        {{ t('Home') }}
                    </Link>
                    <Link
                        href="/briefing"
                        :class="isActive('/briefing') ? 'text-zinc-100' : 'text-zinc-500 hover:text-zinc-300'"
                    >
                        {{ t('Briefing') }}
                    </Link>
                </nav>

                <div class="flex items-center justify-end gap-4">
                    <input
                        v-model="detectiveNote"
                        :placeholder="t('Detective note…')"
                        class="hidden w-48 rounded border border-zinc-800 bg-zinc-900 px-3 py-1.5 text-sm placeholder:text-zinc-600 focus:border-red-600 focus:outline-none md:block"
                    />
                    <LocaleSwitcher />
                </div>
            </div>
        </header>

        <main class="flex-1">
            <slot />
        </main>
    </div>
</template>
