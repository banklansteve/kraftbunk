<template>
    <header class="mx-auto max-w-3xl text-center">
        <p
            class="flex flex-wrap items-center justify-center gap-2 text-[10px] font-semibold uppercase tracking-[0.18em] sm:flex-nowrap sm:gap-3 sm:text-xs sm:tracking-[0.22em]"
            :class="eyebrowClass"
        >
            <span
                class="h-px w-8 sm:w-14"
                :class="lineClass"
                aria-hidden="true"
            ></span>
            <span
                class="h-1 w-1 rotate-45"
                :class="diamondClass"
                aria-hidden="true"
            ></span>
            <span class="text-center">{{ eyebrow }}</span>
            <span
                class="h-1 w-1 rotate-45"
                :class="diamondClass"
                aria-hidden="true"
            ></span>
            <span
                class="h-px w-8 sm:w-14"
                :class="lineClass"
                aria-hidden="true"
            ></span>
        </p>
        <h2
            class="mt-5 text-balance text-[2.15rem] font-bold leading-[1.12] tracking-tight sm:mt-6 sm:text-[3.15rem] lg:text-[3.5rem] lg:leading-[1.1]"
            :class="titleClass"
        >
            <slot />
        </h2>
        <p
            v-if="slots.lede"
            class="mx-auto mt-4 max-w-xl text-[15px] leading-relaxed sm:mt-5 sm:text-lg sm:leading-8"
            :class="ledeClass"
        >
            <slot name="lede" />
        </p>
    </header>
</template>

<script setup lang="ts">
import { computed, useSlots } from 'vue';

const props = withDefaults(
    defineProps<{
        eyebrow: string;
        tone?: 'light' | 'dark';
    }>(),
    {
        tone: 'light',
    },
);

const slots = useSlots();
const isDark = computed(() => props.tone === 'dark');

const eyebrowClass = computed(() =>
    isDark.value ? 'text-accent-400' : 'text-brand-700',
);
const lineClass = computed(() =>
    isDark.value ? 'bg-accent-400/80' : 'bg-brand-600/80',
);
const diamondClass = computed(() =>
    isDark.value ? 'bg-accent-400' : 'bg-brand-600',
);
const titleClass = computed(() =>
    isDark.value ? 'text-white' : 'text-surface-950',
);
const ledeClass = computed(() =>
    isDark.value ? 'text-brand-100/75' : 'text-surface-500',
);
</script>
