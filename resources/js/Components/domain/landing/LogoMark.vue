<template>
    <svg viewBox="0 0 32 32" aria-hidden="true" :class="sizes[size]">
        <path d="M5 5h8v22H5z" class="fill-brand-700" />
        <path d="M14 16L26 5v10.5L19.5 21z" class="fill-brand-500" />
        <path d="M14 16l5.5 5L26 27h-9l-3-3z" class="fill-brand-800" />
    </svg>
</template>

<script setup lang="ts">
type Size = 'sm' | 'md' | 'lg';

withDefaults(
    defineProps<{
        size?: Size;
    }>(),
    {
        size: 'md',
    },
);

const sizes: Record<Size, string> = {
    sm: 'h-10 w-10',
    md: 'h-11 w-11 sm:h-12 sm:w-12',
    lg: 'h-12 w-12 sm:h-14 sm:w-14',
};
</script>
