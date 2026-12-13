<template>
    <PublicLayout>
        <Head :title="title" />
        <article class="mx-auto max-w-3xl px-6 py-16 sm:px-8 sm:py-24">
            <p
                class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-700"
            >
                Legal
            </p>
            <h1 class="mt-3 text-4xl font-bold tracking-tight text-surface-950">
                {{ title }}
            </h1>
            <p class="mt-3 text-sm text-surface-400">
                Last updated {{ updated }}
            </p>
            <div
                class="mt-8 space-y-4 text-[17px] leading-relaxed text-surface-600 [&_h2]:mt-10 [&_h2]:text-xl [&_h2]:font-bold [&_h2]:tracking-tight [&_h2]:text-surface-950 [&_li]:mt-1.5 [&_ul]:list-disc [&_ul]:space-y-1.5 [&_ul]:pl-5"
            >
                <slot />
            </div>
            <nav
                class="mt-14 flex flex-wrap gap-x-5 gap-y-2 border-t border-surface-200 pt-6 text-sm text-surface-500"
                aria-label="Other legal pages"
            >
                <Link
                    v-for="link in links"
                    :key="link.href"
                    :href="link.href"
                    class="inline-flex min-h-11 items-center hover:text-brand-800"
                >
                    {{ link.label }}
                </Link>
            </nav>
        </article>
    </PublicLayout>
</template>

<script setup lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

withDefaults(
    defineProps<{
        title: string;
        updated?: string;
    }>(),
    {
        updated: '13 December 2026',
    },
);

const links = [
    { label: 'Privacy policy', href: route('privacy') },
    { label: 'Terms of service', href: route('terms') },
    { label: 'Review policy', href: route('review-policy') },
    { label: 'Data processing agreement', href: route('dpa') },
];
</script>
