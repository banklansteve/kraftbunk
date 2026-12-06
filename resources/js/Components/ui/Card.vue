<template>
    <section class="rounded-xl bg-white p-4 shadow-md ring-1 ring-surface-200">
        <header
            v-if="title || description || $slots.action"
            class="mb-3 flex items-start justify-between gap-3"
        >
            <div>
                <h2
                    v-if="title"
                    class="text-base font-semibold text-surface-900"
                >
                    {{ title }}
                </h2>
                <p v-if="description" class="mt-1 text-sm text-surface-500">
                    {{ description }}
                </p>
            </div>
            <slot name="action" />
        </header>
        <slot />
    </section>
</template>

<script setup lang="ts">
defineProps<{
    title?: string;
    description?: string;
}>();
</script>
