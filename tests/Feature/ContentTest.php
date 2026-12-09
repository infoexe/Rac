<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_noticia_publicada_aparece_no_site_e_rascunho_nao(): void
    {
        $admin = User::create(['name' => 'A', 'email' => 'a@t.pt', 'password' => 'Teste12345', 'role' => 'admin']);
        $this->actingAs($admin)->post('/gestao/conteudos/noticias', ['title' => 'Vitória importante', 'status' => 'publicado', 'body' => "Parágrafo um.\n\nDois."])->assertRedirect();
        $this->post('/gestao/conteudos/noticias', ['title' => 'Rascunho secreto', 'status' => 'rascunho'])->assertRedirect();
        $this->get('/noticias')->assertSee('Vitória importante')->assertDontSee('Rascunho secreto');
        $this->get('/noticias/'.News::where('title', 'Vitória importante')->value('slug'))->assertOk()->assertSee('Dois.');
    }

    public function test_foto_so_e_publicada_com_direitos_confirmados(): void
    {
        $admin = User::create(['name' => 'A', 'email' => 'a@t.pt', 'password' => 'Teste12345', 'role' => 'admin']);
        $this->actingAs($admin)->post('/gestao/conteudos/galeria', ['type' => 'foto', 'title' => 'Treino', 'published' => '1', 'rights_confirmed' => '0'])
            ->assertSessionHasErrors('rights_confirmed');
        $this->assertSame(0, Media::count());
    }

    public function test_remover_demo_preserva_dados_reais(): void
    {
        $admin = User::create(['name' => 'A', 'email' => 'a@t.pt', 'password' => 'Teste12345', 'role' => 'admin']);
        \App\Models\Team::create(['name' => 'Seniores']);
        \App\Models\Team::create(['name' => '[DEMO] Sub-9', 'is_demo' => true]);
        $this->actingAs($admin)->post('/gestao/sistema/remover-demo', ['confirmacao' => 'REMOVER'])->assertRedirect();
        $this->assertSame(['Seniores'], \App\Models\Team::pluck('name')->all());
    }
}
