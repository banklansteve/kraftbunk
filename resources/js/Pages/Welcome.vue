<template>
    <div class="min-h-screen bg-white text-surface-900">
        <Head>
            <title>Job well done. Reputation that works.</title>
            <meta
                name="description"
                content="KraftBunk helps tradespeople log work, collect verified reviews, and win the next job with proof that lasts."
            />
            <meta
                property="og:title"
                content="Job well done. Reputation that works."
            />
            <meta
                property="og:description"
                content="KraftBunk helps tradespeople log work, collect verified reviews, and win the next job with proof that lasts."
            />
        </Head>

        <header
            class="sticky top-0 z-30 border-b border-surface-100 bg-white/90 backdrop-blur-md"
        >
            <div
                class="mx-auto flex h-[4.5rem] w-full max-w-[86rem] items-center justify-between gap-4 px-6 sm:h-20 sm:px-10 lg:px-14"
            >
                <a href="#top" class="flex items-center" aria-label="KraftBunk">
                    <LogoMark />
                </a>
                <nav
                    class="hidden items-center gap-8 text-base font-medium text-surface-600 lg:flex xl:gap-10 xl:text-lg"
                    aria-label="Page"
                >
                    <a
                        v-for="item in menuLinks"
                        :key="item.href"
                        :href="item.href"
                        class="transition duration-200 hover:text-surface-950"
                    >
                        {{ item.label }}
                    </a>
                </nav>
                <nav
                    class="hidden items-center gap-6 sm:flex"
                    aria-label="Account"
                >
                    <Link
                        v-if="canLogin"
                        :href="route('login')"
                        class="text-base font-medium text-surface-700 transition duration-200 hover:text-brand-700 xl:text-lg"
                    >
                        Log in
                    </Link>
                    <Button
                        v-if="canRegister"
                        :href="route('register')"
                        size="md"
                        class="min-h-11 px-6 text-base lg:min-h-12 lg:px-7 lg:text-lg"
                    >
                        Start free
                    </Button>
                </nav>
                <button
                    type="button"
                    class="-mr-2 flex h-11 w-11 items-center justify-center rounded-xl text-surface-900 transition duration-200 hover:bg-surface-50 active:scale-95 sm:hidden"
                    aria-label="Open menu"
                    @click="menuOpen = true"
                >
                    <Glyph name="menu" size="lg" />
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
            <section class="relative overflow-x-clip bg-white">
                <div
                    class="mx-auto w-full max-w-[86rem] px-6 pt-6 sm:px-10 sm:pt-8 lg:px-14 lg:pt-6"
                >
                    <div
                        class="grid items-center gap-10 pb-8 sm:pb-10 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)] lg:gap-10 lg:pb-8"
                    >
                        <div class="reveal">
                            <p
                                class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-700"
                            >
                                Built for tradespeople
                            </p>
                            <h1
                                class="mt-5 text-[2.85rem] font-extrabold leading-[1.12] tracking-[-0.035em] text-surface-950 sm:text-[3.35rem] sm:leading-[1.1] lg:text-[3.55rem]"
                            >
                                <span class="block">Job well done.</span>
                                <span class="mt-2.5 block"
                                    >Reputation that works.</span
                                >
                            </h1>
                            <p
                                class="mt-6 max-w-xl text-lg leading-8 text-surface-600 sm:mt-7 sm:text-xl sm:leading-9"
                            >
                                KraftBunk helps tradespeople log work, collect
                                verified reviews, and win the next job with
                                proof that lasts.
                            </p>
                            <div
                                class="mt-8 flex flex-wrap items-center gap-4 sm:mt-10 sm:flex-nowrap sm:gap-6"
                            >
                                <Button
                                    v-if="canRegister"
                                    :href="route('register')"
                                    size="lg"
                                    class="h-[3.75rem] min-h-[3.75rem] shrink-0 px-8 text-lg shadow-md shadow-brand-700/20 hover:-translate-y-px sm:px-9 lg:h-16 lg:min-h-16 lg:px-10 lg:text-xl"
                                >
                                    Start free today
                                    <Glyph name="arrow-right" size="sm" />
                                </Button>
                                <a
                                    href="#how"
                                    class="group inline-flex h-[3.75rem] shrink-0 items-center gap-3.5 px-1 text-lg font-semibold text-surface-700 transition duration-200 hover:text-brand-700 lg:h-16 lg:text-xl"
                                >
                                    See how it works
                                    <span
                                        class="flex h-10 w-10 items-center justify-center rounded-full border border-surface-200 text-brand-700 transition duration-200 ease-out group-hover:translate-x-1.5 group-hover:border-brand-300 group-hover:bg-brand-50 motion-reduce:group-hover:translate-x-0 lg:h-11 lg:w-11"
                                    >
                                        <Glyph name="arrow-right" size="sm" />
                                    </span>
                                </a>
                            </div>
                        </div>

                        <div
                            class="reveal relative mx-auto w-full max-w-[24rem] lg:max-w-none"
                            style="animation-delay: 90ms"
                        >
                            <svg
                                class="pointer-events-none absolute -left-[14%] top-[2%] h-[96%] w-[128%] -rotate-[12deg] text-[#c5e4da] sm:-left-[10%] lg:-left-[18%] lg:h-[100%] lg:w-[136%]"
                                viewBox="0 0 500 500"
                                fill="none"
                                aria-hidden="true"
                            >
                                <path
                                    fill="currentColor"
                                    d="M92 186C58 102 158 28 262 46c98 17 198 86 204 186 7 112-92 214-208 228C142 474 28 396 36 286c6-62 78-62 56-100z"
                                />
                            </svg>
                            <div
                                class="relative mx-auto w-fit origin-center [transform:perspective(1400px)_rotateY(-10deg)_rotateZ(8deg)] sm:[transform:perspective(1600px)_rotateY(-16deg)_rotateZ(8deg)]"
                            >
                                <PhoneFrame size="hero" :padded="false">
                                    <HeroInvoiceScreen />
                                </PhoneFrame>
                            </div>
                        </div>
                    </div>

                    <ul
                        class="mb-8 grid gap-6 rounded-2xl border border-surface-200/80 px-5 py-7 sm:mb-10 sm:grid-cols-2 sm:px-7 sm:py-8 lg:mb-8 lg:grid-cols-4 lg:gap-0 lg:divide-x lg:divide-surface-200 lg:px-0 lg:py-8"
                    >
                        <li
                            v-for="item in highlights"
                            :key="item.title"
                            class="flex items-center gap-4 lg:px-8"
                        >
                            <span class="shrink-0 text-brand-700">
                                <Glyph :name="item.icon" size="xl" />
                            </span>
                            <div class="min-w-0 leading-snug">
                                <p class="text-base font-bold text-surface-950">
                                    {{ item.title }}
                                </p>
                                <p
                                    class="mt-1 text-[15px] font-medium text-surface-600"
                                >
                                    {{ item.body }}
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>
            </section>

            <section class="bg-white py-20 sm:py-28">
                <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
                    <div class="mx-auto max-w-3xl text-center">
                        <p
                            class="text-xs font-semibold uppercase tracking-[0.22em] text-brand-600"
                        >
                            The problem
                        </p>
                        <span
                            class="mx-auto mt-2.5 block h-0.5 w-10 rounded-full bg-brand-600"
                            aria-hidden="true"
                        ></span>
                        <h2
                            class="mt-5 text-balance text-[2.5rem] font-bold tracking-tight text-surface-950 sm:text-[3.15rem] lg:text-[3.5rem] lg:leading-[1.12]"
                        >
                            The job is done. The
                            <span class="text-brand-600">proof</span> isn’t.
                        </h2>
                        <p
                            class="mt-4 text-lg leading-relaxed text-surface-500"
                        >
                            Without clear proof, you risk disputes, delayed
                            payments, and damage to your reputation.
                        </p>
                    </div>
                    <div
                        class="mx-auto mt-10 grid max-w-5xl grid-cols-2 gap-3 lg:grid-cols-3 lg:gap-4"
                    >
                        <article
                            v-for="pain in pains"
                            :key="pain.title"
                            class="rounded-2xl border border-surface-200 bg-white px-4 py-5 text-left sm:px-7 sm:py-8"
                        >
                            <span
                                class="flex h-[4.75rem] w-[4.75rem] items-center justify-center rounded-full bg-brand-50 text-brand-700 sm:h-24 sm:w-24"
                            >
                                <ProblemIcon :name="pain.icon" />
                            </span>
                            <h3
                                class="mt-4 text-lg font-bold tracking-tight text-surface-950 sm:mt-5 sm:text-xl"
                            >
                                {{ pain.title }}
                            </h3>
                            <p
                                class="mt-1.5 text-sm leading-relaxed text-surface-500 sm:mt-2 sm:text-base"
                            >
                                {{ pain.body }}
                            </p>
                        </article>
                    </div>
                </div>
            </section>

            <section
                id="how"
                class="scroll-mt-24 bg-white py-20 sm:scroll-mt-28 sm:py-28"
            >
                <div class="mx-auto w-full max-w-[86rem] px-5 sm:px-8">
                    <div class="mx-auto max-w-3xl text-center">
                        <p
                            class="text-xs font-semibold uppercase tracking-[0.22em] text-brand-700"
                        >
                            How KraftBunk works
                        </p>
                        <span
                            class="mx-auto mt-3 block h-0.5 w-10 rounded-full bg-brand-600"
                            aria-hidden="true"
                        ></span>
                        <h2
                            class="mt-5 text-balance text-[2.5rem] font-bold tracking-tight text-surface-950 sm:text-[3.15rem] lg:text-[3.5rem] lg:leading-[1.12]"
                        >
                            From the first photo to a public verified review.
                        </h2>
                    </div>
                    <ol
                        class="mt-14 flex flex-col items-center gap-10 md:grid md:grid-cols-2 md:gap-x-14 md:gap-y-14 xl:flex xl:w-full xl:flex-row xl:items-start xl:justify-between xl:gap-8"
                    >
                        <li
                            v-for="(step, index) in steps"
                            :key="step.number"
                            class="relative flex flex-col items-center text-center xl:flex-1 xl:flex-row xl:items-start xl:justify-center xl:gap-5"
                        >
                            <div class="flex flex-col items-center">
                                <div
                                    class="flex items-center gap-2.5 text-lg font-bold tracking-tight text-surface-950 sm:text-xl"
                                >
                                    <span
                                        class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-700 text-sm font-bold text-white"
                                    >
                                        {{ index + 1 }}
                                    </span>
                                    {{ step.title }}
                                </div>
                                <div
                                    class="mt-5 h-[26rem] w-[20rem] overflow-hidden md:h-[22.5rem] md:w-[16.5rem] xl:h-[21rem] xl:w-[15.5rem]"
                                >
                                    <PhoneFrame size="flow">
                                        <component :is="step.screen" />
                                    </PhoneFrame>
                                </div>
                                <p
                                    class="mt-4 max-w-[20rem] text-sm leading-relaxed text-surface-500 md:max-w-[16.5rem] xl:max-w-[15.5rem]"
                                >
                                    {{ step.body }}
                                </p>
                            </div>
                            <span
                                v-if="index < steps.length - 1"
                                class="hidden self-center text-surface-300 xl:block"
                                aria-hidden="true"
                            >
                                <Glyph name="chevron-right" size="lg" />
                            </span>
                            <span
                                v-if="
                                    index < steps.length - 1 && index % 2 === 0
                                "
                                class="pointer-events-none absolute right-0 top-[9.75rem] hidden -translate-y-1/2 translate-x-1/2 text-surface-300 md:block xl:hidden"
                                aria-hidden="true"
                            >
                                <Glyph name="chevron-right" size="lg" />
                            </span>
                            <span
                                v-if="index < steps.length - 1"
                                class="mt-1 text-surface-300 xl:hidden"
                                :class="index % 2 === 0 ? 'md:hidden' : ''"
                                aria-hidden="true"
                            >
                                <span class="inline-block rotate-90">
                                    <Glyph name="chevron-right" size="lg" />
                                </span>
                            </span>
                        </li>
                    </ol>
                </div>
            </section>

            <section
                id="features"
                class="relative scroll-mt-24 overflow-hidden bg-[#f3f8f5] py-20 sm:scroll-mt-28 sm:py-28"
            >
                <svg
                    class="pointer-events-none absolute -left-[18%] top-[6%] h-[58%] w-[30%] -rotate-[16deg] text-[#c5e4da]"
                    viewBox="0 0 500 500"
                    fill="none"
                    aria-hidden="true"
                >
                    <path
                        fill="currentColor"
                        d="M92 186C58 102 158 28 262 46c98 17 198 86 204 186 7 112-92 214-208 228C142 474 28 396 36 286c6-62 78-62 56-100z"
                    />
                </svg>
                <svg
                    class="pointer-events-none absolute -bottom-[16%] -right-[16%] h-[60%] w-[32%] rotate-[28deg] text-[#c5e4da]"
                    viewBox="0 0 500 500"
                    fill="none"
                    aria-hidden="true"
                >
                    <path
                        fill="currentColor"
                        d="M92 186C58 102 158 28 262 46c98 17 198 86 204 186 7 112-92 214-208 228C142 474 28 396 36 286c6-62 78-62 56-100z"
                    />
                </svg>
                <div
                    class="relative z-10 mx-auto w-full max-w-6xl px-5 sm:px-8"
                >
                    <div class="mx-auto max-w-3xl text-center">
                        <p
                            class="text-xs font-semibold uppercase tracking-[0.22em] text-brand-700"
                        >
                            Features
                        </p>
                        <span
                            class="mx-auto mt-3 block h-0.5 w-10 rounded-full bg-brand-600"
                            aria-hidden="true"
                        ></span>
                        <h2
                            class="mt-5 text-balance text-[2.5rem] font-bold tracking-tight text-surface-950 sm:text-[3.15rem] lg:text-[3.5rem] lg:leading-[1.12]"
                        >
                            Only what you actually need.
                        </h2>
                    </div>
                    <div
                        class="mx-auto mt-14 grid max-w-5xl gap-4 sm:grid-cols-2"
                    >
                        <article
                            v-for="benefit in benefits"
                            :key="benefit.title"
                            class="flex items-start gap-5 rounded-2xl border border-white bg-white p-6 sm:p-7"
                        >
                            <span
                                class="flex h-[4.75rem] w-[4.75rem] shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-700"
                            >
                                <FeatureIcon :name="benefit.icon" />
                            </span>
                            <div>
                                <h3
                                    class="text-lg font-bold tracking-tight text-surface-950"
                                >
                                    {{ benefit.title }}
                                </h3>
                                <p
                                    class="mt-1.5 text-[15px] leading-relaxed text-surface-600"
                                >
                                    {{ benefit.body }}
                                </p>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section
                id="profile"
                class="scroll-mt-24 bg-canvas py-16 sm:scroll-mt-28 sm:py-24 lg:py-28"
            >
                <div class="mx-auto w-full max-w-[86rem] px-4 sm:px-6 lg:px-10">
                    <div
                        class="relative rounded-[1.75rem] bg-white px-5 py-8 sm:rounded-[2rem] sm:px-8 sm:py-10 lg:px-12 lg:py-14"
                    >
                        <div
                            class="grid items-center gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.08fr)] lg:gap-14 xl:gap-16"
                        >
                            <div class="text-left">
                                <p
                                    class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.22em] text-brand-700"
                                >
                                    Public profile
                                    <span
                                        class="h-px w-10 rounded-full bg-brand-600"
                                        aria-hidden="true"
                                    ></span>
                                </p>
                                <h2
                                    class="mt-4 text-balance text-[2.15rem] font-bold leading-[1.12] tracking-tight text-surface-950 sm:text-[3.15rem] lg:text-[3.35rem] lg:leading-[1.1]"
                                >
                                    A page you can hand to the next customer.
                                </h2>
                                <p
                                    class="mt-5 max-w-lg text-[15px] leading-relaxed text-surface-600 sm:text-lg sm:leading-8"
                                >
                                    Your KraftBunk public profile showcases your
                                    work, reputation, and reliability—so new
                                    customers know exactly who they’re hiring.
                                </p>
                                <ul class="mt-8 space-y-5">
                                    <li
                                        v-for="point in profileHighlights"
                                        :key="point.title"
                                        class="flex items-start gap-3.5"
                                    >
                                        <span
                                            class="mt-0.5 flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-brand-200 text-brand-700"
                                        >
                                            <ProfileIcon :name="point.icon" />
                                        </span>
                                        <div class="min-w-0 pt-0.5">
                                            <p
                                                class="text-base font-bold text-surface-950"
                                            >
                                                {{ point.title }}
                                            </p>
                                            <p
                                                class="mt-0.5 text-sm leading-relaxed text-surface-500 sm:text-[15px]"
                                            >
                                                {{ point.body }}
                                            </p>
                                        </div>
                                    </li>
                                </ul>
                                <div class="mt-8 sm:mt-10">
                                    <Button
                                        v-if="canRegister"
                                        :href="route('register')"
                                        size="lg"
                                        class="min-h-12 w-full rounded-full px-8 shadow-md shadow-brand-700/20 sm:w-auto"
                                    >
                                        Start free
                                    </Button>
                                </div>
                            </div>

                            <div class="relative">
                                <ProfileShowcase />
                            </div>
                        </div>

                        <div
                            class="mt-6 flex justify-end gap-2 sm:absolute sm:bottom-6 sm:right-6 sm:mt-0"
                        >
                            <span
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-surface-200 bg-white text-surface-400"
                                aria-hidden="true"
                            >
                                <ProfileIcon name="bookmark" />
                            </span>
                            <span
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-surface-200 bg-white text-surface-400"
                                aria-hidden="true"
                            >
                                <ProfileIcon name="share" />
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            <section
                id="pricing"
                class="relative scroll-mt-24 overflow-hidden bg-[#eef7f3] py-20 sm:scroll-mt-28 sm:py-24 lg:py-28"
            >
                <svg
                    class="pointer-events-none absolute -right-[18%] -top-[28%] h-[70%] w-[48%] rotate-[18deg] text-[#c5e4da]"
                    viewBox="0 0 500 500"
                    fill="none"
                    aria-hidden="true"
                >
                    <path
                        fill="currentColor"
                        d="M92 186C58 102 158 28 262 46c98 17 198 86 204 186 7 112-92 214-208 228C142 474 28 396 36 286c6-62 78-62 56-100z"
                    />
                </svg>
                <svg
                    class="pointer-events-none absolute -bottom-[32%] -right-[8%] h-[72%] w-[62%] rotate-[8deg] text-[#d4eee6]"
                    viewBox="0 0 500 500"
                    fill="none"
                    aria-hidden="true"
                >
                    <path
                        fill="currentColor"
                        d="M92 186C58 102 158 28 262 46c98 17 198 86 204 186 7 112-92 214-208 228C142 474 28 396 36 286c6-62 78-62 56-100z"
                    />
                </svg>
                <div
                    class="relative z-10 mx-auto max-w-4xl px-5 text-center sm:px-8"
                >
                    <p
                        class="flex items-center justify-center gap-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-brand-700 sm:gap-3 sm:text-xs sm:tracking-[0.22em]"
                    >
                        <span
                            class="hidden h-px w-14 bg-brand-600/80 sm:block"
                            aria-hidden="true"
                        ></span>
                        <span
                            class="hidden h-1 w-1 rotate-45 bg-brand-600 sm:block"
                            aria-hidden="true"
                        ></span>
                        <span class="text-center">
                            Ready to build something that lasts?
                        </span>
                        <span
                            class="hidden h-1 w-1 rotate-45 bg-brand-600 sm:block"
                            aria-hidden="true"
                        ></span>
                        <span
                            class="hidden h-px w-14 bg-brand-600/80 sm:block"
                            aria-hidden="true"
                        ></span>
                    </p>
                    <h2
                        class="mt-5 text-balance text-[2.15rem] font-bold leading-[1.12] tracking-tight text-surface-950 sm:mt-6 sm:text-[3.15rem] lg:text-[3.5rem] lg:leading-[1.1]"
                    >
                        Start free. Pay when it earns its keep.
                    </h2>
                    <p
                        class="mx-auto mt-4 max-w-xl text-[15px] leading-relaxed text-surface-500 sm:mt-5 sm:text-lg"
                    >
                        KraftBunk helps you build, launch, and grow—without the
                        upfront cost.
                    </p>
                    <div class="mt-8 flex justify-center sm:mt-10">
                        <Button
                            v-if="canRegister"
                            :href="route('register')"
                            size="lg"
                            class="relative h-14 min-h-14 w-full max-w-sm overflow-hidden rounded-full bg-gradient-to-b from-brand-500 to-brand-700 px-10 text-lg font-semibold text-white shadow-[0_16px_32px_-10px_rgba(15,118,110,0.5)] ring-1 ring-white/25 hover:from-brand-400 hover:to-brand-800 hover:shadow-[0_18px_36px_-10px_rgba(15,118,110,0.55)] sm:h-16 sm:min-h-16 sm:w-auto sm:max-w-none sm:px-14 sm:text-xl"
                        >
                            <span
                                class="pointer-events-none absolute inset-x-4 top-1 h-1/2 rounded-full bg-gradient-to-b from-white/30 to-transparent"
                                aria-hidden="true"
                            ></span>
                            <span class="relative">Start free</span>
                            <Glyph
                                name="arrow-right"
                                size="sm"
                                class="relative"
                            />
                        </Button>
                    </div>
                    <p
                        class="mt-5 flex flex-wrap items-center justify-center gap-x-2.5 gap-y-1 text-xs text-surface-500 sm:mt-6 sm:text-sm"
                    >
                        <span>No card required</span>
                        <span aria-hidden="true">·</span>
                        <span>Cancel anytime</span>
                        <span aria-hidden="true">·</span>
                        <span>Works on any phone</span>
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
                        href="#profile"
                        class="transition duration-200 hover:text-brand-800"
                        >Public profiles</a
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
import FeatureIcon, {
    type FeatureIconName,
} from '@/Components/domain/landing/FeatureIcon.vue';
import Glyph, { type GlyphName } from '@/Components/domain/landing/Glyph.vue';
import HeroInvoiceScreen from '@/Components/domain/landing/HeroInvoiceScreen.vue';
import InvoiceScreen from '@/Components/domain/landing/InvoiceScreen.vue';
import JobScreen from '@/Components/domain/landing/JobScreen.vue';
import LogoMark from '@/Components/domain/landing/LogoMark.vue';
import PhoneFrame from '@/Components/domain/landing/PhoneFrame.vue';
import ProblemIcon, {
    type ProblemIconName,
} from '@/Components/domain/landing/ProblemIcon.vue';
import ProfileIcon, {
    type ProfileIconName,
} from '@/Components/domain/landing/ProfileIcon.vue';
import ProfileScreen from '@/Components/domain/landing/ProfileScreen.vue';
import ProfileShowcase from '@/Components/domain/landing/ProfileShowcase.vue';
import ReviewScreen from '@/Components/domain/landing/ReviewScreen.vue';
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
    { label: 'Public profiles', href: '#profile' },
    { label: 'Pricing', href: '#pricing' },
];

