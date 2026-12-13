<template>
    <LegalArticle title="Review policy">
        <p>
            This is how KraftBunk collects and shows reviews. It matches what we
            say on the website: reviews from real jobs, tied to work that
            happened, that traders cannot rewrite.
        </p>

        <h2>Only real customers review</h2>
        <p>
            We ask. They reply. Only real customers review. A review request is
            tied to that specific job. The customer gets a unique link after the
            work. They do not create an account.
        </p>
        <p>
            KraftBunk requests reviews from completed jobs. There is no mode
            that sends requests only to happy customers. A tradesperson cannot
            write a review of themselves.
        </p>

        <h2>Locked after submission</h2>
        <p>
            Every review is tied to a real job, and traders can’t edit or delete
            them. You cannot edit or delete what the customer writes — which is
            why it is worth trusting. After submission the review is locked. The
            customer cannot edit it either.
        </p>
        <p>
            You may post one public reply, and you may flag a review for
            moderation if it is abusive, includes personal data that should not
            be public, or was left in error.
        </p>

        <h2>What appears on the public profile</h2>
        <p>
            Published reviews can appear on your KraftBunk public profile as
            verified work, with the collection method made clear: reviews are
            collected only from customers of logged jobs. Traders cannot edit or
            remove reviews. Customer names on the profile are shown as first
            name plus initial, not a full name.
        </p>
        <p>
            You still choose what else to share. Site addresses stay off the
            public profile. Only the photos and reviews you publish appear on
            your page.
        </p>

        <h2>Removal</h2>
        <p>
            A review can be removed on a valid request — for example abusive
            content, personal data, or mistaken identity. KraftBunk logs that
            action. That is not the same as a trader deleting a review they
            dislike, which we do not allow.
        </p>
        <p>
            How we handle the personal data in reviews is also in the
            <Link :href="route('privacy')" class="font-semibold text-brand-800"
                >privacy policy</Link
            >.
        </p>
    </LegalArticle>
</template>

<script setup lang="ts">
import LegalArticle from '@/Components/layout/LegalArticle.vue';
import { Link } from '@inertiajs/vue3';
</script>
