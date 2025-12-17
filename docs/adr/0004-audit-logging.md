# ADR 0004: Auditoria via middleware global

## Contexto

A plataforma precisa registrar ações importantes para rastreabilidade.

## Decisão

Adicionar middleware global que registra chamadas `/api/*` em `audit_logs` com dados de request/response.

## Consequências

- Visibilidade de acessos e alterações (a depender do endpoint).
- Pode aumentar volume de dados; precisa de política de retenção no futuro.

