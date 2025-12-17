# ADR 0001: Monólito modular

## Contexto

O projeto precisa demonstrar arquitetura e boas práticas em Laravel, mantendo simplicidade de deploy.

## Decisão

Adotar monólito modular com código organizado em `modules/*` e camadas por módulo (Domain/Application/Interfaces/Infrastructure).

## Consequências

- Favorece separação de responsabilidades e evolução por módulos.
- Continua sendo um deploy único (simplicidade).

