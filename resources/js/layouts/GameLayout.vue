<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const page = usePage();

const appName = computed(() => page.props.appName);
const isActive = (url: string) => page.url === url;

// Demonstration of a persistent layout: the value survives page transitions
const detectiveNote = ref('');
</script>

<template>
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-zinc-800">
            <div class="mx-auto flex max-w-5xl items-center justify-between gap-6 px-6 py-4">
                <Link href="/" class="font-semibold uppercase tracking-[0.3em] text-red-600">
                    {{ appName }}
                </Link>

                <input
                    v-model="detectiveNote"
                    placeholder="Заметка детектива…"
                    class="w-64 rounded border border-zinc-800 bg-zinc-900 px-3 py-1.5 text-sm placeholder:text-zinc-600 focus:border-red-600 focus:outline-none"
                />

                <nav class="flex gap-6 text-sm">
                    <Link
                        href="/"
                        :class="isActive('/') ? 'text-zinc-100' : 'text-zinc-500 hover:text-zinc-300'"
                    >
                        Главная
                    </Link>
                    <Link
                        href="/briefing"
                        :class="isActive('/briefing') ? 'text-zinc-100' : 'text-zinc-500 hover:text-zinc-300'"
                    >
                        Брифинг
                    </Link>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <slot />
        </main>
    </div>
</template>
