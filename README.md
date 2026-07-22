# Biblia ABS

Biblia ABS e uma aplicacao Laravel + React/Inertia para leitura, estudo e curadoria biblica assistida por IA. O projeto usa Docker como fluxo padrao de execucao local, MySQL externo/compartilhado como banco principal, Redis para filas/cache, Vite para frontend e OpenAI para recursos de agentes.

## Stack

- Backend: Laravel 13, PHP 8.3
- Frontend: React, Inertia, Vite, TypeScript
- Banco: MySQL
- Fila/cache: Redis
- IA: OpenAI Responses API
- Testes backend: PHPUnit via Laravel
- Testes frontend: Vitest + Testing Library
- Containerizacao: Docker Compose

## Modulos atuais

- Autenticacao: login, cadastro e logout.
- Dashboard biblico: busca de passagens, leitura, favoritos, notas, historico e plano de leitura.
- Agentes IA: respostas com agentes de teologia, conexoes biblicas, aplicacao pratica, cronologia e estudos.
- Diario de Cultos: registro de cultos com data, passagem, anotacoes e estudo gerado por IA.
- Doutrinas: guia denominacional, comparacoes, assistente de duvidas e curadoria de perguntas.
- Notificacoes: central de notificacoes por usuario e lembretes de leitura.
- Configuracoes: traducao padrao, passagem inicial, tema e lembretes.

## Docker local

Servicos principais em `docker-compose.yml`:

| Servico | Container | Uso | Porta |
| --- | --- | --- | --- |
| `app` | `biblia_abs_app` | PHP/Laravel | interna `9000` |
| `nginx` | `biblia_abs_nginx` | HTTP local | `8086:80` |
| `redis` | `biblia_abs_redis` | Redis | `6380:6379` |
| `queue` | `biblia_abs_queue` | `php artisan queue:work` | interna |
| `vite` | `biblia_abs_vite` | Vite dev server | `5176:5173` |

O banco MySQL e consumido como servico externo/compartilhado. A rede Docker esperada e `shared_net`, referenciada como rede externa `biblia_abs`.

Reverb esta previsto no compose, mas permanece comentado/opcional.

## Execucao local

Suba os containers:

```bash
docker compose up -d
```

Verifique os servicos:

```bash
docker compose ps
```

Acesse a aplicacao:

```text
http://localhost:8086
```

O Vite fica exposto em:

```text
http://localhost:5176
```

## Fluxo oficial de validacao e build

Antes de fechar uma mudanca, use estes comandos como fluxo principal:

```bash
docker compose ps
npm run typecheck
npm run test:frontend
npm run build
composer test
```

Quando o ambiente local do host nao tiver PHP 8.3 ou Node/npm no `PATH`, rode os equivalentes dentro dos containers:

```bash
docker compose ps
docker compose exec -T vite npm run typecheck
docker compose exec -T vite npm run test:frontend
docker compose exec -T vite npm run build
docker compose exec -T app composer test
```

As evidencias da ultima rodada oficial ficam registradas em [docs/validations.md](docs/validations.md).

O mapa tecnico de rotas, models, migrations, jobs, policies e Docker fica em [docs/project-map.md](docs/project-map.md).

Validacoes parciais usadas durante desenvolvimento podem ser feitas com filtros, por exemplo:

```bash
docker compose exec -T app php artisan test --filter=DoctrineGuideTest
docker compose exec -T vite npm run test:frontend -- DoctrineGuide
```

Esses filtros ajudam no ciclo curto, mas nao substituem o fluxo oficial acima antes de fechar uma entrega.

## Verificacoes complementares

Inspecao de rotas:

```bash
docker compose exec -T app php artisan route:list
```

Formatacao PHP:

```bash
docker compose exec -T app ./vendor/bin/pint --dirty
```

Antes de producao, tambem pode ser util executar:

```bash
docker compose exec -T app composer audit
docker compose exec -T app php artisan route:cache
docker compose exec -T app php artisan route:clear
```

## Scripts npm detectados

Scripts em `package.json`:

| Script | Comando |
| --- | --- |
| `npm run build` | `vite build` |
| `npm run dev` | `vite` |
| `npm run test:frontend` | `vitest run` |
| `npm run typecheck` | `tsc --noEmit` |

## Scripts Composer detectados

Scripts em `composer.json`:

| Script | Uso |
| --- | --- |
| `composer setup` | Bootstrap completo do projeto |
| `composer dev` | Servidor, fila, logs e Vite via concurrently |
| `composer test` | Limpa config e roda `php artisan test` |
| `composer post-autoload-dump` | Ciclo de vida Composer |
| `composer post-update-cmd` | Ciclo de vida Composer |
| `composer post-root-package-install` | Ciclo de vida Composer |
| `composer post-create-project-cmd` | Ciclo de vida Composer |
| `composer pre-package-uninstall` | Ciclo de vida Composer |

Os scripts de ciclo de vida Composer sao registrados aqui como scripts detectados. Eles nao fazem parte da validacao manual rotineira, a menos que uma tarefa especifica exija esse comportamento.

## Banco, migrations e seeds

Rodar migrations:

```bash
docker compose exec -T app php artisan migrate
```

Popular catalogo biblico:

```bash
docker compose exec -T app php artisan db:seed --class=Database\\Seeders\\Bible\\BibleCatalogSeeder
```

Popular conteudo curado de Doutrinas:

```bash
docker compose exec -T app php artisan db:seed --class=Database\\Seeders\\Doctrine\\DoctrineContentSeeder
```

Importar Biblia de fixture/local:

```bash
docker compose exec -T app php artisan bible:import tests/Fixtures/bible/sample-translation.json
```

## Observacoes de operacao

- O worker de fila roda no servico `queue`.
- Recursos de IA dependem de `OPENAI_API_KEY` configurada no `.env`.
- O projeto exige PHP 8.3; executar `php artisan` direto no host com PHP 8.2 pode falhar.
- O build do Vite gera arquivos em `public/build`. Em desenvolvimento, esses artefatos devem ser revisados antes de entrar em commit.

## Rollback de mudancas

Para mudancas de codigo, reverta o commit ou branch correspondente.

Para migrations, use rollback apenas quando o impacto estiver claro:

```bash
docker compose exec -T app php artisan migrate:rollback
```

Nao recrie volumes, redes ou containers criticos sem plano de rollback e confirmacao manual.
