<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;

// Controllers
use App\Http\Controllers\Client\TicketController as ClientTicketController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Master\AuthController as MasterAuthController;
use App\Http\Controllers\Master\DashboardController as MasterDashboardController;
use App\Http\Controllers\Public\FaqController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\LegalController;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Admin\CannedResponseController;

/*
|--------------------------------------------------------------------------
| Rotas Públicas
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::view('/servicos', 'public.services')->name('services');
Route::view('/portfolio', 'public.portfolio')->name('portfolio');
Route::view('/sobre', 'public.sobre')->name('sobre');

Route::get('/contato', [ContactController::class, 'index'])->name('contact');
Route::post('/contato', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/faq', [FaqController::class, 'index'])->name('faq');

Route::get('/termos-de-uso', [LegalController::class, 'terms'])->name('terms');
Route::get('/privacidade', [LegalController::class, 'privacy'])->name('privacy');
Route::get('/sla', [LegalController::class, 'sla'])->name('sla');

/*
|--------------------------------------------------------------------------
| LOGIN SOCIAL (Google / GitHub)
|--------------------------------------------------------------------------
*/
Route::get('/auth/{provider}/redirect', function ($provider) {
    return Socialite::driver($provider)->redirect();
})->whereIn('provider', ['google', 'github'])->name('social.redirect');

Route::get('/auth/{provider}/callback', function ($provider) {
    try {
        $socialUser = Socialite::driver($provider)->user();
        
        $user = User::updateOrCreate([
            'email' => $socialUser->getEmail(),
        ], [
            'name' => $socialUser->getName(),
            // Gera uma senha aleatória segura se for um novo utilizador
            'password' => Auth::check() ? Auth::user()->password : Hash::make(Str::random(24)),
        ]);
    
        Auth::login($user);
    
        return redirect()->route('client.dashboard');
    } catch (\Exception $e) {
        return redirect()->route('login')->with('status', 'Erro ao logar com ' . ucfirst($provider));
    }
})->whereIn('provider', ['google', 'github'])->name('social.callback');

/*
|--------------------------------------------------------------------------
| ÁREA DO CLIENTE
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'client'])->prefix('cliente')->name('client.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/perfil', 'profile.show')->name('profile');
    // Base de conhecimento: somente artigos publicados ficam disponíveis ao cliente.
    Route::controller(\App\Http\Controllers\Client\FaqController::class)->prefix('base-conhecimento')->name('knowledge.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/sugestoes', 'suggestions')->name('suggestions');
        Route::get('/{article:slug}', 'show')->name('show');
    });
    // Compatibilidade com o atalho antigo de FAQ.
    Route::get('/faq', fn () => redirect()->route('client.knowledge.index'))->name('faq');

    Route::resource('chamados', ClientTicketController::class)
        ->names('tickets')
        ->parameters(['chamados' => 'ticket'])
        ->except(['edit', 'update', 'destroy']);

    Route::controller(ClientTicketController::class)->prefix('chamados/{ticket}')->name('tickets.')->group(function () {
        Route::post('/responder', 'reply')->name('reply');
        Route::post('/avaliar', 'rate')->name('rate');
    });

    // 📧 Rotas de Pesquisa de Satisfação (NPS)
    Route::controller(\App\Http\Controllers\Client\NpsController::class)->prefix('chamados/{ticket}/nps')->name('tickets.nps.')->group(function () {
        Route::get('/', 'show')->name('show');
        Route::post('/', 'store')->name('store');
    });
});

Route::middleware(['auth', 'verified'])->prefix('anexos')->name('ticket-attachments.')->group(function () {
    Route::get('/{attachment}', [\App\Http\Controllers\TicketAttachmentController::class, 'show'])->name('show');
    Route::get('/{attachment}/thumbnail', [\App\Http\Controllers\TicketAttachmentController::class, 'thumbnail'])->name('thumbnail');
});

/*
|--------------------------------------------------------------------------
| ÁREA DO ADMINISTRADOR
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    
    Route::redirect('/', '/admin/login');

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'store'])->name('login.store');
    });

    Route::post('/logout', [AdminAuthController::class, 'destroy'])->middleware('auth')->name('logout');

    Route::middleware(['auth', 'verified', 'admin'])->group(function () {
        
        Route::get('/dashboard', [AdminTicketController::class, 'dashboard'])->name('dashboard');
        Route::view('/perfil', 'profile.show')->name('profile');
        
        // ✅ ROTA NOVA: Busca Global
        Route::get('/global-search', [\App\Http\Controllers\Admin\TicketController::class, 'globalSearch'])
            ->name('global-search');
        
        // 1. CRUD de Respostas Prontas
        Route::resource('respostas-prontas', CannedResponseController::class)
            ->parameters(['respostas-prontas' => 'cannedResponse']);

        // 2. Rotas de Chamados
        Route::controller(AdminTicketController::class)
            ->prefix('chamados')
            ->name('tickets.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                
                // ✅ ROTA KANBAN (Nova)
                Route::get('/kanban', 'kanban')->name('kanban');

                Route::get('/relatorio', 'report')->name('report');
                
                Route::prefix('{ticket}')->group(function () {
                    Route::get('/', 'show')->name('show');
                    Route::patch('/status', 'updateStatus')->name('update-status');
                    Route::post('/responder', 'reply')->name('reply');
                    Route::post('/escalar', 'escalate')->name('escalate');
                    Route::patch('/atribuir', 'assign')->name('assign');
                    Route::post('/fundir', 'merge')->name('merge');
                    Route::post('/checklist/{item}/toggle', 'toggleChecklistItem')->name('checklist.toggle');
                });
            });
    });
});

/*
|--------------------------------------------------------------------------
| ÁREA DE SEGURANÇA (MASTER)
|--------------------------------------------------------------------------
*/
Route::prefix('seguranca')->name('master.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [MasterAuthController::class, 'create'])->name('login');
        Route::post('/login', [MasterAuthController::class, 'store'])->name('login.store');
    });
    Route::post('/logout', [MasterAuthController::class, 'destroy'])->middleware('auth')->name('logout');
});

