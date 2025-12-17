# Docker / Deploy (local)

## Rodar com Docker

Subir a API:

`docker compose up --build`

Depois acessar:

- API: `http://localhost:8000`
- Health check: `http://localhost:8000/up`

O container:
- cria `.env` se não existir
- gera `APP_KEY`
- se `DB_CONNECTION=sqlite`, cria o arquivo `database/database.sqlite` se necessário
- roda `migrate --seed` automaticamente

## Observações

- Por padrão, o CORS permite `http://localhost:5173` (Vite). Ajuste via `CORS_ALLOWED_ORIGINS`.
- Rate limit padrão: `API_RATE_LIMIT_PER_MINUTE=60` (config em `config/api.php`).

## Usar Postgres no Docker

O `docker-compose.yml` já inclui um serviço `db` (Postgres). Para usar Postgres na API, crie/ajuste seu `.env` com:

```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=legal_saas
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

E suba normalmente:

`docker compose up --build`
