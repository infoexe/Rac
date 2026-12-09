<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\AgeGroup;
use App\Models\Athlete;
use App\Models\AthleteHistory;
use App\Models\Staff;
use App\Models\Team;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * DADOS DE DEMONSTRAÇÃO — fictícios, marcados com is_demo = true e o prefixo "[DEMO]".
 * Nunca aparecem no website. Remover em Conteúdos → Dados demo (ou: php artisan rac:purge-demo).
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $teamsDef = [
            ['[DEMO] Juniores', 'Juniores (Sub-19)', '#2563eb'], ['[DEMO] Juvenis', 'Juvenis (Sub-17)', '#0891b2'],
            ['[DEMO] Iniciados', 'Iniciados (Sub-15)', '#7c3aed'], ['[DEMO] Infantis A', 'Infantis (Sub-13)', '#db2777'],
            ['[DEMO] Infantis B', 'Infantis (Sub-13)', '#ea580c'], ['[DEMO] Benjamins', 'Benjamins (Sub-11)', '#16a34a'],
            ['[DEMO] Traquinas', 'Traquinas (Sub-9)', '#ca8a04'], ['[DEMO] Petizes', 'Petizes (Sub-7)', '#64748b'],
        ];
        $teams = collect();
        foreach ($teamsDef as [$name, $ag, $color]) {
            $teams[$name] = Team::create(['name' => $name, 'age_group_id' => AgeGroup::where('name', $ag)->value('id'), 'season' => '2026/27',
                'competition' => str_contains($ag, 'Sub-1') && ! str_contains($ag, 'Sub-11') ? '[DEMO] Campeonato distrital' : '[DEMO] Encontros',
                'color' => $color, 'is_demo' => true, 'public_description' => 'Equipa de demonstração.']);
        }
        $senior = Team::where('name', 'Seniores')->where('is_demo', false)->first();
        if ($senior) $teams['Seniores'] = $senior;

        foreach ($teams as $name => $t) {
            $short = str_replace('[DEMO] ', '', $name);
            if ($t->is_demo) {
                $s = Staff::create(['full_name' => "[DEMO] Treinador {$short}", 'qualification' => 'Grau UEFA C (demo)', 'is_demo' => true, 'notes' => 'Registo de demonstração']);
                $t->staff()->attach($s->id, ['role' => 'treinador_principal']);
            }
            if (in_array($short, ['Seniores', 'Juniores', 'Juvenis', 'Iniciados'])) {
                $s = Staff::create(['full_name' => "[DEMO] Adjunto {$short}", 'is_demo' => true, 'notes' => 'Registo de demonstração']);
                $t->staff()->attach($s->id, ['role' => 'treinador_adjunto']);
            }
        }
        $extra = [
            ['[DEMO] Treinador de Guarda-Redes', [['Seniores', 'treinador_gr'], ['[DEMO] Juniores', 'treinador_gr']]],
            ['[DEMO] Preparador Físico', [['Seniores', 'preparador_fisico']]],
            ['[DEMO] Fisioterapeuta', [['Seniores', 'fisioterapeuta']]],
            ['[DEMO] Team Manager Seniores', [['Seniores', 'team_manager']]],
        ];
        foreach ($extra as [$name, $links]) {
            $s = Staff::create(['full_name' => $name, 'is_demo' => true, 'notes' => 'Registo de demonstração']);
            foreach ($links as [$tn, $role]) if (isset($teams[$tn])) $teams[$tn]->staff()->attach($s->id, ['role' => $role]);
        }
        $coord = Staff::create(['full_name' => '[DEMO] Coordenador Técnico da Formação', 'is_demo' => true, 'notes' => 'Registo de demonstração']);
        $coord->ageGroups()->attach(AgeGroup::where('category', 'formacao')->pluck('id'));

        // Atletas fictícios (sem contactos reais)
        $positions = \App\Support\Labels::POSITIONS;
        $regs = ['inscrito', 'inscrito', 'inscrito', 'pendente', 'inscrito', 'suspenso'];
        foreach ($teams as $name => $t) {
            $ag = $t->ageGroup;
            $short = str_replace('[DEMO] ', '', $name);
            for ($n = 1; $n <= 14; $n++) {
                $year = now()->year - ($ag->max_age ?? 25) + ($n % 2);
                $a = new Athlete([
                    'full_name' => sprintf('[DEMO] Atleta %s %02d', $short, $n),
                    'birth_date' => sprintf('%d-%02d-%02d', $year, 1 + ($n * 5) % 12, 1 + ($n * 7) % 28),
                    'age_group_id' => $ag->id, 'team_id' => $t->id, 'position' => $positions[$n % 10], 'shirt_number' => $n,
                    'federation_number' => sprintf('DEMO-%s-%03d-%s', $ag->short_name, $n, substr(md5($name), 0, 4)),
                    'registration_status' => $regs[$n % 6], 'consent_data' => true, 'consent_photos' => $n % 3 !== 0,
                    'consent_date' => now()->subDays($n * 3)->toDateString(),
                    'guardian_name' => $ag->category === 'formacao' ? "[DEMO] Encarregado de educação {$n}" : null,
                    'guardian_relation' => $ag->category === 'formacao' ? ['Mãe', 'Pai', 'Tutor'][$n % 3] : null,
                    'notes' => 'Registo de demonstração',
                ]);
                $a->is_demo = true;
                $a->save();
                if ($n <= 8) AthleteHistory::create(['athlete_id' => $a->id, 'season' => '2025/26', 'team_name' => '[DEMO] Época anterior', 'games' => 10 + $n, 'goals' => $n % 5, 'notes' => 'Histórico de demonstração']);
            }
        }

        // Treinos semanais (6 semanas) — [equipa, dia (1=segunda), início, fim, campo]
        $plan = [
            ['Seniores', 2, '20:00', '21:45', 1], ['Seniores', 4, '20:00', '21:45', 1], ['Seniores', 5, '20:00', '21:30', 2],
            ['[DEMO] Juniores', 1, '19:30', '21:00', 2], ['[DEMO] Juniores', 3, '19:30', '21:00', 2], ['[DEMO] Juniores', 5, '18:30', '20:00', 3],
            ['[DEMO] Juvenis', 1, '19:30', '21:00', 3], ['[DEMO] Juvenis', 3, '19:30', '21:00', 3], ['[DEMO] Juvenis', 4, '19:00', '20:30', 2],
            ['[DEMO] Iniciados', 2, '18:30', '20:00', 2], ['[DEMO] Iniciados', 4, '18:30', '20:00', 3], ['[DEMO] Iniciados', 5, '18:30', '20:00', 1],
            ['[DEMO] Infantis A', 1, '18:00', '19:30', 2], ['[DEMO] Infantis A', 3, '18:00', '19:30', 2],
            ['[DEMO] Infantis B', 1, '18:00', '19:30', 3], ['[DEMO] Infantis B', 3, '18:00', '19:30', 3],
            ['[DEMO] Benjamins', 2, '18:00', '19:15', 3], ['[DEMO] Benjamins', 4, '17:45', '19:00', 2],
            ['[DEMO] Traquinas', 2, '17:30', '18:30', 2], ['[DEMO] Traquinas', 4, '17:30', '18:30', 3],
            ['[DEMO] Petizes', 6, '10:00', '11:00', 3],
        ];
        $monday = CarbonImmutable::now()->startOfWeek();
        foreach ($plan as [$tn, $dow, $s, $e, $field]) {
            $t = $teams[$tn] ?? null;
            if (! $t) continue;
            $series = (string) Str::uuid();
            for ($w = -1; $w <= 4; $w++) {
                $day = $monday->addWeeks($w)->addDays($dow - 1)->format('Y-m-d');
                Activity::create(['kind' => 'treino', 'team_id' => $t->id, 'coach_id' => $t->headCoach()?->id, 'field_id' => $field,
                    'starts_at' => "$day $s", 'ends_at' => "$day $e", 'status' => $day < now()->toDateString() ? 'realizado' : 'agendado',
                    'series_id' => $series, 'is_demo' => true, 'notes' => '[DEMO] Treino de demonstração']);
            }
        }
        // Jogos da formação (fins de semana)
        $games = [
            ['[DEMO] Juniores', 6, '15:00', 2, '[DEMO] Adversário D', 'casa', 0, null, null],
            ['[DEMO] Juniores', 6, '15:00', null, '[DEMO] Adversário E', 'fora', -1, 0, 0],
            ['[DEMO] Juvenis', 6, '17:00', 2, '[DEMO] Adversário F', 'casa', 1, null, null],
            ['[DEMO] Juvenis', 7, '11:00', null, '[DEMO] Adversário G', 'fora', -1, 3, 2],
            ['[DEMO] Iniciados', 6, '11:00', 1, '[DEMO] Adversário H', 'casa', 0, null, null],
            ['[DEMO] Iniciados', 6, '11:00', 1, '[DEMO] Adversário I', 'casa', -1, 1, 2],
            ['[DEMO] Infantis A', 6, '09:30', 2, '[DEMO] Adversário J', 'casa', 0, null, null],
            ['[DEMO] Infantis B', 6, '09:30', 2, '[DEMO] Adversário K', 'casa', 1, null, null],
        ];
        foreach ($games as [$tn, $dow, $h, $field, $opp, $ha, $wk, $gf, $ga]) {
            $t = $teams[$tn];
            $start = $monday->addWeeks($wk)->addDays($dow - 1)->setTimeFromTimeString($h);
            Activity::create(['kind' => 'jogo', 'team_id' => $t->id, 'coach_id' => $t->headCoach()?->id, 'field_id' => $field,
                'location' => $field ? null : '[DEMO] Campo do adversário', 'starts_at' => $start, 'ends_at' => $start->addHours(2),
                'opponent' => $opp, 'competition' => $t->competition, 'home_away' => $ha, 'goals_for' => $gf, 'goals_against' => $ga,
                'status' => $gf !== null ? 'realizado' : 'agendado', 'is_demo' => true, 'notes' => '[DEMO] Jogo de demonstração']);
        }
        $wed = $monday->addDays(2)->format('Y-m-d');
        Activity::create(['kind' => 'bloqueio', 'title' => '[DEMO] Manutenção do relvado', 'field_id' => 1,
            'starts_at' => "$wed 09:00", 'ends_at' => "$wed 13:00", 'is_demo' => true, 'notes' => 'Bloqueio de demonstração']);
    }
}
