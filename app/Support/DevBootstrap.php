<?php

namespace App\Support;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Executado antes de `php artisan serve` (só em local, Windows):
 * - na 1.ª vez descarrega o MySQL oficial (zip, sem instalação) para storage/mysql;
 * - arranca-o se estiver parado;
 * - cria a base de dados, corre as migrações e popula-a se estiver vazia.
 */
class DevBootstrap
{
    const MYSQL_ZIP = 'https://cdn.mysql.com/archives/mysql-8.4/mysql-8.4.3-winx64.zip';

    public static function run(OutputInterface $out): void
    {
        if (! config('app.key')) {
            Artisan::call('key:generate', ['--force' => true]);
            $out->writeln('<info>APP_KEY gerada. Pare (Ctrl+C) e volte a correr `php artisan serve`.</info>');
        }

        $c = config('database.connections.'.config('database.default'));
        if (! in_array($c['driver'] ?? null, ['mysql', 'mariadb'])) return;

        if (! self::portOpen($c['host'], (int) $c['port'])) {
            if (PHP_OS_FAMILY !== 'Windows') { $out->writeln('<error>MySQL parado. O arranque automático só existe no Windows.</error>'); return; }
            if (! self::startMysql((int) $c['port'], $out)) return;
            for ($i = 0; $i < 120 && ! self::portOpen($c['host'], (int) $c['port']); $i++) usleep(500_000);
            if (! self::portOpen($c['host'], (int) $c['port'])) { $out->writeln('<error>O MySQL não arrancou em 60 s (ver a janela "MySQL").</error>'); return; }
        }

        $pdo = new \PDO("mysql:host={$c['host']};port={$c['port']}", $c['username'], $c['password']);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$c['database']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        Artisan::call('migrate', ['--force' => true]);
        if (! DB::table('age_groups')->exists()) {
            $out->writeln('<info>Base de dados vazia: a popular…</info>');
            Artisan::call('db:seed', ['--force' => true]);
        }
        if (! file_exists(public_path('storage'))) Artisan::call('storage:link');
        $out->writeln('<info>Base de dados pronta.</info>');
    }

    private static function startMysql(int $port, OutputInterface $out): bool
    {
        $dir = storage_path('mysql');
        $bin = env('DB_SERVER_BIN') ?: $dir.'\server\bin\mysqld.exe';

        if (! is_file($bin)) {
            $out->writeln('<info>A descarregar o MySQL 8.4 (~250 MB, só da primeira vez)…</info>');
            @mkdir($dir, 0777, true);
            $zip = $dir.'\mysql.zip';
            passthru('curl.exe -fL --progress-bar -o "'.$zip.'" '.self::MYSQL_ZIP, $rc);
            if ($rc) { $out->writeln('<error>Falhou o download do MySQL.</error>'); return false; }
            $out->writeln('<info>A extrair…</info>');
            passthru('tar.exe -xf "'.$zip.'" -C "'.$dir.'"', $rc);
            if ($rc) { $out->writeln('<error>Falhou a extração do MySQL.</error>'); return false; }
            rename($dir.'\\'.basename(self::MYSQL_ZIP, '.zip'), $dir.'\server');
            unlink($zip);
        }

        $ini = $dir.'\my.ini';
        $p = fn ($s) => str_replace('\\', '/', $s);
        file_put_contents($ini, "[mysqld]\nbasedir=\"{$p(dirname($bin, 2))}\"\ndatadir=\"{$p($dir.'/data')}\"\nport={$port}\nbind-address=127.0.0.1\n");

        if (! is_dir($dir.'\data')) {
            $out->writeln('<info>A inicializar o MySQL (utilizador root, sem palavra-passe)…</info>');
            exec('"'.$bin.'" --defaults-file="'.$ini.'" --initialize-insecure 2>&1', $o, $rc);
            if ($rc) { $out->writeln('<error>Falhou a inicialização do MySQL:</error>'); $out->writeln($o); return false; }
        }

        $out->writeln('<info>A arrancar o MySQL…</info>');
        pclose(popen('start "MySQL" /MIN "'.$bin.'" --defaults-file="'.$ini.'" --console', 'r'));

        return true;
    }

    private static function portOpen(string $host, int $port): bool
    {
        $s = @fsockopen($host, $port, $e, $m, 0.5);
        if ($s) fclose($s);
        return (bool) $s;
    }
}
