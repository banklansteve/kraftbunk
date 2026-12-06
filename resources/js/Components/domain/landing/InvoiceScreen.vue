<template>
    <div class="space-y-3 text-left">
        <div class="flex items-center justify-between">
            <p class="text-[10px] font-semibold tracking-wide text-brand-800">
                Invoice
            </p>
            <p class="text-[10px] text-surface-500">INV-1042</p>
        </div>
        <div>
            <p class="text-2xl font-semibold tracking-tight text-surface-950">
                £486.00
            </p>
            <p class="text-[11px] text-surface-500">Due 13/12/2026</p>
        </div>
        <div class="space-y-2 rounded-xl bg-surface-50 p-3 text-[11px]">
            <div class="flex justify-between gap-3 text-surface-700">
                <span>Consumer unit</span>
                <span>£420.00</span>
            </div>
            <div class="flex justify-between gap-3 text-surface-700">
                <span>Materials</span>
                <span>£66.00</span>
            </div>
        </div>
        <div
            class="rounded-xl bg-brand-700 px-3 py-2 text-center text-[11px] font-semibold text-white"
        >
            Share on WhatsApp
        </div>
    </div>
</template>

<script setup lang="ts"></script>
