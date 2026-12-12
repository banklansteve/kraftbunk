<template>
    <svg
        viewBox="0 0 32 32"
        fill="none"
        stroke="currentColor"
        :stroke-width="strokeWidth"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
        :class="sizes[size]"
    >
        <template v-if="name === 'plate'">
            <path d="M7 11h18v8H7z" />
            <path d="M11 19v3M21 19v3" />
            <path d="M11 15h6" />
        </template>
        <template v-else-if="name === 'seal'">
            <path
                d="M16 5l8 4.2v7.2c0 4.2-3.2 7.4-8 9.6-4.8-2.2-8-5.4-8-9.6V9.2L16 5z"
            />
            <path d="M12.5 16.2l2.4 2.3 4.8-5" />
        </template>
        <template v-else-if="name === 'signal'">
            <path d="M8 22V16" />
            <path d="M14 22V11" />
            <path d="M20 22v-4" />
            <path d="M23 8l3 3M26 8l-3 3" />
        </template>
        <template v-else-if="name === 'pages'">
            <path d="M10 7h10l4 4v14H10z" />
            <path d="M20 7v4h4" />
            <path d="M8 11v14h12" />
        </template>
        <template v-else-if="name === 'camera'">
            <path d="M6 12h4l2-2h8l2 2h4v12H6z" />
            <circle cx="18" cy="18" r="3.2" />
            <path d="M9 15h2" />
        </template>
        <template v-else-if="name === 'invoice'">
            <path d="M9 5h14v22H9z" />
            <path d="M13 11h6M13 16h6" />
            <path d="M12 22h8" stroke-width="2.2" />
        </template>
        <template v-else-if="name === 'coin'">
            <circle cx="16" cy="16" r="8" />
            <path d="M10 16h12" />
        </template>
        <template v-else-if="name === 'profile'">
            <path d="M6 8h20v16H6z" />
            <circle cx="12" cy="15" r="2.2" />
            <path d="M17 14h6M17 18h4" />
        </template>
        <template v-else-if="name === 'qr'">
            <path d="M7 7h6v6H7zM19 7h6v6h-6zM7 19h6v6H7z" />
            <path d="M19 19h2M23 19v2M19 25h6M25 23v2" />
        </template>
        <template v-else-if="name === 'jar'">
            <path d="M11 8h10" />
            <path d="M12 8v-2h8v2" />
            <path d="M10 12h12l-1.4 13H11.4z" />
            <path d="M11 18h10" />
        </template>
        <template v-else-if="name === 'nudge'">
            <path d="M7 9h14l4 4v10H7z" />
            <path d="M21 9v4h4" />
            <path d="M11 17h8" />
        </template>
        <template v-else-if="name === 'sunday'">
            <path d="M8 8h16v16H8z" />
            <path d="M8 13h16" />
            <path d="M13 6v4M19 6v4" />
            <path d="M12 18h3v3h-3z" fill="currentColor" stroke="none" />
        </template>
        <template v-else-if="name === 'thread'">
            <path d="M7 9h12v8H11l-4 3z" />
            <path d="M15 16h10v7l-3-2h-7z" />
        </template>
        <template v-else-if="name === 'voice'">
            <path d="M8 16c2-6 14-6 16 0" />
            <path d="M11 20h10" />
            <path d="M14 24h4" />
        </template>
        <template v-else-if="name === 'shield'">
            <path
                d="M16 4.5l9 3.6v7.4c0 5.4-3.7 9.6-9 12-5.3-2.4-9-6.6-9-12V8.1l9-3.6z"
            />
            <path d="M11.8 16.3l3 3 5.6-6.2" />
        </template>
        <template v-else-if="name === 'bolt'">
            <path d="M18.5 4L8.5 18h7l-2 10 10-14h-7l2-10z" />
        </template>
        <template v-else-if="name === 'spark'">
            <path
                d="M14 7.5l2.3 5.6 6 .5-4.6 3.9 1.4 5.9-5.1-3.2-5.1 3.2 1.4-5.9-4.6-3.9 6-.5z"
            />
            <path d="M24.5 4.5v4M22.5 6.5h4" />
            <path d="M26 22v2.6M24.7 23.3h2.6" />
        </template>
        <template v-else-if="name === 'leaf'">
            <path d="M6 24c2-10 8-16 20-17-1 12-7 18-17 19" />
            <path d="M6 26c4-5 8-9 13-12" />
            <path d="M12 20c-1.6-1.2-4-1.6-6-1" />
        </template>
        <template v-else-if="name === 'clock-coin'">
            <circle cx="13.2" cy="13.2" r="8.2" />
            <path d="M13.2 8.6v4.8l3.4 2" />
            <circle cx="23.4" cy="23.4" r="5.8" />
            <path d="M23.4 20.6v5.6" />
            <path
                d="M21.4 22.2h4c.7 0 1.3.6 1.3 1.3s-.6 1.3-1.3 1.3h-2.6c-.7 0-1.3.6-1.3 1.3s.6 1.3 1.3 1.3h4"
            />
        </template>
        <template v-else-if="name === 'doc-alert'">
            <path d="M9 4.5h9.5L24 10v17.5H9z" />
            <path d="M18.5 4.5V10H24" />
            <circle cx="16.5" cy="19.5" r="5.2" />
            <path d="M16.5 17v2.8" />
            <circle
                cx="16.5"
                cy="22.2"
                r="0.7"
                fill="currentColor"
                stroke="none"
            />
        </template>
        <template v-else-if="name === 'person-star'">
            <circle cx="13.5" cy="11" r="4.4" />
            <path d="M6.2 25.5c.9-4.6 4-7.2 7.3-7.2 1.6 0 3.1.6 4.3 1.6" />
            <path
                d="M23.2 16.6l1.4 2.9 3.2.3-2.4 2.1.7 3.1-2.9-1.6-2.9 1.6.7-3.1-2.4-2.1 3.2-.3z"
            />
        </template>
        <template v-else-if="name === 'lock'">
            <rect x="8" y="14" width="16" height="13" rx="2.5" />
            <path d="M11.5 14V10.5a4.5 4.5 0 0 1 9 0V14" />
            <circle
                cx="16"
                cy="20.5"
                r="1.4"
                fill="currentColor"
                stroke="none"
            />
            <path d="M16 21.8v2.4" />
        </template>
        <template v-else-if="name === 'arrow-right'">
            <path d="M7 16h17" />
            <path d="M18 10l6 6-6 6" />
        </template>
        <template v-else-if="name === 'play'">
            <circle cx="16" cy="16" r="11" />
            <path
                d="M13.5 11.5l7 4.5-7 4.5z"
                fill="currentColor"
                stroke="none"
            />
        </template>
        <template v-else-if="name === 'menu'">
            <path d="M6 10h20M6 16h20M6 22h20" />
        </template>
        <template v-else-if="name === 'back'">
            <path d="M25 16H8" />
            <path d="M14 10l-6 6 6 6" />
        </template>
        <template v-else-if="name === 'dots'">
            <circle cx="8" cy="16" r="1.6" fill="currentColor" stroke="none" />
            <circle cx="16" cy="16" r="1.6" fill="currentColor" stroke="none" />
            <circle cx="24" cy="16" r="1.6" fill="currentColor" stroke="none" />
        </template>
        <template v-else-if="name === 'check'">
            <circle cx="16" cy="16" r="11" fill="currentColor" stroke="none" />
            <path d="M11.5 16.3l3 3 6-6.4" stroke="white" stroke-width="2.6" />
        </template>
        <template v-else-if="name === 'chat'">
            <path
                d="M16 5.5c-5.8 0-10.5 4.4-10.5 9.8 0 2 .6 3.8 1.7 5.3L6 26.5l6.1-1.6c1.2.5 2.5.7 3.9.7 5.8 0 10.5-4.4 10.5-9.8S21.8 5.5 16 5.5z"
            />
            <path d="M12.3 12.4c.4 3 2.9 5.8 6.2 6.6l1.4-1.6 2.3 1" />
        </template>
        <template v-else-if="name === 'send'">
            <path d="M26 6L5.5 14.2l8.2 3.4 3.4 8.4L26 6z" />
            <path d="M13.7 17.6L26 6" />
        </template>
        <template v-else-if="name === 'hammer'">
            <path d="M11 8.5l5.5-3 5 5-2.5 2.5-3-1.5z" />
            <path d="M14.5 11.5L6 21.5l3.5 3.5 10-8.5" />
        </template>
        <template v-else-if="name === 'info'">
            <circle cx="16" cy="16" r="11" />
            <path d="M16 15v6.5" />
            <circle
                cx="16"
                cy="10.5"
                r="1.2"
                fill="currentColor"
                stroke="none"
            />
        </template>
        <template v-else-if="name === 'people'">
            <circle cx="12" cy="11" r="3.8" fill="currentColor" stroke="none" />
            <circle cx="21.5" cy="12" r="3" fill="currentColor" stroke="none" />
            <path
                d="M4.5 25c.8-4.6 3.8-7.2 7.5-7.2s6.7 2.6 7.5 7.2z"
                fill="currentColor"
                stroke="none"
            />
            <path
                d="M19.6 18.4c.6-.2 1.2-.3 1.9-.3 3 0 5.4 2.2 6 6.9h-6.2"
                fill="currentColor"
                stroke="none"
            />
        </template>
        <template v-else-if="name === 'chart'">
            <path d="M6 25h21" />
            <path d="M8 21l6-6 4 3 8-9" />
            <path d="M21 9h5v5" />
        </template>
        <template v-else-if="name === 'home'">
            <path
                d="M5.5 15L16 6l10.5 9v11h-7v-7h-7v7h-7z"
                fill="currentColor"
                stroke="none"
            />
        </template>
        <template v-else-if="name === 'doc'">
            <path d="M9 5h10l5 5v17H9z" />
            <path d="M13 16h7M13 21h7" />
        </template>
        <template v-else-if="name === 'case'">
            <path d="M6 11h20v14H6z" />
            <path d="M12 11V7h8v4" />
            <path d="M6 17h20" />
        </template>
        <template v-else-if="name === 'user'">
            <circle cx="16" cy="11" r="5" />
            <path d="M6.5 27c1.2-5 5-7.6 9.5-7.6s8.3 2.6 9.5 7.6" />
        </template>
        <template v-else-if="name === 'star'">
            <path
                d="M16 4.5l3.4 7.4 8 .9-6 5.4 1.7 7.9-7.1-4.1-7.1 4.1 1.7-7.9-6-5.4 8-.9z"
                fill="currentColor"
                stroke="none"
            />
        </template>
    </svg>
