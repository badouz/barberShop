<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_the_browser_language_selects_the_site_locale(): void
    {
        $response = $this->withHeaders(['Accept-Language' => 'en-US,en;q=0.9'])->get('/');

        $response->assertStatus(200);
        $response->assertSee('<html lang="en">', false);
    }

    public function test_a_manual_language_choice_overrides_the_browser_preference(): void
    {
        $this->from('/')->post('/language', ['locale' => 'fr'])->assertRedirect('/');

        $response = $this->withHeaders(['Accept-Language' => 'en-US,en;q=0.9'])->get('/');

        $response->assertStatus(200);
        $response->assertSee('<html lang="fr">', false);
    }
}
