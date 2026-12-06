<template>
    <div class="flex w-full flex-col gap-1.5">
        <label
            v-if="label"
            :for="inputId"
            class="text-sm font-medium text-surface-800"
        >
            {{ label }}
        </label>
        <select
            :id="inputId"
            v-model="model"
            :name="name"
            :disabled="disabled"
            :required="required"
            :aria-invalid="error ? true : undefined"
            class="min-h-11 w-full rounded-xl border-surface-300 bg-white px-3 text-base text-surface-900 shadow-sm focus:border-brand-600 focus:ring-brand-600 disabled:bg-surface-100"
            :class="
                error
                    ? 'border-danger-500 focus:border-danger-600 focus:ring-danger-600'
                    : ''
            "
        >
            <option v-if="placeholder" disabled value="">
                {{ placeholder }}
            </option>
            <option
                v-for="option in options"
                :key="option.value"
                :value="option.value"
            >
                {{ option.label }}
            </option>
        </select>
        <p v-if="error" class="text-sm text-danger-700">{{ error }}</p>
        <p v-else-if="hint" class="text-sm text-surface-500">{{ hint }}</p>
    </div>
</template>

<script setup lang="ts">
import { computed, useId } from 'vue';

export interface SelectOption {
    label: string;
    value: string | number;
}

const model = defineModel<string | number | null>({ default: '' });

const props = withDefaults(
    defineProps<{
        label?: string;
        name?: string;
        placeholder?: string;
        hint?: string;
        error?: string;
        options: SelectOption[];
        disabled?: boolean;
        required?: boolean;
        id?: string;
    }>(),
    {
        disabled: false,
        required: false,
    },
);

const generatedId = useId();
const inputId = computed(() => props.id ?? generatedId);
</script>
