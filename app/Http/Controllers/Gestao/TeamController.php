<?php

namespace App\Http\Controllers\Gestao;

use App\Http\Controllers\Controller;
use App\Models\AgeGroup;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();
        $teams = Team::ordered()->with(['ageGroup', 'staff'])->withCount(['athletes' => fn ($q) => $q->whereNull('archived_at')])
            ->when($u->isCoach(), fn ($q) => $q->whereIn('teams.id', $u->teamIds() ?: [0]))->get();
        return view('gestao.equipas', ['teams' => $teams, 'groups' => AgeGroup::orderBy('sort_order')->withCount('teams')->get()]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:100', 'age_group_id' => 'nullable|exists:age_groups,id', 'season' => ['required', 'regex:/^\d{4}\/\d{2}$/'],
            'gender' => 'required|in:masculino,feminino,misto', 'competition' => 'nullable|string|max:150',
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'], 'public_description' => 'nullable|string|max:3000', 'photo' => 'nullable|image|max:6144',
        ], ['season.regex' => 'A época deve ter o formato 2026/27.']) + ['show_on_site' => $request->boolean('show_on_site'), 'active' => $request->boolean('active', true)];
    }

    private function photo(Request $request, Team $t): void
    {
        if (! $request->hasFile('photo')) return;
        if ($t->photo_path) Storage::disk('public')->delete($t->photo_path);
        $t->update(['photo_path' => $request->file('photo')->store('equipas', 'public')]);
    }

    public function store(Request $request)
    {
        $t = Team::create(collect($this->validated($request))->except('photo')->all());
        $this->photo($request, $t);
        return back()->with('ok', 'Equipa criada.');
    }

    public function update(Request $request, Team $team)
    {
        $team->update(collect($this->validated($request))->except('photo')->all());
        $this->photo($request, $team);
        return back()->with('ok', 'Equipa gravada.');
    }

    public function destroy(Team $team)
    {
        if ($team->athletes()->exists() || $team->activities()->exists()) {
            $team->update(['active' => false]);
            return back()->with('ok', 'A equipa tem atletas ou marcações: foi desativada em vez de eliminada.');
        }
        $team->delete();
        return back()->with('ok', 'Equipa eliminada.');
    }

    public function storeGroup(Request $request)
    {
        AgeGroup::create($this->groupData($request));
        return back()->with('ok', 'Escalão criado.');
    }

    public function updateGroup(Request $request, AgeGroup $ageGroup)
    {
        $ageGroup->update($this->groupData($request, $ageGroup));
        return back()->with('ok', 'Escalão gravado.');
    }

    private function groupData(Request $request, ?AgeGroup $g = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:60|unique:age_groups,name'.($g ? ','.$g->id : ''), 'short_name' => 'nullable|string|max:20',
            'category' => 'required|in:formacao,senior', 'min_age' => 'nullable|integer|min:3|max:60', 'max_age' => 'nullable|integer|min:3|max:60',
            'sort_order' => 'nullable|integer',
        ]);
    }
}
