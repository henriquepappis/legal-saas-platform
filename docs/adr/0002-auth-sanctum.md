# ADR 0002: Autenticação via token com Sanctum

## Contexto

O frontend será um SPA (Vue + TypeScript) em outro repositório.

## Decisão

Usar Laravel Sanctum com tokens (`Authorization: Bearer <token>`).

## Consequências

- Simples para consumo por SPA/mobile.
- Revogação de token via endpoint de logout.

