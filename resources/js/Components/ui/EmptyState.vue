<template>
    <div class="flex flex-col items-center px-4 py-10 text-center">
        <div
            class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-brand-50 text-brand-700"
        >
            <slot name="icon">
                <svg
                    class="h-7 w-7"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M8 7h8M8 11h8M8 15h5M6 3h9l5 5v13a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1Z"
                    />
                </svg>
            </slot>
        </div>
        <h3 class="text-base font-semibold text-surface-900">{{ title }}</h3>
        <p v-if="description" class="mt-1 max-w-xs text-sm text-surface-500">
            {{ description }}
        </p>
        <div v-if="$slots.action" class="mt-4">
            <slot name="action" />
        </div>
    </div>
</template>

<script setup lang="ts">
defineProps<{
    title: string;
    description?: string;
}>();
</script>
