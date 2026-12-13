<template>
    <LegalArticle title="Data processing agreement">
        <p>
            This page records the processing promises KraftBunk makes while it
            holds your customers’ data. A signed DPA with named sub-processors
            will be published before paid billing starts.
        </p>

        <h2>Who does what</h2>
        <p>
            You are the controller of your customers’ data. KraftBunk is the
            processor for that data, and the controller of your account data.
            Your customers’ details are yours. We just keep them safe.
        </p>

        <h2>What we process on your behalf</h2>
        <p>
            We process the customer, job, photo, quote, invoice, expense and
            review records you store so you can run your trade in the app. We
            collect only what the app needs to work. We do not collect
            special-category data.
        </p>

        <h2>How we must handle that data</h2>
        <ul>
            <li>
                We never sell or share your customer list, and we never sell or
                share your data.
            </li>
            <li>Customer data is never used for KraftBunk’s own marketing.</li>
            <li>
                Messages go out from your own WhatsApp, SMS or email, not ours.
                We will never message your customers without you.
            </li>
            <li>
                Every account is walled off from every other. We will never let
                other traders see your customers.
            </li>
            <li>
                We will never show ads in your account, or use third-party ad
                trackers on that data.
            </li>
            <li>
                We will never hold or touch your money. Customers pay you the
                way they already do.
            </li>
        </ul>

        <h2>Security and location</h2>
        <p>
            Your records sit in UK or EU data centres, protected by encryption
            in transit and at rest. Accounts are isolated. The specific host and
            region will be named here, with a public sub-processor list, before
            paid billing starts.
        </p>

        <h2>Your instructions, export and deletion</h2>
        <p>
            You stay in control of the customer data in your account. You choose
            what to share. Site addresses stay off the public profile unless you
            publish them.
        </p>
        <p>
            You can export that data as a spreadsheet or PDF, or close your
            account and we remove it. We will never make it hard to leave. Where
            the law requires a record to be kept, we anonymise it instead of
            leaving identifiable customer data in place.
        </p>

        <h2>Reviews processed for you</h2>
        <p>
            Review requests and published reviews are processed under these
            rules and the
            <Link
                :href="route('review-policy')"
                class="font-semibold text-brand-800"
                >review policy</Link
            >. Traders cannot edit or delete a submitted review.
        </p>
    </LegalArticle>
</template>

<script setup lang="ts">
import LegalArticle from '@/Components/layout/LegalArticle.vue';
import { Link } from '@inertiajs/vue3';
</script>
