<template>
    <Teleport to="body">
        <div v-if="open" class="fixed inset-0 z-50 flex items-end">
            <button
                type="button"
                class="absolute inset-0 bg-surface-950/40"
                aria-label="Close"
                @click="close"
            />
            <div
                role="dialog"
                aria-modal="true"
                :aria-labelledby="titleId"
                class="relative z-10 max-h-[85vh] w-full overflow-y-auto rounded-t-2xl bg-white p-5 pb-[calc(1.25rem+env(safe-area-inset-bottom))] shadow-lg"
            >
                <div
                    class="mx-auto mb-4 h-1.5 w-12 rounded-full bg-surface-200"
                />
                <div class="flex items-start justify-between gap-3">
                    <h2
                        :id="titleId"
                        class="text-lg font-semibold text-surface-900"
                    >
                        {{ title }}
                    </h2>
                    <button
                        type="button"
                        class="flex h-11 w-11 items-center justify-center rounded-xl text-surface-500 hover:bg-surface-100"
                        aria-label="Close"
                        @click="close"
                    >
                        <span aria-hidden="true" class="text-xl leading-none"
                            >&times;</span
                        >
                    </button>
                </div>
                <div class="mt-3 text-sm text-surface-600">
                    <slot />
                </div>
                <div v-if="$slots.footer" class="mt-5 flex flex-col gap-2">
                    <slot name="footer" />
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup lang="ts">
import { onBeforeUnmount, useId, watch } from 'vue';

const open = defineModel<boolean>('open', { default: false });

defineProps<{
    title: string;
}>();

const titleId = useId();

function close() {
    open.value = false;
}

function onKeydown(event: KeyboardEvent) {
    if (event.key === 'Escape' && open.value) {
        close();
    }
}

watch(open, (isOpen) => {
    document.body.classList.toggle('overflow-hidden', isOpen);
});

window.addEventListener('keydown', onKeydown);
onBeforeUnmount(() => {
    window.removeEventListener('keydown', onKeydown);
    document.body.classList.remove('overflow-hidden');
});
</script>
