<template>
    <PublicLayout>
        <Head title="Privacy" />
        <article class="mx-auto max-w-2xl px-6 py-16 sm:px-8 sm:py-24">
            <p
                class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-700"
            >
                Legal
            </p>
            <h1 class="mt-3 text-4xl font-bold tracking-tight text-surface-950">
                Privacy
            </h1>
            <p class="mt-6 text-lg leading-relaxed text-surface-600">
                KraftBunk is built privacy-first. We collect the minimum we need
                to run your account, isolate each user’s data, and do not sell
                personal information.
            </p>
            <p class="mt-4 text-lg leading-relaxed text-surface-600">
                A full privacy notice will be published before paid billing
                starts.
            </p>
        </article>
    </PublicLayout>
</template>

<script setup lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>
