<template>
    <span
        class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold"
        :class="variants[variant]"
    >
        <slot />
    </span>
</template>

<script setup lang="ts">
type Variant =
    'brand' | 'accent' | 'success' | 'warning' | 'danger' | 'neutral';

withDefaults(
    defineProps<{
        variant?: Variant;
    }>(),
    {
        variant: 'neutral',
    },
);

const variants: Record<Variant, string> = {
    brand: 'bg-brand-50 text-brand-800',
    accent: 'bg-accent-100 text-accent-800',
    success: 'bg-success-100 text-success-800',
    warning: 'bg-warning-100 text-warning-800',
    danger: 'bg-danger-100 text-danger-800',
    neutral: 'bg-surface-100 text-surface-700',
};
</script>
