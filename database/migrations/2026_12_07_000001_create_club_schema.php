<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Esquema relacional da plataforma do Rebordosa Atlético Clube.
 *
 * Estados de verificação (dados recolhidos publicamente):
 *   confirmado     fonte oficial ou duas fontes independentes
 *   fonte_unica    uma fonte credível
 *   desatualizado  era verdade na data da fonte
 *   por_confirmar  contraditório ou sem fonte — depende da direção
 *   rejeitado
 */
return new class extends Migration
{
    public function up(): void
    {
        // --- Utilizadores: perfil e estado -------------------------------------------------
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('consulta')->after('password'); // admin|coordenador|treinador|consulta
            $t->boolean('active')->default(true)->after('role');
            $t->timestamp('last_login_at')->nullable()->after('active');
        });

        Schema::create('access_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('email')->nullable();
            $t->string('event', 60);
            $t->json('details')->nullable();
            $t->string('ip', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->timestamp('created_at')->useCurrent();
            $t->index(['user_id', 'created_at']);
        });

        // --- Estrutura desportiva ------------------------------------------------------------
        Schema::create('age_groups', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->string('short_name', 20)->nullable();
            $t->string('category', 20)->default('formacao'); // formacao|senior
            $t->unsignedTinyInteger('min_age')->nullable();
            $t->unsignedTinyInteger('max_age')->nullable();
            $t->integer('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('teams', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->foreignId('age_group_id')->nullable()->constrained()->nullOnDelete();
            $t->string('season', 10)->default('2026/27');
            $t->string('gender', 20)->default('masculino');
            $t->string('competition')->nullable();
            $t->string('color', 9)->default('#1d4ed8');
            $t->text('public_description')->nullable();
            $t->string('photo_path')->nullable();
            $t->boolean('show_on_site')->default(true);
            $t->boolean('active')->default(true);
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });

        Schema::create('staff', function (Blueprint $t) {
            $t->id();
            $t->string('full_name');
            $t->string('email')->nullable();
            $t->string('phone', 40)->nullable();
            $t->string('photo_path')->nullable();
            $t->string('qualification')->nullable();
            $t->string('license_number')->nullable();
            $t->boolean('show_on_site')->default(false);
            $t->boolean('active')->default(true);
            $t->text('notes')->nullable();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });

        Schema::table('users', function (Blueprint $t) {
            $t->foreignId('staff_id')->nullable()->after('active')->constrained('staff')->nullOnDelete();
        });

        // Função de cada técnico em cada equipa
        Schema::create('team_staff', function (Blueprint $t) {
            $t->foreignId('team_id')->constrained()->cascadeOnDelete();
            $t->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $t->string('role', 30); // treinador_principal|treinador_adjunto|treinador_gr|coordenador|preparador_fisico|fisioterapeuta|team_manager
            $t->primary(['team_id', 'staff_id', 'role']);
        });

        // Coordenação de escalões
        Schema::create('age_group_staff', function (Blueprint $t) {
            $t->foreignId('age_group_id')->constrained()->cascadeOnDelete();
            $t->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $t->primary(['age_group_id', 'staff_id']);
        });

        // --- Atletas (dados pessoais; inclui menores) -----------------------------------------
        Schema::create('athletes', function (Blueprint $t) {
            $t->id();
            $t->string('full_name');
            $t->date('birth_date')->nullable();
            $t->string('photo_path')->nullable(); // disco privado
            $t->foreignId('age_group_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('team_id')->nullable()->constrained()->nullOnDelete();
            $t->string('position', 40)->nullable();
            $t->string('preferred_foot', 10)->nullable();
            $t->unsignedSmallInteger('shirt_number')->nullable();
            $t->string('federation_number', 40)->nullable()->unique();
            $t->string('phone', 40)->nullable();
            $t->string('email')->nullable();
            $t->string('guardian_name')->nullable();
            $t->string('guardian_relation', 40)->nullable();
            $t->string('guardian_phone', 40)->nullable();
            $t->string('guardian_email')->nullable();
            $t->string('registration_status', 20)->default('pendente'); // pendente|inscrito|suspenso|saiu
            $t->date('medical_exam_until')->nullable();
            $t->boolean('consent_data')->default(false);
            $t->boolean('consent_photos')->default(false);
            $t->date('consent_date')->nullable();
            $t->text('notes')->nullable();
            $t->timestamp('archived_at')->nullable();
            $t->boolean('is_demo')->default(false);
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index('full_name');
        });

        Schema::create('athlete_histories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('athlete_id')->constrained()->cascadeOnDelete();
            $t->string('season', 10);
            $t->string('club')->default('Rebordosa AC');
            $t->string('team_name')->nullable();
            $t->unsignedSmallInteger('games')->nullable();
            $t->unsignedSmallInteger('goals')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        // --- Campos: configuração fixa obrigatória ---------------------------------------------
        Schema::create('fields', function (Blueprint $t) {
            $t->unsignedTinyInteger('id')->primary();
            $t->string('name');
            $t->string('surface', 20); // relva|sintetico
            $t->boolean('active')->default(true);
            $t->integer('sort_order')->default(0);
        });
        DB::table('fields')->insert([
            ['id' => 1, 'name' => 'Campo Nº 1 — Relva', 'surface' => 'relva', 'sort_order' => 1],
            ['id' => 2, 'name' => 'Campo Nº 2 — Sintético', 'surface' => 'sintetico', 'sort_order' => 2],
            ['id' => 3, 'name' => 'Campo Nº 3 — Sintético', 'surface' => 'sintetico', 'sort_order' => 3],
        ]);

        // --- Atividades: treinos, jogos, bloqueios e eventos (fonte única) ---------------------
        Schema::create('activities', function (Blueprint $t) {
            $t->id();
            $t->string('kind', 20); // treino|jogo|bloqueio|evento
            $t->string('title')->nullable();
            $t->foreignId('team_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('coach_id')->nullable()->constrained('staff')->nullOnDelete();
            $t->unsignedTinyInteger('field_id')->nullable();
            $t->foreign('field_id')->references('id')->on('fields');
            $t->string('location')->nullable();
            $t->dateTime('starts_at'); // hora de Lisboa
            $t->dateTime('ends_at');
            $t->string('opponent')->nullable();
            $t->string('competition')->nullable();
            $t->string('home_away', 10)->nullable(); // casa|fora|neutro
            $t->unsignedTinyInteger('goals_for')->nullable();
            $t->unsignedTinyInteger('goals_against')->nullable();
            $t->string('status', 20)->default('agendado'); // agendado|realizado|cancelado
            $t->text('notes')->nullable();
            $t->uuid('series_id')->nullable();
            $t->string('source_url', 500)->nullable();
            $t->boolean('time_confirmed')->default(true);
            $t->boolean('is_demo')->default(false);
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index(['field_id', 'starts_at', 'ends_at']);
            $t->index(['team_id', 'starts_at']);
            $t->index('series_id');
        });

        // PREVENÇÃO DE CONFLITOS ao nível da base de dados (MySQL/MariaDB):
        // impede que dois registos ativos ocupem o mesmo campo em intervalos sobrepostos,
        // mesmo que o pedido não venha da aplicação.
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            foreach (['INSERT', 'UPDATE'] as $op) {
                $name = 'activities_no_overlap_'.strtolower($op);
                $self = $op === 'UPDATE' ? 'AND a.id <> NEW.id' : '';
                DB::unprepared("DROP TRIGGER IF EXISTS {$name}");
                DB::unprepared("
                    CREATE TRIGGER {$name} BEFORE {$op} ON activities FOR EACH ROW
                    BEGIN
                        IF NEW.ends_at <= NEW.starts_at THEN
                            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'HORARIO_INVALIDO';
                        END IF;
                        IF NEW.field_id IS NOT NULL AND NEW.status <> 'cancelado' AND EXISTS (
                            SELECT 1 FROM activities a
                            WHERE a.field_id = NEW.field_id AND a.status <> 'cancelado' {$self}
                              AND a.starts_at < NEW.ends_at AND NEW.starts_at < a.ends_at
                        ) THEN
                            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'CONFLITO_CAMPO';
                        END IF;
                    END
                ");
            }
        }

        // --- Conteúdos do site (CMS) ----------------------------------------------------------
        Schema::create('site_settings', function (Blueprint $t) {
            $t->string('key', 50)->primary();
            $t->json('value');
            $t->timestamps();
        });

        Schema::create('news', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('excerpt')->nullable();
            $t->longText('body')->nullable();
            $t->string('cover_path')->nullable();
            $t->string('status', 20)->default('rascunho'); // rascunho|publicado
            $t->dateTime('published_at')->nullable();
            $t->string('source_url', 500)->nullable();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->index(['status', 'published_at']);
        });

        Schema::create('media', function (Blueprint $t) {
            $t->id();
            $t->string('type', 10)->default('foto'); // foto|video
            $t->string('title');
            $t->string('album')->nullable();
            $t->string('path')->nullable();
            $t->string('video_url', 500)->nullable();
            $t->date('taken_on')->nullable();
            $t->string('credits')->nullable();
            $t->boolean('rights_confirmed')->default(false);
            $t->boolean('published')->default(false);
            $t->integer('sort_order')->default(0);
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });

        Schema::create('sponsors', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('tier', 20)->default('parceiro'); // principal|oficial|parceiro|institucional
            $t->string('logo_path')->nullable();
            $t->string('website', 500)->nullable();
            $t->text('description')->nullable();
            $t->string('source_url', 500)->nullable();
            $t->string('status', 20)->default('confirmado');
            $t->boolean('active')->default(true);
            $t->integer('sort_order')->default(0);
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });

        Schema::create('history_events', function (Blueprint $t) {
            $t->id();
            $t->date('event_date')->nullable();
            $t->smallInteger('year')->nullable();
            $t->string('date_label', 40)->nullable();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('source_name')->nullable();
            $t->string('source_url', 500)->nullable();
            $t->string('status', 20)->default('por_confirmar');
            $t->boolean('published')->default(true);
            $t->integer('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('club_officials', function (Blueprint $t) {
            $t->id();
            $t->string('full_name');
            $t->string('role')->default('Presidente');
            $t->string('start_label', 20)->nullable();
            $t->string('end_label', 20)->nullable();
            $t->text('notes')->nullable();
            $t->string('source_url', 500)->nullable();
            $t->string('status', 20)->default('por_confirmar');
            $t->boolean('published')->default(true);
            $t->timestamps();
        });

        Schema::create('honours', function (Blueprint $t) {
            $t->id();
            $t->string('season', 20)->nullable();
            $t->string('competition');
            $t->string('achievement');
            $t->string('team_label')->nullable();
            $t->string('source_url', 500)->nullable();
            $t->string('status', 20)->default('por_confirmar');
            $t->boolean('published')->default(true);
            $t->timestamps();
        });

        Schema::create('competition_entries', function (Blueprint $t) {
            $t->id();
            $t->string('season', 20);
            $t->string('competition');
            $t->string('result')->nullable();
            $t->string('source_url', 500)->nullable();
            $t->string('status', 20)->default('por_confirmar');
            $t->boolean('published')->default(true);
            $t->timestamps();
        });

        // Informação recolhida na pesquisa (Fase 1), com fonte e data de consulta
        Schema::create('research_items', function (Blueprint $t) {
            $t->id();
            $t->string('topic', 40);
            $t->string('title');
            $t->text('content')->nullable();
            $t->string('source_name')->nullable();
            $t->string('source_url', 500)->nullable();
            $t->json('sources')->nullable();
            $t->date('consulted_on')->nullable();
            $t->string('status', 20)->default('por_confirmar');
            $t->boolean('needs_board_confirmation')->default(false);
            $t->text('notes')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::unprepared('DROP TRIGGER IF EXISTS activities_no_overlap_insert');
            DB::unprepared('DROP TRIGGER IF EXISTS activities_no_overlap_update');
        }
        foreach (['research_items', 'competition_entries', 'honours', 'club_officials', 'history_events', 'sponsors', 'media', 'news',
            'site_settings', 'activities', 'fields', 'athlete_histories', 'athletes', 'age_group_staff', 'team_staff'] as $t) {
            Schema::dropIfExists($t);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropConstrainedForeignId('staff_id'));
        Schema::dropIfExists('staff');
        Schema::dropIfExists('teams');
        Schema::dropIfExists('age_groups');
        Schema::dropIfExists('access_logs');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'active', 'last_login_at']));
    }
};
