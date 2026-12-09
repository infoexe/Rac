@php $c = ['inscrito' => 'bg-emerald-100 text-emerald-800', 'pendente' => 'bg-amber-100 text-amber-800', 'suspenso' => 'bg-red-100 text-red-700', 'saiu' => 'bg-slate-100 text-slate-600'][$s] ?? 'bg-slate-100'; @endphp
<span class="badge {{ $c }}">{{ \App\Support\Labels::REGISTRATION[$s] ?? $s }}</span>
