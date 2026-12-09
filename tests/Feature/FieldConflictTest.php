<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Staff;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Prioridade absoluta: nunca dois registos ativos no mesmo campo ao mesmo tempo. */
class FieldConflictTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Team $a;
    private Team $b;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::create(['name' => 'Admin', 'email' => 'a@t.pt', 'password' => 'Teste12345', 'role' => 'admin']);
        $this->a = Team::create(['name' => 'Sub-13 A']);
        $this->b = Team::create(['name' => 'Sub-15']);
    }

    private function book(array $over = [])
    {
        return $this->actingAs($this->admin)->postJson('/gestao/marcacoes', $over + [
            'kind' => 'treino', 'team_id' => $this->a->id, 'field_id' => 2, 'date' => '2027-01-11', 'start' => '18:00', 'end' => '19:30',
        ]);
    }

    public function test_os_tres_campos_existem_com_a_configuracao_obrigatoria(): void
    {
        $this->assertSame([[1, 'relva'], [2, 'sintetico'], [3, 'sintetico']],
            \App\Models\Field::orderBy('id')->get()->map(fn ($f) => [$f->id, $f->surface])->all());
    }

    public function test_cria_marcacao_em_campo_livre(): void
    {
        $this->book()->assertCreated()->assertJson(['saved' => 1]);
    }

    public function test_bloqueia_sobreposicao_no_mesmo_campo(): void
    {
        $this->book()->assertCreated();
        $this->book(['team_id' => $this->b->id, 'start' => '19:00', 'end' => '20:00'])
            ->assertStatus(409)->assertJsonFragment(['date' => '2027-01-11']);
        $this->assertSame(1, Activity::count());
    }

    public function test_permite_horarios_encostados_e_outros_campos(): void
    {
        $this->book()->assertCreated();
        $this->book(['team_id' => $this->b->id, 'start' => '19:30', 'end' => '21:00'])->assertCreated();
        $this->book(['team_id' => $this->b->id, 'field_id' => 3])->assertCreated();
    }

    public function test_bloqueio_de_campo_impede_marcacoes(): void
    {
        $this->book(['kind' => 'bloqueio', 'team_id' => null, 'title' => 'Manutenção', 'field_id' => 1, 'start' => '09:00', 'end' => '13:00'])->assertCreated();
        $this->book(['field_id' => 1, 'start' => '12:00', 'end' => '13:30'])->assertStatus(409);
    }

    public function test_cancelado_liberta_o_campo_e_reativar_volta_a_validar(): void
    {
        $this->book()->assertCreated();
        $first = Activity::first();
        $this->patchJson("/gestao/marcacoes/{$first->id}/estado", ['status' => 'cancelado'])->assertOk();
        $this->book(['team_id' => $this->b->id])->assertCreated();
        $this->patchJson("/gestao/marcacoes/{$first->id}/estado", ['status' => 'agendado'])->assertStatus(409);
    }

    public function test_mover_para_horario_ocupado_e_recusado(): void
    {
        $this->book()->assertCreated();
        $this->book(['team_id' => $this->b->id, 'field_id' => 3])->assertCreated();
        $moving = Activity::where('field_id', 3)->first();
        $body = $moving->toBoardArray();
        $this->postJson('/gestao/horarios/verificar', ['field_id' => 2, 'date' => '2027-01-11', 'start' => '18:00', 'end' => '19:30', 'exclude_id' => $moving->id])
            ->assertOk()->assertJsonCount(1, 'conflicts');
        $this->putJson("/gestao/marcacoes/{$moving->id}", ['field_id' => 2] + $body)->assertStatus(409);
        $this->putJson("/gestao/marcacoes/{$moving->id}", ['field_id' => 1] + $body)->assertOk();
        $this->assertSame(1, $moving->fresh()->field_id);
    }

    public function test_serie_semanal_com_conflito_pode_ignorar_datas(): void
    {
        $this->book(['date' => '2027-01-18'])->assertCreated();
        $this->book(['team_id' => $this->b->id, 'repeat_until' => '2027-02-01'])->assertStatus(409)->assertJson(['series' => true]);
        $this->book(['team_id' => $this->b->id, 'repeat_until' => '2027-02-01', 'skip_conflicting' => true])
            ->assertCreated()->assertJson(['saved' => 3])->assertJsonPath('skipped.2027-01-18', fn ($v) => count($v) === 1);
    }

    public function test_a_base_de_dados_rejeita_sobreposicoes_mesmo_fora_da_aplicacao(): void
    {
        Activity::create(['kind' => 'treino', 'team_id' => $this->a->id, 'field_id' => 1, 'starts_at' => '2027-01-11 18:00', 'ends_at' => '2027-01-11 19:00']);
        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('CONFLITO_CAMPO');
        Activity::create(['kind' => 'jogo', 'team_id' => $this->b->id, 'field_id' => 1, 'starts_at' => '2027-01-11 18:30', 'ends_at' => '2027-01-11 20:00']);
    }

    public function test_formulario_classico_devolve_erro_de_conflito(): void
    {
        $this->book()->assertCreated();
        $this->actingAs($this->admin)->from('/gestao/marcacoes/nova')->post('/gestao/marcacoes', [
            'kind' => 'jogo', 'team_id' => $this->b->id, 'field_id' => 2, 'date' => '2027-01-11', 'start' => '18:30', 'end' => '20:00', 'status' => 'agendado',
        ])->assertRedirect('/gestao/marcacoes/nova')->assertSessionHasErrors('field_id');
        $this->assertSame(1, Activity::count());
    }

    public function test_hora_de_fim_tem_de_ser_posterior(): void
    {
        $this->book(['start' => '19:00', 'end' => '18:00'])->assertStatus(422);
    }
}
