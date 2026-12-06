<template>
    <div class="flex w-full flex-col gap-1.5">
        <label
            v-if="label"
            :for="inputId"
            class="text-sm font-medium text-surface-800"
        >
            {{ label }}
        </label>
        <textarea
            :id="inputId"
            v-model="model"
            :name="name"
            :rows="rows"
            :placeholder="placeholder"
            :disabled="disabled"
            :required="required"
            :aria-invalid="error ? true : undefined"
            class="w-full rounded-xl border-surface-300 bg-white px-3 py-3 text-base text-surface-900 shadow-sm placeholder:text-surface-400 focus:border-brand-600 focus:ring-brand-600 disabled:bg-surface-100"
            :class="
                error
                    ? 'border-danger-500 focus:border-danger-600 focus:ring-danger-600'
                    : ''
            "
        />
        <p v-if="error" class="text-sm text-danger-700">{{ error }}</p>
        <p v-else-if="hint" class="text-sm text-surface-500">{{ hint }}</p>
    </div>
</template>

<script setup lang="ts">
import { computed, useId } from 'vue';

const model = defineModel<string | null>({ default: '' });

const props = withDefaults(
    defineProps<{
        label?: string;
        name?: string;
        placeholder?: string;
        hint?: string;
        error?: string;
        rows?: number;
        disabled?: boolean;
        required?: boolean;
        id?: string;
    }>(),
    {
        rows: 4,
        disabled: false,
        required: false,
    },
);

const generatedId = useId();
const inputId = computed(() => props.id ?? generatedId);
</script>
