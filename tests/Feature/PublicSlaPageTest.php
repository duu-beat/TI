<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSlaPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_render_the_sla_with_priorities_and_operational_details(): void
    {
        $this->get(route('sla'))
            ->assertOk()
            ->assertViewIs('public.legal.sla')
            ->assertSee(__('messages.public.sla_title'))
            ->assertSee('Prioridade Baixa')
            ->assertSee('Prioridade Média')
            ->assertSee('Prioridade Alta')
            ->assertSee('Até 8 horas')
            ->assertSee('Até 48 horas')
            ->assertSee('Até 4 horas')
            ->assertSee('Até 24 horas')
            ->assertSee('Imediata (Máx 1h)')
            ->assertSee('Horário Comercial')
            ->assertSee('Plantão')
            ->assertSee('28/11/2026')
            ->assertSee(route('contact'), false)
            ->assertSee('aria-labelledby="sla-title"', false)
            ->assertDontSee('⏰')
            ->assertDontSee('🚨')
            ->assertDontSee('messages.public.');
    }
}
