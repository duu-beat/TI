<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicAboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_render_the_about_page_sections(): void
    {
        $this->get(route('sobre'))
            ->assertOk()
            ->assertViewIs('public.sobre')
            ->assertSee(__('messages.public.about_title'))
            ->assertSee(__('messages.public.about_why_title'))
            ->assertSee(__('messages.public.about_history_title'))
            ->assertSee(__('messages.public.about_method_title'))
            ->assertSee(__('messages.public.about_values_title'))
            ->assertSee('2018: O Início.')
            ->assertSee('Diagnóstico Profundo')
            ->assertSee('Ação Cirúrgica')
            ->assertSee('Blindagem')
            ->assertSee(__('messages.public.schedule_meeting'))
            ->assertSee(__('messages.public.success_cases'))
            ->assertSee('aria-labelledby="about-method-title"', false)
            ->assertDontSee('🏢')
            ->assertDontSee('🔎')
            ->assertDontSee('messages.public.');
    }

    public function test_admin_does_not_see_the_about_page_cta(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('sobre'))
            ->assertOk()
            ->assertSee(__('messages.public.about_values_title'))
            ->assertDontSee(__('messages.public.about_cta_title'))
            ->assertDontSee(__('messages.public.schedule_meeting'));
    }

    public function test_authenticated_client_can_access_success_cases_from_about_page(): void
    {
        $client = User::factory()->create(['role' => User::ROLE_CLIENT]);

        $this->actingAs($client)
            ->get(route('sobre'))
            ->assertOk()
            ->assertSee(__('messages.public.about_cta_title'))
            ->assertSee(__('messages.public.success_cases'))
            ->assertSee(route('portfolio'), false)
            ->assertDontSee(__('messages.public.schedule_meeting'));
    }
}
