<template>
    <div class="min-h-screen bg-surface-50 text-surface-900">
        <Head>
            <title>Get paid faster</title>
            <meta
                name="description"
                content="KraftBunk helps UK tradespeople log jobs, send invoices, and collect reviews tied to real work. Free to start. Works on any phone."
            />
            <meta
                property="og:title"
                content="Get paid faster. Build real reputation."
            />
            <meta
                property="og:description"
                content="Log the job, send the invoice, and collect a review that is tied to that work."
            />
        </Head>

        <header class="sticky top-0 z-30 bg-canvas/85 backdrop-blur-md">
            <div
                class="mx-auto flex h-[4.5rem] w-full max-w-6xl items-center justify-between px-5 sm:px-8 xl:max-w-7xl"
            >
                <a
                    href="#top"
                    class="flex items-center gap-2.5 text-xl font-bold tracking-tight text-surface-950"
                >
                    <LogoMark />
                    KraftBunk
                </a>
                <nav
                    class="hidden items-center gap-6 sm:flex"
                    aria-label="Account"
                >
                    <Link
                        v-if="canLogin"
                        :href="route('login')"
                        class="text-base font-medium text-surface-800 transition duration-200 hover:text-brand-700"
                    >
                        Log in
                    </Link>
                    <Button
                        v-if="canRegister"
                        :href="route('register')"
                        class="px-6 shadow-md shadow-brand-700/20 hover:-translate-y-px hover:shadow-lg hover:shadow-brand-700/25"
                    >
                        Start free
                    </Button>
                </nav>
                <button
                    type="button"
                    class="-mr-2 flex h-11 w-11 items-center justify-center rounded-xl text-surface-900 transition duration-200 hover:bg-surface-100 active:scale-95 sm:hidden"
                    aria-label="Open menu"
                    @click="menuOpen = true"
                >
                    <Glyph name="menu" />
                </button>
            </div>
        </header>

        <Drawer v-model:open="menuOpen" title="KraftBunk">
            <nav class="flex flex-col gap-1" aria-label="Mobile">
                <a
                    v-for="item in menuLinks"
                    :key="item.href"
                    :href="item.href"
                    class="flex min-h-12 items-center rounded-xl px-3 text-base font-medium text-surface-900 hover:bg-surface-50"
                    @click="menuOpen = false"
                >
                    {{ item.label }}
                </a>
                <Link
                    v-if="canLogin"
                    :href="route('login')"
                    class="flex min-h-12 items-center rounded-xl px-3 text-base font-medium text-surface-900 hover:bg-surface-50"
                >
                    Log in
                </Link>
            </nav>
            <template #footer>
                <Button
                    v-if="canRegister"
                    :href="route('register')"
                    size="lg"
                    block
                >
                    Start free
                </Button>
            </template>
        </Drawer>

        <main id="top">
            <div class="relative overflow-hidden bg-canvas">
                <div
                    class="pointer-events-none absolute -right-32 top-1/3 h-72 w-72 rounded-full bg-brand-200/50 blur-3xl lg:hidden"
                    aria-hidden="true"
                ></div>
                <div
                    class="pointer-events-none absolute -left-40 bottom-10 h-72 w-72 rounded-full bg-brand-100/60 blur-3xl lg:hidden"
                    aria-hidden="true"
                ></div>

                <section
                    class="relative mx-auto grid max-w-6xl items-center gap-14 px-5 pb-14 pt-6 sm:px-8 sm:pt-12 lg:grid-cols-12 lg:gap-8 lg:pb-24 lg:pt-20 xl:max-w-7xl"
                >
                    <div class="reveal lg:col-span-7">
                        <p
                            class="hidden font-serif text-2xl italic text-brand-700 sm:block"
                        >
                            For sole traders on the tools
                        </p>
                        <h1
                            class="text-[2.6rem] font-extrabold leading-[1.04] tracking-[-0.035em] text-surface-950 sm:mt-4 sm:text-6xl lg:whitespace-nowrap lg:text-[3.5rem] xl:text-[4.1rem]"
                        >
                            Get paid faster.
                            <br />
                            Build
                            <span class="text-brand-600 sm:text-surface-950"
                                >real</span
                            >
                            reputation.
                        </h1>
                        <p
                            class="mt-5 max-w-md text-lg leading-relaxed text-surface-600 sm:text-xl"
                        >
                            KraftBunk helps tradespeople invoice simply, get
                            paid faster, and earn trust with every job.
                        </p>
                        <div
                            class="mt-8 flex flex-col items-stretch gap-5 sm:flex-row sm:items-center sm:gap-8"
                        >
                            <Button
                                v-if="canRegister"
                                :href="route('register')"
                                size="lg"
                                class="min-h-14 px-8 text-lg shadow-lg shadow-brand-700/25 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-brand-700/30 sm:w-auto"
                            >
                                Start free
                                <span class="sm:hidden">
                                    <Glyph name="arrow-right" size="sm" />
                                </span>
                            </Button>
                            <a
                                href="#how"
                                class="group inline-flex min-h-11 items-center gap-3 self-start text-base font-medium text-surface-800 transition duration-200 hover:text-brand-700 sm:text-lg"
                            >
                                <span class="sm:hidden">
                                    <Glyph name="play" />
                                </span>
                                See how it works
                                <span
                                    class="hidden transition duration-200 group-hover:translate-x-1 sm:inline"
                                >
                                    <Glyph name="arrow-right" size="sm" />
                                </span>
                            </a>
                        </div>
                    </div>

                    <div
                        class="reveal relative lg:col-span-5"
                        style="animation-delay: 90ms"
                    >
                        <svg
                            viewBox="0 0 400 420"
                            class="pointer-events-none absolute left-1/2 top-1/2 hidden h-[118%] w-[150%] -translate-x-[42%] -translate-y-1/2 lg:block"
                            aria-hidden="true"
                        >
                            <path
                                d="M218 14c74 6 150 52 168 132 18 79-24 150-84 196-61 47-147 72-213 38C23 346-6 268 9 196 25 122 90 66 142 34c22-14 49-22 76-20z"
                                class="fill-brand-100/70"
                            />
                        </svg>
                        <div
                            class="pointer-events-none absolute left-1/2 top-1/2 hidden h-80 w-80 -translate-x-1/2 -translate-y-1/2 rounded-full bg-brand-200/40 blur-3xl lg:block"
                            aria-hidden="true"
                        ></div>

                        <div class="relative lg:hidden" aria-hidden="true">
                            <PhoneFrame size="lg" :padded="false">
                                <HeroAppScreen />
                            </PhoneFrame>
                        </div>
                        <div
                            class="relative hidden lg:block lg:translate-x-4 lg:rotate-[7deg]"
                            aria-hidden="true"
                        >
                            <PhoneFrame size="lg" :padded="false">
                                <HeroInvoiceScreen />
                            </PhoneFrame>
                        </div>
                    </div>
                </section>

                <section
                    aria-label="Why tradespeople use KraftBunk"
                    class="relative border-t border-surface-200/80"
                >
                    <ul
                        class="mx-auto grid max-w-6xl grid-cols-1 gap-6 px-5 py-8 sm:grid-cols-2 sm:px-8 lg:grid-cols-4 lg:gap-0 lg:divide-x lg:divide-surface-200 xl:max-w-7xl"
                    >
                        <li
                            v-for="item in trust"
                            :key="item.title"
                            class="flex items-center gap-4 lg:px-6 lg:first:pl-0 lg:last:pr-0"
                        >
                            <span class="shrink-0 text-brand-700">
                                <Glyph :name="item.icon" size="lg" />
                            </span>
                            <div>
                                <p
                                    class="text-base font-semibold text-surface-950"
                                >
                                    {{ item.title }}
                                </p>
                                <p class="text-sm text-surface-500">
                                    {{ item.body }}
                                </p>
                            </div>
                        </li>
                    </ul>
                </section>
            </div>

            <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-24">
                <div class="max-w-2xl">
                    <h2
                        class="text-3xl font-semibold tracking-tight text-surface-950 sm:text-4xl"
                    >
                        The week gets away from you. The money follows.
                    </h2>
                    <p class="mt-4 text-lg leading-relaxed text-surface-600">
                        Most of the admin happens in WhatsApp, a notes app, and
                        a pile of receipts. KraftBunk keeps the job, the
                        invoice, and the review in one place.
                    </p>
                </div>
                <div class="mt-10 grid gap-4 md:grid-cols-3">
                    <article
                        v-for="pain in pains"
                        :key="pain.title"
                        class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-surface-200"
                    >
                        <span class="text-brand-700">
                            <Glyph :name="pain.icon" />
                        </span>
                        <h3 class="mt-4 text-lg font-semibold text-surface-950">
                            {{ pain.title }}
                        </h3>
                        <p
                            class="mt-2 text-sm leading-relaxed text-surface-600"
                        >
                            {{ pain.body }}
                        </p>
                    </article>
                </div>
            </section>

            <section id="how" class="scroll-mt-20 bg-white py-16 sm:py-24">
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <h2
                        class="max-w-xl text-3xl font-semibold tracking-tight text-surface-950 sm:text-4xl"
                    >
                        From the first photo to a public review.
                    </h2>
                    <p class="mt-4 max-w-lg text-lg text-surface-600">
                        Four steps. Each one is meant to take about a minute.
                    </p>
                    <ol class="mt-12 grid gap-12 sm:grid-cols-2 xl:grid-cols-4">
                        <li v-for="step in steps" :key="step.number">
                            <p class="text-sm font-semibold text-brand-700">
                                {{ step.number }}
                            </p>
                            <h3
                                class="mt-2 text-lg font-semibold text-surface-950"
                            >
                                {{ step.title }}
                            </h3>
                            <p
                                class="mt-2 text-sm leading-relaxed text-surface-600"
                            >
                                {{ step.body }}
                            </p>
                            <div class="mt-6" aria-hidden="true">
                                <PhoneFrame>
                                    <component :is="step.screen" />
                                </PhoneFrame>
                            </div>
                        </li>
                    </ol>
                </div>
            </section>

            <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-24">
                <h2
                    class="max-w-xl text-3xl font-semibold tracking-tight text-surface-950 sm:text-4xl"
                >
                    The useful parts. Nothing extra.
                </h2>
                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="benefit in benefits"
                        :key="benefit.title"
                        class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-surface-200 transition duration-200 hover:shadow-md"
                    >
                        <span class="text-brand-700">
                            <Glyph :name="benefit.icon" />
                        </span>
                        <h3 class="mt-4 text-lg font-semibold text-surface-950">
                            {{ benefit.title }}
                        </h3>
                        <p
                            class="mt-2 text-sm leading-relaxed text-surface-600"
                        >
                            {{ benefit.body }}
                        </p>
                    </article>
                </div>
            </section>

            <section class="bg-white py-16 sm:py-24">
                <div
                    class="mx-auto grid max-w-6xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2"
                >
                    <div>
                        <h2
                            class="text-3xl font-semibold tracking-tight text-surface-950 sm:text-4xl"
                        >
                            A page you can hand to the next customer.
                        </h2>
                        <p
                            class="mt-4 text-lg leading-relaxed text-surface-600"
                        >
                            Your public profile shows reviews from logged jobs,
                            the photos you choose, and a verified job mark. You
                            cannot edit or delete a review.
                        </p>
                        <ul class="mt-6 space-y-3 text-sm text-surface-700">
                            <li>
                                First name and initial only. No site addresses.
                            </li>
                            <li>
                                A QR code for the van, a card, or an invoice.
                            </li>
                            <li>Hidden until you decide to publish it.</li>
                        </ul>
                        <div class="mt-8">
                            <Button
                                v-if="canRegister"
                                :href="route('register')"
                                size="lg"
                            >
                                Start free
                            </Button>
                        </div>
                    </div>
                    <article
                        class="rounded-xl bg-surface-50 p-4 shadow-md ring-1 ring-surface-200 sm:p-6"
                    >
                        <div
                            class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-surface-200"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <Avatar name="Dave Hart" size="lg" />
                                    <div>
                                        <h3
                                            class="text-lg font-semibold text-surface-950"
                                        >
                                            Hart Electrical
                                        </h3>
                                        <p class="text-sm text-surface-500">
                                            Electrician · Leeds
                                        </p>
                                    </div>
                                </div>
                                <Badge variant="brand">Verified job</Badge>
                            </div>
                            <p class="mt-5 text-sm text-surface-700">
                                4.9 from 38 paid jobs
                            </p>
                            <div class="mt-5 grid grid-cols-2 gap-3">
                                <figure
                                    class="overflow-hidden rounded-xl bg-surface-100"
                                >
                                    <div class="h-28 bg-surface-200"></div>
                                    <figcaption
                                        class="px-3 py-2 text-xs font-medium text-surface-600"
                                    >
                                        Before
                                    </figcaption>
                                </figure>
                                <figure
                                    class="overflow-hidden rounded-xl bg-brand-50"
                                >
                                    <div class="h-28 bg-brand-100"></div>
                                    <figcaption
                                        class="px-3 py-2 text-xs font-medium text-brand-800"
                                    >
                                        After
                                    </figcaption>
                                </figure>
                            </div>
                            <blockquote
                                class="mt-5 border-t border-surface-200 pt-5"
                            >
                                <p
                                    class="text-base leading-relaxed text-surface-800"
                                >
                                    “Turned up when he said, and the certificate
                                    was on the invoice.”
                                </p>
                                <footer class="mt-2 text-sm text-surface-500">
                                    Helen W. · December 2026
                                </footer>
                            </blockquote>
                        </div>
                    </article>
                </div>
            </section>

            <section
                id="pricing"
                class="mx-auto max-w-6xl scroll-mt-20 px-4 py-16 sm:px-6 sm:py-24"
            >
                <h2
                    class="text-3xl font-semibold tracking-tight text-surface-950 sm:text-4xl"
                >
                    Start free. Pay when it earns its keep.
                </h2>
                <p class="mt-4 max-w-lg text-lg text-surface-600">
                    No card to begin. Move to Pro when the free limits get in
                    the way.
                </p>
                <div class="mt-10 grid gap-4 lg:grid-cols-2">
                    <article
                        class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-surface-200 sm:p-8"
                    >
                        <h3 class="text-lg font-semibold text-surface-950">
                            Free
                        </h3>
                        <p
                            class="mt-3 text-4xl font-semibold tracking-tight text-surface-950"
                        >
                            £0
                        </p>
                        <ul class="mt-6 space-y-3 text-sm text-surface-700">
                            <li>5 invoices a month</li>
                            <li>10 active jobs</li>
                            <li>A basic public profile</li>
                        </ul>
                        <div class="mt-8">
                            <Button
                                v-if="canRegister"
                                :href="route('register')"
                                variant="outline"
                                block
                            >
                                Start free
                            </Button>
                        </div>
                    </article>
                    <article
                        class="rounded-xl bg-white p-6 shadow-md ring-2 ring-brand-700 sm:p-8"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-lg font-semibold text-surface-950">
                                Pro
                            </h3>
                            <Badge variant="brand">For daily use</Badge>
                        </div>
                        <p
                            class="mt-3 text-4xl font-semibold tracking-tight text-surface-950"
                        >
                            £7
                            <span class="text-base font-medium text-surface-500"
                                >/ month</span
                            >
                        </p>
                        <p class="mt-1 text-sm text-surface-500">
                            or £70 for the year
                        </p>
                        <ul class="mt-6 space-y-3 text-sm text-surface-700">
                            <li>Unlimited jobs and invoices</li>
                            <li>
                                Payment reminders you send from your own phone
                            </li>
                            <li>
                                Verified review requests and a public profile
                            </li>
                            <li>Tax pot, expenses, and exports</li>
                        </ul>
                        <div class="mt-8">
                            <Button
                                v-if="canRegister"
                                :href="route('register')"
                                block
                            >
                                Start free
                            </Button>
                        </div>
                    </article>
                </div>
            </section>

            <section class="px-4 pb-16 sm:px-6 sm:pb-24">
                <div
                    class="mx-auto max-w-6xl rounded-xl bg-brand-800 px-6 py-14 text-center sm:px-12"
                >
                    <h2
                        class="text-3xl font-semibold tracking-tight text-white sm:text-4xl"
                    >
                        The next invoice can leave the van today.
                    </h2>
                    <p
                        class="mx-auto mt-4 max-w-lg text-base leading-relaxed text-brand-100"
                    >
                        No card required · Cancel anytime · Works on any phone
                    </p>
                    <div class="mt-8 flex justify-center">
                        <Button
                            v-if="canRegister"
                            :href="route('register')"
                            variant="secondary"
                            size="lg"
                        >
                            Start free
                        </Button>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-surface-200 bg-white">
            <div
                class="mx-auto flex max-w-6xl flex-col gap-8 px-4 py-10 sm:px-6 md:flex-row md:items-end md:justify-between"
            >
                <div>
                    <p class="text-lg font-semibold text-brand-800">
                        KraftBunk
                    </p>
                    <p
                        class="mt-2 max-w-sm text-sm leading-relaxed text-surface-600"
                    >
                        Everything a one-person trade needs between the job and
                        the tax return.
                    </p>
                </div>
                <nav
                    class="flex flex-wrap gap-x-6 gap-y-3 text-sm font-medium text-surface-700"
                    aria-label="Footer"
                >
                    <a
                        href="#how"
                        class="transition duration-200 hover:text-brand-800"
                        >How it works</a
                    >
                    <a
                        href="#pricing"
                        class="transition duration-200 hover:text-brand-800"
                        >Pricing</a
                    >
                    <Link
                        v-if="canLogin"
                        :href="route('login')"
                        class="transition duration-200 hover:text-brand-800"
                        >Log in</Link
                    >
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="transition duration-200 hover:text-brand-800"
                        >Start free</Link
                    >
                </nav>
            </div>
        </footer>
    </div>
