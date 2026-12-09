<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Athlete;
use App\Models\Staff;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionsTest extends TestCase
{
    use RefreshDatabase;

    private Team $mine;
    private Team $other;
    private User $coach;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mine = Team::create(['name' => 'Sub-11']);
        $this->other = Team::create(['name' => 'Sub-17']);
        $staff = Staff::create(['full_name' => 'Treinador X']);
        $this->mine->staff()->attach($staff->id, ['role' => 'treinador_principal']);
        $this->coach = User::create(['name' => 'T', 'email' => 't@t.pt', 'password' => 'Teste12345', 'role' => 'treinador', 'staff_id' => $staff->id]);
        Athlete::create(['full_name' => 'Atleta Meu', 'team_id' => $this->mine->id, 'guardian_phone' => '910000000']);
        Athlete::create(['full_name' => 'Atleta Outro', 'team_id' => $this->other->id]);
    }

    private function user(string $role): User
    {
        return User::create(['name' => $role, 'email' => "$role@t.pt", 'password' => 'Teste12345', 'role' => $role]);
    }

    public function test_visitante_e_redirecionado_para_login(): void
    {
        $this->get('/gestao')->assertRedirect('/entrar');
    }

    public function test_treinador_so_ve_atletas_das_suas_equipas(): void
    {
        $this->actingAs($this->coach)->get('/gestao/atletas')->assertSee('Atleta Meu')->assertDontSee('Atleta Outro');
        $other = Athlete::where('full_name', 'Atleta Outro')->first();
        $this->get("/gestao/atletas/{$other->id}")->assertForbidden();
    }

    public function test_treinador_so_marca_treinos_das_suas_equipas(): void
    {
        $base = ['kind' => 'treino', 'field_id' => 2, 'date' => '2027-01-11', 'start' => '18:00', 'end' => '19:00'];
        $this->actingAs($this->coach)->postJson('/gestao/marcacoes', $base + ['team_id' => $this->other->id])->assertForbidden();
        $this->postJson('/gestao/marcacoes', ['team_id' => $this->mine->id, 'kind' => 'jogo'] + $base)->assertForbidden();
        $this->postJson('/gestao/marcacoes', $base + ['team_id' => $this->mine->id])->assertCreated();
        $this->assertSame(1, Activity::count());
    }

    public function test_consulta_nao_ve_contactos_nem_altera(): void
    {
        $u = $this->user('consulta');
        $a = Athlete::where('full_name', 'Atleta Meu')->first();
        $this->actingAs($u)->get("/gestao/atletas/{$a->id}")->assertOk()->assertDontSee('910000000');
        $this->get('/gestao/atletas/novo')->assertForbidden();
        $this->postJson('/gestao/marcacoes', ['kind' => 'treino'])->assertForbidden();
        $this->get('/gestao/utilizadores')->assertForbidden();
    }

    public function test_coordenador_gere_atletas_mas_nao_utilizadores(): void
    {
        $u = $this->user('coordenador');
        $this->actingAs($u)->get('/gestao/atletas/novo')->assertOk();
        $this->get('/gestao/utilizadores')->assertForbidden();
        $this->get('/gestao/conteudos')->assertForbidden();
    }

    public function test_conta_desativada_nao_entra(): void
    {
        $u = $this->user('admin');
        $u->update(['active' => false]);
        $this->post('/entrar', ['email' => $u->email, 'password' => 'Teste12345'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseHas('access_logs', ['event' => 'login_falhado', 'user_id' => $u->id]);
    }

    public function test_login_regista_acesso(): void
    {
        $u = $this->user('admin');
        $this->post('/entrar', ['email' => $u->email, 'password' => 'Teste12345'])->assertRedirect('/gestao');
        $this->assertDatabaseHas('access_logs', ['event' => 'login', 'user_id' => $u->id]);
        $this->assertNotNull($u->fresh()->last_login_at);
    }

    public function test_site_publico_nao_mostra_dados_demo(): void
    {
        Team::create(['name' => '[DEMO] Equipa Ficticia', 'is_demo' => true, 'show_on_site' => true]);
        $this->get('/equipas')->assertOk()->assertDontSee('Ficticia');
    }
}