Route::middleware(['auth', 'verified', \App\Http\Middleware\MasterMiddleware::class])
    ->prefix('seguranca')
    ->name('master.')
    ->group(function () {
        Route::get('/', [MasterDashboardController::class, 'index'])->name('dashboard');
        Route::get('/auditoria', [MasterDashboardController::class, 'audit'])->name('audit');
        Route::get('/configuracoes', [MasterDashboardController::class, 'settings'])->name('settings');
        Route::post('/configuracoes', [MasterDashboardController::class, 'updateSettings'])->name('settings.update');
        
        Route::resource('usuarios', \App\Http\Controllers\Master\UserController::class)
            ->names('users')
            ->parameters(['usuarios' => 'user'])
            ->only(['index', 'store', 'destroy', 'update']);
        
        Route::view('/perfil', 'profile.show')->name('profile');
        Route::patch('/usuarios/{user}/toggle-admin', [MasterDashboardController::class, 'toggleAdmin'])->name('users.toggle-admin');

        Route::post('/chamados/{ticket}/resolver-master', [MasterDashboardController::class, 'resolveEscalated'])->name('tickets.resolve');
        Route::get('/logs-sistema', [MasterDashboardController::class, 'systemLogs'])->name('system-logs');
        Route::post('/logs-sistema/limpar', [MasterDashboardController::class, 'clearSystemLogs'])->name('system-logs.clear');
        Route::get('/saude', [\App\Http\Controllers\Master\HealthCheckController::class, 'index'])->name('health');
    });

