# Mapa tecnico do projeto

Este mapa documenta a estrutura atual do Biblia ABS para orientar manutencao, auditoria e proximos incrementos. Ele foi montado a partir do codigo e dos manifestos do projeto, sem alterar banco, containers ou arquitetura.

## Identidade e stack

- Projeto: Biblia ABS.
- Backend: Laravel 13, PHP 8.3.
- Frontend: React, Inertia, TypeScript, Vite.
- Banco de dados: configurado por `.env`; nao ha servico MySQL no `docker-compose.yml`, pois o banco e externo/compartilhado.
- Fila/cache: Redis via Docker.
- IA: cliente OpenAI em `app/Services/OpenAI/OpenAIResponsesClient.php`.
- Tempo real: Laravel Reverb esta previsto no compose, mas permanece comentado.

## Rotas principais

Todas as rotas de produto ficam em `routes/web.php`.

### Acesso publico

| Metodo | Caminho | Nome | Responsabilidade |
| --- | --- | --- | --- |
| `GET` | `/login` | `login` | Tela de login. |
| `POST` | `/login` | `login.store` | Autenticacao. |
| `GET` | `/cadastro` | `register` | Tela de cadastro. |
| `POST` | `/cadastro` | `register.store` | Criacao de usuario. |

### Area autenticada

| Modulo | Rotas | Controllers |
| --- | --- | --- |
| Dashboard | `/` | Closure em `routes/web.php` com `DashboardProps`. |
| Sessao | `POST /logout` | `AuthenticatedSessionController`. |
| Configuracoes | `/configuracoes` | `SettingsController`. |
| Notificacoes | `/notificacoes`, `/notificacoes/ler-todas` | `NotificationsController`. |
| Diario de Cultos | `/diario-cultos`, `/diario-cultos/{entry}` | `WorshipJournalController`. |
| Doutrinas | `/doutrinas-costumes`, `/doutrinas-costumes/perguntar`, `/doutrinas-costumes/ia` | `DoctrineGuideController`, `DoctrineQuestionController`, `DoctrineAiAnswerController`. |
| Curadoria de Doutrinas | `/doutrinas-costumes/curadoria`, `/doutrinas-costumes/curadoria/perguntas` | `DoctrineCurationController`. |
| Biblioteca pessoal | `/favoritos`, `/anotacoes`, `/historico`, `/planos-leitura` | Controllers em `App\Http\Controllers\Bible`. |
| Busca biblica | `/buscar` | `SearchController`. |
| Versiculos | `/versiculos/{verse}/notas`, `/versiculos/{verse}/favorito` | `StoreStudyNoteController`, `ToggleVerseFavoriteController`. |
| Plano de leitura | `/planos-leitura/dias/{day}/concluir` | `CompleteReadingPlanDayController`. |
| Agentes IA | `/ai/responder`, `/ai/respostas/{answer}` | `AnswerQuestionController`, `ShowAnswerController`. |

Comando de inspecao usado:

```bash
docker compose exec -T app php artisan route:list --except-vendor
```

Na ultima inspecao, o Laravel listou 31 rotas de aplicacao.

## Controllers e responsabilidades

- `App\Http\Controllers\Auth`: login, cadastro e logout.
- `App\Http\Controllers\Bible`: busca, favoritos, notas, historico e plano de leitura.
- `App\Http\Controllers\Ai`: disparo e visualizacao das respostas dos agentes biblicos.
- `App\Http\Controllers\Doctrine*`: guia, perguntas, curadoria e respostas com IA sobre doutrinas e costumes.
- `App\Http\Controllers\WorshipJournalController`: CRUD do Diario de Cultos e disparo da geracao de estudo.
- `App\Http\Controllers\NotificationsController`: listagem e leitura das notificacoes do usuario.
- `App\Http\Controllers\SettingsController`: preferencias reais do usuario.

## Models

### Nucleo de usuario

