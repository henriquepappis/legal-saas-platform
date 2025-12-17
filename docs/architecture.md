# Arquitetura

## Visão geral

Monólito modular (Laravel) com módulos em `modules/*` e camadas por módulo:

- `Domain` (entidades Eloquent)
- `Application` (actions/jobs)
- `Interfaces/Http` (controllers/requests/resources/routes)
- `Infrastructure` (migrations)

## Multi-tenancy

O tenant é modelado por `tenants` e `users.tenant_id`.

- Os endpoints de Cases/Documents/Audit filtram por `tenant_id` do usuário autenticado.
- `case_id` em Documents só é aceito quando o Case pertence ao mesmo tenant.

## Autenticação e autorização

- Autenticação por token (Laravel Sanctum).
- Autorização por permissões (RBAC):
  - `users` ↔ `roles` ↔ `permissions`
  - Middleware `permission:<slug>` valida `hasPermission()`.

## Auditoria

Middleware global registra requisições para caminhos `/api/*` em `audit_logs`.

Campos principais:
- `tenant_id`, `user_id`, `method`, `path`, `status_code`, `request_id`, `meta`.

## Diagrama (Mermaid)

```mermaid
flowchart LR
  Client[Frontend Vue/TS] -->|Bearer Token| API[Laravel API]
  API --> IdentityAccess[IdentityAccess Module]
  API --> Cases[Cases Module]
  API --> Documents[Documents Module]
  API --> Integrations[Integrations Module]
  API --> Audit[Audit Module]

  IdentityAccess --> DB[(DB)]
  Cases --> DB
  Documents --> DB
  Documents --> Storage[(Local Storage)]
  Integrations --> DB
  Audit --> DB
```

