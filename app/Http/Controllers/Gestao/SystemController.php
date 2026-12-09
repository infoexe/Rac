<?php

namespace App\Http\Controllers\Gestao;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Support\Maintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SystemController extends Controller
{
    public function index()
    {
        $backups = collect(Storage::disk('local')->files('backups'))->sortDesc()->take(10)
            ->map(fn ($f) => ['name' => basename($f), 'size' => Storage::disk('local')->size($f), 'time' => Storage::disk('local')->lastModified($f)]);
        return view('gestao.sistema', ['demo' => Maintenance::demoCounts(), 'backups' => $backups]);
    }

    public function purgeDemo(Request $request)
    {
        $request->validate(['confirmacao' => 'required|in:REMOVER'], ['confirmacao.in' => 'Escreva REMOVER para confirmar.']);
        $removed = Maintenance::purgeDemo();
        AccessLog::record('remover_dados_demo', $removed);
        return back()->with('ok', 'Dados de demonstração removidos. Os dados reais do clube não foram alterados.');
    }

    public function backup(Request $request)
    {
        if ($request->filled('ficheiro')) {
            $f = 'backups/'.basename($request->input('ficheiro'));
            abort_unless(Storage::disk('local')->exists($f), 404);
        } else {
            $f = Maintenance::backup();
        }
        AccessLog::record('exportar_backup', ['ficheiro' => basename($f)]);
        return Storage::disk('local')->download($f);
    }
}
