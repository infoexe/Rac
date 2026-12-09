<?php

namespace App\Support;

use App\Models;

/**
 * Definição das secções editáveis do site (CMS).
 * Campo: [nome, rótulo, tipo, opções]. Tipos: text, textarea, richtext, date, number, select, bool, url, image, status.
 */
class ContentTypes
{
    public static function all(): array
    {
        $status = ['status', 'Estado de verificação', 'status'];
        return [
            'noticias' => ['label' => 'Notícias', 'model' => Models\News::class, 'order' => ['published_at', 'desc'], 'title' => 'title',
                'list' => ['title' => 'Título', 'status' => 'Estado', 'published_at' => 'Publicação'],
                'fields' => [['title', 'Título', 'text', ['required' => true]], ['excerpt', 'Resumo', 'textarea'], ['body', 'Texto', 'richtext'],
                    ['cover_path', 'Imagem de capa', 'image', ['folder' => 'noticias']], ['status', 'Estado', 'select', ['options' => ['rascunho' => 'Rascunho', 'publicado' => 'Publicado']]],
                    ['published_at', 'Data de publicação', 'date'], ['source_url', 'Fonte (ligação)', 'url']]],
            'galeria' => ['label' => 'Galeria (fotos e vídeos)', 'model' => Models\Media::class, 'order' => ['sort_order', 'asc'], 'title' => 'title',
                'list' => ['title' => 'Título', 'type' => 'Tipo', 'album' => 'Álbum', 'rights_confirmed' => 'Direitos', 'published' => 'Publicado'],
                'fields' => [['type', 'Tipo', 'select', ['options' => ['foto' => 'Fotografia', 'video' => 'Vídeo']]], ['title', 'Título', 'text', ['required' => true]],
                    ['album', 'Álbum', 'text'], ['path', 'Fotografia', 'image', ['folder' => 'galeria']], ['video_url', 'Ligação do vídeo (YouTube/Vimeo)', 'url'],
                    ['taken_on', 'Data', 'date'], ['credits', 'Autor / créditos', 'text'],
                    ['rights_confirmed', 'Tenho autorização / direitos de utilização (e consentimento das pessoas identificáveis, em especial menores)', 'bool'],
                    ['published', 'Publicar no site', 'bool'], ['sort_order', 'Ordem', 'number']]],
            'patrocinadores' => ['label' => 'Patrocinadores', 'model' => Models\Sponsor::class, 'order' => ['sort_order', 'asc'], 'title' => 'name',
                'list' => ['name' => 'Nome', 'tier' => 'Categoria', 'status' => 'Verificação', 'active' => 'Ativo'],
                'fields' => [['name', 'Nome', 'text', ['required' => true]], ['tier', 'Categoria', 'select', ['options' => Labels::TIERS]],
                    ['logo_path', 'Logótipo', 'image', ['folder' => 'patrocinadores']], ['website', 'Website', 'url'], ['description', 'Descrição', 'textarea'],
                    ['source_url', 'Fonte', 'url'], $status, ['active', 'Mostrar no site', 'bool'], ['sort_order', 'Ordem', 'number']]],
            'historia' => ['label' => 'História (cronologia)', 'model' => Models\HistoryEvent::class, 'order' => ['sort_order', 'asc'], 'title' => 'title',
                'list' => ['date_label' => 'Data', 'title' => 'Título', 'status' => 'Verificação', 'published' => 'Publicado'],
                'fields' => [['title', 'Título', 'text', ['required' => true]], ['date_label', 'Data (texto, ex.: 20 mai 1966)', 'text'], ['year', 'Ano', 'number'],
                    ['event_date', 'Data exata', 'date'], ['description', 'Descrição', 'textarea'], ['source_name', 'Nome da fonte', 'text'], ['source_url', 'Fonte (ligação)', 'url'],
                    $status, ['published', 'Publicar', 'bool'], ['sort_order', 'Ordem', 'number']]],
            'dirigentes' => ['label' => 'Presidentes e dirigentes', 'model' => Models\ClubOfficial::class, 'order' => ['id', 'asc'], 'title' => 'full_name',
                'list' => ['full_name' => 'Nome', 'role' => 'Cargo', 'start_label' => 'Início', 'end_label' => 'Fim', 'status' => 'Verificação'],
                'fields' => [['full_name', 'Nome', 'text', ['required' => true]], ['role', 'Cargo', 'text'], ['start_label', 'Início', 'text'], ['end_label', 'Fim', 'text'],
                    ['notes', 'Notas', 'textarea'], ['source_url', 'Fonte', 'url'], $status, ['published', 'Publicar', 'bool']]],
            'palmares' => ['label' => 'Palmarés', 'model' => Models\Honour::class, 'order' => ['season', 'desc'], 'title' => 'achievement',
                'list' => ['season' => 'Época', 'competition' => 'Competição', 'achievement' => 'Conquista', 'status' => 'Verificação'],
                'fields' => [['season', 'Época', 'text'], ['competition', 'Competição', 'text', ['required' => true]], ['achievement', 'Conquista', 'text', ['required' => true]],
                    ['team_label', 'Equipa', 'text'], ['source_url', 'Fonte', 'url'], $status, ['published', 'Publicar', 'bool']]],
            'competicoes' => ['label' => 'Participações em competições', 'model' => Models\CompetitionEntry::class, 'order' => ['season', 'desc'], 'title' => 'competition',
                'list' => ['season' => 'Época', 'competition' => 'Competição', 'result' => 'Resultado', 'status' => 'Verificação'],
                'fields' => [['season', 'Época', 'text', ['required' => true]], ['competition', 'Competição', 'text', ['required' => true]], ['result', 'Resultado', 'text'],
                    ['source_url', 'Fonte', 'url'], $status, ['published', 'Publicar', 'bool']]],
            'pesquisa' => ['label' => 'Dados recolhidos (fontes e verificação)', 'model' => Models\ResearchItem::class, 'order' => ['topic', 'asc'], 'title' => 'title',
                'list' => ['topic' => 'Tema', 'title' => 'Item', 'status' => 'Verificação', 'needs_board_confirmation' => 'Direção', 'consulted_on' => 'Consultado'],
                'fields' => [['topic', 'Tema', 'text', ['required' => true]], ['title', 'Item', 'text', ['required' => true]], ['content', 'Conteúdo', 'textarea'],
                    ['source_name', 'Fonte', 'text'], ['source_url', 'Ligação da fonte', 'url'], ['consulted_on', 'Data de consulta', 'date'], $status,
                    ['needs_board_confirmation', 'Depende de confirmação da direção', 'bool'], ['notes', 'Notas', 'textarea']]],
        ];
    }

