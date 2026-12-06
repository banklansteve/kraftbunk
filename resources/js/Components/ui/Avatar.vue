<template>
    <span
        class="inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-brand-100 font-semibold text-brand-800"
        :class="sizes[size]"
    >
        <img
            v-if="src"
            :src="src"
            :alt="alt"
            class="h-full w-full object-cover"
        />
        <span v-else>{{ initials }}</span>
    </span>
</template>

<script setup lang="ts">
import { computed } from 'vue';

type Size = 'sm' | 'md' | 'lg';

const props = withDefaults(
    defineProps<{
        name?: string;
        src?: string;
        alt?: string;
        size?: Size;
    }>(),
    {
        name: '',
        alt: '',
        size: 'md',
    },
);

const sizes: Record<Size, string> = {
    sm: 'h-8 w-8 text-xs',
    md: 'h-11 w-11 text-sm',
    lg: 'h-14 w-14 text-base',
};

const initials = computed(() => {
    const parts = props.name.trim().split(/\s+/).filter(Boolean);

    if (parts.length === 0) {
        return '?';
    }

    return parts
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('');
});
</script>
