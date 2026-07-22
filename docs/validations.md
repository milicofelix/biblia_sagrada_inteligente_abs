# Evidencias de validacao

Este arquivo registra rodadas oficiais de validacao do projeto Biblia ABS. Ele existe para deixar evidencias persistentes no repositorio quando ferramentas externas de auditoria nao conseguem inferir comandos executados a partir da sessao do terminal.

## 2026-07-22

Ambiente: Docker Compose, containers do projeto Biblia ABS.

Comandos oficiais executados:

| Comando | Resultado | Evidencia resumida |
| --- | --- | --- |
| `docker compose ps` | Passou | Servicos `app`, `nginx`, `queue`, `redis` e `vite` estavam `Up`. |
| `docker compose exec -T vite npm run typecheck` | Passou | `tsc --noEmit` finalizado com codigo 0. |
| `docker compose exec -T vite npm run test:frontend` | Passou | Vitest: 13 arquivos de teste, 35 testes aprovados. |
| `docker compose exec -T vite npm run build` | Passou | Vite gerou `public/build/manifest.json`, CSS e JS de producao. |
| `docker compose exec -T app composer test` | Passou | PHPUnit/Laravel: 65 testes aprovados, 608 assertions. |

Observacoes:

- Os comandos foram executados usando os equivalentes Docker documentados no README.
- O `npm run build` nao deixou alteracoes versionadas pendentes.
- A correcao do teste `AuthShell` foi validada dentro da suite completa de frontend.
