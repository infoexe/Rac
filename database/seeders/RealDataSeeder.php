<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\AgeGroup;
use App\Models\ClubOfficial;
use App\Models\CompetitionEntry;
use App\Models\HistoryEvent;
use App\Models\News;
use App\Models\ResearchItem;
use App\Models\SiteSetting;
use App\Models\Sponsor;
use App\Models\Staff;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Carrega a informação pública recolhida na Fase 1 (data/fase1/rebordosa_ac_dados_publicos.json).
 * Mantém a fonte, a data de consulta e o estado de verificação de cada valor.
 * Só os estados "confirmado" e "fonte_unica" aparecem no website.
 */
class RealDataSeeder extends Seeder
{
    private const STATUS = [
        'Confirmado' => 'confirmado', 'Fonte única' => 'fonte_unica',
        'Desatualizado, a confirmar' => 'desatualizado', 'A confirmar pela direção' => 'por_confirmar',
    ];

    private array $d;

    private function st(?string $e): string { return self::STATUS[$e ?? ''] ?? 'por_confirmar'; }
    private function url(array $x): ?string { return $x['fontes'][0]['url'] ?? null; }
    private function src(array $x): ?string { return $x['fontes'][0]['nome'] ?? null; }

    private function research(string $topic, string $title, $value, array $entry, ?string $notes = null): void
    {
        $s = $this->st($entry['estado'] ?? null);
        ResearchItem::create([
            'topic' => $topic, 'title' => $title, 'content' => is_array($value) ? implode(', ', $value) : $value,
            'source_name' => $this->src($entry), 'source_url' => $this->url($entry), 'sources' => $entry['fontes'] ?? [],
            'consulted_on' => $entry['fontes'][0]['consultado_em'] ?? $this->d['_meta']['gerado_em'],
            'status' => $s, 'needs_board_confirmation' => $s === 'por_confirmar', 'notes' => $notes ?? ($entry['nota'] ?? null),
        ]);
    }

