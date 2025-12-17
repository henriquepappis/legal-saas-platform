# API

## Autenticação

### Login

`POST /api/auth/login`

Exemplo:

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@legal-saas.local","password":"password"}'
```

Resposta (exemplo):

```json
{
  "message": "Login realizado com sucesso",
  "data": {
    "token": "…",
    "user": { "id": 1, "email": "admin@legal-saas.local" }
  }
}
```

Use o token:

```bash
export TOKEN="…"
curl http://localhost:8000/api/auth/me -H "Authorization: Bearer $TOKEN"
```

### Logout

`POST /api/auth/logout`

```bash
curl -X POST http://localhost:8000/api/auth/logout \
  -H "Authorization: Bearer $TOKEN"
```

## Cases

### Listar

`GET /api/cases`

```bash
curl http://localhost:8000/api/cases \
  -H "Authorization: Bearer $TOKEN"
```

### Criar

`POST /api/cases`

```bash
curl -X POST http://localhost:8000/api/cases \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"title":"Processo X","description":"Descrição","status":"open"}'
```

## Documents

### Upload

`POST /api/documents` (multipart/form-data)

```bash
curl -X POST http://localhost:8000/api/documents \
  -H "Authorization: Bearer $TOKEN" \
  -F "file=@./contrato.pdf" \
  -F "title=Contrato" \
  -F "description=Contrato de prestação de serviços"
```

### Download

`GET /api/documents/{id}/download`

```bash
curl -L http://localhost:8000/api/documents/1/download \
  -H "Authorization: Bearer $TOKEN" \
  -o documento.bin
```

## Integrations

### Enfileirar sync de Case

`POST /api/integrations/cases/{caseId}/sync`

```bash
curl -X POST http://localhost:8000/api/integrations/cases/1/sync \
  -H "Authorization: Bearer $TOKEN"
```

## Audit

### Listar logs

`GET /api/audit/logs`

```bash
curl http://localhost:8000/api/audit/logs \
  -H "Authorization: Bearer $TOKEN"
```

Com filtros:

```bash
curl "http://localhost:8000/api/audit/logs?path=/api/cases&per_page=50" \
  -H "Authorization: Bearer $TOKEN"
```

