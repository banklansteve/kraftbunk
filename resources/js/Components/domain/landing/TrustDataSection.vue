<template>
    <section
        id="trust"
        ref="root"
        class="relative scroll-mt-24 overflow-hidden bg-[#f4faf7] py-16 sm:scroll-mt-28 sm:py-24 lg:py-28"
    >
        <div
            class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-brand-200/40 blur-3xl"
            aria-hidden="true"
        ></div>
        <div
            class="pointer-events-none absolute -right-16 bottom-24 h-80 w-80 rounded-full bg-brand-100/70 blur-3xl"
            aria-hidden="true"
        ></div>

        <div
            class="relative z-10 mx-auto w-full max-w-6xl px-5 sm:px-8 lg:px-10"
        >
            <div class="flex items-start justify-between gap-10" data-reveal>
                <div class="max-w-2xl">
                    <p
                        class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.16em] text-brand-800 shadow-sm ring-1 ring-brand-100 sm:text-xs sm:tracking-[0.18em]"
                    >
                        <TrustIcon name="shield-check" size="sm" />
                        Trust &amp; data
                    </p>
                    <h2
                        class="mt-5 text-balance text-[2.15rem] font-bold leading-[1.12] tracking-tight text-brand-950 sm:text-[3.05rem] lg:text-[3.35rem] lg:leading-[1.1]"
                    >
                        Your customers’ details are yours. We just keep them
                        safe.
                    </h2>
                    <p
                        class="mt-4 max-w-xl text-[15px] leading-relaxed text-surface-500 sm:mt-5 sm:text-lg"
                    >
                        KraftBunk is built around UK data protection from day
                        one. We collect only what the app needs, and you stay in
                        control of it.
                    </p>
                </div>

                <div
                    class="relative hidden h-40 w-40 shrink-0 lg:block xl:h-44 xl:w-44"
                    aria-hidden="true"
                >
                    <span
                        class="absolute inset-0 rounded-full border border-dashed border-brand-200/90"
                    ></span>
                    <span
                        class="absolute inset-[12%] rounded-full border border-brand-100"
                    ></span>
                    <span
                        class="absolute inset-[24%] flex items-center justify-center rounded-full bg-white text-brand-700 shadow-md shadow-brand-900/5"
                    >
                        <svg
                            viewBox="0 0 256 256"
                            fill="currentColor"
                            class="h-14 w-14 text-brand-600"
                        >
                            <path :d="illustrationShield" />
                        </svg>
                    </span>
                    <span
                        class="absolute right-2 top-8 h-2 w-2 rounded-full bg-brand-500"
                    ></span>
                    <span
                        class="absolute bottom-10 right-0 h-2.5 w-2.5 rounded-full border-2 border-brand-300"
                    ></span>
                </div>
            </div>

            <div
                class="mt-10 grid grid-cols-1 gap-4 sm:mt-14 md:grid-cols-2 lg:grid-cols-12 lg:gap-5"
            >
                <article
                    data-reveal
                    class="flex flex-col rounded-[1.5rem] bg-white p-5 shadow-[0_8px_30px_-18px_rgba(15,23,42,0.18)] ring-1 ring-slate-900/[0.04] transition duration-300 ease-out hover:-translate-y-0.5 hover:shadow-md motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:p-6 md:col-span-2 lg:col-span-7 lg:p-7"
                >
                    <div class="flex items-start gap-3">
                        <span
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"
                        >
                            <TrustIcon name="user-circle" size="lg" />
                        </span>
                        <div>
                            <h3
                                class="text-lg font-bold tracking-tight text-brand-950"
                            >
                                Your customers stay yours
                            </h3>
                            <p
                                class="mt-1 text-[15px] leading-relaxed text-surface-500"
                            >
                                We never sell or share your customer list.
                                Messages go out from your own WhatsApp, not
                                ours.
                            </p>
                        </div>
                    </div>

                    <figure class="mt-5">
                        <div
                            class="overflow-hidden rounded-2xl bg-[#e7f5ef] p-3.5 sm:p-4"
                        >
                            <div
                                class="mb-3 flex items-center justify-between gap-2"
                            >
                                <p class="text-sm font-semibold text-brand-950">
                                    Your customers
                                </p>
                                <span
                                    class="inline-flex items-center gap-1 rounded-full bg-white px-2 py-0.5 text-[10px] font-semibold text-brand-800 ring-1 ring-brand-100 sm:text-[11px]"
                                >
                                    <TrustIcon name="lock" size="sm" />
                                    Only visible to you
                                </span>
                            </div>
                            <ul class="space-y-2">
                                <li
                                    v-for="row in sampleCustomers"
                                    :key="row.name"
                                    class="flex items-center gap-2.5 rounded-xl bg-white/80 px-2.5 py-2 sm:gap-3 sm:px-3"
                                >
                                    <span
                                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-100 text-[10px] font-bold tracking-wide text-brand-800"
                                    >
                                        {{ row.initials }}
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span
                                            class="block truncate text-sm font-semibold text-brand-950"
                                            >{{ row.name }}</span
                                        >
                                        <span
                                            class="block font-mono text-xs tracking-wide text-brand-700/70"
                                            >{{ row.phone }}</span
                                        >
                                    </span>
                                    <span
                                        class="shrink-0 rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-semibold text-brand-800 sm:text-[11px]"
                                    >
                                        {{ row.status }}
                                    </span>
                                </li>
                            </ul>
                        </div>
                        <figcaption class="mt-2 text-xs text-surface-400">
                            Sample data
                        </figcaption>
                    </figure>
                </article>

                <article
                    data-reveal
                    class="flex flex-col rounded-[1.5rem] bg-white p-5 shadow-[0_8px_30px_-18px_rgba(15,23,42,0.18)] ring-1 ring-slate-900/[0.04] transition duration-300 ease-out hover:-translate-y-0.5 hover:shadow-md motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:p-6 md:col-span-2 lg:col-span-5 lg:p-7"
                >
                    <div class="flex items-start gap-3">
                        <span
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"
                        >
                            <TrustIcon name="star" size="lg" />
                        </span>
                        <div>
                            <h3
                                class="text-lg font-bold tracking-tight text-brand-950"
                            >
                                Reviews you can trust
                            </h3>
                            <p
                                class="mt-1 text-[15px] leading-relaxed text-surface-500"
                            >
                                Every review is tied to a real job, and traders
                                can't edit or delete them.
                            </p>
                        </div>
                    </div>

                    <figure class="mt-5 flex-1">
                        <div
                            class="flex h-full min-h-[11.5rem] flex-col rounded-2xl bg-brand-950 p-4 text-white sm:p-5"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <p
                                    class="flex items-center gap-0.5 text-accent-400"
                                    aria-label="Five stars"
                                >
                                    <TrustIcon
                                        v-for="n in 5"
                                        :key="n"
                                        name="star-fill"
                                        size="sm"
                                    />
                                </p>
                                <span
                                    class="text-[10px] font-semibold uppercase tracking-[0.14em] text-brand-200"
                                >
                                    Example review
                                </span>
                            </div>
                            <p
                                class="mt-4 flex-1 text-[15px] leading-relaxed text-brand-50"
                            >
                                On time, left it spotless, and the invoice
                                landed on my phone before he’d packed the van.
                            </p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                <span
                                    class="inline-flex items-center rounded-full bg-white/10 px-2.5 py-1 text-[11px] font-medium text-brand-100"
                                >
                                    Verified job · Oct 2026
                                </span>
                                <span
                                    class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[11px] font-medium text-brand-100"
                                >
                                    <TrustIcon name="lock" size="sm" />
                                    Locked after submission
                                </span>
                            </div>
                        </div>
                    </figure>
                </article>

                <article
                    v-for="card in infoCards"
                    :key="card.title"
                    data-reveal
                    class="flex flex-col rounded-[1.5rem] bg-white p-5 shadow-[0_8px_30px_-18px_rgba(15,23,42,0.18)] ring-1 ring-slate-900/[0.04] transition duration-300 ease-out hover:-translate-y-0.5 hover:shadow-md motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:p-6 lg:col-span-4"
                    :class="card.span"
                >
                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700"
                    >
                        <TrustIcon :name="card.icon" size="lg" />
                    </span>
                    <h3
                        class="mt-4 text-lg font-bold tracking-tight text-brand-950"
                    >
                        {{ card.title }}
                    </h3>
                    <p
                        class="mt-1.5 flex-1 text-[15px] leading-relaxed text-surface-500"
                    >
                        {{ card.body }}
                    </p>
                    <div v-if="card.chips" class="mt-5 flex flex-wrap gap-2">
                        <span
                            v-for="chip in card.chips"
                            :key="chip"
                            class="rounded-full bg-brand-50 px-2.5 py-1 text-[11px] font-semibold text-brand-800"
                        >
                            {{ chip }}
                        </span>
                    </div>
                    <div v-else class="mt-5 flex flex-wrap gap-2">
                        <Link
                            :href="route('privacy')"
                            class="inline-flex min-h-11 items-center rounded-full border border-brand-200 bg-white px-3.5 text-[13px] font-semibold text-brand-800 transition duration-200 hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2"
                        >
                            Export my data
                        </Link>
                        <Link
                            :href="route('privacy')"
                            class="inline-flex min-h-11 items-center rounded-full bg-brand-50 px-3.5 text-[13px] font-semibold text-brand-800 transition duration-200 hover:bg-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2"
                        >
                            Close account
                        </Link>
                    </div>
                </article>
            </div>

            <div
                data-reveal
                class="relative mt-5 overflow-hidden rounded-[1.75rem] bg-brand-950 px-6 py-8 text-white shadow-lg shadow-brand-950/20 sm:mt-6 sm:px-8 sm:py-10 lg:px-10"
                style="
                    background:
                        radial-gradient(
                            ellipse 70% 80% at 90% 0%,
                            rgba(45, 212, 191, 0.16),
                            transparent 55%
                        ),
                        linear-gradient(160deg, #0f766e 0%, #042f2e 58%);
                "
            >
                <div
                    class="grid gap-8 lg:grid-cols-[minmax(0,0.82fr)_minmax(0,1.18fr)] lg:items-center lg:gap-12"
                >
                    <div>
                        <p
                            class="text-[11px] font-semibold uppercase tracking-[0.2em] text-brand-200"
                        >
                            Our promise
                        </p>
                        <h3
                            class="mt-3 text-[2rem] font-bold tracking-tight sm:text-[2.5rem]"
                        >
                            We will never
                        </h3>
                        <p class="mt-2 text-sm text-brand-100/80 sm:text-base">
                            Six promises, in plain English.
                        </p>
                        <Link
                            :href="route('privacy')"
                            class="mt-6 inline-flex min-h-11 items-center gap-2 rounded-full bg-white px-5 text-sm font-semibold text-brand-950 shadow-sm transition duration-200 hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-brand-900"
                        >
                            Read our privacy policy
                            <TrustIcon name="arrow-right" size="sm" />
                        </Link>
                    </div>
                    <ul
                        class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-x-4 sm:gap-y-3"
                    >
                        <li
                            v-for="item in promises"
                            :key="item"
                            class="flex items-start gap-3 rounded-2xl bg-white/[0.07] px-3.5 py-3 ring-1 ring-white/10"
                        >
                            <span
                                class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/10 text-white"
                                aria-hidden="true"
                            >
                                <TrustIcon name="x-circle" size="sm" />
                            </span>
                            <span
                                class="text-[13px] font-medium leading-snug text-brand-50 sm:text-sm"
                            >
                                {{ item }}
                            </span>
                        </li>
                    </ul>
                </div>
            </div>

            <nav
                class="mt-8 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 border-t border-brand-100 pt-6 text-sm text-surface-500"
                aria-label="Legal"
            >
                <Link
                    v-for="link in legalLinks"
                    :key="link.label"
                    :href="link.href"
                    class="inline-flex min-h-11 items-center transition duration-200 hover:text-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2"
                >
                    {{ link.label }}
                </Link>
            </nav>
        </div>
    </section>
</template>

<script setup lang="ts">
import TrustIcon, {
    type TrustIconName,
} from '@/Components/domain/landing/TrustIcon.vue';
import { Link } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref } from 'vue';

