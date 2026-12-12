<template>
    <div class="min-h-screen bg-surface-50 text-surface-900">
        <Head>
            <title>Turn every job into proof</title>
            <meta
                name="description"
                content="Log the work on site, send the invoice, and collect a review that belongs to that job. KraftBunk keeps the photos, the payment, and the review together."
            />
            <meta property="og:title" content="Turn every job into proof." />
            <meta
                property="og:description"
                content="Log the work on site, send the invoice, and collect a review that belongs to that job."
            />
        </Head>

        <header class="sticky top-0 z-30 bg-canvas/85 backdrop-blur-md">
            <div
                class="mx-auto flex h-[4.5rem] w-full items-center justify-between px-5 sm:px-8 lg:w-[80%] lg:px-0 xl:w-[72%]"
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
                <section
                    class="relative mx-auto grid w-full items-center gap-16 px-5 pb-16 pt-10 sm:px-8 sm:pb-20 sm:pt-14 lg:w-[80%] lg:grid-cols-[minmax(0,1fr)_21rem] lg:items-center lg:gap-6 lg:px-0 lg:pb-28 lg:pt-20 xl:w-[72%] xl:grid-cols-[minmax(0,1fr)_23rem] xl:gap-10 xl:pt-24"
                >
                    <div class="reveal">
                        <h1
                            class="text-[2.7rem] font-extrabold leading-[1.08] tracking-[-0.04em] text-surface-950 sm:text-6xl sm:leading-[1.06] lg:text-[3.15rem] xl:text-[3.85rem] xl:leading-[1.04] 2xl:text-[4.35rem]"
                        >
                            <span class="block">Turn every job</span>
                            <span class="mt-1 block sm:mt-2">
                                into
                                <span
                                    class="font-serif text-[1.08em] font-normal italic leading-none tracking-normal text-brand-700"
                                >
                                    proof.
                                </span>
                            </span>
                        </h1>
                        <p
                            class="mt-8 max-w-md text-lg leading-8 text-surface-600 sm:mt-9 sm:max-w-lg sm:text-xl sm:leading-9"
                        >
                            Log the work on site, send the invoice, and collect
                            a review that belongs to that job. The photos, the
                            payment, and the review stay together.
                        </p>
                        <div
                            class="mt-10 flex flex-col items-stretch gap-5 sm:mt-12 sm:flex-row sm:items-center sm:gap-8"
                        >
                            <Button
                                v-if="canRegister"
                                :href="route('register')"
                                size="lg"
                                class="!min-h-[4.25rem] !px-10 !text-xl shadow-lg shadow-brand-700/25 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-brand-700/30 sm:w-auto lg:!min-h-[5.25rem] lg:!px-14 lg:!text-2xl"
                            >
                                Start free
                                <span class="sm:hidden">
                                    <Glyph name="arrow-right" />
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
                        class="reveal relative mx-auto w-full max-w-[22rem] lg:mx-0 lg:w-[21rem] lg:max-w-none xl:w-[23rem]"
                        style="animation-delay: 90ms"
                    >
                        <svg
                            viewBox="0 0 240 220"
                            class="pointer-events-none absolute -top-[24%] left-[58%] h-[50%] w-[92%] lg:hidden"
                            aria-hidden="true"
                        >
                            <defs>
                                <filter
                                    id="mobile-glow"
                                    x="-35%"
                                    y="-35%"
                                    width="170%"
                                    height="170%"
                                >
                                    <feGaussianBlur stdDeviation="16" />
                                </filter>
                            </defs>
                            <path
                                filter="url(#mobile-glow)"
                                fill="#b6eadc"
                                d="M210 24C156 4 86 22 52 58 28 84 30 118 52 146c26 32 78 46 128 36 32-6 52-28 52-62 0-40-14-78-22-154z"
                            />
                        </svg>
                        <svg
                            viewBox="0 0 140 180"
                            class="pointer-events-none absolute -left-[8%] top-[62%] h-[34%] w-[36%] lg:hidden"
                            aria-hidden="true"
                        >
                            <path
                                filter="url(#mobile-glow)"
                                fill="#c6f0e4"
                                d="M24 20c28-18 62-6 74 22 10 24 4 46-8 66-14 24-6 46 12 58-30 12-66 2-84-22-18-26-8-48 4-70 8-16 6-36 2-54z"
                            />
                        </svg>
                        <svg
                            viewBox="0 0 90 80"
                            class="pointer-events-none absolute -bottom-[6%] -right-[16%] h-[16%] w-[36%] lg:hidden"
                            aria-hidden="true"
                        >
                            <path
                                filter="url(#mobile-glow)"
                                fill="#b7e8da"
                                d="M12 40C20 16 46 8 66 20c16 10 22 28 12 42-10 14-34 18-52 8-16-8-22-18-14-30z"
                            />
                        </svg>
                        <svg
                            viewBox="0 0 640 500"
                            class="pointer-events-none absolute -left-[62%] -top-[14%] hidden h-[132%] w-[178%] lg:block"
                            aria-hidden="true"
                        >
                            <path
                                d="M386 28c74-6 150 22 188 84 28 46 62 52 74 104 16 66-6 108 8 162-14 70-78 96-140 124-66 30-110 78-186 74-78-4-124-48-170-98-50-54-96-86-96-150 0-62 22-78-4-132 20-78 92-96 150-128 48-26 104-66 176-40z"
                                class="fill-brand-100"
                            />
                        </svg>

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
                        class="mx-auto grid w-full grid-cols-1 gap-6 px-5 py-8 sm:grid-cols-2 sm:px-8 lg:w-[80%] lg:grid-cols-4 lg:gap-0 lg:divide-x lg:divide-surface-200 lg:px-0 xl:w-[72%]"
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

            <section class="bg-white py-20 sm:py-28">
                <div class="mx-auto w-full max-w-6xl px-6">
                    <div class="mx-auto max-w-2xl text-center">
                        <p
                            class="text-sm font-semibold uppercase tracking-[0.18em] text-brand-700"
                        >
                            The problem
                        </p>
                        <h2
                            class="mt-4 text-balance text-3xl font-bold tracking-tight text-surface-950 sm:text-4xl lg:text-[2.7rem] lg:leading-[1.1]"
                        >
                            The job is done. The
                            <span class="text-brand-600">proof</span> isn’t.
                        </h2>
                        <p
                            class="mt-5 text-lg leading-relaxed text-surface-600"
                        >
                            Without clear proof, you risk disputes, delayed
                            payments, and damage to your reputation.
                        </p>
                    </div>
                    <div
                        class="mx-auto mt-14 grid max-w-5xl gap-6 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <article
                            v-for="pain in pains"
                            :key="pain.title"
                            class="rounded-2xl border border-surface-200/70 bg-white p-7 transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-xl hover:shadow-surface-200/60"
                        >
                            <span
                                class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-50 text-brand-700 ring-1 ring-brand-100"
                            >
                                <Glyph :name="pain.icon" size="lg" />
                            </span>
                            <h3
                                class="mt-6 text-xl font-semibold text-surface-950"
                            >
                                {{ pain.title }}
                            </h3>
                            <p
                                class="mt-2 text-[15px] leading-relaxed text-surface-600"
                            >
                                {{ pain.body }}
                            </p>
                        </article>
                    </div>
                    <p
                        class="mx-auto mt-14 max-w-2xl text-center text-lg leading-relaxed text-surface-600"
                    >
                        <span class="font-semibold text-surface-900"
                            >KraftBunk fixes this.</span
                        >
                        Every finished job becomes proof you can send, show, and
                        stand behind.
                    </p>
                </div>
            </section>

            <section id="how" class="scroll-mt-24 bg-canvas py-20 sm:py-28">
                <div class="mx-auto w-full max-w-6xl px-6">
                    <div class="mx-auto max-w-2xl text-center">
                        <p
                            class="text-sm font-semibold uppercase tracking-[0.18em] text-brand-700"
                        >
                            How it works
                        </p>
                        <h2
                            class="mt-4 text-balance text-3xl font-bold tracking-tight text-surface-950 sm:text-4xl lg:text-[2.7rem] lg:leading-[1.1]"
                        >
                            From the first photo to a public verified review.
                        </h2>
                        <p
                            class="mt-5 text-lg leading-relaxed text-surface-600"
                        >
                            Four steps. Each one takes about a minute.
                        </p>
                    </div>
                    <ol
                        class="mx-auto mt-16 grid max-w-xs gap-14 sm:max-w-2xl sm:grid-cols-2 xl:max-w-none xl:grid-cols-4 xl:gap-8"
                    >
                        <li
                            v-for="(step, index) in steps"
                            :key="step.number"
                            class="flex flex-col items-center text-center"
                        >
                            <span
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-brand-200 bg-brand-50 text-sm font-bold text-brand-700"
                            >
                                {{ index + 1 }}
                            </span>
                            <h3
                                class="mt-4 text-base font-semibold text-surface-950"
                            >
                                {{ step.title }}
                            </h3>
                            <p
                                class="mt-1.5 max-w-[17rem] text-sm leading-relaxed text-surface-500"
                            >
                                {{ step.body }}
                            </p>
                            <div class="mt-7" aria-hidden="true">
                                <PhoneFrame>
                                    <component :is="step.screen" />
                                </PhoneFrame>
                            </div>
                        </li>
                    </ol>
                </div>
            </section>

            <section id="features" class="scroll-mt-24 bg-white py-20 sm:py-28">
                <div class="mx-auto w-full max-w-6xl px-6">
                    <div class="mx-auto max-w-2xl text-center">
                        <p
                            class="text-sm font-semibold uppercase tracking-[0.18em] text-brand-700"
                        >
                            Features
                        </p>
                        <h2
                            class="mt-4 text-balance text-3xl font-bold tracking-tight text-surface-950 sm:text-4xl lg:text-[2.7rem] lg:leading-[1.1]"
                        >
                            Only what you actually need.
                        </h2>
                        <p
                            class="mt-5 text-lg leading-relaxed text-surface-600"
                        >
                            The parts that help you look professional and get
                            paid — nothing you will never open.
                        </p>
                    </div>
                    <div
                        class="mx-auto mt-14 grid max-w-5xl gap-5 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <article
                            v-for="benefit in benefits"
                            :key="benefit.title"
                            class="group rounded-2xl border border-surface-200/70 bg-white p-7 transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-xl hover:shadow-surface-200/60"
                        >
                            <span
                                class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-700 ring-1 ring-brand-100 transition duration-200 group-hover:bg-brand-700 group-hover:text-white group-hover:ring-brand-700"
                            >
                                <Glyph :name="benefit.icon" />
                            </span>
                            <h3
                                class="mt-5 text-lg font-semibold text-surface-950"
                            >
                                {{ benefit.title }}
                            </h3>
                            <p
                                class="mt-2 text-[15px] leading-relaxed text-surface-600"
                            >
                                {{ benefit.body }}
                            </p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="bg-canvas py-20 sm:py-28">
                <div
                    class="mx-auto grid w-full max-w-6xl items-center gap-12 px-6 lg:grid-cols-2 lg:gap-16"
                >
                    <div
                        class="mx-auto max-w-xl text-center lg:mx-0 lg:text-left"
                    >
                        <p
                            class="text-sm font-semibold uppercase tracking-[0.18em] text-brand-700"
                        >
                            Public profile
                        </p>
                        <h2
                            class="mt-4 text-balance text-3xl font-bold tracking-tight text-surface-950 sm:text-4xl lg:text-[2.7rem] lg:leading-[1.1]"
                        >
                            A page you can hand to the next customer.
                        </h2>
                        <p
                            class="mt-5 text-lg leading-relaxed text-surface-600"
                        >
                            It shows verified reviews from real jobs, the photos
                            you choose, and a verified mark. You cannot edit or
                            delete a review — which is exactly why it is worth
                            trusting.
                        </p>
                        <ul
                            class="mx-auto mt-7 max-w-md space-y-3.5 text-left text-[15px] text-surface-700 lg:mx-0"
                        >
                            <li
                                v-for="point in profilePoints"
                                :key="point"
                                class="flex items-start gap-3"
                            >
                                <span class="mt-0.5 shrink-0 text-brand-600">
                                    <Glyph name="check" size="sm" />
                                </span>
                                {{ point }}
                            </li>
                        </ul>
                        <div class="mt-9">
                            <Button
                                v-if="canRegister"
                                :href="route('register')"
                                size="lg"
                                class="shadow-md shadow-brand-700/20 hover:-translate-y-px hover:shadow-lg hover:shadow-brand-700/25"
                            >
                                Start free
                            </Button>
                        </div>
                    </div>

                    <article
                        class="mx-auto w-full max-w-md overflow-hidden rounded-3xl border border-surface-200/70 bg-white shadow-xl shadow-surface-200/60"
                    >
                        <div
                            class="flex items-center gap-4 border-b border-surface-100 p-5 sm:p-6"
                        >
                            <Avatar name="Hart Electrical" size="lg" />
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <h3
                                        class="truncate text-base font-semibold text-surface-950"
                                    >
                                        Hart Electrical
                                    </h3>
                                    <span class="shrink-0 text-brand-600">
                                        <Glyph name="check" size="sm" />
                                    </span>
                                </div>
                                <p class="text-sm text-surface-500">
                                    Electrician · Leeds
                                </p>
                            </div>
                            <Badge variant="brand">Verified</Badge>
                        </div>
                        <div
                            class="grid grid-cols-3 divide-x divide-surface-100 border-b border-surface-100 text-center"
                        >
                            <div class="px-3 py-4">
                                <p class="text-lg font-bold text-surface-950">
                                    38
                                </p>
                                <p class="text-xs text-surface-500">
                                    Jobs done
                                </p>
                            </div>
                            <div class="px-3 py-4">
                                <p
                                    class="flex items-center justify-center gap-1 text-lg font-bold text-surface-950"
                                >
                                    4.9
                                    <span class="text-accent-500">
                                        <Glyph name="star" size="sm" />
                                    </span>
                                </p>
                                <p class="text-xs text-surface-500">Rating</p>
                            </div>
                            <div class="px-3 py-4">
                                <p class="text-lg font-bold text-surface-950">
                                    96%
                                </p>
                                <p class="text-xs text-surface-500">Responds</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 p-5 sm:p-6">
                            <figure
                                class="overflow-hidden rounded-2xl ring-1 ring-surface-200/70"
                            >
                                <div
                                    class="h-28 bg-gradient-to-br from-surface-200 to-surface-300"
                                ></div>
                                <figcaption
                                    class="bg-white px-3 py-2 text-xs font-medium text-surface-500"
                                >
                                    Before
                                </figcaption>
                            </figure>
                            <figure
                                class="overflow-hidden rounded-2xl ring-1 ring-brand-100"
                            >
                                <div
                                    class="h-28 bg-gradient-to-br from-brand-100 to-brand-200"
                                ></div>
                                <figcaption
                                    class="bg-white px-3 py-2 text-xs font-medium text-brand-800"
                                >
                                    After
                                </figcaption>
                            </figure>
                        </div>
                        <blockquote
                            class="border-t border-surface-100 p-5 sm:p-6"
                        >
                            <div class="flex gap-0.5 text-accent-500">
                                <Glyph
                                    v-for="n in 5"
                                    :key="n"
                                    name="star"
                                    size="sm"
                                />
                            </div>
                            <p
                                class="mt-3 text-[15px] leading-relaxed text-surface-800"
                            >
                                “Turned up when he said, left it spotless, and
                                the certificate was on the invoice.”
                            </p>
                            <footer class="mt-3 text-sm text-surface-500">
                                Helen W. · Verified job · Dec 2026
                            </footer>
                        </blockquote>
                    </article>
                </div>
            </section>

            <section
                id="pricing"
                class="scroll-mt-24 bg-white px-6 pb-20 sm:pb-28"
            >
                <div
                    class="mx-auto w-full max-w-5xl overflow-hidden rounded-[2rem] border border-brand-100 bg-gradient-to-b from-brand-50 to-canvas px-6 py-16 text-center sm:px-12 sm:py-20"
                >
                    <p
                        class="text-sm font-semibold uppercase tracking-[0.18em] text-brand-700"
                    >
                        Get started
                    </p>
                    <h2
                        class="mx-auto mt-4 max-w-2xl text-balance text-3xl font-bold tracking-tight text-surface-950 sm:text-4xl lg:text-[2.7rem] lg:leading-[1.1]"
                    >
                        Start free. Pay when it earns its keep.
                    </h2>
                    <p
                        class="mx-auto mt-5 max-w-xl text-lg leading-relaxed text-surface-600"
                    >
                        No card to begin. Move to Pro when the free limits get
                        in the way — about £7 a month, or £70 for the year.
                    </p>
                    <div class="mt-10 flex justify-center">
                        <Button
                            v-if="canRegister"
                            :href="route('register')"
                            size="lg"
                            class="!min-h-[4.25rem] !px-12 !text-xl shadow-lg shadow-brand-700/25 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-brand-700/30"
                        >
                            Start free today
                            <Glyph name="arrow-right" size="sm" />
                        </Button>
                    </div>
                    <p class="mt-6 text-sm text-surface-500">
                        No credit card required · Cancel anytime · Works on any
                        phone
                    </p>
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
                        href="#features"
                        class="transition duration-200 hover:text-brand-800"
                        >Features</a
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
    { label: 'Features', href: '#features' },
    { label: 'Pricing', href: '#pricing' },
];

