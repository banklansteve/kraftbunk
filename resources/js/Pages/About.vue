<template>
    <PublicLayout>
        <Head title="About" />
        <article class="mx-auto max-w-2xl px-6 py-16 sm:px-8 sm:py-24">
            <p
                class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-700"
            >
                Company
            </p>
            <h1 class="mt-3 text-4xl font-bold tracking-tight text-surface-950">
                About KraftBunk
            </h1>
            <p class="mt-6 text-lg leading-relaxed text-surface-600">
                KraftBunk helps UK tradespeople log work, collect verified
                reviews, and win the next job with proof that lasts.
            </p>
            <p class="mt-4 text-lg leading-relaxed text-surface-600">
                It is a mobile-first toolkit for the stretch between the job and
                the invoice — not a lead marketplace, and not a heavy office
                suite.
            </p>
        </article>
    </PublicLayout>
</template>

<script setup lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>
