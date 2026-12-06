<template>
    <div class="px-5 pb-5 text-left">
        <div class="flex items-center justify-between py-2 text-surface-900">
            <Glyph name="back" size="sm" />
            <p class="text-sm font-semibold">Invoice</p>
            <Glyph name="dots" size="sm" />
        </div>

        <p
            class="mt-4 text-[2.1rem] font-bold leading-none tracking-tight text-surface-950"
        >
            £486.00
        </p>
        <p class="mt-2 text-xs font-medium text-brand-700">
            Due on 13 Dec 2026
        </p>

        <div class="mt-4 border-t border-surface-200 pt-3">
            <p class="text-xs font-semibold text-surface-900">Job</p>
            <p class="mt-1 text-xs text-surface-700">
                Kitchen rewire – phase 1
            </p>
            <p
                class="mt-0.5 text-[10px] font-semibold uppercase tracking-wide text-surface-500"
            >
                Hart Electrical
            </p>
            <p
                class="mt-2 flex items-center gap-1.5 text-[11px] font-medium text-brand-700"
            >
                <span class="text-brand-600">
                    <Glyph name="check" size="xs" />
                </span>
                Bank details included
            </p>
        </div>

        <div class="mt-3 border-t border-surface-200 pt-3">
            <p class="text-xs font-semibold text-surface-900">Line items</p>
            <dl class="mt-2 space-y-1.5 text-[11px] text-surface-600">
                <div
                    v-for="line in lines"
                    :key="line.label"
                    class="flex justify-between gap-3"
                >
                    <dt>{{ line.label }}</dt>
                    <dd class="text-surface-800">{{ line.amount }}</dd>
                </div>
            </dl>
        </div>

        <div
            class="mt-3 flex justify-between border-t border-surface-200 pt-3 text-sm font-semibold text-surface-950"
        >
            <span>Total</span>
            <span>£486.00</span>
        </div>

        <div
            class="mt-4 flex items-center justify-center gap-2 rounded-xl bg-brand-700 py-3 text-xs font-semibold text-white shadow-md shadow-brand-700/25"
        >
            <Glyph name="chat" size="sm" />
            Share on WhatsApp
        </div>
    </div>
</template>

<script setup lang="ts">
import Glyph from '@/Components/domain/landing/Glyph.vue';

const lines = [
    { label: 'Labour', amount: '£340.00' },
    { label: 'Materials', amount: '£65.00' },
    { label: 'VAT (20%)', amount: '£81.00' },
];
</script>
