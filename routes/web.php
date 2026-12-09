<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Gestao;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ---------------- Site público ----------------
Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('site.inicio');
    Route::get('/historia', 'history')->name('site.historia');
    Route::get('/noticias', 'news')->name('site.noticias');
    Route::get('/noticias/{slug}', 'article')->name('site.noticia');
    Route::get('/futebol-senior', 'senior')->name('site.senior');
    Route::get('/formacao', 'youth')->name('site.formacao');
    Route::get('/equipas', 'teams')->name('site.equipas');
    Route::get('/equipas/{team}', 'team')->name('site.equipa');
    Route::get('/galeria', 'gallery')->name('site.galeria');
    Route::get('/estadio', 'facilities')->name('site.estadio');
    Route::get('/patrocinadores', 'sponsors')->name('site.patrocinadores');
    Route::get('/contactos', 'contacts')->name('site.contactos');
});

// ---------------- Autenticação ----------------
Route::middleware('guest')->controller(LoginController::class)->group(function () {
    Route::get('/entrar', 'show')->name('login');
    Route::post('/entrar', 'login')->middleware('throttle:20,1');
    Route::get('/recuperar', 'forgot')->name('password.request');
    Route::post('/recuperar', 'sendLink')->middleware('throttle:5,1')->name('password.email');
    Route::get('/repor/{token}', 'resetForm')->name('password.reset');
    Route::post('/repor', 'reset')->name('password.update');
});
Route::post('/sair', [LoginController::class, 'logout'])->middleware('auth')->name('logout');
Route::redirect('/area-reservada', '/gestao');

// ---------------- Área de gestão ----------------
Route::prefix('gestao')->name('gestao.')->middleware(['auth', 'ativo'])->group(function () {
    Route::get('/', [Gestao\DashboardController::class, 'index'])->name('inicio');

    // 5. Gestão de Horários (prioridade): grelha e API
    Route::get('/horarios', [Gestao\ActivityController::class, 'board'])->name('horarios');
    Route::get('/horarios/dados', [Gestao\ActivityController::class, 'data'])->name('horarios.dados');
    Route::post('/horarios/verificar', [Gestao\ActivityController::class, 'check'])->name('horarios.verificar');
    Route::middleware('perfil:admin,coordenador,treinador')->group(function () {
        Route::post('/marcacoes', [Gestao\ActivityController::class, 'store'])->name('marcacoes.store');
        Route::put('/marcacoes/{activity}', [Gestao\ActivityController::class, 'update'])->name('marcacoes.update');
        Route::patch('/marcacoes/{activity}/estado', [Gestao\ActivityController::class, 'status'])->name('marcacoes.estado');
        Route::delete('/marcacoes/{activity}', [Gestao\ActivityController::class, 'destroy'])->name('marcacoes.destroy');
        Route::get('/marcacoes/nova', [Gestao\CalendarController::class, 'create'])->name('marcacoes.create');
        Route::get('/marcacoes/{activity}/editar', [Gestao\CalendarController::class, 'edit'])->name('marcacoes.edit');
    });

    // 4. Jogos e Treinos
    Route::get('/calendario', [Gestao\CalendarController::class, 'index'])->name('calendario');

    // 2. Atletas
    Route::controller(Gestao\AthleteController::class)->prefix('atletas')->name('atletas.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/exportar/excel', 'exportExcel')->name('excel');
        Route::get('/exportar/pdf', 'exportPdf')->name('pdf');
        Route::middleware('perfil:admin,coordenador')->group(function () {
            Route::get('/novo', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/importar', 'importForm')->name('importar');
            Route::post('/importar', 'import');
            Route::get('/importar/modelo', 'template')->name('modelo');
            Route::get('/{athlete}/editar', 'edit')->name('edit');
            Route::put('/{athlete}', 'update')->name('update');
            Route::post('/{athlete}/arquivar', 'archive')->name('arquivar');
            Route::post('/{athlete}/historial', 'historyStore')->name('historial.store');
            Route::delete('/historial/{history}', 'historyDestroy')->name('historial.destroy');
        });
        Route::delete('/{athlete}', 'destroy')->middleware('perfil:admin')->name('destroy');
        Route::get('/{athlete}/foto', 'photo')->name('foto');
        Route::get('/{athlete}', 'show')->name('show');
    });

    // 3. Equipas Técnicas
    Route::controller(Gestao\StaffController::class)->prefix('equipas-tecnicas')->name('staff.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::middleware('perfil:admin,coordenador')->group(function () {
            Route::post('/', 'store')->name('store');
            Route::put('/{staff}', 'update')->name('update');
            Route::delete('/{staff}', 'destroy')->name('destroy');
            Route::post('/{staff}/funcoes', 'assign')->name('assign');
            Route::delete('/{staff}/funcoes', 'unassign')->name('unassign');
            Route::post('/{staff}/escaloes', 'coordinate')->name('coordinate');
        });
    });

    // Equipas e escalões
    Route::controller(Gestao\TeamController::class)->prefix('equipas')->name('equipas.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::middleware('perfil:admin,coordenador')->group(function () {
            Route::post('/', 'store')->name('store');
            Route::put('/{team}', 'update')->name('update');
            Route::delete('/{team}', 'destroy')->name('destroy');
            Route::post('/escaloes', 'storeGroup')->name('escaloes.store');
            Route::put('/escaloes/{ageGroup}', 'updateGroup')->name('escaloes.update');
        });
    });

    // 6. Gestão de Utilizadores
    Route::middleware('perfil:admin')->group(function () {
        Route::controller(Gestao\UserController::class)->prefix('utilizadores')->name('utilizadores.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{user}', 'update')->name('update');
            Route::post('/{user}/estado', 'toggle')->name('toggle');
            Route::post('/{user}/reposicao', 'sendReset')->name('reset');
            Route::get('/registo-acessos', 'log')->name('registo');
        });

        // Conteúdos do site (CMS)
        Route::controller(Gestao\ContentController::class)->prefix('conteudos')->name('conteudos.')->group(function () {
            Route::get('/', 'home')->name('home');
            Route::get('/definicoes/{section}', 'settings')->name('definicoes');
            Route::put('/definicoes/{section}', 'saveSettings');
            Route::get('/{type}', 'index')->name('index');
            Route::get('/{type}/novo', 'create')->name('create');
            Route::post('/{type}', 'store')->name('store');
            Route::get('/{type}/{id}/editar', 'edit')->name('edit');
            Route::put('/{type}/{id}', 'update')->name('update');
            Route::delete('/{type}/{id}', 'destroy')->name('destroy');
        });

        Route::controller(Gestao\SystemController::class)->prefix('sistema')->name('sistema.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/remover-demo', 'purgeDemo')->name('purge');
            Route::get('/backup', 'backup')->name('backup');
        });
    });
});