// Rotas Extras (Admin)
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('regras-escalonamento', \App\Http\Controllers\Admin\TicketEscalationRuleController::class)
        ->parameters(['regras-escalonamento' => 'ticketEscalationRule'])
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('tags', \App\Http\Controllers\Admin\TagController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::controller(\App\Http\Controllers\Admin\InventoryLocationController::class)
        ->prefix('inventario/localizacoes')
        ->name('inventory.locations.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/filiais', 'storeBranch')->name('branches.store');
            Route::put('/filiais/{branch}', 'updateBranch')->name('branches.update');
            Route::delete('/filiais/{branch}', 'destroyBranch')->name('branches.destroy');
            Route::post('/setores', 'storeSector')->name('sectors.store');
            Route::put('/setores/{sector}', 'updateSector')->name('sectors.update');
            Route::delete('/setores/{sector}', 'destroySector')->name('sectors.destroy');
        });
    
    Route::post('chamados/{ticket}/tags', [\App\Http\Controllers\Admin\TagController::class, 'attachToTicket'])
        ->name('tickets.tags.attach');

    Route::get('/relatorios', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/relatorios/exportar-pdf', [\App\Http\Controllers\Admin\ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    Route::get('/relatorios/exportar-excel', [\App\Http\Controllers\Admin\ReportController::class, 'exportExcel'])->name('reports.export-excel');
    Route::get('/relatorios/inventario-financeiro', [\App\Http\Controllers\Admin\InventoryFinancialReportController::class, 'index'])->name('reports.inventory-financial');

    // 📅 Rotas de Visitas Técnicas
    Route::controller(\App\Http\Controllers\Admin\TechnicalVisitController::class)->prefix('visitas')->name('visits.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/agendar/{ticket}', 'create')->name('create');
        Route::post('/agendar', 'store')->name('store');
        Route::patch('/{visit}/status', 'updateStatus')->name('update-status');
    });

    // 📦 Rotas de Inventário (Assets)
    Route::controller(\App\Http\Controllers\Admin\SupplierController::class)
        ->prefix('inventario/fornecedores')->name('inventory.suppliers.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{supplier}', 'update')->name('update');
            Route::delete('/{supplier}', 'destroy')->name('destroy');
        });
    Route::get('assets/dashboard', [\App\Http\Controllers\Admin\InventoryDashboardController::class, 'index'])->name('assets.dashboard');
    Route::get('assets/importar', [\App\Http\Controllers\Admin\AssetImportController::class, 'create'])->name('assets.import.create');
    Route::post('assets/importar', [\App\Http\Controllers\Admin\AssetImportController::class, 'store'])->name('assets.import.store');
    Route::get('assets/export', [\App\Http\Controllers\Admin\AssetController::class, 'export'])->name('assets.export');
    Route::get('assets/scan/{asset:qr_token}', [\App\Http\Controllers\Admin\AssetController::class, 'show'])->name('assets.scan');
    Route::get('assets/{asset}/etiqueta-qr', [\App\Http\Controllers\Admin\AssetController::class, 'qrLabel'])->name('assets.qr-label');
    Route::get('assets/{asset}/qr-code.svg', [\App\Http\Controllers\Admin\AssetController::class, 'qrCode'])->name('assets.qr-code');
    Route::controller(\App\Http\Controllers\Admin\AssetResponsibilityTermController::class)
        ->prefix('assets/{asset}/termos-responsabilidade')
        ->name('assets.terms.')
        ->group(function () {
            Route::get('/novo', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{term}/assinar', 'sign')->name('sign');
            Route::post('/{term}/assinar', 'storeSignature')->name('store-signature');
            Route::post('/{term}/cancelar', 'cancel')->name('cancel');
            Route::get('/{term}/pdf', 'download')->name('download');
        });
    Route::controller(\App\Http\Controllers\Admin\AssetWarrantyController::class)
        ->prefix('assets/{asset}/garantias')
        ->name('assets.warranties.')
        ->group(function () {
            Route::get('/novo', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{warranty}/editar', 'edit')->name('edit');
            Route::put('/{warranty}', 'update')->name('update');
            Route::delete('/{warranty}', 'destroy')->name('destroy');
        });
    Route::controller(\App\Http\Controllers\Admin\AssetContractController::class)
        ->prefix('assets/{asset}/contratos')
        ->name('assets.contracts.')
        ->group(function () {
            Route::get('/novo', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{contract}/editar', 'edit')->name('edit');
            Route::put('/{contract}', 'update')->name('update');
            Route::delete('/{contract}', 'destroy')->name('destroy');
        });
    Route::controller(\App\Http\Controllers\Admin\AssetTransferController::class)
        ->prefix('assets/{asset}/transferencia')
        ->name('assets.transfer.')
        ->group(function () {
            Route::get('/', 'create')->name('create');
            Route::post('/', 'store')->name('store');
        });
    Route::resource('assets', \App\Http\Controllers\Admin\AssetController::class);

    // 📋 Rotas de Checklist
    Route::resource('checklists', \App\Http\Controllers\Admin\ChecklistController::class);

    // 📚 Rotas da Wiki (Base de Conhecimento)
    Route::get('wiki/search', [\App\Http\Controllers\Admin\KnowledgeBaseController::class, 'search'])->name('wiki.search');
    Route::resource('wiki', \App\Http\Controllers\Admin\KnowledgeBaseController::class)
        ->parameters(['wiki' => 'article']);
});

// 🔔 Rotas de Notificações (Compartilhadas)
Route::middleware(['auth', 'verified'])->prefix('notificacoes')->name('notifications.')->group(function () {
    Route::get('/', [\App\Http\Controllers\NotificationController::class, 'index'])->name('index');
    Route::get('/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCount'])->name('unread-count');
    Route::post('/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('read');
    Route::post('/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('read-all');
});