const profilePoints = [
    'First name and initial only. No site addresses.',
    'A QR code for the van, a card, or the bottom of an invoice.',
    'Hidden until you decide to publish it.',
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
    icon: GlyphName;
}[] = [
    {
        title: 'Invoices wait until Sunday',
        body: 'The job is finished; the asking for money is not. Payment slips a week, or three.',
        icon: 'clock-coin',
    },
    {
        title: 'A dispute is just a text thread',
        body: 'Without photos and timestamps, you are defending a finished job from memory.',
        icon: 'doc-alert',
    },
    {
        title: 'New work depends on your word',
        body: 'Word of mouth is real, but it is hard to show to someone who has never met you.',
        icon: 'person-star',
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
        body: 'Add the customer, the address, and before photos while you are on site.',
        screen: JobScreen,
    },
    {
        number: '02',
        title: 'Send the invoice',
        body: 'A clear total with your bank details, shared straight to WhatsApp.',
        screen: InvoiceScreen,
    },
    {
        number: '03',
        title: 'Request the review',
        body: 'One review link, tied to that job. Only paid customers can leave it.',
        screen: ReviewScreen,
    },
    {
        number: '04',
        title: 'Verified profile',
        body: 'The review lands on your public profile with a verified job mark.',
        screen: ProfileScreen,
    },
];

const benefits: {
    title: string;
    body: string;
    icon: GlyphName;
}[] = [
    {
        title: 'Professional invoices',
        body: 'Sequential numbers, your details, totals that add up to the penny.',
        icon: 'invoice',
    },
    {
        title: 'Verified reviews',
        body: 'One review per finished job. No editing it, no hiding the awkward ones.',
        icon: 'seal',
    },
    {
        title: 'Works offline',
        body: 'Start the job in the van. It syncs the moment the signal returns.',
        icon: 'signal',
    },
    {
        title: 'Public profile & QR',
        body: 'A shareable page and a code for the van, a card, or an invoice.',
        icon: 'qr',
    },
    {
        title: 'Tax pot & expenses',
        body: 'A running estimate of what to set aside, with the receipts behind it.',
        icon: 'jar',
    },
    {
        title: 'Payment reminders',
        body: 'Friendly, plain, or firm — sent from your own number.',
        icon: 'nudge',
    },
];
</script>
