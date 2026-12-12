<template>
    <div class="flex flex-1 flex-col px-5 pb-6 pt-1 text-left">
        <div class="flex items-center justify-between py-2 text-surface-900">
            <Glyph name="back" size="sm" />
            <p class="text-[15px] font-semibold">Invoice</p>
            <Glyph name="dots" size="sm" />
        </div>

        <p
            class="mt-4 text-[2.2rem] font-bold leading-none tracking-tight text-surface-950"
        >
            £486.00
        </p>
        <p class="mt-2 text-[13px] font-medium text-brand-700">
            Due on 24 May 2025
        </p>

        <div class="mt-4">
            <p class="text-[13px] font-semibold text-surface-900">Job</p>
            <p class="mt-1 text-[13px] leading-snug text-surface-800">
                Kitchen Extension – Phase 1
            </p>
            <p
                class="mt-0.5 text-[11px] font-semibold uppercase tracking-[0.12em] text-surface-500"
            >
                KraftBunk
            </p>
            <p
                class="mt-2 flex items-center gap-1.5 text-[12px] font-medium text-brand-700"
            >
                <span class="text-brand-600">
                    <Glyph name="check" size="xs" />
                </span>
                Paid securely
            </p>
        </div>

        <div class="mt-4">
            <p class="text-[13px] font-semibold text-surface-900">Line items</p>
            <div class="mt-2 space-y-1.5 text-[13px] text-surface-600">
                <div
                    v-for="line in lines"
                    :key="line.label"
                    class="flex items-baseline justify-between gap-3 whitespace-nowrap"
                >
                    <span>{{ line.label }}</span>
                    <span class="shrink-0 text-surface-800">{{
                        line.amount
                    }}</span>
                </div>
            </div>
        </div>

        <div
            class="mt-4 flex justify-between gap-3 whitespace-nowrap border-t border-surface-100 pt-3.5 text-[15px] font-semibold text-surface-950"
        >
            <span>Total</span>
            <span>£486.00</span>
        </div>

        <div class="mt-auto pt-4">
            <div
                class="flex items-center justify-center gap-2 rounded-2xl bg-brand-700 py-3.5 text-[13px] font-semibold text-white"
            >
                <Glyph name="whatsapp" size="sm" />
                Share on WhatsApp
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import Glyph from '@/Components/domain/landing/Glyph.vue';

const lines = [
    { label: 'Labour', amount: '£360.00' },
    { label: 'Materials', amount: '£96.00' },
    { label: 'VAT (20%)', amount: '£30.00' },
];
</script>