const root = ref<HTMLElement | null>(null);
let observer: IntersectionObserver | null = null;

const illustrationShield =
    'M208,42H48A14,14,0,0,0,34,56v56c0,51.94,25.12,83.4,46.2,100.64,22.73,18.6,45.27,24.89,46.22,25.15a6,6,0,0,0,3.16,0c.95-.26,23.49-6.55,46.22-25.15C196.88,195.4,222,163.94,222,112V56A14,14,0,0,0,208,42Zm2,70c0,37.76-13.94,68.39-41.44,91.06A131.17,131.17,0,0,1,128,225.72a130.94,130.94,0,0,1-40.56-22.66C59.94,180.39,46,149.76,46,112V56a2,2,0,0,1,2-2H208a2,2,0,0,1,2,2ZM172.24,99.76a6,6,0,0,1,0,8.48l-56,56a6,6,0,0,1-8.48,0l-24-24a6,6,0,0,1,8.48-8.48L112,151.51l51.76-51.75A6,6,0,0,1,172.24,99.76Z';

const sampleCustomers = [
    {
        initials: 'SM',
        name: 'Sarah M.',
        phone: '07•• ••• 421',
        status: 'Job done',
    },
    {
        initials: 'P',
        name: 'Mr Patel',
        phone: '07•• ••• 908',
        status: 'Quote sent',
    },
    {
        initials: 'J&A',
        name: 'Joe & Amy',
        phone: '07•• ••• 156',
        status: 'Paid',
    },
];

