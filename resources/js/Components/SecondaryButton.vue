<script setup lang="ts">
withDefaults(
    defineProps<{
        type?: 'button' | 'submit' | 'reset';
    }>(),
    {
        type: 'button',
    },
);
</script>

<template>
    <button
        :type="type"
        class="inline-flex min-h-11 items-center rounded-xl border border-surface-300 bg-white px-4 py-2 text-sm font-semibold text-surface-800 shadow-sm transition duration-150 ease-in-out hover:bg-surface-50 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:ring-offset-2 disabled:opacity-50"
    >
        <slot />
    </button>
</template>
