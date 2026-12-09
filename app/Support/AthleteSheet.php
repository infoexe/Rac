<?php

namespace App\Support;

use App\Models\AgeGroup;
use App\Models\Athlete;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Reader\XLSX\Reader;
use OpenSpout\Writer\XLSX\Writer;

/** Importação e exportação de atletas em Excel (.xlsx). */
class AthleteSheet
{
    /** Cabeçalho => atributo. Os pessoais só são exportados para quem os pode ver. */
    public const COLUMNS = [
        'Nome completo' => 'full_name', 'Data de nascimento' => 'birth_date', 'Escalão' => 'age_group', 'Equipa' => 'team',
        'Posição' => 'position', 'Pé preferido' => 'preferred_foot', 'Nº camisola' => 'shirt_number', 'Nº federação' => 'federation_number',
        'Estado da inscrição' => 'registration_status', 'Telefone' => 'phone', 'Email' => 'email',
        'Encarregado de educação' => 'guardian_name', 'Parentesco' => 'guardian_relation', 'Telefone EE' => 'guardian_phone', 'Email EE' => 'guardian_email',
        'Exame médico válido até' => 'medical_exam_until', 'Consentimento dados' => 'consent_data', 'Consentimento fotos' => 'consent_photos', 'Notas' => 'notes',
    ];

    public static function columns(bool $personal): array
    {
        return array_filter(self::COLUMNS, fn ($a) => $personal || ! in_array($a, Athlete::PERSONAL));
    }

    public static function value(Athlete $a, string $attr): string|int|null
    {
        return match ($attr) {
            'birth_date', 'medical_exam_until' => $a->{$attr}?->format('d/m/Y'),
            'age_group' => $a->ageGroup?->name,
            'team' => $a->team ? $a->team->shortName() : null,
            'registration_status' => Labels::REGISTRATION[$a->registration_status] ?? $a->registration_status,
            'consent_data', 'consent_photos' => $a->{$attr} ? 'Sim' : 'Não',
            default => $a->{$attr},
        };
    }

    public static function write(string $path, Collection $athletes, bool $personal): void
    {
        $cols = self::columns($personal);
        $w = new Writer();
        $w->openToFile($path);
        $w->addRow(Row::fromValuesWithStyle(array_keys($cols), new Style(fontBold: true, fontColor: 'FFFFFF', backgroundColor: '1E3A8A')));
        foreach ($athletes as $a) $w->addRow(Row::fromValues(array_map(fn ($attr) => self::value($a, $attr), array_values($cols))));
        $w->close();
    }

    public static function template(string $path): void
    {
        $w = new Writer();
        $w->openToFile($path);
        $w->addRow(Row::fromValuesWithStyle(array_keys(self::COLUMNS), new Style(fontBold: true, fontColor: 'FFFFFF', backgroundColor: '1E3A8A')));
        $w->addRow(Row::fromValues(['(apague esta linha) Nome Apelido', '15/03/2014', 'Sub-13 (Infantis)', 'Infantis A', 'Médio centro', 'direito', 8, '', 'inscrito',
            '', '', 'Nome do EE', 'Mãe', '9xxxxxxxx', 'ee@exemplo.pt', '31/08/2027', 'Sim', 'Não', '']));
        $w->close();
    }

