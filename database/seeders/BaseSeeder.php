<?php

namespace Database\Seeders;

use App\Models\AgeGroup;
use Illuminate\Database\Seeder;

/** Escalões de referência do futebol português (ajustar à realidade do clube no painel). */
class BaseSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Seniores', 'SEN', 'senior', 19, null], ['Juniores (Sub-19)', 'S19', 'formacao', 17, 18],
            ['Juvenis (Sub-17)', 'S17', 'formacao', 15, 16], ['Iniciados (Sub-15)', 'S15', 'formacao', 13, 14],
            ['Infantis (Sub-13)', 'S13', 'formacao', 11, 12], ['Benjamins (Sub-11)', 'S11', 'formacao', 9, 10],
            ['Traquinas (Sub-9)', 'S9', 'formacao', 7, 8], ['Petizes (Sub-7)', 'S7', 'formacao', 5, 6],
        ];
        foreach ($rows as $i => [$name, $short, $cat, $min, $max]) {
            AgeGroup::updateOrCreate(['name' => $name], ['short_name' => $short, 'category' => $cat, 'min_age' => $min, 'max_age' => $max, 'sort_order' => $i + 1]);
        }
    }
}
