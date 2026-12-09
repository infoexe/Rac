# Rebordosa Atlético Clube — Site e Plataforma de Gestão

Site oficial e área de gestão desportiva do Rebordosa Atlético Clube, feitos em **Laravel 13 (PHP 8.3)**, **MySQL/MariaDB**, Blade, Alpine.js e Tailwind CSS.

## O que inclui

**Site público** (azul e branco): Início, História, Notícias, Futebol Sénior, Formação, Equipas, Galeria, Estádio e Instalações, Patrocinadores, Contactos e Área Reservada.

**Área de gestão** (`/gestao`), com menu lateral fixo:

1. **Visão Geral**: totais, atividades de hoje, próximos jogos e treinos, ocupação e disponibilidade dos campos, alertas de conflito, atletas por escalão.
2. **Atletas**: ficha completa (foto, dados desportivos, encarregado de educação, inscrição, historial), pesquisa, filtros, arquivo, importação e exportação em Excel, exportação em PDF.
3. **Equipas Técnicas**: treinadores principais e adjuntos, treinadores de guarda-redes, coordenadores, preparadores físicos, fisioterapeutas e team managers, ligados a equipas e escalões.
4. **Jogos e Treinos**: calendário por dia, semana, mês e lista, com filtros.
5. **Gestão de Horários** (prioridade): grelha semanal ou diária com os três campos lado a lado.
6. **Gestão de Utilizadores**: criar contas, atribuir perfis, desativar contas e consultar o registo de acessos.

Também inclui **Equipas e Escalões**, **Conteúdos do site** (gestão de conteúdos sem programação) e **Sistema e cópias** (cópias de segurança e remoção dos dados de demonstração).

## Os três campos e a prevenção de conflitos

A configuração é fixa: **Campo Nº 1 (relva)**, **Campo Nº 2 (sintético)** e **Campo Nº 3 (sintético)**.

Duas marcações ativas nunca podem ocupar o mesmo campo ao mesmo tempo. Isto é garantido em três camadas:

1. **Na interface**: o formulário alerta logo para sobreposições. Ao arrastar e largar, o destino aparece a verde (livre) ou a vermelho (ocupado). Antes de gravar, o servidor volta a confirmar a disponibilidade.
2. **No servidor**: cada gravação corre numa transação com bloqueio do campo, o que evita que dois utilizadores reservem o mesmo horário ao mesmo tempo.
3. **Na base de dados**: os triggers `activities_no_overlap_insert` e `activities_no_overlap_update` rejeitam qualquer sobreposição, mesmo que o pedido não venha da aplicação.

Marcações canceladas libertam o campo. Para reativar uma marcação cancelada, o campo é validado de novo.

Na grelha é possível:
- criar, alterar e cancelar marcações;
- bloquear campos (manutenção ou eventos);
- criar treinos semanais em série, com a opção de saltar as datas em conflito;
- verificar a disponibilidade num horário;
- filtrar por equipa, escalão, treinador e campo.

## Perfis

| Perfil | Acesso |
|---|---|
| Administrador | Tudo, incluindo utilizadores, conteúdos do site, cópias de segurança e dados de demonstração |
| Coordenador | Atletas, equipas técnicas, equipas, jogos, treinos e horários |
| Treinador | Só as equipas a que está atribuído em Equipas Técnicas. Cria e altera treinos dessas equipas e vê apenas os seus atletas |
| Consulta | Só leitura, sem contactos nem dados dos encarregados de educação |

Uma conta de Treinador tem de estar ligada a um técnico registado em Equipas Técnicas.

## Proteção de dados (RGPD) e regras de conteúdo