const highlights: {
    title: string;
    body: string;
    icon: GlyphName;
}[] = [
    {
        title: 'Secure & reliable',
        body: 'You choose what to share',
        icon: 'shield',
    },
    {
        title: 'Built for speed',
        body: 'Invoice in seconds',
        icon: 'bolt',
    },
    {
        title: 'Real reputation',
        body: 'Reviews from real jobs',
        icon: 'spark',
    },
    {
        title: 'For tradespeople',
        body: 'Simple. Powerful. Yours.',
        icon: 'leaf',
    },
];

const profileHighlights: {
    title: string;
    body: string;
    icon: ProfileIconName;
}[] = [
    {
        title: 'Build instant trust',
        body: 'Verified work, real reviews, and a professional first impression.',
        icon: 'shield-check',
    },
    {
        title: 'Win more jobs',
        body: 'Share your profile with confidence and stand out from the competition.',
        icon: 'user',
    },
    {
        title: 'All your proof. One link.',
        body: 'Photos, reviews, and response stats—everything in one place.',
        icon: 'file',
    },
];

const pains: {
    title: string;
    body: string;
    icon: ProblemIconName;
}[] = [
    {
        title: 'Disputes & Doubt',
        body: 'Without proof, clients question the work and payments get held up.',
        icon: 'doc-alert',
    },
    {
        title: 'Delayed Payments',
        body: 'Back-and-forth eats time and keeps your cash flow stuck.',
        icon: 'clock-coin',
    },
    {
        title: 'Reputation Risk',
        body: 'No visible proof means no trust signal—and missed future work.',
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
        body: 'Snap photos, add notes. Done in seconds.',
        screen: JobScreen,
    },
    {
        number: '02',
        title: 'Create invoice',
        body: 'Invoice in-app. Clean, fast, professional.',
        screen: InvoiceScreen,
    },
    {
        number: '03',
        title: 'Request review',
        body: 'We ask. They reply. Only real customers review.',
        screen: ReviewScreen,
    },
    {
        number: '04',
        title: 'Verified public profile',
        body: 'Your profile builds trust and wins new work.',
        screen: ProfileScreen,
    },
];

const benefits: {
    title: string;
    body: string;
    icon: FeatureIconName;
}[] = [
    {
        title: 'Job logging',
        body: 'Photos, notes, location. Log it once. Move on.',
        icon: 'camera',
    },
    {
        title: 'Invoicing',
        body: 'Simple invoices. Send, track, get paid.',
        icon: 'file-text',
    },
    {
        title: 'Public profile',
        body: 'A professional page that works while you work.',
        icon: 'user',
    },
    {
        title: 'Dispute defence',
        body: 'Clear proof. Timestamps. Your side, documented.',
        icon: 'lock',
    },
    {
        title: 'Tax pot & expenses',
        body: 'A running estimate of what to set aside, with the receipts behind it.',
        icon: 'wallet',
    },
    {
        title: 'Payment reminders',
        body: 'Friendly, plain, or firm — sent from your own number.',
        icon: 'bell',
    },
];
</script>
