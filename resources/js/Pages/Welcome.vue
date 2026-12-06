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

        <header
            class="sticky top-0 z-30 border-b border-surface-200/80 bg-surface-50/90 backdrop-blur"
        >
            <div
                class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between px-4 sm:px-6"
            >
                <a
                    href="#top"
                    class="text-lg font-semibold tracking-tight text-brand-800"
                >
                    KraftBunk
                </a>
                <nav class="flex items-center gap-2" aria-label="Account">
                    <Button
                        v-if="canLogin"
                        :href="route('login')"
                        variant="ghost"
                        size="sm"
                    >
                        Log in
                    </Button>
                    <Button
                        v-if="canRegister"
                        :href="route('register')"
                        size="sm"
                    >
                        Start free
                    </Button>
                </nav>
            </div>
        </header>

        <main id="top">
            <section
                class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-12 lg:py-24"
            >
                <div class="reveal lg:col-span-7">
                    <p class="text-sm font-medium text-brand-800">
                        For sole traders on the tools
                    </p>
                    <h1
                        class="mt-4 max-w-xl text-4xl font-semibold leading-[1.08] tracking-tight text-surface-950 sm:text-5xl lg:text-6xl"
                    >
                        Get paid faster. Build real reputation.
                    </h1>
                    <p
                        class="mt-5 max-w-lg text-lg leading-relaxed text-surface-600"
                    >
                        Log the job on site, send a proper invoice, and ask for
                        a review that belongs to that job. One phone. No office
                        admin.
                    </p>
                    <div
                        class="mt-8 flex flex-col items-start gap-4 sm:flex-row sm:items-center"
                    >
                        <Button
                            v-if="canRegister"
                            :href="route('register')"
                            size="lg"
                            class="w-full sm:w-auto"
                        >
                            Start free
                        </Button>
                        <a
                            href="#how"
                            class="inline-flex min-h-11 items-center text-base font-semibold text-brand-800 underline decoration-brand-200 underline-offset-4 transition duration-200 hover:text-brand-700 hover:decoration-brand-500"
                        >
                            See how it works
                        </a>
                    </div>
                </div>
                <div
                    class="reveal lg:col-span-5 lg:justify-self-end"
                    style="animation-delay: 80ms"
                >
                    <PhoneFrame aria-hidden="true">
                        <InvoiceScreen />
                    </PhoneFrame>
                </div>
            </section>

            <section
                aria-label="What KraftBunk is for"
                class="border-y border-surface-200 bg-white"
            >
                <ul
                    class="mx-auto grid max-w-6xl gap-4 px-4 py-6 sm:grid-cols-2 sm:px-6 lg:grid-cols-4"
                >
                    <li
                        v-for="item in trust"
                        :key="item.label"
                        class="flex items-center gap-3 text-sm font-medium text-surface-700"
                    >
                        <span class="text-brand-700">
                            <Glyph :name="item.icon" />
                        </span>
                        {{ item.label }}
                    </li>
                </ul>
            </section>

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
import Glyph from '@/Components/domain/landing/Glyph.vue';
import InvoiceScreen from '@/Components/domain/landing/InvoiceScreen.vue';
import JobScreen from '@/Components/domain/landing/JobScreen.vue';
import PhoneFrame from '@/Components/domain/landing/PhoneFrame.vue';
import ProfileScreen from '@/Components/domain/landing/ProfileScreen.vue';
import ReviewScreen from '@/Components/domain/landing/ReviewScreen.vue';
import Avatar from '@/Components/ui/Avatar.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import { Head, Link } from '@inertiajs/vue3';
import type { Component } from 'vue';

defineProps<{
    canLogin: boolean;
    canRegister: boolean;
}>();

const trust: { label: string; icon: 'plate' | 'seal' | 'signal' | 'pages' }[] =
    [
        { label: 'Built for UK trades', icon: 'plate' },
        { label: 'Verified job reviews', icon: 'seal' },
        { label: 'Works offline', icon: 'signal' },
        { label: 'No complicated accounting', icon: 'pages' },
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
