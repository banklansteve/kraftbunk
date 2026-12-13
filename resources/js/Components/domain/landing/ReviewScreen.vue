<template>
    <div class="space-y-3 text-left">
        <p class="text-xs font-semibold tracking-wide text-success-700">Paid</p>
        <p class="text-base font-semibold text-surface-950">
            Ask Helen for a review?
        </p>
        <p class="text-xs leading-relaxed text-surface-600">
            The link only works for this job. You cannot edit what she writes.
        </p>
        <div class="flex gap-1 text-accent-500">
            <span v-for="mark in 5" :key="mark" class="text-base">●</span>
        </div>
        <div
            class="rounded-xl bg-brand-700 px-3 py-2.5 text-center text-xs font-semibold text-white"
        >
            Send review link
        </div>
    </div>
</template>

<script setup lang="ts"></script>