</template>

<script setup lang="ts">
import Glyph, { type GlyphName } from '@/Components/domain/landing/Glyph.vue';
import HeroAppScreen from '@/Components/domain/landing/HeroAppScreen.vue';
import HeroInvoiceScreen from '@/Components/domain/landing/HeroInvoiceScreen.vue';
import InvoiceScreen from '@/Components/domain/landing/InvoiceScreen.vue';
import JobScreen from '@/Components/domain/landing/JobScreen.vue';
import LogoMark from '@/Components/domain/landing/LogoMark.vue';
import PhoneFrame from '@/Components/domain/landing/PhoneFrame.vue';
import ProfileScreen from '@/Components/domain/landing/ProfileScreen.vue';
import ReviewScreen from '@/Components/domain/landing/ReviewScreen.vue';
import Avatar from '@/Components/ui/Avatar.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Drawer from '@/Components/ui/Drawer.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, type Component } from 'vue';

defineProps<{
    canLogin: boolean;
    canRegister: boolean;
}>();

const menuOpen = ref(false);

const menuLinks = [
    { label: 'How it works', href: '#how' },
    { label: 'Pricing', href: '#pricing' },
];

const trust: { title: string; body: string; icon: GlyphName }[] = [
    {
        title: 'Secure & reliable',
        body: 'Bank details encrypted',
        icon: 'shield',
    },
    {
        title: 'Built for speed',
        body: 'Invoice in under a minute',
        icon: 'bolt',
    },
    {
        title: 'Real reputation',
        body: 'Reviews from real customers',
        icon: 'spark',
    },
    {
        title: 'For sole traders',
        body: 'Simple. Practical. Yours.',
        icon: 'leaf',
    },
];

