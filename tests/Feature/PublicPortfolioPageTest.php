<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_render_the_portfolio_cases(): void
    {
        $this->get(route('portfolio'))
            ->assertOk()
            ->assertViewIs('public.portfolio')
            ->assertSee(__('messages.public.portfolio_title'))
            ->assertSee('PC Gamer Renascido')
            ->assertSee('Escritório Conectado')
            ->assertSee('Remoção de Ransomware')
            ->assertSee('Setup de Edição 4K')
            ->assertSee('Site Institucional')
            ->assertSee('Limpeza Preventiva')
            ->assertSee('FPS dobrou e temperatura caiu 20°C.')
            ->assertSee(__('messages.public.request_quote'))
            ->assertSee('aria-labelledby="portfolio-cases-title"', false)
            ->assertDontSee('💼')
            ->assertDontSee('🚀')
            ->assertDontSee('messages.public.');
    }

    public function test_admin_does_not_see_the_portfolio_cta(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('portfolio'))
            ->assertOk()
            ->assertSee('PC Gamer Renascido')
            ->assertDontSee(__('messages.public.portfolio_question'))
            ->assertDontSee(__('messages.public.portfolio_expand_title'));
    }

    public function test_client_sees_the_project_cta_on_portfolio(): void
    {
        $client = User::factory()->create(['role' => User::ROLE_CLIENT]);

        $this->actingAs($client)
            ->get(route('portfolio'))
            ->assertOk()
            ->assertSee(__('messages.public.portfolio_expand_title'))
            ->assertSee(__('messages.public.start_project'))
            ->assertSee(route('client.tickets.create'), false);
    }
}
