<template>
    <div class="flex min-h-screen flex-col bg-white text-surface-900">
        <header class="border-b border-surface-100 bg-white">
            <div
                class="mx-auto flex h-[4.5rem] w-full max-w-[86rem] items-center px-6 sm:h-20 sm:px-10 lg:px-14"
            >
                <Link
                    :href="route('home')"
                    class="inline-flex items-center gap-3 text-brand-800"
                    aria-label="KraftBunk"
                >
                    <LogoMark />
                    <span class="text-xl font-bold tracking-tight"
                        >KraftBunk</span
                    >
                </Link>
            </div>
        </header>
        <main class="flex-1">
            <slot />
        </main>
        <SiteFooter />
    </div>
</template>

<script setup lang="ts">
import LogoMark from '@/Components/domain/landing/LogoMark.vue';
import SiteFooter from '@/Components/layout/SiteFooter.vue';
import { Link } from '@inertiajs/vue3';
</script>