- `User`: autenticacao e relacionamento com dados pessoais.
- `UserSetting`: preferencias do usuario, como referencia inicial e traducao preferida.
- `UserNotification`: notificacoes internas.

### Biblia

- `Book`, `Chapter`, `Verse`, `Translation`: catalogo e texto biblico importado.
- `CrossReference`: referencias cruzadas entre passagens.
- `AiQuestion`, `AiAnswer`, `AgentRun`: perguntas, respostas e execucao dos agentes IA.
- `StudyNote`: notas de estudo por usuario e versiculo.
- `VerseFavorite`: favoritos por usuario.
- `ReadingPlan`, `ReadingPlanDay`: plano de leitura e progresso.
- `WorshipJournalEntry`: registros do Diario de Cultos.

### Doutrinas

- `DoctrineDenomination`: denominacoes.
- `DoctrineTopic`: topicos de doutrina e costumes.
- `DoctrineQuestion`: perguntas curadas.
- `DoctrineComparisonTopic`: temas comparaveis entre denominacoes.
- `DoctrineComparisonPosition`: posicoes por denominacao em cada tema comparado.

## Migrations

| Arquivo | Finalidade |
| --- | --- |
| `0001_01_01_000000_create_users_table.php` | Usuarios e autenticacao. |
| `0001_01_01_000001_create_cache_table.php` | Cache do Laravel. |
| `0001_01_01_000002_create_jobs_table.php` | Fila/database jobs. |
| `2026_05_27_000001_create_bible_catalog_tables.php` | Catalogo biblico: livros, capitulos e traducoes. |
| `2026_05_27_000002_create_bible_verses_table.php` | Versiculos e indices de busca. |
| `2026_05_27_000003_create_bible_study_tables.php` | Recursos de estudo biblico. |
| `2026_05_27_000004_create_ai_study_tables.php` | Perguntas, respostas e agentes IA. |
| `2026_06_01_000001_create_reading_plans_and_favorites_tables.php` | Planos de leitura e favoritos. |
| `2026_06_03_000001_scope_reading_plan_slugs_by_user.php` | Escopo de plano por usuario. |
| `2026_06_03_000002_create_user_settings_table.php` | Preferencias do usuario. |
| `2026_06_16_000001_create_worship_journal_entries_table.php` | Diario de Cultos. |
| `2026_06_24_000001_add_progress_fields_to_worship_journal_entries_table.php` | Progresso/status da geracao de estudo do culto. |
| `2026_07_22_000001_create_user_notifications_table.php` | Notificacoes internas. |
| `2026_07_22_000002_create_doctrine_content_tables.php` | Conteudo curado de doutrinas e comparacoes. |

## Jobs e fila

Jobs assincronos atuais:

- `RunBibleAgents`: executa os agentes biblicos para uma resposta IA.
- `GenerateWorshipJournalStudy`: gera o estudo do Diario de Cultos.

Pontos de disparo:

- `AnswerQuestionController` chama `RunBibleAgents::dispatch($answer->id)`.
- `WorshipJournalController` chama `GenerateWorshipJournalStudy::dispatch($entry->id)` ao criar ou atualizar um registro.

Worker Docker:

```bash
php artisan queue:work --sleep=3 --tries=1 --timeout=360
```

## Policies, gates, events e listeners

- Nao ha diretorios `app/Policies`, `app/Events` ou `app/Listeners` no estado atual.
- Nao foram encontrados usos formais de `Gate::`, `Policy` ou `authorize()` no codigo atual.
- As regras de acesso conhecidas ficam concentradas em controllers, queries escopadas por usuario e testes de feature.
- Se uma proxima fase ampliar permissoes por perfil, o caminho natural e introduzir Policies antes de espalhar regras pelos controllers.

## Services

### Biblia e IA

