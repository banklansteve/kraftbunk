<template>
    <div class="flex w-full flex-col gap-1.5">
        <label
            v-if="label"
            :for="inputId"
            class="text-sm font-medium text-surface-800"
        >
            {{ label }}
        </label>
        <input
            :id="inputId"
            ref="input"
            v-model="model"
            :type="type"
            :name="name"
            :placeholder="placeholder"
            :disabled="disabled"
            :required="required"
            :autocomplete="autocomplete"
            :aria-invalid="error ? true : undefined"
            :aria-describedby="describedBy"
            class="min-h-11 w-full rounded-xl border-surface-300 bg-white px-3 text-base text-surface-900 shadow-sm placeholder:text-surface-400 focus:border-brand-600 focus:ring-brand-600 disabled:bg-surface-100"
            :class="
                error
                    ? 'border-danger-500 focus:border-danger-600 focus:ring-danger-600'
                    : ''
            "
        />
        <p
            v-if="error"
            :id="`${inputId}-error`"
            class="text-sm text-danger-700"
        >
            {{ error }}
        </p>
        <p
            v-else-if="hint"
            :id="`${inputId}-hint`"
            class="text-sm text-surface-500"
        >
            {{ hint }}
        </p>
    </div>
</template>

<script setup lang="ts">
import { computed, useId } from 'vue';

const model = defineModel<string | number | null>({ default: '' });

const props = withDefaults(
    defineProps<{
        label?: string;
        type?: string;
        name?: string;
        placeholder?: string;
        hint?: string;
        error?: string;
        disabled?: boolean;
        required?: boolean;
        autocomplete?: string;
        id?: string;
    }>(),
    {
        type: 'text',
        disabled: false,
        required: false,
    },
);

const generatedId = useId();
const inputId = computed(() => props.id ?? generatedId);
const describedBy = computed(() => {
    if (props.error) {
        return `${inputId.value}-error`;
    }

    if (props.hint) {
        return `${inputId.value}-hint`;
    }

    return undefined;
});
</script>
