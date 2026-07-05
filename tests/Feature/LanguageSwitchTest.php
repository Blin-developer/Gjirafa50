<?php

namespace Tests\Feature;

use Tests\TestCase;

class LanguageSwitchTest extends TestCase
{
    public function test_default_locale_is_albanian(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Kyçu');
        $response->assertDontSee('Login');
    }

    public function test_language_switch_updates_locale_to_english(): void
    {
        $this->get('/language/en');

        $response = $this->withSession(['locale' => 'en'])->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Login');
        $response->assertDontSee('Kyçu');
    }
}
