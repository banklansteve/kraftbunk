<template>
    <div class="space-y-3 text-left">
        <p class="text-[10px] font-semibold tracking-wide text-success-700">
            Paid
        </p>
        <p class="text-sm font-semibold text-surface-950">
            Ask Helen for a review?
        </p>
        <p class="text-[11px] leading-relaxed text-surface-600">
            The link only works for this job. You cannot edit what she writes.
        </p>
        <div class="flex gap-1 text-accent-500">
            <span v-for="mark in 5" :key="mark" class="text-sm">●</span>
        </div>
        <div
            class="rounded-xl bg-brand-700 px-3 py-2 text-center text-[11px] font-semibold text-white"
        >
            Send review link
        </div>
    </div>
</template>

<script setup lang="ts"></script>