</template>

<script setup lang="ts">
import { computed } from 'vue';

export type GlyphName =
    | 'plate'
    | 'seal'
    | 'signal'
    | 'pages'
    | 'camera'
    | 'invoice'
    | 'coin'
    | 'profile'
    | 'qr'
    | 'jar'
    | 'nudge'
    | 'sunday'
    | 'thread'
    | 'voice'
    | 'shield'
    | 'bolt'
    | 'spark'
    | 'leaf'
    | 'clock-coin'
    | 'doc-alert'
    | 'person-star'
    | 'lock'
    | 'arrow-right'
    | 'play'
    | 'menu'
    | 'back'
    | 'dots'
    | 'check'
    | 'chat'
    | 'send'
    | 'hammer'
    | 'info'
    | 'people'
    | 'chart'
    | 'home'
    | 'doc'
    | 'case'
    | 'user'
    | 'star';

type Size = 'xs' | 'sm' | 'md' | 'lg' | 'xl';

const props = withDefaults(
    defineProps<{
        name: GlyphName;
        size?: Size;
    }>(),
    {
        size: 'md',
    },
);

const sizes: Record<Size, string> = {
    xs: 'h-3.5 w-3.5',
    sm: 'h-4 w-4',
    md: 'h-6 w-6',
    lg: 'h-8 w-8',
    xl: 'h-10 w-10',
};

const strokeWidth = computed(() =>
    props.size === 'lg' || props.size === 'xl' ? 1.5 : 1.8,
);
</script>
