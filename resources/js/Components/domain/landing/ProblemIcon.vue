<template>
    <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1.85"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
        class="h-12 w-12"
    >
        <defs>
            <mask :id="maskId">
                <rect width="24" height="24" fill="white" />
                <circle cx="17.45" cy="17.5" r="6.55" fill="black" />
            </mask>
        </defs>

        <g v-if="name === 'doc-alert'" :mask="`url(#${maskId})`">
            <path
                d="M14.4 2.15H6.15A1.85 1.85 0 0 0 4.3 4v15.1a1.85 1.85 0 0 0 1.85 1.85h11.15a1.85 1.85 0 0 0 1.85-1.85V7.05Z"
            />
            <path d="M13.45 2.15v3.7a1.55 1.55 0 0 0 1.55 1.55h3.7" />
            <path d="M8.15 11.35h6.4M8.15 14.85h4.55" />
        </g>

        <g v-else-if="name === 'clock-coin'" :mask="`url(#${maskId})`">
            <circle cx="10.85" cy="10.85" r="8.55" />
            <path d="M10.85 6.15v4.7l3.45 1.75" />
        </g>

        <g v-else-if="name === 'person-star'" :mask="`url(#${maskId})`">
            <g transform="translate(-0.35 -0.3)">
                <path
                    d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"
                />
                <circle cx="12" cy="9.55" r="2.5" />
                <path
                    d="M7.55 16.45c.7-2.4 2.2-3.65 4.45-3.65s3.75 1.25 4.45 3.65"
                />
            </g>
        </g>

        <circle cx="17.45" cy="17.5" r="5.35" />

        <g v-if="name === 'doc-alert'">
            <path d="M17.45 14.65v3.35" />
            <circle
                cx="17.45"
                cy="19.95"
                r="0.78"
                fill="currentColor"
                stroke="none"
            />
        </g>

        <g
            v-else-if="name === 'clock-coin'"
            transform="translate(17.45 17.5) scale(0.38) translate(-12 -12)"
            stroke-width="4.9"
        >
            <path d="M12 3v18" />
            <path d="M17 5.5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H7" />
        </g>

        <path
            v-else
            d="M17.45 13.85l1.25 2.5 2.75.32-2.08 1.98.58 2.72-2.5-1.38-2.5 1.38.58-2.72-2.08-1.98 2.75-.32z"
            fill="currentColor"
            stroke="none"
        />
    </svg>
</template>

<script setup lang="ts">
import { computed, useId } from 'vue';

export type ProblemIconName = 'doc-alert' | 'clock-coin' | 'person-star';

defineProps<{
    name: ProblemIconName;
}>();

const uid = useId();
const maskId = computed(
    () => `kb-problem-${String(uid).replace(/[^a-zA-Z0-9_-]/g, '')}`,
);
</script>
