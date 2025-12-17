# ADR 0003: Multi-tenancy por `tenant_id`

## Contexto

A plataforma é multi-tenant (escritórios/clientes).

## Decisão

Modelar tenancy via `users.tenant_id` e filtrar consultas de domínio por `tenant_id` do usuário autenticado.

## Consequências

- Simples de implementar e testar.
- Requer disciplina: todas as queries sensíveis precisam aplicar o filtro por tenant.

