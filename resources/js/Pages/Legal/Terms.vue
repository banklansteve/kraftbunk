<template>
    <LegalArticle title="Terms of service">
        <p>
            These terms record what KraftBunk offers on the public website. Full
            commercial terms will be published before paid billing starts. The
            product is for UK tradespeople using it for their own trade.
        </p>

        <h2>What KraftBunk is</h2>
        <p>
            KraftBunk helps tradespeople log work, collect verified reviews, and
            win the next job with proof that lasts. It is a mobile-first toolkit
            for the stretch between the job and the invoice — not a lead
            marketplace, and not a heavy office suite. It is built for every
            trade, and it is meant to work on any phone.
        </p>
        <p>
            You can log jobs with photos and notes, send simple invoices, keep a
            public profile of verified work, and keep a running estimate of what
            to set aside for tax, with the receipts behind it.
        </p>

        <h2>Start free. Pay when it earns its keep.</h2>
        <p>
            There are no contracts and no setup fees. Cancel any time and take
            your data with you. No card is needed to start. A card is only
            needed when you upgrade.
        </p>
        <ul>
            <li>
                <strong>Free</strong> is £0 forever: 5 invoices a month, 10
                active jobs with before and after photos, unlimited customers,
                sharing by WhatsApp, SMS or email, and a public profile with
                KraftBunk branding.
            </li>
            <li>
                <strong>Pro</strong> is £7 per month, or £70 a year (2 months
                free): unlimited jobs, quotes and invoices, automatic payment
                reminders, verified review requests, a tax pot and running
                estimate, expenses, receipt photos and mileage, MTD-ready CSV
                and PDF export, and your own profile link with no KraftBunk
                branding.
            </li>
        </ul>
        <p>
            You can start a 14-day Pro trial from the website. Prices are
            indicative until paid billing is switched on.
        </p>

        <h2>We do not hold or touch your money</h2>
        <p>
            You invoice in-app and send it on WhatsApp. Customers pay you the
            way they already do. KraftBunk does not take a cut of the job. We
            will never hold or touch your money.
        </p>
        <p>
            Payment reminders are friendly, plain or firm, and they are sent
            from your own number — not from KraftBunk’s.
        </p>

        <h2>This is not tax software</h2>
        <p>
            KraftBunk keeps a running estimate and MTD-ready records for you.
            Paid invoices, expenses and mileage feed a running estimate of
            income tax and Class 4 NI. Categories stay in their quarters so
            period-end is a look-over, not a reconstruction from van receipts.
        </p>
        <p>
            Please note that the tax pot is just an estimate — not tax, legal or
            accounting advice. Nothing is submitted from KraftBunk. It does not
            submit to HMRC.
        </p>
        <p>
            Making Tax Digital for Income Tax currently applies from 6 April
            2026 for qualifying income over £50,000, from 6 April 2027 over
            £30,000, and from 6 April 2028 over £20,000. Those dates are HMRC’s,
            not a claim that KraftBunk files for you.
        </p>

        <h2>Proof, profiles and reminders</h2>
        <ul>
            <li>
                Job logs, timestamps and photos are there so your side of the
                work is documented.
            </li>
            <li>
                Your public profile is a page you can hand to the next customer.
                Only what you publish appears on it.
            </li>
            <li>
                Reviews follow the
                <Link
                    :href="route('review-policy')"
                    class="font-semibold text-brand-800"
                    >review policy</Link
                >.
            </li>
        </ul>

        <h2>Your data, and leaving</h2>
        <p>
            Privacy promises — including that we never sell or share your data,
            never show ads in your account, and never let other traders see your
            customers — are in the
            <Link :href="route('privacy')" class="font-semibold text-brand-800"
                >privacy policy</Link
            >.
        </p>
        <p>
            Export or delete your data whenever you like. Close your account and
            we remove your data. We will never make it hard to leave.
        </p>
    </LegalArticle>
</template>

<script setup lang="ts">
import LegalArticle from '@/Components/layout/LegalArticle.vue';
import { Link } from '@inertiajs/vue3';
</script>