- `BibleAgentOrchestrator`: coordena agentes biblicos.
- `BibleContextResolver`: resolve contexto para perguntas.
- `DailyVerseResolver` e `AuthDailyPsalmResolver`: versiculos diarios e Salmos dinamicos na autenticacao.
- `ReadingPlanBootstrapper`: cria plano inicial.
- `WorshipJournalStudyGenerator`: monta estudo a partir do Diario de Cultos.
- `BibleJsonImporter` e `BibleUsfxImporter`: importacao de Biblia.
- `BibleReferenceParser` e `BiblePassageLookup`: parse e busca de referencias.
- Agentes em `app/Services/Bible/Agents`: teologo, conexoes biblicas, aplicacao pratica, cronologia e estudos.

### Doutrinas

- `DoctrineGuideRepository`: leitura da base curada.
- `DoctrineQuestionMatcher`: matching de perguntas.
- `DoctrineAiResponder`: resposta IA baseada em conteudo curado.

### Suporte

- `OpenAIResponsesClient`: integracao com OpenAI.
- `UserNotificationService`: criacao de notificacoes.
- `UserSettingsResolver`: preferencias efetivas do usuario.
- `DashboardProps`: montagem dos dados iniciais do dashboard.

## Docker

Arquivo principal: `docker-compose.yml`.

| Servico | Container | Porta host | Responsabilidade |
| --- | --- | --- | --- |
| `app` | `biblia_abs_app` | Nao exposta | PHP-FPM/Laravel. |
| `nginx` | `biblia_abs_nginx` | `8086:80` | Entrada HTTP da aplicacao. |
| `redis` | `biblia_abs_redis` | `6380:6379` | Cache/fila. |
| `queue` | `biblia_abs_queue` | Nao exposta | Worker da fila Laravel. |
| `vite` | `biblia_abs_vite` | `5176:5173` | Dev server do frontend. |
| `reverb` | `biblia_abs_reverb` | `8080:8080` | Opcional, comentado no compose. |

Rede:

- `biblia_abs` usa rede externa `shared_net`.

Volumes:

- `.:/var/www/html` nos servicos Laravel, Nginx, Queue e Vite.
- `./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf` no Nginx.

Observacao operacional:

- O compose nao sobe MySQL. A conexao com banco fica no `.env` e pode apontar para container externo/compartilhado.
- Evite recriar rede, volumes ou banco sem plano de rollback.

## Comandos de bootstrap

Subir ambiente:

```bash
docker compose up -d
```

Verificar containers:

```bash
docker compose ps
```

Instalacao local fora do Docker, quando necessaria:

```bash
composer install
npm install
```

Scripts Composer detectados:

- `composer setup`: instala dependencias, cria `.env`, gera chave, roda migrations e build.
- `composer dev`: sobe servidor, fila, logs e Vite em paralelo.
- `composer test`: limpa config e roda `php artisan test`.

Scripts npm detectados:

- `npm run dev`: Vite em desenvolvimento.
- `npm run build`: build de producao.
- `npm run test:frontend`: Vitest.
- `npm run typecheck`: TypeScript sem emissao.

## Validacao oficial

Fluxo principal documentado no README:

```bash
docker compose ps
docker compose exec -T vite npm run typecheck
docker compose exec -T vite npm run test:frontend
docker compose exec -T vite npm run build
docker compose exec -T app composer test
```

Evidencias da ultima rodada oficial:

- `docs/validations.md`.

## Passo a passo manual no browser

1. Suba os containers:

```bash
docker compose up -d
```

2. Acesse a aplicacao:

```text
http://localhost:8086
```

3. Faca login ou cadastro.

4. Confira os fluxos principais:

- Dashboard e busca biblica em `/`.
- Favoritos em `/favoritos`.
- Anotacoes em `/anotacoes`.
- Historico em `/historico`.
- Planos de leitura em `/planos-leitura`.
- Diario de Cultos em `/diario-cultos`.
- Doutrinas em `/doutrinas-costumes`.
- Configuracoes em `/configuracoes`.
- Notificacoes em `/notificacoes`.

5. Para frontend em modo dev com hot reload, use:

```text
http://localhost:5176
```