- As fotografias dos atletas ficam num **disco privado** (`storage/app/private`) e só são servidas a utilizadores autenticados com permissão.
- O site público **nunca** mostra dados de atletas. Não há plantéis nem nomes de jovens.
- A ficha do atleta regista o consentimento para tratamento de dados e para uso de fotografias. Os menores sem consentimento ficam assinalados.
- O Administrador pode eliminar definitivamente um atleta (direito ao apagamento).
- Na galeria, só se publicam fotografias com **direitos e autorizações confirmados**.
- Os conteúdos recolhidos têm **fonte, data de consulta e estado de verificação**: confirmado, fonte única, a confirmar pela direção, desatualizado ou rejeitado. O site só mostra os que estão confirmados ou com fonte única.
- O emblema e as cores oficiais estão marcados **a confirmar pela direção**. O emblema só aparece depois de ser carregado e confirmado em Conteúdos, Identidade do clube.
- Ficam registados no registo de acessos as entradas, as tentativas falhadas, as alterações de utilizadores, as exportações e importações de atletas, as cópias de segurança e a remoção dos dados de demonstração.
- O login tem limite de tentativas. As palavras-passe têm no mínimo 10 caracteres, com letras e números.

## Dados reais e dados de demonstração

- **Dados reais** (pesquisa da Fase 1, em `data/fase1/rebordosa_ac_dados_publicos.json`): história, presidentes, competições, patrocinadores, a equipa sénior, o treinador, os resultados e o calendário 2026/27, e notícias com ligação à fonte original. Os jogos sem hora publicada aparecem como "hora a confirmar".
- **Dados de demonstração**: equipas de formação, técnicos, 126 atletas e 6 semanas de treinos, todos fictícios. Estão marcados com `is_demo` e o prefixo "[DEMO]" e nunca aparecem no site. Para os remover, use *Sistema e cópias → Remover dados demo* ou `php artisan rac:purge-demo`. Para instalar sem eles, defina `SEED_DEMO=false` antes de correr o seed.

## Instalação

Requisitos: PHP 8.3 ou superior (com as extensões `pdo_mysql`, `mbstring`, `zip`, `gd`, `xml` e `intl`), Composer, MySQL 8 ou MariaDB 10.6 ou superior, e Node 20 ou superior (só para compilar os estilos).

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env              # editar DB_*, APP_URL e MAIL_*
php artisan key:generate
php artisan migrate --seed        # cria tabelas, triggers, dados reais (+ demo se SEED_DEMO=true)
php artisan storage:link
npm ci && npm run build           # ou copiar a pasta public/build já compilada
php artisan rac:criar-admin email@clube.pt --nome="Nome"   # pede a palavra-passe
```

**Em produção:**
- defina `APP_ENV=production` e `APP_DEBUG=false`;
- aponte o domínio para a pasta `public/`;
- use HTTPS;
- configure o envio de email (`MAIL_*`), que é necessário para a recuperação de palavras-passe;
- ative o agendador com esta linha no cron:
  ```
  * * * * * cd /caminho/rac && php artisan schedule:run >> /dev/null 2>&1
  ```

**Utilizador da base de dados:** os triggers são criados na migração. Em alojamento partilhado com o binary log ativo, o MySQL pode exigir `log_bin_trust_function_creators=1`, ou que a migração corra com um utilizador com o privilégio `TRIGGER`.

## Cópias de segurança

- Todos os dias às 03:30 é criada uma cópia automática em JSON, em `storage/app/private/backups`. São mantidas as últimas 30 cópias e as palavras-passe não são incluídas.
- Também é possível criar e descarregar uma cópia em *Sistema e cópias*, ou correr `php artisan rac:backup`.
- Recomenda-se ainda um `mysqldump` diário feito pelo alojamento.

## Testes

```bash
# base de dados de teste MySQL/MariaDB "rac_test" (ver phpunit.xml)
php artisan test
```

São 22 testes. Cobrem:
- conflitos de campo (API, formulário, séries, mover, cancelar e reativar, e triggers diretamente na base de dados);
- permissões de cada perfil;
- conta desativada e registo de acessos;
- publicação de notícias;
- direitos de imagem na galeria;
- remoção dos dados de demonstração.

## Estrutura principal

- `database/migrations/2026_12_07_000001_create_club_schema.php`: esquema completo e triggers anti-conflito.
- `app/Services/ActivityService.php`: verificação e gravação de marcações (séries e bloqueio).
- `app/Http/Controllers/Gestao/*`: módulos da área de gestão.
- `app/Http/Controllers/SiteController.php`: site público, com os filtros de publicação.
- `app/Support/ContentTypes.php`: definição das secções editáveis do site.
- `resources/js/schedule-board.js` e `resources/views/gestao/horarios.blade.php`: a grelha dos três campos.
