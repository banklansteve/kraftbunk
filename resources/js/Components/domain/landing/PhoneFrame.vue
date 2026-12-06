<template>
    <div class="mx-auto w-[15.5rem]">
        <div
            class="rounded-[2rem] bg-surface-950 p-2 shadow-lg ring-1 ring-surface-900"
        >
            <div class="overflow-hidden rounded-[1.55rem] bg-white">
                <div class="flex h-6 items-end justify-center pb-1">
                    <div class="h-1 w-12 rounded-full bg-surface-200"></div>
                </div>
                <div class="px-3 pb-4">
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts"></script>
