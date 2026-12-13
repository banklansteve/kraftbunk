<template>
    <section
        id="pricing"
        class="relative scroll-mt-24 overflow-hidden py-16 text-white sm:scroll-mt-28 sm:py-24 lg:py-28"
        style="
            background:
                radial-gradient(
                    ellipse 90% 55% at 50% -18%,
                    rgba(251, 191, 36, 0.16),
                    transparent 55%
                ),
                radial-gradient(
                    ellipse 70% 50% at 100% 85%,
                    rgba(13, 148, 136, 0.28),
                    transparent 52%
                ),
                radial-gradient(
                    ellipse 55% 40% at 0% 100%,
                    rgba(15, 118, 110, 0.32),
                    transparent 48%
                ),
                linear-gradient(165deg, #07403c 0%, #042f2e 42%, #021a19 100%);
        "
    >
        <div
            class="pointer-events-none absolute inset-0 opacity-[0.12] mix-blend-overlay [background-image:radial-gradient(rgba(255,255,255,0.85)_0.8px,transparent_0.8px)] [background-size:14px_14px]"
            aria-hidden="true"
        ></div>

        <div class="relative z-10 mx-auto w-full max-w-6xl px-5 sm:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p
                    class="text-[11px] font-semibold uppercase tracking-[0.22em] text-accent-400 sm:text-xs"
                >
                    Pricing
                </p>
                <h2
                    class="mt-4 text-balance text-[2.15rem] font-bold leading-[1.12] tracking-tight sm:text-[3.05rem] lg:text-[3.35rem] lg:leading-[1.1]"
                >
                    Start free. Upgrade when it
                    <span class="text-accent-400">earns its keep.</span>
                </h2>
                <p
                    class="mx-auto mt-4 max-w-lg text-[15px] leading-relaxed text-brand-100/75 sm:mt-5 sm:text-lg"
                >
                    No contracts. No setup fee. Cancel anytime and take your
                    data with you.
                </p>
            </div>

            <div
                class="mx-auto mt-10 grid max-w-4xl gap-5 sm:mt-14 md:grid-cols-2 md:items-stretch md:gap-6 lg:gap-8"
            >
                <article
                    class="order-2 flex h-full flex-col rounded-[1.75rem] bg-white/[0.06] p-6 ring-1 ring-white/10 sm:p-8 md:order-1"
                >
                    <h3 class="text-xl font-bold tracking-tight">Free</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-brand-100/70">
                        Log jobs, send invoices and look professional from day
                        one.
                    </p>
                    <p class="mt-6 flex items-end gap-1.5">
                        <span class="text-5xl font-bold tracking-tight"
                            >£0</span
                        >
                        <span class="mb-1.5 text-sm text-brand-100/70"
                            >forever</span
                        >
                    </p>
                    <p class="text-xs text-brand-100/55">No card needed</p>
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="mt-6 inline-flex min-h-12 w-full items-center justify-center rounded-full border border-white/25 bg-transparent px-5 text-base font-semibold text-white transition duration-200 hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40 active:scale-[0.98] motion-reduce:transition-none motion-reduce:active:scale-100"
                    >
                        Start free
                    </Link>
                    <ul class="mt-7 flex-1 space-y-3 text-sm text-brand-50">
                        <li
                            v-for="item in freeFeatures"
                            :key="item"
                            class="flex items-start gap-2.5"
                        >
                            <span
                                class="mt-0.5 shrink-0 text-brand-300"
                                aria-hidden="true"
                            >
                                <svg
                                    viewBox="0 0 256 256"
                                    fill="currentColor"
                                    class="h-5 w-5"
                                >
                                    <path :d="checkPath" />
                                </svg>
                            </span>
                            {{ item }}
                        </li>
                    </ul>
                </article>

                <article
                    class="relative order-1 flex h-full flex-col rounded-[1.75rem] bg-white p-6 pt-8 text-surface-950 shadow-[0_28px_64px_-24px_rgba(2,6,23,0.55)] ring-1 ring-accent-400/35 sm:p-8 sm:pt-9 md:order-2 lg:p-9"
                >
                    <span
                        class="absolute left-1/2 top-0 -translate-x-1/2 -translate-y-1/2 rounded-full bg-accent-400 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-surface-950"
                    >
                        Most popular
                    </span>
                    <h3 class="text-xl font-bold tracking-tight">Pro</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-surface-500">
                        Get paid faster, win more work, stay tax-ready.
                    </p>
                    <p class="mt-6 flex items-end gap-1.5">
                        <span class="text-5xl font-bold tracking-tight"
                            >£7</span
                        >
                        <span class="mb-1.5 text-sm text-surface-500"
                            >per month</span
                        >
                    </p>
                    <p
                        class="inline-flex w-fit rounded-full bg-accent-50 px-2.5 py-0.5 text-xs font-semibold text-accent-800"
                    >
                        or £70 a year — 2 months free
                    </p>
                    <Button
                        v-if="canRegister"
                        :href="route('register')"
                        variant="secondary"
                        size="lg"
                        class="mt-6 min-h-12 w-full rounded-full px-8 shadow-md shadow-accent-500/25"
                    >
                        Start 14-day trial
                    </Button>
                    <p
                        class="mt-6 text-[11px] font-semibold uppercase tracking-[0.14em] text-surface-400"
                    >
                        Everything in Free, plus
                    </p>
                    <ul class="mt-3 flex-1 space-y-3 text-sm text-surface-800">
                        <li
                            v-for="item in proFeatures"
                            :key="item"
                            class="flex items-start gap-2.5"
                        >
                            <span
                                class="mt-0.5 shrink-0 text-success-600"
                                aria-hidden="true"
                            >
                                <svg
                                    viewBox="0 0 256 256"
                                    fill="currentColor"
                                    class="h-5 w-5"
                                >
                                    <path :d="checkPath" />
                                </svg>
                            </span>
                            {{ item }}
                        </li>
                    </ul>
                </article>
            </div>

            <p
                class="mt-10 flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-center text-xs text-brand-100/55 sm:mt-12 sm:text-sm"
            >
                <span>Cancel any time, no contract</span>
                <span aria-hidden="true" class="hidden sm:inline">·</span>
                <span>Export or delete your data whenever you like</span>
                <span aria-hidden="true" class="hidden sm:inline">·</span>
                <span>Card only when you upgrade</span>
            </p>
        </div>
    </section>
</template>

<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import { Link } from '@inertiajs/vue3';

defineProps<{
    canRegister: boolean;
}>();

const checkPath =
    'M228.24,76.24l-128,128a6,6,0,0,1-8.48,0l-56-56a6,6,0,0,1,8.48-8.48L96,191.51,219.76,67.76a6,6,0,0,1,8.48,8.48Z';

const freeFeatures = [
    '5 invoices a month',
    '10 active jobs with before and after photos',
    'Unlimited customers',
    'Share by WhatsApp, SMS or email',
    'Public profile with KraftBunk branding',
];

const proFeatures = [
    'Unlimited jobs, quotes and invoices',
    'Automatic payment reminders',
    'Verified review requests',
    'Tax pot and running estimate',
    'Expenses, receipt photos and mileage',
    'MTD-ready CSV and PDF export',
    'Your own profile link, no KraftBunk branding',
];
</script>
