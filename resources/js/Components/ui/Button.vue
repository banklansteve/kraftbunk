<template>
    <Link
        v-if="href"
        :href="href"
        :class="classes"
        :aria-disabled="disabled || undefined"
    >
        <slot />
    </Link>
    <button v-else :type="type" :disabled="disabled" :class="classes">
        <slot />
    </button>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

type Variant = 'primary' | 'secondary' | 'outline' | 'ghost' | 'danger';
type Size = 'sm' | 'md' | 'lg';

const props = withDefaults(
    defineProps<{
        variant?: Variant;
        size?: Size;
        type?: 'button' | 'submit' | 'reset';
        href?: string;
        disabled?: boolean;
        block?: boolean;
    }>(),
    {
        variant: 'primary',
        size: 'md',
        type: 'button',
        disabled: false,
        block: false,
    },
);

const sizes: Record<Size, string> = {
    sm: 'min-h-10 px-3 text-sm',
    md: 'min-h-11 px-4 text-base',
    lg: 'min-h-12 px-5 text-base',
};

const variants: Record<Variant, string> = {
    primary:
        'bg-brand-700 text-white hover:bg-brand-800 focus-visible:ring-brand-600',
    secondary:
        'bg-accent-500 text-surface-950 hover:bg-accent-400 focus-visible:ring-accent-600',
    outline:
        'border border-surface-300 bg-white text-surface-800 hover:bg-surface-50 focus-visible:ring-brand-600',
    ghost: 'bg-transparent text-brand-800 hover:bg-brand-50 focus-visible:ring-brand-600',
    danger: 'bg-danger-700 text-white hover:bg-danger-800 focus-visible:ring-danger-600',
};

const classes = computed(() => [
    'inline-flex items-center justify-center gap-2 rounded-xl font-semibold transition duration-200 ease-out hover:shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 active:scale-[0.98] disabled:pointer-events-none disabled:opacity-50 motion-reduce:transition-none motion-reduce:active:scale-100',
    props.block ? 'w-full' : '',
    sizes[props.size],
    variants[props.variant],
    props.disabled && props.href ? 'pointer-events-none opacity-50' : '',
]);
</script>
