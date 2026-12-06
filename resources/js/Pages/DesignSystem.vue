<template>
    <div class="min-h-screen bg-surface-50">
        <Head title="Design system" />

        <header
            class="mx-auto flex w-full max-w-lg items-center justify-between px-4 pt-6"
        >
            <Button href="/" variant="ghost" size="sm">Back</Button>
            <p class="text-sm font-semibold text-brand-800">KraftBunk UI</p>
        </header>

        <main
            class="mx-auto flex w-full max-w-lg flex-col gap-4 px-4 py-6 pb-16"
        >
            <div>
                <h1 class="text-2xl font-bold text-surface-950">
                    Design system
                </h1>
                <p class="mt-1 text-sm text-surface-600">
                    Base components for the mobile app.
                </p>
            </div>

            <Card title="Buttons">
                <div class="flex flex-col gap-3">
                    <Button block>Primary</Button>
                    <Button variant="secondary" block>Accent</Button>
                    <Button variant="outline" block>Outline</Button>
                    <Button variant="ghost" block>Ghost</Button>
                    <Button variant="danger" block>Danger</Button>
                    <Button disabled block>Disabled</Button>
                </div>
            </Card>

            <Card title="Badges and avatar">
                <div class="flex flex-wrap items-center gap-2">
                    <Badge variant="brand">Brand</Badge>
                    <Badge variant="accent">Accent</Badge>
                    <Badge variant="success">Paid</Badge>
                    <Badge variant="warning">Due</Badge>
                    <Badge variant="danger">Overdue</Badge>
                    <Badge>Draft</Badge>
                    <Avatar name="Dave Electric" size="md" />
                </div>
            </Card>

            <Card title="Fields">
                <div class="flex flex-col gap-4">
                    <Input
                        v-model="customer"
                        label="Customer name"
                        placeholder="Jane Smith"
                        hint="Name and one contact method is enough."
                    />
                    <Input
                        v-model="amount"
                        label="Amount"
                        error="Enter an amount in pounds."
                    />
                    <Select
                        v-model="trade"
                        label="Trade"
                        placeholder="Choose a trade"
                        :options="trades"
                    />
                    <Textarea
                        v-model="notes"
                        label="Job notes"
                        placeholder="What needs doing?"
                    />
                </div>
            </Card>

            <Card title="Overlays">
                <div class="flex flex-col gap-3">
                    <Button block @click="modalOpen = true">Open modal</Button>
                    <Button variant="outline" block @click="drawerOpen = true">
                        Open drawer
                    </Button>
                </div>
            </Card>

            <Card title="Empty state">
                <EmptyState
                    title="No jobs yet"
                    description="Add a customer and the first job takes less than a minute."
                >
                    <template #action>
                        <Button>New job</Button>
                    </template>
                </EmptyState>
            </Card>
        </main>

        <Modal v-model:open="modalOpen" title="Request a review">
            <p>
                Reviews are tied to a real job. The customer opens a link. You
                cannot edit what they write.
            </p>
            <template #footer>
                <Button variant="outline" @click="modalOpen = false">
                    Not now
                </Button>
                <Button @click="modalOpen = false">Share link</Button>
            </template>
        </Modal>

        <Drawer v-model:open="drawerOpen" title="New job">
            <Input v-model="customer" label="Customer" placeholder="Name" />
            <template #footer>
                <Button block @click="drawerOpen = false">Save job</Button>
            </template>
        </Drawer>
    </div>
</template>

<script setup lang="ts">
import Avatar from '@/Components/ui/Avatar.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Drawer from '@/Components/ui/Drawer.vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import Input from '@/Components/ui/Input.vue';
import Modal from '@/Components/ui/Modal.vue';
import Select from '@/Components/ui/Select.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const customer = ref('');
const amount = ref('');
const notes = ref('');
const trade = ref('');
const modalOpen = ref(false);
const drawerOpen = ref(false);

const trades = [
    { label: 'Electrician', value: 'electrician' },
    { label: 'Plumber', value: 'plumber' },
    { label: 'Other', value: 'other' },
];
</script>