const pains: {
    title: string;
    body: string;
    icon: 'sunday' | 'thread' | 'voice';
}[] = [
    {
        title: 'Invoices wait until Sunday',
        body: 'The job is finished. The asking for money is not. Payment slips a week.',
        icon: 'sunday',
    },
    {
        title: 'A dispute is just a text thread',
        body: 'Without photos and times, you are arguing from memory.',
        icon: 'thread',
    },
    {
        title: 'New work depends on your word',
        body: 'Word of mouth is real. It is hard to show to someone who has never met you.',
        icon: 'voice',
    },
];

const steps: {
    number: string;
    title: string;
    body: string;
    screen: Component;
}[] = [
    {
        number: '01',
        title: 'Log the job',
        body: 'Add the customer, the address, and before photos while you are there.',
        screen: JobScreen,
    },
    {
        number: '02',
        title: 'Send the invoice',
        body: 'A clear total, your bank details, and a link you can share on WhatsApp.',
        screen: InvoiceScreen,
    },
    {
        number: '03',
        title: 'Get paid, then ask',
        body: 'Mark it paid and send one review link tied to that job.',
        screen: ReviewScreen,
    },
    {
        number: '04',
        title: 'Show the record',
        body: 'The review appears on your profile with a verified job mark.',
        screen: ProfileScreen,
    },
];

const benefits: {
    title: string;
    body: string;
    icon: 'invoice' | 'seal' | 'signal' | 'qr' | 'jar' | 'nudge';
}[] = [
    {
        title: 'Professional invoices',
        body: 'Sequential numbers, your details, and a total that adds up to the penny.',
        icon: 'invoice',
    },
    {
        title: 'Verified reviews',
        body: 'One review per finished job. You cannot edit it or hide the awkward ones.',
        icon: 'seal',
    },
    {
        title: 'Works on poor signal',
        body: 'Start the job in the van. It uploads when the phone finds a connection.',
        icon: 'signal',
    },
    {
        title: 'Public profile and QR',
        body: 'A page and a code for the van, a card, or the bottom of an invoice.',
        icon: 'qr',
    },
    {
        title: 'Tax pot and expenses',
        body: 'A running estimate of what to set aside, plus the receipts behind it.',
        icon: 'jar',
    },
    {
        title: 'Payment reminders',
        body: 'Friendly, plain, or firm. You send them from your own number.',
        icon: 'nudge',
    },
];
</script>
