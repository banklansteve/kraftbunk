<template>
    <PublicLayout>
        <Head title="Contact" />
        <article class="mx-auto max-w-2xl px-6 py-16 sm:px-8 sm:py-24">
            <p
                class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-700"
            >
                Company
            </p>
            <h1 class="mt-3 text-4xl font-bold tracking-tight text-surface-950">
                Contact
            </h1>
            <p class="mt-6 text-lg leading-relaxed text-surface-600">
                KraftBunk is built in the UK for tradespeople. Start a free
                account and we will be able to reach you as support lands.
            </p>
            <div class="mt-8">
                <Button :href="route('register')" size="lg">
                    Start free
                </Button>
            </div>
        </article>
    </PublicLayout>
</template>

<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>
