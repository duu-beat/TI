<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicServicesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_render_the_modern_services_page(): void
    {
        $response = $this->get(route('services'));

        $response->assertOk()
            ->assertViewIs('public.services')
            ->assertSee(__('messages.public.services_page_title'))
            ->assertSee(__('messages.public.technical_support'))
            ->assertSee(__('messages.public.networks_wifi'))
            ->assertSee(__('messages.public.cybersecurity'))
            ->assertSee(__('messages.public.cloud_backup'))
            ->assertSee(__('messages.public.it_consulting'))
            ->assertSee(__('messages.public.maintenance'))
            ->assertSee(__('messages.public.monthly_support'))
            ->assertSee('aria-labelledby="service-catalog-title"', false)
            ->assertDontSee('💻')
            ->assertDontSee('messages.public.');
    }

    public function test_admin_does_not_see_public_service_plans(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('services'))
            ->assertOk()
            ->assertSee(__('messages.public.services_page_title'))
            ->assertDontSee(__('messages.public.monthly_support'))
            ->assertDontSee(__('messages.public.single_ticket'));
    }

    public function test_client_can_see_the_service_portal_ctas(): void
    {
        $client = User::factory()->create(['role' => User::ROLE_CLIENT]);

        $this->actingAs($client)
            ->get(route('services'))
            ->assertOk()
            ->assertSee(__('messages.public.open_portal'))
            ->assertSee(__('messages.public.monthly_support'))
            ->assertSee(route('client.tickets.create'), false);
    }
}
