<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\AgeGroup;
use App\Models\ClubOfficial;
use App\Models\CompetitionEntry;
use App\Models\Field;
use App\Models\HistoryEvent;
use App\Models\Honour;
use App\Models\Media;
use App\Models\News;
use App\Models\ResearchItem;
use App\Models\Sponsor;
use App\Models\Team;
use App\Support\Labels;

/**
 * Site público. Regras: só dados reais (is_demo = false), só estados "confirmado" ou "fonte_unica",
 * nenhum dado pessoal de atletas, fotografias apenas com direitos confirmados.
 */
class SiteController extends Controller
{
    private function games()
    {
        return Activity::with('team')->where('kind', 'jogo')->where('is_demo', false)
            ->whereHas('team', fn ($t) => $t->where('is_demo', false)->where('show_on_site', true));
    }

    private function sponsorQuery()
    {
        return Sponsor::where('is_demo', false)->where('active', true)->whereIn('status', Labels::PUBLIC_STATUSES)->orderBy('sort_order');
    }

    private function publicTeams()
    {
        return Team::ordered()->with('ageGroup')->where('teams.is_demo', false)->where('teams.show_on_site', true)->where('teams.active', true);
    }

    public function home()
    {
        return view('site.home', [
            'next' => $this->games()->where('status', 'agendado')->where('starts_at', '>=', now()->startOfDay())->orderBy('starts_at')->limit(3)->get(),
            'results' => $this->games()->where('status', 'realizado')->orderByDesc('starts_at')->limit(5)->get(),
            'news' => News::where('is_demo', false)->where('status', 'publicado')->where('published_at', '<=', now())->orderByDesc('published_at')->limit(3)->get(),
            'sponsors' => $this->sponsorQuery()->get(),
        ]);
    }

    public function history()
    {
        $pub = fn ($q) => $q->where('published', true)->whereIn('status', Labels::PUBLIC_STATUSES);
        return view('site.historia', [
            'events' => $pub(HistoryEvent::query())->orderBy('sort_order')->orderBy('year')->get(),
            'officials' => $pub(ClubOfficial::query())->orderBy('id')->get(),
            'honours' => $pub(Honour::query())->orderByDesc('season')->get(),
            'competitions' => $pub(CompetitionEntry::query())->orderByDesc('season')->get(),
            'pending' => ResearchItem::where('needs_board_confirmation', true)->count(),
        ]);
    }

    public function news()
    {
        return view('site.noticias', ['news' => News::where('is_demo', false)->where('status', 'publicado')->where('published_at', '<=', now())->orderByDesc('published_at')->paginate(12)]);
    }

    public function article(string $slug)
    {
        $n = News::where('slug', $slug)->where('is_demo', false)->where('status', 'publicado')->where('published_at', '<=', now())->firstOrFail();
        return view('site.noticia', ['n' => $n]);
    }

    public function senior()
    {
        $team = $this->publicTeams()->whereHas('ageGroup', fn ($g) => $g->where('category', 'senior'))->first();
        return view('site.senior', [
            'team' => $team,
            'coaches' => $team ? $team->staff()->where('show_on_site', true)->where('is_demo', false)->get() : collect(),
            'next' => $team ? $this->games()->where('team_id', $team->id)->where('status', 'agendado')->where('starts_at', '>=', now()->startOfDay())->orderBy('starts_at')->get() : collect(),
            'results' => $team ? $this->games()->where('team_id', $team->id)->where('status', 'realizado')->orderByDesc('starts_at')->get() : collect(),
        ]);
    }

    public function youth()
    {
        return view('site.formacao', [
            'groups' => AgeGroup::where('category', 'formacao')->orderBy('sort_order')->get(),
            'teams' => $this->publicTeams()->whereHas('ageGroup', fn ($g) => $g->where('category', 'formacao'))->get(),
        ]);
    }

    public function teams() { return view('site.equipas', ['teams' => $this->publicTeams()->get()]); }

    public function team(Team $team)
    {
        abort_if($team->is_demo || ! $team->show_on_site || ! $team->active, 404);
        return view('site.equipa', [
            'team' => $team->load('ageGroup'),
            'coaches' => $team->staff()->where('show_on_site', true)->where('is_demo', false)->get(),
            'next' => $this->games()->where('team_id', $team->id)->where('status', 'agendado')->where('starts_at', '>=', now()->startOfDay())->orderBy('starts_at')->limit(5)->get(),
        ]);
    }

    public function gallery()
    {
        $items = Media::where('is_demo', false)->where('published', true)->where('rights_confirmed', true)->orderBy('sort_order')->orderByDesc('taken_on')->get();
        return view('site.galeria', ['albums' => $items->groupBy(fn ($m) => $m->album ?: 'Geral')]);
    }

    public function facilities() { return view('site.estadio', ['fields' => Field::orderBy('sort_order')->get()]); }

    public function sponsors() { return view('site.patrocinadores', ['sponsors' => $this->sponsorQuery()->get()->groupBy('tier')]); }

    public function contacts() { return view('site.contactos'); }
}
