<template>
    <div class="flex flex-col text-left">
        <div class="px-4">
            <div
                class="flex items-center justify-between py-1 text-surface-900"
            >
                <Glyph name="back" size="sm" />
                <div class="text-center">
                    <p class="text-sm font-semibold">Invoice</p>
                    <p class="text-[10px] text-surface-500">#KB-1048</p>
                </div>
                <Glyph name="dots" size="sm" />
            </div>

            <div
                class="mt-3 rounded-xl bg-white p-3 shadow-sm ring-1 ring-surface-200"
            >
                <div class="flex items-start gap-2.5">
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700"
                    >
                        <Glyph name="hammer" size="sm" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[10px] text-surface-500">Invoice for</p>
                        <p
                            class="text-[11px] font-medium leading-tight text-surface-900"
                        >
                            Bathroom renovation
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] text-surface-500">Due</p>
                        <p class="text-[11px] font-medium text-surface-900">
                            28 Dec 2026
                        </p>
                    </div>
                </div>

                <div class="mt-3 border-t border-surface-100 pt-3">
                    <p class="text-[10px] text-surface-500">Total due</p>
                    <div class="mt-0.5 flex items-center justify-between gap-2">
                        <p
                            class="text-2xl font-bold tracking-tight text-surface-950"
                        >
                            £486.00
                        </p>
                        <span
                            class="rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-semibold text-brand-800"
                        >
                            Outstanding
                        </span>
                    </div>
                </div>

                <div
                    class="mt-3 flex items-center justify-between gap-2 border-t border-surface-100 pt-3"
                >
                    <div>
                        <p class="text-[11px] font-medium text-surface-900">
                            Send invoice &amp; get paid
                        </p>
                        <p class="text-[10px] text-surface-500">
                            Bank transfer details included.
                        </p>
                    </div>
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-surface-800 ring-1 ring-surface-300"
                    >
                        <Glyph name="send" size="sm" />
                    </span>
                </div>
            </div>

            <div
                class="mt-3 rounded-xl bg-white p-3 shadow-sm ring-1 ring-surface-200"
            >
                <div class="flex items-center justify-between">
                    <p
                        class="flex items-center gap-1 text-[11px] font-semibold text-surface-900"
                    >
                        Reputation
                        <span class="text-surface-400">
                            <Glyph name="info" size="xs" />
                        </span>
                    </p>
                    <p
                        class="flex items-center gap-1 text-[11px] font-semibold text-surface-900"
                    >
                        4.9
                        <span class="text-accent-500">
                            <Glyph name="star" size="xs" />
                        </span>
                    </p>
                </div>
                <div class="mt-2 grid grid-cols-3 gap-1.5">
                    <div
                        v-for="stat in stats"
                        :key="stat.label"
                        class="rounded-lg px-1 py-2 text-center ring-1 ring-surface-200"
                    >
                        <span
                            class="mx-auto flex justify-center text-brand-700"
                        >
                            <Glyph :name="stat.icon" size="sm" />
                        </span>
                        <p
                            class="mt-1 text-[9px] leading-tight text-surface-600"
                        >
                            {{ stat.label }}
                        </p>
                        <p class="text-xs font-semibold text-surface-950">
                            {{ stat.value }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <nav
            class="mt-3 grid grid-cols-4 border-t border-surface-200 bg-white px-2 pb-3 pt-2"
        >
            <span
                v-for="tab in tabs"
                :key="tab.label"
                class="flex flex-col items-center gap-0.5 text-[9px] font-medium"
                :class="tab.active ? 'text-brand-700' : 'text-surface-500'"
            >
                <Glyph :name="tab.icon" size="sm" />
                {{ tab.label }}
            </span>
        </nav>
    </div>
</template>

<script setup lang="ts">
import Glyph, { type GlyphName } from '@/Components/domain/landing/Glyph.vue';

const stats: { label: string; value: string; icon: GlyphName }[] = [
    { label: 'Verified reviews', value: '27', icon: 'shield' },
    { label: 'Customers', value: '18', icon: 'people' },
    { label: 'Repeat work', value: '72%', icon: 'chart' },
];

const tabs: { label: string; icon: GlyphName; active?: boolean }[] = [
    { label: 'Home', icon: 'home', active: true },
    { label: 'Invoices', icon: 'doc' },
    { label: 'Jobs', icon: 'case' },
    { label: 'Profile', icon: 'user' },
];
</script>
