<?php

namespace App\Http\Controllers\Gestao;

use App\Http\Controllers\Controller;
use App\Models\AgeGroup;
use App\Models\Staff;
use App\Models\Team;
use App\Models\TeamStaff;
use App\Support\Labels;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();
        $q = Staff::with(['teams.ageGroup', 'ageGroups', 'user'])->orderByDesc('active')->orderBy('full_name');
        if ($u->isCoach()) $q->whereHas('teams', fn ($t) => $t->whereIn('teams.id', $u->teamIds() ?: [0]));
        if ($request->filled('equipa')) $q->whereHas('teams', fn ($t) => $t->where('teams.id', $request->input('equipa')));
        if ($request->filled('escalao')) $q->where(fn ($w) => $w->whereHas('teams', fn ($t) => $t->where('age_group_id', $request->input('escalao')))
            ->orWhereHas('ageGroups', fn ($g) => $g->where('age_groups.id', $request->input('escalao'))));
        if ($request->filled('funcao')) $q->whereHas('teams', fn ($t) => $t->where('team_staff.role', $request->input('funcao')));
        if ($s = trim((string) $request->input('q'))) $q->where('full_name', 'like', "%{$s}%");
        if (! $request->boolean('inativos')) $q->where('active', true);

        return view('gestao.staff', [
            'staff' => $q->get(),
            'teams' => Team::ordered()->get(),
            'groups' => AgeGroup::orderBy('sort_order')->get(),
            'personal' => $u->canSeePersonalData(),
        ]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'full_name' => 'required|string|max:150', 'email' => 'nullable|email|max:150', 'phone' => 'nullable|string|max:40',
            'qualification' => 'nullable|string|max:150', 'license_number' => 'nullable|string|max:60',
            'notes' => 'nullable|string|max:2000', 'show_on_site' => 'boolean', 'active' => 'boolean', 'photo' => 'nullable|image|max:4096',
        ]) + ['show_on_site' => $request->boolean('show_on_site'), 'active' => $request->boolean('active', true)];
    }

    private function photo(Request $request, Staff $s): void
    {
        if ($request->hasFile('photo')) {
            if ($s->photo_path) Storage::disk('public')->delete($s->photo_path);
            $s->photo_path = $request->file('photo')->store('tecnicos', 'public'); // pode aparecer no site se "mostrar no site"
            $s->save();
        }
    }

    public function store(Request $request)
    {
        $s = Staff::create(collect($this->validated($request))->except('photo')->all());
        $this->photo($request, $s);
        if ($request->filled('team_id') && $request->filled('role')) $this->attach($s, (int) $request->input('team_id'), $request->input('role'));
        return back()->with('ok', 'Técnico adicionado.');
    }

    public function update(Request $request, Staff $staff)
    {
        $staff->update(collect($this->validated($request))->except('photo')->all());
        $this->photo($request, $staff);
        return back()->with('ok', 'Dados do técnico gravados.');
    }

    public function destroy(Staff $staff)
    {
        if ($staff->activities()->exists()) {
            $staff->update(['active' => false]);
            return back()->with('ok', 'O técnico tem marcações associadas: foi desativado em vez de eliminado.');
        }
        $staff->delete();
        return back()->with('ok', 'Técnico eliminado.');
    }

    private function attach(Staff $s, int $teamId, string $role): void
    {
        TeamStaff::firstOrCreate(['team_id' => $teamId, 'staff_id' => $s->id, 'role' => $role]);
    }

    public function assign(Request $request, Staff $staff)
    {
        $v = $request->validate(['team_id' => 'required|exists:teams,id', 'role' => ['required', Rule::in(array_keys(Labels::STAFF_ROLES))]]);
        $this->attach($staff, (int) $v['team_id'], $v['role']);
        return back()->with('ok', 'Função atribuída.');
    }

    public function unassign(Request $request, Staff $staff)
    {
        TeamStaff::where(['team_id' => $request->input('team_id'), 'staff_id' => $staff->id, 'role' => $request->input('role')])->delete();
        return back()->with('ok', 'Função removida.');
    }

    public function coordinate(Request $request, Staff $staff)
    {
        $v = $request->validate(['age_groups' => 'array', 'age_groups.*' => 'exists:age_groups,id']);
        $staff->ageGroups()->sync($v['age_groups'] ?? []);
        return back()->with('ok', 'Escalões coordenados atualizados.');
    }
}
