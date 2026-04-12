# Full-stack alignment with `react-structure`

## Repo relationship

- **This repo**: Laravel API + server-rendered or API-only backend (`BaseLaravel`).
- **Sibling**: `react-structure` — React 19 + TanStack Router/Query/Form/Table + fetch client in `src/api/`.

## Feature mapping

| React (`react-structure`) | Laravel (this repo) |
|---------------------------|---------------------|
| `src/features/<name>/api/*.api.ts` | `routes/api.php` + controller methods |
| `src/features/<name>/types/` | Request/Resource DTO shapes (mirror field names) |
| `src/middleware/auth.middleware.ts` | JWT: `POST /api/v1/auth/login`, store `access_token`, send `Authorization: Bearer …` on API calls; refresh via `POST /api/v1/auth/refresh` |
| TanStack Query keys | Stable URLs; avoid redundant query param chaos |

## Workflow

1. Define or update the **JSON contract** first (types + example payload).
2. Implement **backend** (route → controller → Form Request → **service** → **repository** → Resource when needed).
3. Update **frontend** `*.api.ts` and hooks to match — or coordinate in one PR if both repos are versioned together.

## Naming

- Resource names should align with **URL segments** the SPA calls (e.g. `/api/users` ↔ `users.api.ts`).
