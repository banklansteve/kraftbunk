<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_about_contact_and_legal_pages_render(): void
    {
        $this->withoutVite();

        $this->get(route('about'))->assertOk();
        $this->get(route('contact'))->assertOk();
        $this->get(route('privacy'))->assertOk();
        $this->get(route('terms'))->assertOk();
        $this->get(route('review-policy'))->assertOk();
        $this->get(route('dpa'))->assertOk();
    }

    public function test_privacy_policy_repeats_landing_data_promises(): void
    {
        $privacy = $this->legalPage('Privacy.vue');

        $this->assertStringContainsString('Your customers’ details are yours. We just keep them safe.', $privacy);
        $this->assertStringContainsString('We collect only what the app needs', $privacy);
        $this->assertStringContainsString('We never sell or share your customer list', $privacy);
        $this->assertStringContainsString('Messages go out from your own WhatsApp', $privacy);
        $this->assertStringContainsString('Sell or share your data', $privacy);
        $this->assertStringContainsString('Show ads in your account', $privacy);
        $this->assertStringContainsString('Message your customers without you', $privacy);
        $this->assertStringContainsString('Let other traders see your customers', $privacy);
        $this->assertStringContainsString('Hold or touch your money', $privacy);
        $this->assertStringContainsString('Make it hard to leave', $privacy);
        $this->assertStringContainsString('UK or EU data centres', $privacy);
        $this->assertStringContainsString('encryption in transit and at rest', $privacy);
        $this->assertStringContainsString('Take everything with you as a spreadsheet or PDF', $privacy);
        $this->assertStringContainsString('Site addresses stay off the public profile', $privacy);
    }

    public function test_terms_repeat_landing_product_promises(): void
    {
        $terms = $this->legalPage('Terms.vue');

        $this->assertStringContainsString('no contracts and no setup fees', $terms);
        $this->assertStringContainsString('No card is needed to start', $terms);
        $this->assertStringContainsString('14-day Pro trial', $terms);
        $this->assertStringContainsString('£7 per month', $terms);
        $this->assertStringContainsString('£70 a year', $terms);
        $this->assertStringContainsString('KraftBunk does not take a cut of the job', $terms);
        $this->assertStringContainsString('hold or touch your money', $terms);
        $this->assertStringContainsString('This is not tax software', $terms);
        $this->assertStringContainsString('not tax, legal or accounting advice', $terms);
        $this->assertStringContainsString('does not submit to HMRC', $terms);
        $this->assertStringContainsString('Nothing is submitted from KraftBunk', $terms);
        $this->assertStringContainsString('Export or delete your data whenever you like', $terms);
        $this->assertStringContainsString('work on any phone', $terms);
    }

    public function test_review_policy_repeats_landing_review_promises(): void
    {
        $policy = $this->legalPage('ReviewPolicy.vue');

        $this->assertStringContainsString('Only real customers review', $policy);
        $this->assertStringContainsString('A review request is tied to that specific job', $policy);
        $this->assertStringContainsString('traders can’t edit or delete them', $policy);
        $this->assertStringContainsString('You cannot edit or delete what the customer writes', $policy);
        $this->assertStringContainsString('Locked after submission', $policy);
        $this->assertStringContainsString('Site addresses stay off the public profile', $policy);
    }

    public function test_dpa_repeats_landing_processing_promises(): void
    {
        $dpa = $this->legalPage('Dpa.vue');

        $this->assertStringContainsString('You are the controller of your customers’ data', $dpa);
        $this->assertStringContainsString('KraftBunk is the processor for that data', $dpa);
        $this->assertStringContainsString('We never sell or share your customer list', $dpa);
        $this->assertStringContainsString('never message your customers without you', $dpa);
        $this->assertStringContainsString('never let other traders see your customers', $dpa);
        $this->assertStringContainsString('UK or EU data centres', $dpa);
        $this->assertStringContainsString('encryption in transit and at rest', $dpa);
        $this->assertStringContainsString('close your account and we remove it', $dpa);
    }

    private function legalPage(string $file): string
    {
        $raw = file_get_contents(resource_path('js/Pages/Legal/'.$file));

        return preg_replace('/\s+/', ' ', $raw) ?? '';
    }
}