    /**
     * Importa um ficheiro. Atualiza por Nº federação (ou nome + data de nascimento) e cria os restantes.
     * @return array{created:int, updated:int, errors:array<int,string>}
     */
    public static function import(string $path, int $userId): array
    {
        $r = new Reader();
        $r->open($path);
        $rows = [];
        foreach ($r->getSheetIterator() as $sheet) { foreach ($sheet->getRowIterator() as $row) $rows[] = $row->toArray(); break; }
        $r->close();
        if (! $rows) return ['created' => 0, 'updated' => 0, 'errors' => ['O ficheiro está vazio.']];

        $header = array_map(fn ($h) => trim((string) $h), array_shift($rows));
        $map = [];
        foreach ($header as $i => $h) if (isset(self::COLUMNS[$h])) $map[$i] = self::COLUMNS[$h];
        if (! in_array('full_name', $map)) return ['created' => 0, 'updated' => 0, 'errors' => ['Falta a coluna "Nome completo". Use o modelo disponibilizado.']];

        $groups = AgeGroup::all()->keyBy(fn ($g) => mb_strtolower($g->name));
        $teams = Team::all()->keyBy(fn ($t) => mb_strtolower($t->shortName()));
        $reg = array_flip(array_map('mb_strtolower', Labels::REGISTRATION));
        $out = ['created' => 0, 'updated' => 0, 'errors' => []];

        DB::transaction(function () use ($rows, $map, $groups, $teams, $reg, $userId, &$out) {
            foreach ($rows as $n => $cells) {
                $line = $n + 2;
                $d = [];
                foreach ($map as $i => $attr) $d[$attr] = isset($cells[$i]) ? (is_string($cells[$i]) ? trim($cells[$i]) : $cells[$i]) : null;
                if (empty($d['full_name']) || str_starts_with((string) $d['full_name'], '(apague')) continue;
                try {
                    $attrs = ['full_name' => $d['full_name']];
                    foreach (['birth_date', 'medical_exam_until'] as $k) if (array_key_exists($k, $d)) $attrs[$k] = self::date($d[$k]);
                    if (array_key_exists('age_group', $d)) {
                        $g = $d['age_group'] ? $groups[mb_strtolower($d['age_group'])] ?? null : null;
                        if ($d['age_group'] && ! $g) throw new \InvalidArgumentException("escalão \"{$d['age_group']}\" não existe");
                        $attrs['age_group_id'] = $g?->id;
                    }
                    if (array_key_exists('team', $d)) {
                        $t = $d['team'] ? $teams[mb_strtolower($d['team'])] ?? null : null;
                        if ($d['team'] && ! $t) throw new \InvalidArgumentException("equipa \"{$d['team']}\" não existe");
                        $attrs['team_id'] = $t?->id;
                        if ($t && empty($attrs['age_group_id'])) $attrs['age_group_id'] = $t->age_group_id;
                    }
                    if (! empty($d['registration_status'])) {
                        $s = mb_strtolower($d['registration_status']);
                        $attrs['registration_status'] = isset(Labels::REGISTRATION[$s]) ? $s : ($reg[$s] ?? throw new \InvalidArgumentException('estado da inscrição inválido'));
                    }
                    foreach (['consent_data', 'consent_photos'] as $k) if (array_key_exists($k, $d)) $attrs[$k] = in_array(mb_strtolower((string) $d[$k]), ['sim', 's', '1', 'true', 'x']);
                    foreach (['position', 'preferred_foot', 'shirt_number', 'federation_number', 'phone', 'email', 'guardian_name', 'guardian_relation', 'guardian_phone', 'guardian_email', 'notes'] as $k)
                        if (array_key_exists($k, $d)) $attrs[$k] = $d[$k] === '' ? null : (string) $d[$k];
                    if (! empty($attrs['email']) && ! filter_var($attrs['email'], FILTER_VALIDATE_EMAIL)) throw new \InvalidArgumentException('email inválido');
                    if (($attrs['consent_data'] ?? false) || ($attrs['consent_photos'] ?? false)) $attrs['consent_date'] ??= now()->toDateString();

                    $existing = ! empty($attrs['federation_number']) ? Athlete::where('federation_number', $attrs['federation_number'])->first()
                        : (! empty($attrs['birth_date']) ? Athlete::where('full_name', $attrs['full_name'])->whereDate('birth_date', $attrs['birth_date'])->first() : null);
                    if ($existing) { $existing->update($attrs); $out['updated']++; }
                    else { $a = new Athlete($attrs); $a->created_by = $userId; $a->save(); $out['created']++; }
                } catch (\Throwable $e) {
                    $out['errors'][] = "Linha {$line}: ".($e instanceof \InvalidArgumentException ? $e->getMessage() : 'dados inválidos');
                }
            }
        });
        return $out;
    }

    private static function date($v): ?string
    {
        if ($v === null || $v === '') return null;
        if ($v instanceof \DateTimeInterface) return $v->format('Y-m-d');
        foreach (['d/m/Y', 'Y-m-d', 'd-m-Y'] as $f) { try { $d = Carbon::createFromFormat('!'.$f, (string) $v); if ($d) return $d->format('Y-m-d'); } catch (\Throwable) {} }
        throw new \InvalidArgumentException("data \"{$v}\" inválida (use DD/MM/AAAA)");
    }
}
