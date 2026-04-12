# Cursor adapter — reads from `.ai/` (single source of truth)

> Canonical rules: **`.ai/rules/`**. Cursor-specific globs: **`.cursor/rules/*.mdc`**. Do not duplicate long text here.

## Agent behavior

See `.ai/prompts/agent-behavior.md`.

## Stack

Laravel 12, PHP ^8.3. APIs should stay compatible with sibling **`react-structure`** (fetch + Bearer JWT + TanStack Query).

## Rule files to open when needed

1. `.ai/rules/laravel.md`
2. `.ai/rules/api-contract.md`
3. `.ai/rules/fullstack-alignment.md`
4. `.ai/rules/security.md`

## Skills

- `.ai/skills/code/laravel-feature.md` — scaffold backend feature  
- `.ai/skills/code/laravel-test.md` — tests  
- `.ai/skills/code/fullstack-endpoint.md` — API + SPA contract  
- `.cursor/skills/laravel-react-fullstack/SKILL.md` — Cursor skill (discovery)

## Verify

`php artisan test`, `./vendor/bin/pint --test`. Use Docker + `composer:2` image if local PHP \< 8.3.
