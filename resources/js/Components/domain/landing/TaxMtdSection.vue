<template>
    <section
        id="tax"
        class="relative scroll-mt-24 overflow-hidden bg-brand-950 py-16 text-white sm:scroll-mt-28 sm:py-24 lg:py-28"
    >
        <div
            class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-accent-500/10 blur-3xl"
            aria-hidden="true"
        ></div>
        <div
            class="pointer-events-none absolute -bottom-28 -left-16 h-72 w-72 rounded-full bg-brand-700/30 blur-3xl"
            aria-hidden="true"
        ></div>

        <div
            class="relative z-10 mx-auto w-full max-w-[86rem] px-5 sm:px-8 lg:px-10"
        >
            <div
                class="grid items-center gap-12 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)] lg:gap-14 xl:gap-20"
            >
                <div>
                    <p
                        class="text-[11px] font-semibold uppercase tracking-[0.2em] text-accent-400 sm:text-xs sm:tracking-[0.22em]"
                    >
                        Tax pot &amp; MTD-ready records
                    </p>
                    <h2
                        class="mt-4 text-balance text-[2.15rem] font-bold leading-[1.12] tracking-tight sm:text-[3.05rem] lg:text-[3.25rem] lg:leading-[1.1]"
                    >
                        See what to
                        <span class="whitespace-nowrap text-accent-400"
                            >keep aside</span
                        >.
                        <br class="hidden sm:block" />
                        Open the quarter with the file already made.
                    </h2>
                    <p
                        class="mt-5 max-w-xl text-[15px] leading-relaxed text-brand-100/80 sm:text-lg sm:leading-8"
                    >
                        Paid invoices, expenses and mileage feed a running
                        estimate of income tax and Class 4 NI. Categories stay
                        in their quarters, so period-end is a look-over — not a
                        reconstruction from van receipts.
                    </p>

                    <ul class="mt-8 space-y-5">
                        <li
                            v-for="point in points"
                            :key="point.title"
                            class="flex items-start gap-3.5"
                        >
                            <span
                                class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/10 text-accent-400"
                            >
                                <svg
                                    viewBox="0 0 256 256"
                                    fill="currentColor"
                                    aria-hidden="true"
                                    class="h-5 w-5"
                                >
                                    <path :d="point.path" />
                                </svg>
                            </span>
                            <div class="min-w-0 pt-0.5">
                                <p class="font-semibold text-white">
                                    {{ point.title }}
                                </p>
                                <p
                                    class="mt-0.5 text-sm leading-relaxed text-brand-100/70 sm:text-[15px]"
                                >
                                    {{ point.body }}
                                </p>
                            </div>
                        </li>
                    </ul>

                    <div
                        class="mt-8 rounded-2xl bg-white/[0.06] p-4 ring-1 ring-white/10 sm:p-5"
                    >
                        <p
                            class="text-[11px] font-semibold uppercase tracking-[0.16em] text-brand-100/70"
                        >
                            Making Tax Digital for Income Tax
                        </p>
                        <ul class="mt-3 space-y-2.5">
                            <li
                                v-for="step in mtdSteps"
                                :key="step.date"
                                class="flex items-center justify-between gap-3 text-sm"
                            >
                                <p class="min-w-0 text-brand-50">
                                    <span class="font-medium">{{
                                        step.date
                                    }}</span>
                                    <span class="text-brand-100/60">
                                        · {{ step.detail }}
                                    </span>
                                </p>
                                <span
                                    class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold"
                                    :class="step.badgeClass"
                                >
                                    {{ step.badge }}
                                </span>
                            </li>
                        </ul>
                    </div>

                    <div
                        class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center"
                    >
                        <Button
                            v-if="canRegister"
                            :href="route('register')"
                            variant="secondary"
                            size="lg"
                            class="min-h-12 w-full rounded-full px-8 shadow-md shadow-accent-500/20 sm:w-auto"
                        >
                            Start free
                        </Button>
                        <p
                            class="max-w-sm text-xs leading-relaxed text-brand-100/60 sm:text-[13px]"
                        >
                            KraftBunk keeps a running estimate and MTD-ready
                            records for you or your accountant. It is not
                            HMRC-recognised submission software, and the tax pot
                            is an estimate — not tax, legal or accounting
                            advice.
                        </p>
                    </div>
                </div>

                <div
                    class="relative mx-auto w-full max-w-[22rem] pb-28 sm:max-w-[24rem] sm:pb-8 lg:max-w-none lg:pb-4"
                >
                    <PhoneFrame size="lg" :padded="false">
                        <div class="px-4 pb-6 pt-8 text-left">
                            <div class="flex items-center justify-between">
                                <p
                                    class="text-sm font-semibold text-surface-950"
                                >
                                    Tax pot
                                </p>
                                <div class="flex items-center gap-1.5">
                                    <span
                                        class="rounded-full bg-surface-100 px-2 py-0.5 text-[10px] font-semibold text-surface-600"
                                    >
                                        2026/27
                                    </span>
                                    <span
                                        class="rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-semibold text-brand-800"
                                    >
                                        Sample
                                    </span>
                                </div>
                            </div>
                            <p
                                class="mt-4 text-[11px] font-medium uppercase tracking-[0.12em] text-surface-400"
                            >
                                Suggested to keep aside
                            </p>
                            <p
                                class="mt-1 text-[2rem] font-bold tracking-tight text-surface-950"
                            >
                                £1,840
                            </p>
                            <p class="mt-1 text-xs text-surface-500">
                                About 10% of profit so far
                            </p>
                            <div class="mt-3">
                                <div
                                    class="h-1.5 overflow-hidden rounded-full bg-surface-100"
                                >
                                    <div
                                        class="h-full w-[65%] rounded-full bg-brand-600"
                                    ></div>
                                </div>
                                <p class="mt-1.5 text-[11px] text-surface-500">
                                    £1,200 kept aside so far — 65%
                                </p>
                            </div>
                            <dl class="mt-5 space-y-2 text-sm">
                                <div
                                    v-for="row in potRows"
                                    :key="row.label"
                                    class="flex items-center justify-between gap-3"
                                >
                                    <dt class="text-surface-500">
                                        {{ row.label }}
                                    </dt>
                                    <dd
                                        class="font-medium tabular-nums text-surface-900"
                                    >
                                        {{ row.value }}
                                    </dd>
                                </div>
                            </dl>
                            <p
                                class="mt-5 rounded-xl bg-accent-50 px-3 py-2.5 text-[11px] leading-relaxed text-accent-800"
                            >
                                Estimate only, based on published HMRC rates. It
                                is not tax advice.
                            </p>
                        </div>
                    </PhoneFrame>

                    <article
                        class="absolute bottom-0 left-3 right-3 rounded-2xl bg-white p-4 shadow-[0_20px_50px_-18px_rgba(2,6,23,0.55)] ring-1 ring-slate-900/[0.06] sm:-right-4 sm:bottom-6 sm:left-auto sm:w-[15.5rem] lg:-right-6"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p
                                    class="text-sm font-semibold text-surface-950"
                                >
                                    Quarter 3
                                </p>
                                <p class="mt-0.5 text-[11px] text-surface-500">
                                    6 Oct – 5 Jan 2027
                                </p>
                            </div>
                            <span
                                class="rounded-full bg-success-50 px-2 py-0.5 text-[10px] font-semibold text-success-800"
                            >
                                Ready to review
                            </span>
                        </div>
                        <dl class="mt-3 space-y-1.5 text-sm">
                            <div class="flex justify-between text-surface-600">
                                <dt>Income</dt>
                                <dd
                                    class="font-medium tabular-nums text-surface-900"
                                >
                                    £8,240
                                </dd>
                            </div>
                            <div class="flex justify-between text-surface-600">
                                <dt>Expenses</dt>
                                <dd
                                    class="font-medium tabular-nums text-surface-900"
                                >
                                    £1,980
                                </dd>
                            </div>
                            <div
                                class="flex justify-between border-t border-surface-100 pt-1.5 font-semibold text-surface-950"
                            >
                                <dt>Net</dt>
                                <dd class="tabular-nums">£6,260</dd>
                            </div>
                        </dl>
                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <span
                                class="rounded-lg bg-surface-50 px-2 py-2 text-center text-[11px] font-semibold text-surface-700"
                            >
                                Export CSV
                            </span>
                            <span
                                class="rounded-lg bg-brand-700 px-2 py-2 text-center text-[11px] font-semibold text-white"
                            >
                                Export PDF
                            </span>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup lang="ts">
