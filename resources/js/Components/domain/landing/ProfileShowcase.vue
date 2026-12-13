<template>
    <article
        class="w-full rounded-[1.75rem] bg-white p-6 shadow-[0_8px_20px_-10px_rgba(15,23,42,0.08),0_28px_64px_-22px_rgba(15,23,42,0.28),0_18px_40px_-24px_rgba(13,148,136,0.12)] ring-1 ring-slate-900/[0.04] sm:p-8 lg:p-10"
    >
        <div class="flex items-center gap-3">
            <LogoMark size="sm" />
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-x-1.5 gap-y-1">
                    <h3
                        class="text-xl font-bold tracking-tight text-surface-950 sm:text-2xl"
                    >
                        Hart Electrical
                    </h3>
                    <span class="text-brand-700">
                        <Glyph name="check" size="sm" />
                    </span>
                    <span
                        class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-700"
                    >
                        Verified
                    </span>
                </div>
                <p class="mt-0.5 text-sm text-surface-500">
                    Electrical Services · Bristol, UK
                </p>
            </div>
        </div>

        <dl
            class="mt-6 grid grid-cols-3 gap-2 border-y border-surface-100 py-4 sm:mt-7 sm:gap-3 sm:py-5"
        >
            <div class="flex items-start gap-2 sm:gap-2.5">
                <span class="mt-0.5 shrink-0 text-brand-700">
                    <ProfileIcon name="briefcase" />
                </span>
                <div>
                    <dt class="sr-only">Jobs done</dt>
                    <dd
                        class="text-lg font-bold leading-none text-surface-950 sm:text-xl"
                    >
                        247
                    </dd>
                    <p class="mt-1 text-[11px] text-surface-500 sm:text-xs">
                        Jobs done
                    </p>
                </div>
            </div>
            <div class="flex items-start gap-2 sm:gap-2.5">
                <span class="mt-0.5 shrink-0 text-brand-700">
                    <ProfileIcon name="star" />
                </span>
                <div>
                    <dt class="sr-only">Rating</dt>
                    <dd
                        class="text-lg font-bold leading-none text-surface-950 sm:text-xl"
                    >
                        4.9
                    </dd>
                    <p class="mt-1 text-[11px] text-surface-500 sm:text-xs">
                        Rating
                    </p>
                    <div class="mt-1 flex gap-0.5 text-accent-500">
                        <Glyph
                            v-for="mark in 5"
                            :key="mark"
                            name="star"
                            size="xs"
                        />
                    </div>
                </div>
            </div>
            <div class="flex items-start gap-2 sm:gap-2.5">
                <span class="mt-0.5 shrink-0 text-brand-700">
                    <ProfileIcon name="clock" />
                </span>
                <div>
                    <dt class="sr-only">Responds</dt>
                    <dd
                        class="text-lg font-bold leading-none text-surface-950 sm:text-xl"
                    >
                        &lt; 2 hrs
                    </dd>
                    <p class="mt-1 text-[11px] text-surface-500 sm:text-xs">
                        Responds
                    </p>
                </div>
            </div>
        </dl>

        <div class="relative mt-5 grid grid-cols-2 gap-2.5 sm:mt-6 sm:gap-4">
            <figure class="relative overflow-hidden rounded-2xl">
                <img
                    src="/images/landing/job-before.jpg"
                    alt="Before: exposed wiring on a stripped wall"
                    class="aspect-[5/4] w-full object-cover sm:aspect-[4/3]"
                />
                <figcaption
                    class="absolute left-2.5 top-2.5 rounded-md bg-white/95 px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.16em] text-surface-500"
                >
                    Before
                </figcaption>
            </figure>
            <figure class="relative overflow-hidden rounded-2xl">
                <img
                    src="/images/landing/job-after.jpg"
                    alt="After: finished fitted kitchen"
                    class="aspect-[5/4] w-full object-cover sm:aspect-[4/3]"
                />
                <figcaption
                    class="absolute left-2.5 top-2.5 rounded-md bg-white/95 px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.16em] text-brand-700"
                >
                    After
                </figcaption>
            </figure>
            <span
                class="absolute left-1/2 top-1/2 flex h-9 w-9 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-surface-400 shadow-md sm:h-10 sm:w-10"
                aria-hidden="true"
            >
                <Glyph name="arrow-right" size="sm" />
            </span>
        </div>

        <div class="mt-5 flex gap-3 sm:mt-6 sm:gap-4">
            <span
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-700"
            >
                <ProfileIcon name="user" />
            </span>
            <div class="min-w-0">
                <div class="flex items-center justify-between gap-2">
                    <p
                        class="text-[10px] font-bold uppercase tracking-[0.12em] text-surface-400 sm:text-[11px] sm:tracking-[0.14em]"
                    >
                        Verified customer review
                    </p>
                    <div class="flex shrink-0 gap-0.5 text-accent-500">
                        <Glyph
                            v-for="mark in 5"
                            :key="mark"
                            name="star"
                            size="xs"
                        />
                    </div>
                </div>
                <p
                    class="mt-2 text-[15px] leading-relaxed text-surface-700 sm:text-base"
                >
                    “Hart Electrical were reliable, tidy, and first-class from
                    quote to completion. Highly recommend.”
                </p>
                <p class="mt-2 text-sm text-surface-500">— James T.</p>
            </div>
        </div>
    </article>
</template>

<script setup lang="ts">
import Glyph from '@/Components/domain/landing/Glyph.vue';
import LogoMark from '@/Components/domain/landing/LogoMark.vue';
import ProfileIcon from '@/Components/domain/landing/ProfileIcon.vue';
</script>
