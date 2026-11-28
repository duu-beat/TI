<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PublicFaqPageTest extends TestCase
{
    use RefreshDatabase;

    private function createFaq(): void
    {
        DB::table('faqs')->insert([
            'question' => 'Como abrir um chamado?',
            'answer' => 'Use o portal para criar um novo chamado.',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_guest_can_render_the_faq_with_accessible_accordion(): void
    {
        $this->createFaq();

        $this->get(route('faq'))
            ->assertOk()
            ->assertViewIs('public.faq')
            ->assertSee(__('messages.public.faq_title'))
            ->assertSee('Como abrir um chamado?')
            ->assertSee('Use o portal para criar um novo chamado.')
            ->assertSee('data-faq-trigger', false)
            ->assertSee('aria-controls="faq-answer-', false)
            ->assertSee('@keydown.down.prevent="focusNext(', false)
            ->assertSee(__('messages.public.open_ticket'))
            ->assertDontSee('❓')
            ->assertDontSee('🔍')
            ->assertDontSee('messages.public.');
    }

    public function test_admin_does_not_see_the_faq_support_cta(): void
    {
        $this->createFaq();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('faq'))
            ->assertOk()
            ->assertSee('Como abrir um chamado?')
            ->assertDontSee(__('messages.public.faq_support_title'))
            ->assertDontSee(__('messages.public.faq_not_found_title'));
    }

    public function test_client_sees_the_portal_cta_on_faq(): void
    {
        $this->createFaq();
        $client = User::factory()->create(['role' => User::ROLE_CLIENT]);

        $this->actingAs($client)
            ->get(route('faq'))
            ->assertOk()
            ->assertSee(__('messages.public.faq_support_title'))
            ->assertSee(__('messages.public.client_portal'))
            ->assertSee(route('client.tickets.create'), false);
    }
}
