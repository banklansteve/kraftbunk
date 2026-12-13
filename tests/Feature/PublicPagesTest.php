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
}
