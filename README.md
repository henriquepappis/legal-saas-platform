# Legal SaaS Platform API

API REST em Laravel (arquitetura modular) para uma plataforma jurídica multi-tenant, com autenticação via token (Sanctum), RBAC (roles/permissões), módulos de Processos (Cases), Documentos (upload local), Integrações (job em fila) e Auditoria (audit logs).

## Status

![CI](https://github.com/OWNER/REPO/actions/workflows/ci.yml/badge.svg)

> Ajuste `OWNER/REPO` para o seu repositório no GitHub.

## Requisitos

- PHP `>= 8.2` (recomendado 8.4)
- Composer
- SQLite (para ambiente local simples) ou outro banco (opcional)

## Setup (local)

1. Instalar dependências:
   - `composer install`

2. Criar `.env`:
   - `cp .env.example .env`
   - `php artisan key:generate`

3. Banco/migrations + seed:
   - `php artisan migrate --seed`

4. Rodar servidor:
   - `php artisan serve`

Credenciais seed (demo):
- Email: `admin@legal-saas.local`
- Senha: `password`

## Scripts úteis

- Tudo (lint + analyse + tests): `composer ci`
- Testes: `composer test`
- Lint (Pint): `composer lint`
- Static analysis (PHPStan): `composer analyse`
- Coverage: `composer test:coverage` (requer Xdebug/PCOV)

## Autenticação (Sanctum)

- Login: `POST /api/auth/login` → retorna `token`
- Enviar token: header `Authorization: Bearer <token>`
- Logout: `POST /api/auth/logout`
- Usuário logado: `GET /api/auth/me`

## Módulos e Endpoints

### IdentityAccess
- `POST /api/auth/login`
- `POST /api/auth/logout` (auth)
- `GET /api/auth/me` (auth)

### Cases (Processos)
Rotas protegidas por `auth:sanctum` + permissões:
- `GET /api/cases` (`cases.view`)
- `POST /api/cases` (`cases.create`)
- `GET /api/cases/{caseId}` (`cases.view`)
- `PUT /api/cases/{caseId}` (`cases.update`)
- `DELETE /api/cases/{caseId}` (`cases.delete`)

### Documents (Documentos)
Upload em storage local + vínculo opcional com Cases:
- `GET /api/documents` (`documents.view`)
- `POST /api/documents` (`documents.create`) (multipart com `file`)
- `GET /api/documents/{documentId}` (`documents.view`)
- `GET /api/documents/{documentId}/download` (`documents.view`)
- `DELETE /api/documents/{documentId}` (`documents.delete`)

### Integrations
Job de sincronização (simulado):
- `POST /api/integrations/cases/{caseId}/sync` (`integrations.sync`) → enfileira `SyncCaseUpdatesJob`

### Audit
Auditoria de chamadas `/api/*` + listagem:
- `GET /api/audit/logs` (`audit.view`) (filtros: `action`, `path`, `user_id`, `per_page`)

## Documentação

- API (descrição e exemplos): `docs/api.md`
- OpenAPI/Swagger: `docs/openapi.yaml`
- Arquitetura: `docs/architecture.md`
- ADRs (decisões): `docs/adr/`
- Coverage: `docs/COVERAGE.md`
- Qualidade/CI: `docs/QUALITY.md`

