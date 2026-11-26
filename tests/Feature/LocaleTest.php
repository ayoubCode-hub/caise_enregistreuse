<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_locale_can_be_changed_and_persists_in_the_session(): void
    {
        $this->post('/language', ['locale' => 'ar'])
            ->assertRedirect();

        $this->get('/login')
            ->assertOk()
            ->assertSee('lang="ar"', false)
            ->assertSee('تسجيل الدخول إلى نقطة البيع');
    }

    public function test_unsupported_locales_are_rejected(): void
    {
        $this->from('/login')
            ->post('/language', ['locale' => 'de'])
            ->assertSessionHasErrors('locale');
    }
}
