<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_is_indonesian(): void
    {
        $this->get(route('login'))->assertSee('Masuk')->assertSee('Kata sandi');
    }

    public function test_switch_to_english_changes_text(): void
    {
        $this->get(route('lang.switch', 'en'))->assertRedirect();

        $this->get(route('login'))->assertSee('Login')->assertSee('Password')->assertDontSee('Kata sandi');
    }

    public function test_invalid_locale_404(): void
    {
        $this->get('/lang/fr')->assertNotFound();
    }

    public function test_validation_message_in_indonesian(): void
    {
        $this->from(route('register'))->post(route('register'), []);

        $this->get(route('register'))->assertSee('wajib diisi');
    }

    public function test_validation_message_in_english(): void
    {
        $this->get(route('lang.switch', 'en'));
        $this->from(route('register'))->post(route('register'), []);

        $this->get(route('register'))->assertSee('is required');
    }
}
