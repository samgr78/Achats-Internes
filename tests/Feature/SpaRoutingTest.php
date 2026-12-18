<?php

namespace Tests\Feature;

use Tests\TestCase;

class SpaRoutingTest extends TestCase
{
    public function test_the_home_page_links_to_sign_in_and_unknown_pages_return_not_found(): void
    {
        $this->withoutVite();

        $this->get('/')->assertOk()->assertSee(route('login'), false);
        $this->get('/requests/12/edit')->assertNotFound();
    }

    public function test_unknown_api_routes_are_not_served_by_the_vue_application(): void
    {
        $this->getJson('/api/unknown')->assertNotFound();
    }
}
