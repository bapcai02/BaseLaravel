---
name: laravel-react-fullstack
description: Aligns Laravel 12 API work in BaseLaravel with the sibling react-structure SPA (TanStack Query, native fetch, Bearer auth). Use when adding or changing API endpoints, JSON responses, auth, pagination, or when the user mentions react-structure, full-stack sync, or frontend types and *.api.ts files.
---

# Laravel + react-structure full-stack

## When to use

- User works in **BaseLaravel** and mentions **react-structure**, **SPA**, **TanStack**, or **sync API**.
- Adding or changing **REST/JSON** endpoints consumed by the React app.
- Defining **breaking** or **new** contracts (types, list pagination, errors).

## Before coding

1. Read `.ai/rules/fullstack-alignment.md` and `.ai/rules/api-contract.md`.
2. If touching tests or scaffolding, read `.ai/skills/code/laravel-feature.md` or `laravel-test.md`.

## Rules of thumb

1. **Contract first** — agree on JSON keys, dates format, pagination wrapper, and error shape (422/401/403).
2. **Backend** — Route → Controller → Form Request → API Resource → Policy; mirror URL design with `react-structure` `src/features/<name>/api/*.api.ts`.
3. **Frontend** (sibling repo) — Update `types/` and hooks; run `npm run validate` there when you change that code.
4. **Verify** — `php artisan test` here; document deploy order if the change is breaking.

## Paths reference

| Backend (this repo) | Frontend (react-structure) |
|-----------------------|----------------------------|
| `routes/api.php` | `src/features/*/routes/*.tsx` + `*.api.ts` |
| `app/Http/Resources/*` | `src/features/*/types/` |
| JWT (`auth:api`) + Bearer header | `src/middleware/auth.middleware.ts` |

## Detailed playbooks

- `.ai/skills/code/fullstack-endpoint.md` — step-by-step endpoint + SPA checklist
- `.ai/skills/code/laravel-feature.md` — Laravel-only scaffold
