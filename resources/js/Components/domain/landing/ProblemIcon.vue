<template>
    <span class="relative block h-16 w-16">
        <svg
            v-if="name === 'doc-alert'"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
            class="absolute left-0 top-0 h-14 w-14"
        >
            <path
                d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"
            />
            <path d="M14 2v4a2 2 0 0 0 2 2h4" />
            <path d="M8 13h8" />
            <path d="M8 17h6" />
        </svg>

        <svg
            v-else-if="name === 'clock-coin'"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
            class="absolute left-0 top-0 h-14 w-14"
        >
            <circle cx="12" cy="12" r="10" />
            <path d="M12 6v6l4 2" />
        </svg>

        <svg
            v-else
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
            class="absolute left-0 top-0 h-14 w-14"
        >
            <path
                d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"
            />
            <circle cx="12" cy="10" r="2.7" />
            <path d="M8 16.8c.8-2.4 2.2-3.6 4-3.6s3.2 1.2 4 3.6" />
        </svg>

        <span
            class="absolute bottom-0 right-0 flex h-8 w-8 items-center justify-center rounded-full bg-brand-50"
        >
            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
                class="h-8 w-8"
            >
                <circle cx="12" cy="12" r="10" />

                <template v-if="name === 'doc-alert'">
                    <path d="M12 8v4" />
                    <path d="M12 16h.01" />
                </template>

                <template v-else-if="name === 'clock-coin'">
                    <path d="M12 6v12" />
                    <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                </template>

                <path
                    v-else
                    d="M12 7.1l1.35 2.75 3.05.35-2.25 2.15.6 3.05L12 13.7l-2.75 1.7.6-3.05-2.25-2.15 3.05-.35z"
                    fill="currentColor"
                    stroke="none"
                />
            </svg>
        </span>
    </span>
</template>

<script setup lang="ts">
export type ProblemIconName = 'doc-alert' | 'clock-coin' | 'person-star';

defineProps<{
    name: ProblemIconName;
}>();
</script>
