<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicTermsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_render_the_terms_page_with_all_existing_clauses(): void
    {
        $this->get(route('terms'))
            ->assertOk()
            ->assertViewIs('public.legal.terms')
            ->assertSee(__('messages.public.terms_title'))
            ->assertSee('1. Aceitação')
            ->assertSee('2. Uso da Licença')
            ->assertSee('3. Cancelamento e Suspensão')
            ->assertSee('4. Limitação de Responsabilidade')
            ->assertSee('5. Foro e Legislação')
            ->assertSee('28/11/2026')
            ->assertSee(route('contact'), false)
            ->assertSee('aria-labelledby="terms-title"', false)
            ->assertDontSee('... demais seções ...')
            ->assertDontSee('messages.public.');
    }
}
