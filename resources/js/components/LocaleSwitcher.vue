<script setup lang="ts">
import {router, usePage} from "@inertiajs/vue3";
import type {Locale} from "@/types/global";

const page = usePage();

function switchLocale(locale: Locale): void {
    if (locale === page.props.locale) {
        return;
    }

    router.post(
        '/locale',
        { locale },
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                document.documentElement.lang = locale;
            },
        },
    );
}
</script>

<template>
    <div class="flex gap-1 rounded border border-zinc-800 p-0.5 text-xs">
        <button
            v-for="option in page.props.locales"
            :key="option.value"
            type="button"
            :title="option.label"
            class="rounded px-2.5 py-1.5 font-medium transition md:px-2 md:py-1"
            :class="
                option.value === page.props.locale
                    ? 'bg-red-600 text-white'
                    : 'text-zinc-500 hover:text-zinc-200'
            "
            @click="switchLocale(option.value)"
        >
            {{ option.value.toUpperCase()}}
        </button>
    </div>
</template>

