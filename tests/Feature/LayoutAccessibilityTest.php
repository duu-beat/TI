<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\TicketEscalationEvent;
use App\Models\Asset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LayoutAccessibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_layout_contains_accessibility_attributes_for_mobile_menu(): void
    {
        $response = $this->get(route('faq'));

        $response->assertOk();
        $response->assertSee('aria-controls="mobile-main-menu"', false);
        $response->assertSee('aria-label="Alternar menu principal"', false);
        $response->assertSee('focus-visible:ring-2 focus-visible:ring-cyan-300', false);
        $response->assertSee('<nav id="mobile-main-menu"', false);
        $response->assertSee('aria-label="Navegação principal"', false);
        $response->assertSee('aria-hidden="true"', false);
        $response->assertSee('x-ref="mobileFirstLink"', false);
        $response->assertSee('@click="toggleMobileMenu($event.currentTarget)"', false);
        $response->assertSee('rel="noopener noreferrer"', false);
    }

    public function test_authenticated_layout_contains_accessible_logout_modal_markup(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_CLIENT]);

        $response = $this->actingAs($user)->get(route('client.dashboard'));

        $response->assertOk();
        $response->assertSee('id="logout-modal"', false);
        $response->assertSee('role="dialog"', false);
        $response->assertSee('aria-modal="true"', false);
        $response->assertSee('aria-controls="logout-modal"', false);
    }

    public function test_authenticated_mobile_navigation_controls_have_visible_focus_and_decorative_icons_hidden(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_CLIENT]);

        $this->actingAs($user)
            ->get(route('client.dashboard'))
            ->assertOk()
            ->assertSee('focus-visible:ring-2 focus-visible:ring-cyan-300', false)
            ->assertSee('aria-label="Abrir menu lateral"', false)
            ->assertSee('aria-label="Fechar menu lateral"', false)
            ->assertSee('min-h-16 h-auto', false)
            ->assertSee('min-w-0 flex-1 flex items-center gap-4', false)
            ->assertSee('stroke="currentColor" aria-hidden="true"', false);
    }

    public function test_admin_ticket_details_use_the_translated_ticket_label_without_mobile_truncation(): void
    {
        $client = User::factory()->create(['role' => User::ROLE_CLIENT]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $ticket = Ticket::factory()->create([
            'user_id' => $client->id,
            'assigned_to' => $admin->id,
            'subject' => 'Falha de teste no equipamento',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Chamado #' . $ticket->id, false)
            ->assertSee('break-words text-lg font-bold text-white sm:text-xl', false)
            ->assertSee('role="tablist" aria-label="Modo de resposta"', false)
            ->assertSee('aria-label="Compositor de resposta"', false)
            ->assertSee('max-h-[70vh] overflow-y-auto', false)
            ->assertSee('aria-labelledby="ticket-operation-panel-title"', false)
            ->assertSee('aria-controls="ticket-merge-panel"', false)
            ->assertSee('max-w-[calc(100vw-2rem)]', false)
            ->assertSee('aria-modal="true"', false)
            ->assertSee('whitespace-pre-line break-words text-sm leading-6', false)
            ->assertSee(':aria-label="message.is_internal ?', false)
            ->assertDontSee('x-html="message.message.replace', false)
            ->assertDontSee('tickets.ui.ticket_singular', false);
    }

    public function test_admin_ticket_details_render_escalation_history_inside_the_document(): void
    {
        $client = User::factory()->create(['role' => User::ROLE_CLIENT]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $ticket = Ticket::factory()->create(['user_id' => $client->id]);

        TicketEscalationEvent::create([
            'ticket_id' => $ticket->id,
            'target_role' => 'master',
            'trigger' => 'manual',
            'recipient_count' => 1,
            'recipient_snapshot' => [['name' => 'Equipe de Segurança']],
            'rule_snapshot' => ['category' => 'Hardware', 'priority' => 'high'],
            'triggered_at' => now(),
        ]);

        $content = $this->actingAs($admin)
            ->get(route('admin.tickets.show', $ticket))
            ->assertOk()
            ->assertSee('ticket-escalation-history-title', false)
            ->getContent();

        $this->assertLessThan(
            strpos($content, '</html>'),
            strpos($content, 'Histórico de escalações')
        );
    }

    public function test_admin_workspaces_do_not_add_an_artificial_loading_delay(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('x-data="{ loaded: true }"', false)
            ->assertSee('x-show="!loaded" x-cloak', false)
            ->assertDontSee('setTimeout(() => loaded = true', false);

        $this->actingAs($admin)
            ->get(route('admin.tickets.index'))
            ->assertOk()
            ->assertSee('x-data="{ loaded: true, advancedFilters:', false)
            ->assertSee('x-show="!loaded" x-cloak', false)
            ->assertSee('id="advanced-ticket-filters"', false)
            ->assertSee('colspan="7"', false)
            ->assertSee('id="admin-ticket-search"', false)
            ->assertSee('id="status"', false)
            ->assertSee('<caption class="sr-only">Gerenciar Chamados</caption>', false)
            ->assertSee('scope="col"', false)
            ->assertSee('rel="noopener noreferrer"', false)
            ->assertSee('focus-visible:ring-2 focus-visible:ring-indigo-300', false)
            ->assertDontSee('setTimeout(() => loaded = true', false);
    }

    public function test_master_system_logs_header_wraps_clear_action_on_mobile(): void
    {
        $master = User::factory()->create(['role' => User::ROLE_MASTER]);
        $master->forceFill([
            'email_verified_at' => now(),
            'two_factor_secret' => encrypt('MASTER-2FA-SECRET'),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->actingAs($master)
            ->get(route('master.system-logs'))
            ->assertOk()
            ->assertSee('flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between', false)
            ->assertSee('w-full justify-center', false)
            ->assertSee('Limpar Arquivo', false);
    }

    public function test_master_users_page_contains_responsive_table_and_create_user_modal(): void
    {
        $master = User::factory()->create(['role' => User::ROLE_MASTER]);
        $master->forceFill([
            'email_verified_at' => now(),
            'two_factor_secret' => encrypt('MASTER-2FA-SECRET'),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->actingAs($master)
            ->get(route('master.users.index'))
            ->assertOk()
            ->assertSee('overflow-x-auto', false)
            ->assertSee('Novo Usuário / Admin', false)
            ->assertSee('x-data="{ showCreateModal: false, loaded: false }"', false)
            ->assertSee('name="name" required', false)
            ->assertSee('name="email" required', false)
            ->assertSee('name="password" required minlength="8"', false)
            ->assertSee('name="role"', false);
    }

    public function test_faq_contains_keyboard_navigation_attributes(): void
    {
        DB::table('faqs')->insert([
            'question' => 'Como abrir um chamado?',
            'answer' => 'Use o portal para criar um novo chamado.',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->get(route('faq'));

        $response->assertOk();
        $response->assertSee('data-faq-trigger', false);
        $response->assertSee('@keydown.down.prevent="focusNext(', false);
        $response->assertSee('@keydown.up.prevent="focusPrevious(', false);
        $response->assertSee('@keydown.home.prevent="focusFirst()"', false);
        $response->assertSee('@keydown.end.prevent="focusLast()"', false);
    }

    public function test_authenticated_layout_has_global_accessible_skeleton_loader(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_CLIENT]);

        $this->actingAs($user)
            ->get(route('client.knowledge.index'))
            ->assertOk()
            ->assertSee('pageReady: false', false)
            ->assertSee('aria-label="Carregando conteúdo da página"', false)
            ->assertSee('animate-pulse', false)
            ->assertSee('prefers-reduced-motion', false);
    }

    public function test_admin_kanban_renders_without_artificial_delay_and_exposes_accessible_board_controls(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.tickets.kanban'))
            ->assertOk()
            ->assertSee('x-data="{ loaded: true }"', false)
            ->assertSee('id="kanban-board"', false)
            ->assertSee('role="region"', false)
            ->assertSee('aria-label="Quadro de Gestão"', false)
            ->assertSee('focus-visible:ring-2 focus-visible:ring-indigo-300', false)
            ->assertSee('aria-label="Ver lista"', false)
            ->assertDontSee('setTimeout(() => loaded = true', false);
    }

    public function test_admin_asset_index_renders_without_artificial_delay_and_exposes_accessible_controls(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.assets.index'))
            ->assertOk()
            ->assertSee('x-data="{ loaded: true }"', false)
            ->assertSee('id="asset-search"', false)
            ->assertSee('id="asset-type"', false)
            ->assertSee('<caption class="sr-only">' . __('assets.ui.inventory') . '</caption>', false)
            ->assertSee('scope="col"', false)
            ->assertSee('focus-visible:ring-2 focus-visible:ring-cyan-300', false)
            ->assertDontSee('setTimeout(() => loaded = true', false);
    }

    public function test_admin_asset_forms_expose_associated_labels_and_accessible_edit_tabs(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $asset = Asset::factory()->create(['name' => 'Ativo de acessibilidade']);

        $this->actingAs($admin)
            ->get(route('admin.assets.create'))
            ->assertOk()
            ->assertSee('aria-label="Novo Equipamento"', false)
            ->assertSee('for="asset-name"', false)
            ->assertSee('id="asset-branch"', false)
            ->assertSee('id="asset-sector"', false)
            ->assertSee('focus-visible:ring-2 focus-visible:ring-indigo-300', false);

        $this->actingAs($admin)
            ->get(route('admin.assets.edit', $asset))
            ->assertOk()
            ->assertSee('x-data="{ loaded: true, tab: \'details\' }"', false)
            ->assertSee('role="tablist"', false)
            ->assertSee('role="tab"', false)
            ->assertSee('id="asset-details-panel"', false)
            ->assertSee('id="asset-history-panel"', false)
            ->assertSee('id="asset-signature"', false)
            ->assertDontSee('setTimeout(() => loaded = true', false);
    }

    public function test_standalone_ticket_report_has_skeleton_loader(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.tickets.report'))
            ->assertOk()
            ->assertSee('id="report-skeleton"', false)
            ->assertSee('Carregando relatório de chamados.', false)
            ->assertSee('report-content--ready', false);
    }
}
