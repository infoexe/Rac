<?php

namespace App\Http\Controllers\Gestao;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\AgeGroup;
use App\Models\Athlete;
use App\Models\AthleteHistory;
use App\Models\Team;
use App\Support\AthleteSheet;
use App\Support\Labels;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AthleteController extends Controller
{
    /** Consulta filtrada, respeitando o perfil (treinador: só as suas equipas). */
    private function query(Request $request)
    {
        $u = $request->user();
        $q = Athlete::with(['team', 'ageGroup'])->visibleTo($u);
        $request->input('arquivo') === '1' ? $q->whereNotNull('archived_at') : $q->whereNull('archived_at');
        if ($s = trim((string) $request->input('q'))) {
            $q->where(fn ($w) => $w->where('full_name', 'like', "%{$s}%")->orWhere('federation_number', 'like', "%{$s}%"));
        }
        foreach (['escalao' => 'age_group_id', 'equipa' => 'team_id', 'posicao' => 'position', 'inscricao' => 'registration_status'] as $param => $col) {
            if ($request->filled($param)) $q->where($col, $request->input($param));
        }
        if ($request->input('exame') === 'expira' && $u->canSeePersonalData()) $q->whereNotNull('medical_exam_until')->where('medical_exam_until', '<=', now()->addDays(30));
        $sort = in_array($request->input('ordem'), ['full_name', 'birth_date', 'registration_status']) ? $request->input('ordem') : 'full_name';
        return $q->orderBy($sort)->orderBy('full_name');
    }

    private function filterOptions(Request $request): array
    {
        $u = $request->user();
        return [
            'groups' => AgeGroup::orderBy('sort_order')->get(),
            'teams' => Team::ordered()->when($u->isCoach(), fn ($q) => $q->whereIn('teams.id', $u->teamIds() ?: [0]))->get(),
        ];
    }

    public function index(Request $request)
    {
        $athletes = $this->query($request)->paginate(25)->withQueryString();
        return view('gestao.atletas.index', ['athletes' => $athletes] + $this->filterOptions($request));
    }

    private function authorizeView(Request $request, Athlete $athlete): void
    {
        abort_unless($request->user()->canSeeTeam($athlete->team_id), 403, 'Este atleta não pertence às suas equipas.');
    }

    public function show(Request $request, Athlete $athlete)
    {
        $this->authorizeView($request, $athlete);
        $athlete->load(['team', 'ageGroup', 'histories']);
        return view('gestao.atletas.show', ['a' => $athlete, 'personal' => $request->user()->canSeePersonalData()]);
    }

    public function photo(Request $request, Athlete $athlete)
    {
        $this->authorizeView($request, $athlete);
        abort_unless($athlete->photo_path && Storage::disk('local')->exists($athlete->photo_path), 404);
        return response()->file(Storage::disk('local')->path($athlete->photo_path), ['Cache-Control' => 'private, max-age=300']);
    }

    public function create(Request $request)
    {
        return view('gestao.atletas.form', ['a' => new Athlete(['registration_status' => 'pendente'])] + $this->filterOptions($request));
    }

    public function edit(Request $request, Athlete $athlete)
    {
        return view('gestao.atletas.form', ['a' => $athlete] + $this->filterOptions($request));
    }

    private function validated(Request $request, ?Athlete $a = null): array
    {
        $v = $request->validate([
            'full_name' => 'required|string|max:150',
            'birth_date' => 'nullable|date|before:today',
            'age_group_id' => 'nullable|exists:age_groups,id',
            'team_id' => 'nullable|exists:teams,id',
            'position' => ['nullable', Rule::in(Labels::POSITIONS)],
            'preferred_foot' => 'nullable|in:direito,esquerdo,ambos',
            'shirt_number' => 'nullable|integer|min:1|max:99',
            'federation_number' => ['nullable', 'string', 'max:40', Rule::unique('athletes')->ignore($a?->id)],
            'registration_status' => ['required', Rule::in(array_keys(Labels::REGISTRATION))],
            'phone' => 'nullable|string|max:40', 'email' => 'nullable|email|max:150',
            'guardian_name' => 'nullable|string|max:150', 'guardian_relation' => 'nullable|string|max:40',
            'guardian_phone' => 'nullable|string|max:40', 'guardian_email' => 'nullable|email|max:150',
            'medical_exam_until' => 'nullable|date',
            'consent_data' => 'boolean', 'consent_photos' => 'boolean', 'consent_date' => 'nullable|date',
            'notes' => 'nullable|string|max:5000',
            'photo' => 'nullable|image|max:4096',
            'remove_photo' => 'boolean',
        ]);
        $v['consent_data'] = $request->boolean('consent_data');
        $v['consent_photos'] = $request->boolean('consent_photos');
        if (($v['consent_data'] || $v['consent_photos']) && empty($v['consent_date'])) $v['consent_date'] = now()->toDateString();
        if (! empty($v['team_id']) && empty($v['age_group_id'])) $v['age_group_id'] = Team::find($v['team_id'])->age_group_id;
        return $v;
    }

    private function savePhoto(Request $request, Athlete $a): void
    {
        if ($request->boolean('remove_photo') && $a->photo_path) { Storage::disk('local')->delete($a->photo_path); $a->photo_path = null; }
        if ($request->hasFile('photo')) {
            if ($a->photo_path) Storage::disk('local')->delete($a->photo_path);
            $a->photo_path = $request->file('photo')->store('atletas', 'local'); // disco privado (storage/app/private)
        }
        $a->save();
    }

    public function store(Request $request)
    {
        $v = $this->validated($request);
        $a = new Athlete(collect($v)->except(['photo', 'remove_photo'])->all());
        $a->created_by = $request->user()->id;
        $a->save();
        $this->savePhoto($request, $a);
        return redirect()->route('gestao.atletas.show', $a)->with('ok', 'Atleta criado.');
    }

    public function update(Request $request, Athlete $athlete)
    {
        $v = $this->validated($request, $athlete);
        $athlete->fill(collect($v)->except(['photo', 'remove_photo'])->all());
        $this->savePhoto($request, $athlete);
        return redirect()->route('gestao.atletas.show', $athlete)->with('ok', 'Dados gravados.');
    }

    public function archive(Athlete $athlete)
    {
        $athlete->archived_at = $athlete->archived_at ? null : now();
        $athlete->save();
        return back()->with('ok', $athlete->archived_at ? 'Atleta arquivado.' : 'Atleta reativado.');
    }

    public function destroy(Athlete $athlete)
    {
        if ($athlete->photo_path) Storage::disk('local')->delete($athlete->photo_path);
        $athlete->delete(); // direito ao apagamento (RGPD)
        return redirect()->route('gestao.atletas.index')->with('ok', 'Atleta e respetivos dados eliminados definitivamente.');
    }

    public function historyStore(Request $request, Athlete $athlete)
    {
        $v = $request->validate(['season' => ['required', 'regex:/^\d{4}\/\d{2}$/'], 'club' => 'required|string|max:150', 'team_name' => 'nullable|string|max:150',
            'games' => 'nullable|integer|min:0', 'goals' => 'nullable|integer|min:0', 'notes' => 'nullable|string|max:1000'],
            ['season.regex' => 'A época deve ter o formato 2025/26.']);
        $athlete->histories()->create($v);
        return back()->with('ok', 'Historial atualizado.');
    }

    public function historyDestroy(AthleteHistory $history)
    {
        $history->delete();
        return back()->with('ok', 'Registo removido do historial.');
    }

    // ---------------- Excel e PDF ----------------
    public function exportExcel(Request $request)
    {
        $personal = $request->user()->canSeePersonalData();
        $rows = $this->query($request)->get();
        $path = tempnam(sys_get_temp_dir(), 'atl').'.xlsx';
        AthleteSheet::write($path, $rows, $personal);
        AccessLog::record('exportar_atletas', ['formato' => 'xlsx', 'registos' => $rows->count(), 'dados_pessoais' => $personal]);
        return response()->download($path, 'atletas-rebordosa-'.now()->format('Y-m-d').'.xlsx')->deleteFileAfterSend();
    }

    public function exportPdf(Request $request)
    {
        $rows = $this->query($request)->get();
        AccessLog::record('exportar_atletas', ['formato' => 'pdf', 'registos' => $rows->count()]);
        return Pdf::loadView('gestao.atletas.pdf', ['athletes' => $rows, 'personal' => $request->user()->canSeePersonalData(), 'filters' => $request->query()])
            ->setPaper('a4', 'landscape')->download('atletas-rebordosa-'.now()->format('Y-m-d').'.pdf');
    }

    public function importForm() { return view('gestao.atletas.import'); }

    public function template()
    {
        $path = tempnam(sys_get_temp_dir(), 'mod').'.xlsx';
        AthleteSheet::template($path);
        return response()->download($path, 'modelo-importacao-atletas.xlsx')->deleteFileAfterSend();
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx|max:10240'], ['file.mimes' => 'O ficheiro tem de ser Excel (.xlsx).']);
        $r = AthleteSheet::import($request->file('file')->getRealPath(), $request->user()->id);
        AccessLog::record('importar_atletas', ['criados' => $r['created'], 'atualizados' => $r['updated'], 'erros' => count($r['errors'])]);
        return redirect()->route('gestao.atletas.importar')->with('ok', "Importação concluída: {$r['created']} criados, {$r['updated']} atualizados.")
            ->with('importErrors', $r['errors']);
    }
}