import PhoneFrame from '@/Components/domain/landing/PhoneFrame.vue';
import Button from '@/Components/ui/Button.vue';

defineProps<{
    canRegister: boolean;
}>();

const points = [
    {
        title: 'A tax pot that moves with the jobs',
        body: 'When a customer pays, the estimate updates. You see a suggested amount to keep back — income tax and Class 4 NI, from published HMRC rates.',
        path: 'M190,116a10,10,0,1,1-10-10A10,10,0,0,1,190,116ZM152,66H112a6,6,0,0,0,0,12h40a6,6,0,0,0,0-12Zm94,46v32a22,22,0,0,1-22,22h-3.77l-16.68,46.71A14,14,0,0,1,190.36,222H177.64a14,14,0,0,1-13.19-9.29L162.06,206H101.94l-2.39,6.71A14,14,0,0,1,86.36,222H73.64a14,14,0,0,1-13.19-9.29L47.76,177.18a85.72,85.72,0,0,1-21.47-50.24A18,18,0,0,0,14,144a6,6,0,0,1-12,0,30,30,0,0,1,24.19-29.43A86.1,86.1,0,0,1,112,34H216a6,6,0,0,1,0,12H187.82a85.92,85.92,0,0,1,35.12,39.83c.6,1.38,1.16,2.77,1.68,4.18A22,22,0,0,1,246,112Zm-12,0a10,10,0,0,0-10-10h-3.66a6,6,0,0,1-5.73-4.2,71.4,71.4,0,0,0-2.68-7.19A74,74,0,0,0,144,46H112A74,74,0,0,0,57.44,170a5.81,5.81,0,0,1,1.22,2l13.09,36.64A2,2,0,0,0,73.64,210H86.36a2,2,0,0,0,1.89-1.33L92.06,198a6,6,0,0,1,5.65-4h68.58a6,6,0,0,1,5.65,4l3.81,10.69a2,2,0,0,0,1.89,1.33h12.72a2,2,0,0,0,1.89-1.33L210.35,158a6,6,0,0,1,5.65-4h8a10,10,0,0,0,10-10Z',
    },
    {
        title: 'Records that stay in their quarters',
        body: 'Income, expenses and mileage sit by category and MTD period, ready for you or your accountant. Nothing is submitted from KraftBunk.',
        path: 'M224,66H154L125.73,44.8a14,14,0,0,0-8.4-2.8H72A14,14,0,0,0,58,56V74H40A14,14,0,0,0,26,88V200a14,14,0,0,0,14,14H192.89A13.12,13.12,0,0,0,206,200.89V182h18.89A13.12,13.12,0,0,0,238,168.89V80A14,14,0,0,0,224,66ZM194,200.89a1.11,1.11,0,0,1-1.11,1.11H40a2,2,0,0,1-2-2V88a2,2,0,0,1,2-2H85.33a2,2,0,0,1,1.2.4l29.87,22.4A6,6,0,0,0,120,110h72a2,2,0,0,1,2,2Zm32-32a1.11,1.11,0,0,1-1.11,1.11H206V112a14,14,0,0,0-14-14H122L93.73,76.8a14,14,0,0,0-8.4-2.8H70V56a2,2,0,0,1,2-2h45.33a2,2,0,0,1,1.2.4L148.4,76.8A6,6,0,0,0,152,78h72a2,2,0,0,1,2,2Z',
    },
    {
        title: 'Export in one tap',
        body: 'A CSV of the period, or a PDF summary to send on. Use it with your accountant or bridging software.',
        path: 'M222,144v64a6,6,0,0,1-6,6H40a6,6,0,0,1-6-6V144a6,6,0,0,1,12,0v58H210V144a6,6,0,0,1,12,0Zm-98.24,4.24a6,6,0,0,0,8.48,0l40-40a6,6,0,0,0-8.48-8.48L134,129.51V32a6,6,0,0,0-12,0v97.51L92.24,99.76a6,6,0,0,0-8.48,8.48Z',
    },
];

const mtdSteps = [
    {
        date: '6 April 2026',
        detail: 'qualifying income over £50,000',
        badge: 'Now',
        badgeClass: 'bg-accent-400 text-surface-950',
    },
    {
        date: '6 April 2027',
        detail: 'over £30,000',
        badge: 'Next',
        badgeClass: 'bg-white/10 text-brand-50 ring-1 ring-white/20',
    },
    {
        date: '6 April 2028',
        detail: 'over £20,000',
        badge: 'Then',
        badgeClass: 'bg-white/10 text-brand-50 ring-1 ring-white/20',
    },
];

const potRows = [
    { label: 'Income received', value: '£24,680' },
    { label: 'Expenses & mileage', value: '−£6,420' },
    { label: 'Profit so far', value: '£18,260' },
    { label: 'Estimated income tax', value: '£1,412' },
    { label: 'Estimated Class 4 NI', value: '£428' },
];
</script>
