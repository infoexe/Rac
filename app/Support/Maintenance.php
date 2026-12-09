<?php

namespace App\Support;

use App\Models;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class Maintenance
{

    public static function demoCounts(): array
    {
        return [
            'Atividades' => Models\Activity::where('is_demo', true)->count(), 'Atletas' => Models\Athlete::where('is_demo', true)->count(),
            'Técnicos' => Models\Staff::where('is_demo', true)->count(), 'Equipas' => Models\Team::where('is_demo', true)->count(),
            'Notícias' => Models\News::where('is_demo', true)->count(), 'Galeria' => Models\Media::where('is_demo', true)->count(),
            'Patrocinadores' => Models\Sponsor::where('is_demo', true)->count(),
        ];
    }

    /** Remove todos os dados de demonstração (os dados reais ficam intactos). */
    public static function purgeDemo(): array
    {
        $before = self::demoCounts();
        DB::transaction(function () {
            $teams = Models\Team::where('is_demo', true)->pluck('id');
            Models\Activity::where('is_demo', true)->orWhereIn('team_id', $teams)->delete();
            foreach (Models\Athlete::where('is_demo', true)->whereNotNull('photo_path')->pluck('photo_path') as $p) Storage::disk('local')->delete($p);
            Models\Athlete::where('is_demo', true)->delete();
            Models\User::whereIn('staff_id', Models\Staff::where('is_demo', true)->pluck('id'))->update(['staff_id' => null]);
            Models\Staff::where('is_demo', true)->delete();
            Models\Team::whereIn('id', $teams)->delete();
            Models\News::where('is_demo', true)->delete();
            Models\Media::where('is_demo', true)->delete();
            Models\Sponsor::where('is_demo', true)->delete();
        });
        return $before;
    }

    /** Cópia de segurança lógica (JSON) de todas as tabelas da aplicação. */
    public static function backup(): string
    {
        $skip = ['migrations', 'sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'password_reset_tokens'];
        $out = ['app' => 'Rebordosa AC — plataforma de gestão', 'created_at' => now()->toIso8601String(), 'tables' => []];
        foreach (Schema::getTableListing(schemaQualified: false) as $table) {
            if (in_array($table, $skip)) continue;
            $out['tables'][$table] = DB::table($table)->get()->map(function ($r) use ($table) {
                if ($table === 'users') { unset($r->password, $r->remember_token); }
                return $r;
            });
        }
        $name = 'backups/rac-backup-'.now()->format('Y-m-d_His').'.json';
        Storage::disk('local')->put($name, json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        // Mantém 30 cópias
        $files = collect(Storage::disk('local')->files('backups'))->sort()->values();
        $files->slice(0, max(0, $files->count() - 30))->each(fn ($f) => Storage::disk('local')->delete($f));
        return $name;
    }
}
