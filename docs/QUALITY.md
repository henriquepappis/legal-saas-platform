# Qualidade (Lint, Static Analysis, CI)

## Comandos

- Lint/format check (Pint): `composer lint`
- Static analysis (PHPStan + Larastan, nível 8): `composer analyse`
- Testes: `composer test`
- Tudo junto (igual CI): `composer ci`

## CI

O workflow roda em `.github/workflows/ci.yml` e executa:

1. Pint (`composer lint`)
2. PHPStan (`composer analyse`)
3. PHPUnit (`composer test`)

