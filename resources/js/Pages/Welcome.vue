<template>
    <div class="min-h-screen bg-surface-50">
        <Head>
            <title>Home</title>
            <meta
                name="description"
                content="A mobile toolkit for UK tradespeople to log jobs, send invoices, and collect verified reviews."
            />
        </Head>

        <header
            class="mx-auto flex w-full max-w-lg items-center justify-between px-4 pt-6"
        >
            <p class="text-lg font-bold tracking-tight text-brand-800">
                KraftBunk
            </p>
            <nav v-if="canLogin" class="flex items-center gap-2">
                <Button
                    v-if="canRegister"
                    :href="route('register')"
                    variant="ghost"
                    size="sm"
                >
                    Register
                </Button>
                <Button :href="route('login')" size="sm">Log in</Button>
            </nav>
        </header>

        <main class="mx-auto flex w-full max-w-lg flex-col gap-4 px-4 py-8">
            <Badge variant="brand">For UK trades</Badge>
            <h1 class="text-3xl font-bold leading-tight text-surface-950">
                Get paid faster. Prove the work. Build your name.
            </h1>
            <p class="text-base leading-relaxed text-surface-600">
                A phone-first toolkit for sole traders. Log the job, send the
                invoice, and collect a review that is tied to the work.
            </p>

            <div class="mt-2 flex flex-col gap-3">
                <Button v-if="canRegister" :href="route('register')" block>
                    Create your account
                </Button>
                <Button :href="route('design-system')" variant="outline" block>
                    View the design system
                </Button>
            </div>

            <Card
                class="mt-2"
                title="Built for the van"
                description="Large targets, plain English, and a layout that works with one thumb."
            >
                <ul class="space-y-2 text-sm text-surface-700">
                    <li>Jobs, quotes, and invoices in one place</li>
                    <li>Reviews linked to real completed work</li>
                    <li>A public profile you can share</li>
                </ul>
            </Card>
        </main>
    </div>
</template>

<script setup lang="ts">
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import { Head } from '@inertiajs/vue3';

defineProps<{
    canLogin: boolean;
    canRegister: boolean;
}>();
</script>