    public function run(?string $path = null): void
    {
        $this->d = $d = json_decode(file_get_contents($path ?? base_path('data/fase1/rebordosa_ac_dados_publicos.json')), true);

        // --- Informação recolhida (tudo, com fonte e estado) ---
        $h = $d['01_historia'];
        $this->research('historia', 'Resumo', $h['resumo']['valor'], $h['resumo']);
        $this->research('historia', 'Alcunha', $h['alcunha']['valor'], $h['alcunha']);
        $this->research('historia', 'Primeiro campo', $h['primeiro_campo']['valor'], $h['primeiro_campo']);
        $this->research('historia', 'Lacuna: 1966–1990', $h['lacuna'], ['estado' => 'A confirmar pela direção'], 'Depende dos arquivos do clube');
        $f = $d['02_fundacao'];
        $this->research('fundacao', 'Data de fundação', $f['data']['valor'], $f['data']);
        $this->research('fundacao', 'Constituição legal', $f['constituicao_legal']['valor'], $f['constituicao_legal']);
        foreach ($d['03_acontecimentos'] as $a) $this->research('acontecimentos', $a['evento'], $a['data'], $a);
        foreach ($d['04_dirigentes'] as $o) $this->research('dirigentes', "{$o['cargo']}: {$o['nome']}", ($o['inicio'] ?? '?').' – '.($o['fim'] ?? 'atual'), $o);
        $this->research('conquistas', 'Títulos oficiais', 'Nenhum título oficial encontrado em fonte pública', $d['05_conquistas']);
        foreach ($d['06_competicoes'] as $c) $this->research('competicoes', "{$c['epoca']} · {$c['competicao']}", $c['resultado'], $c);
        $e = $d['07_estadio_manuel_moreira'];
        foreach (['localizacao' => 'Localização', 'lotacao' => 'Lotação', 'inauguracao' => 'Inauguração', 'piso' => 'Piso', 'origem_do_nome' => 'Origem do nome'] as $k => $l) {
            $this->research('estadio', $l, $e[$k]['valor'], $e[$k]);
        }
        foreach ($e['obras'] as $ob) $this->research('estadio', 'Obras', $ob['valor'], $ob);
        foreach ($d['08_complexo_azevido']['campos_publicos'] as $cp) $this->research('complexo', 'Campo', $cp['valor'], $cp);
        $this->research('fotografias', 'Fotografias', null, $d['09_fotografias']);
        $this->research('identidade', 'Emblema', null, $d['10_emblema']);
        $this->research('identidade', 'Cores oficiais', $d['11_cores']['valor'], $d['11_cores']);
        foreach ($d['12_patrocinadores'] as $sp) $this->research('patrocinadores', $sp['nome'], $sp['tipo'], $sp);
        foreach ($d['13_equipas_seniores'] as $t) $this->research('equipas', $t['equipa'], "{$t['competicao']} ({$t['epoca']})", $t);
        $this->research('formacao', 'Número de atletas', $d['14_formacao']['atletas']['valor'], $d['14_formacao']['atletas']);
        foreach ($d['15_escaloes'] as $es) $this->research('escaloes', $es['escalao'], null, $es);
        foreach ($d['16_treinadores'] as $tr) $this->research('treinadores', $tr['nome'], "{$tr['funcao']} · {$tr['periodo']}", $tr);
        $ct = $d['19_contactos'];
        foreach (['morada' => 'Morada', 'nif' => 'NIF', 'telefone' => 'Telefone', 'email' => 'Email', 'website' => 'Website',
            'instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn'] as $k => $l) {
            $this->research('contactos', $l, $ct[$k]['valor'], $ct[$k]);
        }
        $this->research('inscricoes', 'Inscrições e captações', null, $d['20_inscricoes_captacoes']);

        // --- Cronologia ---
        foreach ($d['03_acontecimentos'] as $i => $a) {
            $exact = preg_match('/^\d{4}-\d{2}-\d{2}$/', $a['data']);
            HistoryEvent::create([
                'event_date' => $exact ? $a['data'] : null, 'year' => (int) substr($a['data'], 0, 4), 'date_label' => $a['data'],
                'title' => $a['evento'], 'source_name' => $this->src($a), 'source_url' => $this->url($a),
                'status' => $this->st($a['estado']), 'published' => true, 'sort_order' => $i + 1,
            ]);
        }
        foreach ($d['04_dirigentes'] as $o) {
            ClubOfficial::create(['full_name' => $o['nome'], 'role' => $o['cargo'], 'start_label' => $o['inicio'], 'end_label' => $o['fim'],
                'notes' => $o['nota'] ?? null, 'source_url' => $this->url($o), 'status' => $this->st($o['estado']), 'published' => true]);
        }
        foreach ($d['06_competicoes'] as $c) {
            CompetitionEntry::create(['season' => $c['epoca'], 'competition' => $c['competicao'], 'result' => $c['resultado'],
                'source_url' => $this->url($c), 'status' => $this->st($c['estado'])]);
        }
        $tiers = ['Parceiro institucional' => 'institucional', 'Patrocinador' => 'oficial'];
        foreach ($d['12_patrocinadores'] as $i => $sp) {
            $s = $this->st($sp['estado']);
            Sponsor::create(['name' => $sp['nome'], 'tier' => $tiers[$sp['tipo']] ?? 'parceiro',
                'description' => $sp['tipo'].(isset($sp['nota']) ? ' — '.$sp['nota'] : ''), 'source_url' => $this->url($sp),
                'status' => $s, 'active' => in_array($s, ['confirmado', 'fonte_unica']), 'sort_order' => $i + 1]);
        }

        // --- Equipa sénior, treinador, resultados e calendário ---
        $sen = $d['13_equipas_seniores'][0];
        $team = Team::create(['name' => 'Seniores', 'age_group_id' => AgeGroup::where('name', 'Seniores')->value('id'), 'season' => $sen['epoca'],
            'competition' => $sen['competicao'], 'color' => '#1e3a8a', 'public_description' => 'Equipa sénior masculina. Plantel apresentado a 2 de agosto de 2026 na Praça das Comunidades.',
            'show_on_site' => true, 'is_demo' => false]);
        foreach ($d['16_treinadores'] as $tr) {
            $current = str_starts_with(strtolower($tr['periodo']), 'desde');
            $s = Staff::create(['full_name' => $tr['nome'], 'show_on_site' => $current, 'active' => $current,
                'notes' => "{$tr['funcao']} · {$tr['periodo']}. Fonte: ".$this->url($tr).(isset($tr['nota']) ? ' — '.$tr['nota'] : '')]);
            if ($current) $team->staff()->attach($s->id, ['role' => 'treinador_principal']);
        }
        $cal = $d['18_calendario_resultados'];
        $game = function (array $g, bool $played) use ($team) {
            $home = $g['visitado'] === 'Rebordosa';
            $hour = $g['hora'] ?? '15:00';
            $start = Carbon::parse("{$g['data']} {$hour}");
            Activity::create([
                'kind' => 'jogo', 'team_id' => $team->id, 'location' => $home ? 'Estádio Manuel Moreira' : ($g['visitado']),
                'starts_at' => $start, 'ends_at' => $start->copy()->addHours(2),
                'opponent' => $home ? $g['visitante'] : $g['visitado'], 'competition' => $g['competicao'], 'home_away' => $home ? 'casa' : 'fora',
                'goals_for' => $played ? ($home ? $g['golos_visitado'] : $g['golos_visitante']) : null,
                'goals_against' => $played ? ($home ? $g['golos_visitante'] : $g['golos_visitado']) : null,
                'status' => $played ? 'realizado' : 'agendado', 'notes' => $g['nota'] ?? ($played ? 'Hora não publicada nas fontes consultadas' : null),
                'source_url' => $this->url($g), 'time_confirmed' => isset($g['hora']), 'is_demo' => false,
            ]);
        };
        foreach ($cal['resultados'] as $g) $game($g, true);
        foreach ($cal['proximos_jogos'] as $g) $game($g, false);

        // --- Notícias (resumo + ligação para a fonte; não reproduz artigos) ---
        foreach ($d['17_noticias'] as $n) {
            $src = $n['fontes'][0];
            News::create(['title' => $n['titulo'], 'slug' => Str::slug($n['titulo']).'-'.substr($n['data'], 0, 7), 'excerpt' => "Segundo {$src['nome']}.",
                'body' => "Notícia publicada por {$src['nome']}.\n\nLeia o artigo completo na fonte original.", 'status' => 'publicado',
                'published_at' => Carbon::parse($n['data'].' 12:00'), 'source_url' => $src['url']]);
        }

        // --- Definições do site ---
        $settings = [
            'club' => ['name' => $d['_meta']['clube'], 'short_name' => 'Rebordosa AC', 'founded' => $f['data']['valor'], 'location' => 'Rebordosa, Paredes',
                'nickname' => $h['alcunha']['valor'], 'colors' => 'Azul e branco', 'colors_status' => $this->st($d['11_cores']['estado']),
                'crest_path' => null, 'crest_status' => $this->st($d['10_emblema']['estado']), 'nif' => $ct['nif']['valor']],
            'home' => ['hero_title' => 'Rebordosa Atlético Clube',
                'hero_subtitle' => 'Desde 1966, o clube de Rebordosa, Paredes. A disputar o Campeonato de Portugal.',
                'hero_image_path' => null, 'cta_label' => 'Formação', 'cta_href' => '/formacao',
                'highlights' => [['label' => 'Fundação', 'value' => '20 de maio de 1966'], ['label' => 'Competição', 'value' => 'Campeonato de Portugal'],
                    ['label' => 'Casa', 'value' => 'Estádio Manuel Moreira'], ['label' => 'Formação', 'value' => 'Mais de 200 jovens atletas (out. 2025)']]],
            'history' => [
                'intro' => 'O Rebordosa Atlético Clube foi fundado a 20 de maio de 1966, em Rebordosa, concelho de Paredes, e é filiado na Associação de Futebol do Porto.',
                'body' => "Entre 1990/91 e 2011/12 disputou 15 épocas na III Divisão nacional. Em 2021/22 subiu ao Campeonato de Portugal, o quarto escalão do futebol português, onde compete atualmente. Na época 2025/26 terminou em 1.º lugar a fase regular da Série B e chegou ao grupo de subida à Liga 3. Na Taça de Portugal, recebeu o SC Braga em Azevido em 2023 e atingiu os oitavos de final em 2024/25.\n\nA história do clube entre 1966 e 1990 ainda não tem fonte pública e será completada com os arquivos do clube.",
                'nickname_note' => 'Conhecidos como “os marceneiros”.'],
            'facilities' => ['stadium_name' => 'Estádio Manuel Moreira',
                'stadium_text' => 'O Estádio Manuel Moreira fica no Complexo Desportivo de Azevido (Monte de Azevido), em Rebordosa. Em dezembro de 2020 foi inaugurada a primeira fase da nova iluminação e, em agosto de 2023, a requalificação da bancada central, com novas cadeiras, camarotes, sistema de som e ecrã LED.',
                'stadium_pending' => 'Lotação, data de inauguração, piso e origem do nome a confirmar pela direção.',
                'complex_name' => 'Complexo Desportivo de Azevido',
                'complex_text' => 'Além do estádio, o complexo tem um relvado sintético inaugurado em outubro de 2015, com apoio da Câmara Municipal de Paredes, e um segundo sintético dedicado à formação, inaugurado a 5 de outubro de 2025 e financiado pelo Município de Paredes.',
                'fields_note' => 'Para a gestão de treinos e jogos, o clube organiza o complexo em três campos: Campo Nº 1 (relva), Campo Nº 2 (sintético) e Campo Nº 3 (sintético).',
                'photo_path' => null],
            'contacts' => ['address' => $ct['morada']['valor'], 'address_status' => $this->st($ct['morada']['estado']), 'email' => '', 'phone' => '', 'hours' => '',
                'map_embed_url' => '', 'instagram' => 'https://www.instagram.com/rebordosa_ac/', 'facebook' => '', 'linkedin' => '', 'nif' => $ct['nif']['valor']],
            'recruitment' => ['text' => 'As informações sobre inscrições e captações para a época serão publicadas pela coordenação da formação. Entre em contacto com o clube para saber mais.',
                'contact' => '', 'status' => 'por_confirmar'],
        ];
        foreach ($settings as $k => $v) SiteSetting::updateOrCreate(['key' => $k], ['value' => $v]);
    }
}
