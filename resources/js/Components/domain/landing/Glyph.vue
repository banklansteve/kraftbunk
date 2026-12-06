<template>
    <svg
        viewBox="0 0 32 32"
        fill="none"
        stroke="currentColor"
        stroke-width="1.6"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
        class="h-6 w-6"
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
    </svg>
</template>

<script setup lang="ts">
defineProps<{
    name:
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
        | 'voice';
}>();
</script>
