<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan db:seed              → escalões + dados reais da Fase 1 + dados de demonstração
     * SEED_DEMO=false php artisan db:seed → sem dados de demonstração
     */
    public function run(): void
    {
        $this->call([BaseSeeder::class, RealDataSeeder::class]);
        if (filter_var(env('SEED_DEMO', true), FILTER_VALIDATE_BOOLEAN)) {
            $this->call(DemoSeeder::class);
        }
    }
}
