<template>
    <div class="relative mx-auto" :class="widths[size]">
        <span
            class="absolute -left-[3px] top-[22%] h-7 w-[3px] rounded-l-sm bg-surface-400"
            aria-hidden="true"
        ></span>
        <span
            class="absolute -left-[3px] top-[31%] h-11 w-[3px] rounded-l-sm bg-surface-400"
            aria-hidden="true"
        ></span>
        <span
            class="absolute -right-[3px] top-[27%] h-16 w-[3px] rounded-r-sm bg-surface-400"
            aria-hidden="true"
        ></span>
        <div
            class="rounded-[2.75rem] bg-gradient-to-b from-surface-200 via-surface-400 to-surface-300 p-[3px] shadow-device"
        >
            <div class="rounded-[2.6rem] bg-surface-950 p-[9px]">
                <div
                    class="relative flex flex-col overflow-hidden rounded-[2.1rem] bg-white"
                >
                    <div
                        class="absolute left-1/2 top-2 h-[1.4rem] w-[5.5rem] -translate-x-1/2 rounded-full bg-surface-950"
                        aria-hidden="true"
                    ></div>
                    <div
                        class="flex h-9 shrink-0 items-center justify-between px-6 pt-1 text-[11px] font-semibold text-surface-950"
                        aria-hidden="true"
                    >
                        <span>9:41</span>
                        <span class="flex items-center gap-1">
                            <svg viewBox="0 0 18 12" class="h-2.5 w-auto">
                                <rect
                                    x="0"
                                    y="8"
                                    width="3"
                                    height="4"
                                    rx="0.8"
                                    fill="currentColor"
                                />
                                <rect
                                    x="5"
                                    y="5.5"
                                    width="3"
                                    height="6.5"
                                    rx="0.8"
                                    fill="currentColor"
                                />
                                <rect
                                    x="10"
                                    y="3"
                                    width="3"
                                    height="9"
                                    rx="0.8"
                                    fill="currentColor"
                                />
                                <rect
                                    x="15"
                                    y="0"
                                    width="3"
                                    height="12"
                                    rx="0.8"
                                    fill="currentColor"
                                />
                            </svg>
                            <svg
                                viewBox="0 0 16 12"
                                class="h-2.5 w-auto"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            >
                                <path d="M1.5 4.5a9.5 9.5 0 0113 0" />
                                <path d="M4 7.2a6 6 0 018 0" />
                                <circle
                                    cx="8"
                                    cy="10"
                                    r="1"
                                    fill="currentColor"
                                    stroke="none"
                                />
                            </svg>
                            <svg viewBox="0 0 26 12" class="h-2.5 w-auto">
                                <rect
                                    x="0.5"
                                    y="0.5"
                                    width="22"
                                    height="11"
                                    rx="3"
                                    fill="none"
                                    stroke="currentColor"
                                    opacity="0.45"
                                />
                                <rect
                                    x="2.5"
                                    y="2.5"
                                    width="16"
                                    height="7"
                                    rx="1.6"
                                    fill="currentColor"
                                />
                                <rect
                                    x="23.8"
                                    y="4"
                                    width="1.7"
                                    height="4"
                                    rx="0.8"
                                    fill="currentColor"
                                    opacity="0.45"
                                />
                            </svg>
                        </span>
                    </div>
                    <div :class="padded ? 'px-4 pb-5 pt-1' : ''">
                        <slot />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
type Size = 'md' | 'lg';

withDefaults(
    defineProps<{
        size?: Size;
        padded?: boolean;
    }>(),
    {
        size: 'md',
        padded: true,
    },
);

const widths: Record<Size, string> = {
    md: 'w-[15.5rem]',
    lg: 'w-[16.5rem] sm:w-[18.5rem]',
};
</script>
