# Code Coverage

Este projeto usa PHPUnit e consegue gerar relatórios de cobertura de código (HTML e Clover XML) quando existir um driver de coverage disponível no PHP (ex.: **Xdebug** ou **PCOV**).

## Rodar coverage

Gerar relatório:

`composer test:coverage`

Saídas geradas:

- `coverage/html/index.html` (relatório navegável)
- `coverage/clover.xml` (útil para CI, Sonar, etc.)

## Problemas comuns

Se aparecer erro parecido com “No code coverage driver available”, habilite um driver de coverage:

- **Xdebug**: execute com `XDEBUG_MODE=coverage` (o script já faz isso).
- **PCOV**: instale/habilite a extensão e rode PHPUnit com ela ativa.

Obs.: o script usa `--do-not-fail-on-warning`, então ele não quebra o comando quando faltar driver (mas você não terá relatório até instalar/habilitar Xdebug/PCOV).
Ele também usa `--do-not-fail-on-phpunit-warning` porque o aviso de “No code coverage driver available” vem do runner do PHPUnit.