    /** Secções das definições do site (JSON em site_settings). */
    public const SETTINGS = [
        'home' => ['Página inicial', ['hero_title' => ['Título principal', 'text'], 'hero_subtitle' => ['Subtítulo', 'textarea'], 'hero_image_path' => ['Imagem de destaque', 'image'],
            'cta_label' => ['Botão: texto', 'text'], 'cta_href' => ['Botão: ligação', 'text'], 'highlights' => ['Destaques (um por linha: Rótulo | Valor)', 'pairs']]],
        'club' => ['Identidade do clube', ['name' => ['Nome', 'text'], 'short_name' => ['Nome curto', 'text'], 'founded' => ['Data de fundação', 'date'], 'location' => ['Localidade', 'text'],
            'nickname' => ['Alcunha', 'text'], 'colors' => ['Cores', 'text'], 'colors_status' => ['Cores: verificação', 'status'],
            'crest_path' => ['Emblema (só com autorização da direção)', 'image'], 'crest_status' => ['Emblema: verificação', 'status'], 'nif' => ['NIF', 'text']]],
        'history' => ['História', ['intro' => ['Introdução', 'textarea'], 'body' => ['Texto', 'richtext'], 'nickname_note' => ['Nota sobre a alcunha', 'text']]],
        'facilities' => ['Estádio e instalações', ['stadium_name' => ['Nome do estádio', 'text'], 'stadium_text' => ['Estádio: texto', 'textarea'], 'stadium_pending' => ['A confirmar', 'textarea'],
            'complex_name' => ['Complexo', 'text'], 'complex_text' => ['Complexo: texto', 'textarea'], 'fields_note' => ['Nota sobre os 3 campos', 'textarea'], 'photo_path' => ['Fotografia', 'image']]],
        'contacts' => ['Contactos', ['address' => ['Morada', 'text'], 'address_status' => ['Morada: verificação', 'status'], 'email' => ['Email', 'text'], 'phone' => ['Telefone', 'text'],
            'hours' => ['Horário da secretaria', 'textarea'], 'map_embed_url' => ['Mapa (URL de incorporação Google Maps/OpenStreetMap)', 'text'],
            'instagram' => ['Instagram', 'text'], 'facebook' => ['Facebook', 'text'], 'linkedin' => ['LinkedIn', 'text'], 'nif' => ['NIF', 'text']]],
        'recruitment' => ['Formação: inscrições e captações', ['text' => ['Texto', 'textarea'], 'contact' => ['Contacto', 'text'], 'status' => ['Verificação', 'status']]],
    ];
}