const infoCards: {
    icon: TrustIconName;
    title: string;
    body: string;
    chips?: string[];
    span?: string;
}[] = [
    {
        icon: 'shield',
        title: 'Built around UK GDPR',
        body: 'We collect only what the app needs to work, and every account is walled off from every other.',
        chips: ['Data minimised', 'Accounts isolated'],
    },
    {
        icon: 'stack',
        title: 'Hosted in the UK or EU',
        body: 'Your records sit in UK or EU data centres, protected by encryption in transit and at rest.',
        chips: ['UK or EU only', 'Encrypted'],
    },
    {
        icon: 'download',
        title: 'Export or delete any time',
        body: 'Take everything with you as a spreadsheet or PDF, or close your account and we remove your data.',
        span: 'md:col-span-2 lg:col-span-4',
    },
];

const promises = [
    'Sell or share your data',
    'Show ads in your account',
    'Message your customers without you',
    'Let other traders see your customers',
    'Hold or touch your money',
    'Make it hard to leave',
];

const legalLinks = [
    { label: 'Privacy policy', href: route('privacy') },
    { label: 'Terms of service', href: route('terms') },
    { label: 'Review policy', href: route('review-policy') },
    { label: 'Data processing agreement', href: route('dpa') },
];

onMounted(() => {
    const nodes = root.value?.querySelectorAll('[data-reveal]');
    if (!nodes?.length) {
        return;
    }

    const reduce = window.matchMedia(
        '(prefers-reduced-motion: reduce)',
    ).matches;

    if (reduce) {
        nodes.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer?.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -6% 0px' },
    );

    nodes.forEach((el, index) => {
        (el as HTMLElement).style.transitionDelay =
            `${Math.min(index, 6) * 70}ms`;
        observer?.observe(el);
    });
});

onUnmounted(() => {
    observer?.disconnect();
});
</script>

<style scoped>
[data-reveal] {
    opacity: 0;
    transform: translateY(14px);
    transition:
        opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1),
        transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
}

[data-reveal].is-revealed {
    opacity: 1;
    transform: none;
}

@media (prefers-reduced-motion: reduce) {
    [data-reveal] {
        opacity: 1;
        transform: none;
        transition: none;
    }
}
</style>
