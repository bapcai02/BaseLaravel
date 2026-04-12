# Claude adapter — reads from `.ai/` (single source of truth)

> **Thin adapter** for Claude and similar tools. Canonical content lives in **`.ai/`**. Do not duplicate long rules here.

## Project

**Laravel 12**, **PHP ^8.3**. API may be consumed by sibling **react-structure** (React 19 + TanStack + native fetch).

## Agent behavior

See **`.ai/prompts/agent-behavior.md`** (plan first, verify with tests/pint, Docker if PHP too old).

## Rules (from `.ai/rules/`)

| File | Topic |
|------|--------|
| `laravel.md` | Laravel structure, engineering standards, OpenAPI |
| `clean-architecture.md` | Domain / Application / Infrastructure layout (`arch/clean-architecture-base`) |
| `api-contract.md` | JSON shape, errors, auth headers, pagination |
| `security.md` | Validation, mass assignment, rate limits |
| `fullstack-alignment.md` | Mapping to `react-structure` features |

## Skills (from `.ai/skills/code/`)

| ID | Trigger |
|----|---------|
| `laravel:feature` | scaffold / CRUD / new API resource |
| `laravel:test` | tests / pest / phpunit |
| `fullstack:endpoint` | change API + keep SPA in sync |

## Cursor-native extras

- **`.cursor/rules/*.mdc`** — globs and always-on hints for Cursor.
- **`.cursor/skills/laravel-react-fullstack/SKILL.md`** — discoverable Cursor skill.

## Commands

```bash
php artisan test
./vendor/bin/pint --test
php artisan route:list
```

Docker Compose (recommended): see `.ai/rules/docker.md` — `docker compose up -d`, then `docker compose exec app php artisan …`.

Single-shot (when host PHP is too old):

```bash
docker run --rm -v "$PWD":/app -w /app composer:2 php artisan test
```
