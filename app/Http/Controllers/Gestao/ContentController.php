<?php

namespace App\Http\Controllers\Gestao;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\ContentTypes;
use App\Support\Labels;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Conteúdos do site, editáveis sem programação. */
class ContentController extends Controller
{
    private function type(string $type): array
    {
        $all = ContentTypes::all();
        abort_unless(isset($all[$type]), 404);
        return $all[$type] + ['key' => $type];
    }

    public function home()
    {
        $types = collect(ContentTypes::all())->map(fn ($t) => $t + ['count' => $t['model']::count()]);
        $pending = \App\Models\ResearchItem::where('needs_board_confirmation', true)->orWhere('status', 'por_confirmar')->count();
        return view('gestao.conteudos.home', ['types' => $types, 'settings' => ContentTypes::SETTINGS, 'pending' => $pending]);
    }

    public function index(Request $request, string $type)
    {
        $t = $this->type($type);
        $q = $t['model']::query()->orderBy(...$t['order']);
        if ($s = trim((string) $request->input('q'))) $q->where($t['title'], 'like', "%{$s}%");
        if ($request->filled('estado')) $q->where('status', $request->input('estado'));
        return view('gestao.conteudos.index', ['t' => $t, 'items' => $q->paginate(30)->withQueryString()]);
    }

    public function create(string $type)
    {
        $t = $this->type($type);
        return view('gestao.conteudos.form', ['t' => $t, 'item' => new $t['model']]);
    }

    public function edit(string $type, int $id)
    {
        $t = $this->type($type);
        return view('gestao.conteudos.form', ['t' => $t, 'item' => $t['model']::findOrFail($id)]);
    }

    private function rules(array $t): array
    {
        $r = [];
        foreach ($t['fields'] as $f) {
            [$name, , $kind] = $f;
            $opt = $f[3] ?? [];
            $req = ! empty($opt['required']) ? 'required' : 'nullable';
            $r[$name] = match ($kind) {
                'text' => [$req, 'string', 'max:255'], 'textarea', 'richtext' => [$req, 'string', 'max:50000'],
                'date' => [$req, 'date'], 'number' => [$req, 'integer'], 'url' => [$req, 'url', 'max:500'],
                'select' => [$req, Rule::in(array_keys($opt['options']))], 'status' => ['required', Rule::in(array_keys(Labels::VERIFY))],
                'bool' => ['boolean'], 'image' => ['nullable', 'image', 'max:8192'],
            };
        }
        return $r;
    }

    private function fill(Request $request, array $t, $item): void
    {
        $v = $request->validate($this->rules($t));
        foreach ($t['fields'] as $f) {
            [$name, , $kind] = $f;
            if ($kind === 'bool') { $item->{$name} = $request->boolean($name); continue; }
            if ($kind === 'image') {
                if ($request->boolean("remove_{$name}") && $item->{$name}) { Storage::disk('public')->delete($item->{$name}); $item->{$name} = null; }
                if ($request->hasFile($name)) {
                    if ($item->{$name}) Storage::disk('public')->delete($item->{$name});
                    $item->{$name} = $request->file($name)->store($f[3]['folder'] ?? 'conteudos', 'public');
                }
                continue;
            }
            $item->{$name} = $v[$name] ?? null;
        }
        // Regras do clube
        if ($t['key'] === 'galeria' && $item->published && ! $item->rights_confirmed) {
            throw \Illuminate\Validation\ValidationException::withMessages(['rights_confirmed' => 'Só é possível publicar fotografias ou vídeos com direitos de utilização e autorizações confirmados.']);
        }
        if ($t['key'] === 'noticias') {
            if (! $item->slug || $item->isDirty('title')) $item->slug = Str::slug($item->title).'-'.Str::lower(Str::random(4));
            if ($item->status === 'publicado' && ! $item->published_at) $item->published_at = now();
            $item->body ??= '';
        }
    }

    public function store(Request $request, string $type)
    {
        $t = $this->type($type);
        $item = new $t['model'];
        $this->fill($request, $t, $item);
        $item->save();
        return redirect()->route('gestao.conteudos.index', $type)->with('ok', 'Conteúdo criado.');
    }

    public function update(Request $request, string $type, int $id)
    {
        $t = $this->type($type);
        $item = $t['model']::findOrFail($id);
        $this->fill($request, $t, $item);
        $item->save();
        return redirect()->route('gestao.conteudos.index', $type)->with('ok', 'Conteúdo gravado.');
    }

    public function destroy(string $type, int $id)
    {
        $t = $this->type($type);
        $item = $t['model']::findOrFail($id);
        foreach ($t['fields'] as $f) if ($f[2] === 'image' && $item->{$f[0]}) Storage::disk('public')->delete($item->{$f[0]});
        $item->delete();
        return back()->with('ok', 'Conteúdo eliminado.');
    }

    // ---------------- Definições (textos das páginas) ----------------
    public function settings(string $section)
    {
        abort_unless(isset(ContentTypes::SETTINGS[$section]), 404);
        [$label, $fields] = ContentTypes::SETTINGS[$section];
        return view('gestao.conteudos.settings', ['section' => $section, 'label' => $label, 'fields' => $fields, 'values' => SiteSetting::pick($section)]);
    }

    public function saveSettings(Request $request, string $section)
    {
        abort_unless(isset(ContentTypes::SETTINGS[$section]), 404);
        [, $fields] = ContentTypes::SETTINGS[$section];
        $current = SiteSetting::pick($section);
        $rules = [];
        foreach ($fields as $k => [, $kind]) $rules[$k] = match ($kind) {
            'image' => ['nullable', 'image', 'max:8192'], 'status' => ['required', Rule::in(array_keys(Labels::VERIFY))], 'date' => ['nullable', 'date'],
            default => ['nullable', 'string', 'max:50000'],
        };
        $v = $request->validate($rules);
        foreach ($fields as $k => [, $kind]) {
            if ($kind === 'image') {
                if ($request->boolean("remove_{$k}") && ! empty($current[$k])) { Storage::disk('public')->delete($current[$k]); $current[$k] = null; }
                if ($request->hasFile($k)) $current[$k] = $request->file($k)->store('site', 'public');
                continue;
            }
            if ($kind === 'pairs') {
                $current[$k] = collect(preg_split('/\R/', (string) ($v[$k] ?? '')))->map(fn ($l) => array_map('trim', explode('|', $l, 2)))
                    ->filter(fn ($p) => count($p) === 2 && $p[0] !== '')->map(fn ($p) => ['label' => $p[0], 'value' => $p[1]])->values()->all();
                continue;
            }
            $current[$k] = $v[$k] ?? '';
        }
        SiteSetting::updateOrCreate(['key' => $section], ['value' => $current]);
        return back()->with('ok', 'Definições gravadas. As alterações já estão visíveis no site.');
    }
}
