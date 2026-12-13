<template>
    <LegalArticle title="Privacy policy">
        <p>
            This notice records the privacy promises KraftBunk makes on the
            public website. A solicitor-reviewed notice will replace this before
            paid billing starts. Until then, if we cannot keep a promise below,
            we will change the website first.
        </p>

        <h2>Your customers’ details are yours. We just keep them safe.</h2>
        <p>
            KraftBunk is built around UK data protection from day one. We
            collect only what the app needs, and you stay in control of it. You
            are the controller of your customers’ data. KraftBunk is the
            processor for that data, and the controller of your own account
            data. The
            <Link :href="route('dpa')" class="font-semibold text-brand-800"
                >data processing agreement</Link
            >
            sets that out.
        </p>

        <h2>What we collect</h2>
        <p>
            We collect only what the app needs to work: your account details,
            the customers, jobs, photos, quotes, invoices, expenses and reviews
            you choose to store, and the technical data needed to keep the
            service running. We do not collect special-category data, and the
            app is for adult business use.
        </p>

        <h2>Your customers stay yours</h2>
        <p>
            We never sell or share your customer list. Customer data is never
            used for KraftBunk’s own marketing. Messages go out from your own
            WhatsApp, SMS or email, not ours. We will never message your
            customers without you.
        </p>
        <p>
            Every account is walled off from every other. We will never let
            other traders see your customers.
        </p>

        <h2>What you share, and what stays private</h2>
        <p>You choose what to share.</p>
        <ul>
            <li>
                Site addresses stay off the public profile. Only the photos and
                reviews you publish appear on your page.
            </li>
            <li>
                Jobs, invoices and customer records stay in your account unless
                you send a link or publish proof yourself.
            </li>
            <li>
                On the Free plan, the public profile carries KraftBunk branding.
                Pro removes that branding.
            </li>
        </ul>

        <h2>We will never</h2>
        <p>Six promises, in plain English. KraftBunk will never:</p>
        <ul>
            <li>Sell or share your data</li>
            <li>Show ads in your account</li>
            <li>Message your customers without you</li>
            <li>Let other traders see your customers</li>
            <li>Hold or touch your money</li>
            <li>Make it hard to leave</li>
        </ul>
        <p>
            There are no ads in the product, and we do not use third-party ad
            trackers.
        </p>

        <h2>Where records sit, and how they are protected</h2>
        <p>
            Your records sit in UK or EU data centres, protected by encryption
            in transit and at rest. Accounts are isolated from each other. The
            specific host and region will be named here before paid billing
            starts. If that location ever has to change, we will update this
            notice first.
        </p>

        <h2>Export or delete any time</h2>
        <p>
            Take everything with you as a spreadsheet or PDF, or close your
            account and we remove your data. You can export or delete your data
            whenever you like. Invoices we must keep for legal reasons will be
            anonymised where erasure is not permitted. Closing an account is
            meant to be straightforward: we will never make it hard to leave.
        </p>

        <h2>Reviews</h2>
        <p>
            Reviews are personal data too. How they are collected, locked and
            removed is in the
            <Link
                :href="route('review-policy')"
                class="font-semibold text-brand-800"
                >review policy</Link
            >.
        </p>

        <h2>Tax records</h2>
        <p>
            Paid invoices, expenses and mileage feed a running estimate of
            income tax and Class 4 NI. That tax pot is an estimate — not tax,
            legal or accounting advice — and KraftBunk does not submit it to
            HMRC. See the
            <Link :href="route('terms')" class="font-semibold text-brand-800"
                >terms of service</Link
            >
            for the product limits around tax.
        </p>
    </LegalArticle>
</template>

<script setup lang="ts">
import LegalArticle from '@/Components/layout/LegalArticle.vue';
import { Link } from '@inertiajs/vue3';
</script>
