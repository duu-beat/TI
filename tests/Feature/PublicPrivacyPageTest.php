<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPrivacyPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_render_the_privacy_policy_without_placeholders(): void
    {
        $this->get(route('privacy'))
            ->assertOk()
            ->assertViewIs('public.legal.privacy')
            ->assertSee(__('messages.public.privacy_title'))
            ->assertSee('Coleta de Dados')
            ->assertSee('Cookies e Rastreamento')
            ->assertSee('Seus Direitos (LGPD)')
            ->assertSee('Como exercer seus direitos')
            ->assertSee('28/11/2026')
            ->assertSee(route('contact'), false)
            ->assertSee('aria-labelledby="privacy-title"', false)
            ->assertDontSee('dpo@seudominio.com')
            ->assertDontSee('mailto:dpo@seudominio.com')
            ->assertDontSee('messages.public.');
    }
}
