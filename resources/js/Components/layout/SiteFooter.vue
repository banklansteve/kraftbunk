<template>
    <footer class="bg-canvas">
        <div
            class="mx-auto w-full max-w-[86rem] px-6 pb-8 pt-12 sm:px-10 sm:pt-16 lg:px-14"
        >
            <div
                class="flex flex-col gap-12 lg:flex-row lg:items-start lg:justify-between lg:gap-10"
            >
                <div class="max-w-xs">
                    <Link
                        :href="route('home')"
                        class="inline-flex items-center gap-3 text-brand-800"
                    >
                        <LogoMark size="lg" />
                        <span class="text-2xl font-bold tracking-tight"
                            >KraftBunk</span
                        >
                    </Link>
                    <p class="mt-4 text-[15px] text-surface-500">
                        Built for tradespeople.
                    </p>
                </div>

                <nav
                    class="grid grid-cols-3 gap-6 sm:gap-12 lg:gap-16"
                    aria-label="Footer"
                >
                    <div v-for="group in groups" :key="group.title">
                        <p
                            class="text-[11px] font-semibold uppercase tracking-[0.16em] text-brand-800"
                        >
                            {{ group.title }}
                        </p>
                        <ul class="mt-4 space-y-2.5">
                            <li v-for="item in group.links" :key="item.label">
                                <Link
                                    :href="item.href"
                                    class="text-[15px] text-surface-700 transition duration-200 hover:text-brand-800"
                                >
                                    {{ item.label }}
                                </Link>
                            </li>
                        </ul>
                    </div>
                </nav>

                <div
                    class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-end lg:shrink-0"
                >
                    <Link
                        v-if="canLogin"
                        :href="route('login')"
                        class="inline-flex min-h-11 items-center justify-center px-2 text-base font-medium text-surface-700 transition duration-200 hover:text-brand-800"
                    >
                        Log in
                    </Link>
                    <Button
                        v-if="canRegister"
                        :href="route('register')"
                        size="md"
                        class="min-h-11 px-6"
                    >
                        Start free
                    </Button>
                </div>
            </div>

            <p
                class="mt-12 border-t border-surface-200/80 pt-6 text-center text-sm text-surface-400"
            >
                © {{ year }} KraftBunk. All rights reserved.
            </p>
        </div>
    </footer>
</template>

<script setup lang="ts">
import LogoMark from '@/Components/domain/landing/LogoMark.vue';
import Button from '@/Components/ui/Button.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();

const canLogin = computed(() => page.props.canLogin);
const canRegister = computed(() => page.props.canRegister);
const year = new Date().getFullYear();

const home = route('home');

const groups = [
    {
        title: 'Product',
        links: [
            { label: 'Features', href: `${home}#features` },
            { label: 'Pricing', href: `${home}#pricing` },
            { label: 'How it works', href: `${home}#how` },
        ],
    },
    {
        title: 'Company',
        links: [
            { label: 'About', href: route('about') },
            { label: 'Contact', href: route('contact') },
        ],
    },
    {
        title: 'Legal',
        links: [
            { label: 'Privacy', href: route('privacy') },
            { label: 'Terms', href: route('terms') },
        ],
    },
];
</script>
