<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_render_the_contact_page_with_the_public_form(): void
    {
        $response = $this->get(route('contact'));

        $response->assertOk()
            ->assertViewIs('public.contact')
            ->assertSee('contact-form-title', false)
            ->assertSee('contact-name', false)
            ->assertSee('mailto:contato@suporteti.com', false)
            ->assertSee('https://wa.me/5521999999999', false);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $this->from(route('contact'))
            ->post(route('contact.submit'), [])
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['name', 'email', 'message']);
    }

    public function test_guest_can_submit_a_contact_message(): void
    {
        $this->from(route('contact'))
            ->post(route('contact.submit'), [
                'name' => 'Eduardo',
                'email' => 'eduardo@example.com',
                'phone' => '(21) 99999-9999',
                'message' => 'Preciso de ajuda com a infraestrutura de rede.',
            ])
            ->assertRedirect(route('contact'))
            ->assertSessionHas('success', 'Mensagem enviada com sucesso! Entraremos em contacto em breve.');
    }

    public function test_administrator_cannot_submit_the_public_contact_form(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->from(route('contact'))
            ->actingAs($admin)
            ->post(route('contact.submit'), [
                'name' => 'Administrador',
                'email' => 'admin@example.com',
                'message' => 'Tentativa de envio pelo formulário público.',
            ])
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors('message');
    }
}
