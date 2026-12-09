<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Cria (ou promove) um utilizador administrador.
Artisan::command('rac:criar-admin {email} {--nome=Administrador} {--password=}', function (string $email) {
    $password = $this->option('password') ?: $this->secret('Palavra-passe (mínimo 10 caracteres)');
    if (strlen((string) $password) < 10) { $this->error('A palavra-passe tem de ter pelo menos 10 caracteres.'); return 1; }
    $u = User::updateOrCreate(['email' => strtolower($email)], ['name' => $this->option('nome'), 'password' => $password, 'role' => 'admin', 'active' => true]);
    $this->info("Administrador pronto: {$u->email}");
})->purpose('Criar o primeiro administrador da plataforma');

// Cópia de segurança diária (ver app/Console/Commands/Backup.php)
Schedule::command('rac:backup')->dailyAt('03:30');

Artisan::command('rac:backup', function () {
    $f = \App\Support\Maintenance::backup();
    $this->info("Cópia criada: storage/app/private/{$f}");
})->purpose('Criar cópia de segurança (JSON) das tabelas da aplicação');

Artisan::command('rac:purge-demo {--force}', function () {
    if (! $this->option('force') && ! $this->confirm('Remover todos os dados de demonstração?')) return 1;
    foreach (\App\Support\Maintenance::purgeDemo() as $k => $n) $this->line("{$k}: {$n} removido(s)");
})->purpose('Remover os dados de demonstração');
