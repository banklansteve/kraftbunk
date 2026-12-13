<template>
    <div class="flex min-h-screen flex-col bg-surface-50">
        <div
            class="flex flex-1 flex-col items-center px-4 pt-6 sm:justify-center sm:pt-0"
        >
            <div>
                <Link href="/">
                    <ApplicationLogo
                        class="h-16 w-16 fill-current text-brand-700"
                    />
                </Link>
            </div>

            <div
                class="mt-6 w-full overflow-hidden rounded-none bg-white px-6 py-4 shadow-md sm:max-w-md sm:rounded-xl"
            >
                <slot />
            </div>
        </div>
        <SiteFooter />
    </div>
</template>

<script setup lang="ts">
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import SiteFooter from '@/Components/layout/SiteFooter.vue';
import { Link } from '@inertiajs/vue3';
</script>
