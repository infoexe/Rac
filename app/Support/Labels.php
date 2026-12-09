<?php

namespace App\Support;

/** Rótulos em português de Portugal para valores guardados na base de dados. */
class Labels
{
    public const ROLES = [
        'admin' => 'Administrador', 'coordenador' => 'Coordenador', 'treinador' => 'Treinador', 'consulta' => 'Consulta',
    ];
    public const ROLE_DESC = [
        'admin' => 'Acesso total, incluindo utilizadores e conteúdos do site.',
        'coordenador' => 'Formação, atletas, equipas técnicas, jogos e horários.',
        'treinador' => 'Apenas as equipas atribuídas (em Equipas Técnicas).',
        'consulta' => 'Leitura das áreas autorizadas, sem contactos pessoais.',
    ];
    public const STAFF_ROLES = [
        'treinador_principal' => 'Treinador principal', 'treinador_adjunto' => 'Treinador adjunto',
        'treinador_gr' => 'Treinador de guarda-redes', 'coordenador' => 'Coordenador',
        'preparador_fisico' => 'Preparador físico', 'fisioterapeuta' => 'Fisioterapeuta', 'team_manager' => 'Team Manager',
    ];
    public const KINDS = ['treino' => 'Treino', 'jogo' => 'Jogo', 'bloqueio' => 'Bloqueio', 'evento' => 'Evento'];
    public const STATUSES = ['agendado' => 'Agendado', 'realizado' => 'Realizado', 'cancelado' => 'Cancelado'];
    public const REGISTRATION = ['pendente' => 'Pendente', 'inscrito' => 'Inscrito', 'suspenso' => 'Suspenso', 'saiu' => 'Saiu do clube'];
    public const VERIFY = [
        'confirmado' => 'Confirmado', 'fonte_unica' => 'Fonte única', 'por_confirmar' => 'A confirmar pela direção',
        'desatualizado' => 'Desatualizado', 'rejeitado' => 'Rejeitado',
    ];
    public const PUBLIC_STATUSES = ['confirmado', 'fonte_unica'];
    public const POSITIONS = [
        'Guarda-redes', 'Defesa central', 'Lateral direito', 'Lateral esquerdo', 'Médio defensivo',
        'Médio centro', 'Médio ofensivo', 'Extremo direito', 'Extremo esquerdo', 'Ponta de lança',
    ];
    public const TIERS = ['principal' => 'Principal', 'oficial' => 'Oficial', 'parceiro' => 'Parceiro', 'institucional' => 'Institucional'];
    public const EVENTS = [
        'login' => 'Entrada', 'logout' => 'Saída', 'login_falhado' => 'Tentativa de entrada falhada',
        'criar_utilizador' => 'Criou utilizador', 'alterar_utilizador' => 'Alterou utilizador',
        'desativar_utilizador' => 'Desativou utilizador', 'reposicao_palavra_passe' => 'Reposição de palavra-passe',
        'remover_dados_demo' => 'Removeu dados demo', 'exportar_backup' => 'Exportou cópia de segurança',
        'exportar_atletas' => 'Exportou atletas', 'importar_atletas' => 'Importou atletas',
    ];
}
