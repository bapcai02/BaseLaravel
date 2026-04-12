# AGENTS.md — AI coding assistants (any tool)

> **Single source of truth:** `.ai/`  
> This file is a **portable index** so Copilot, Claude, Cursor, Windsurf, Cline, etc. can find the same rules.

## Read first

1. `.ai/prompts/agent-behavior.md` — how to plan, implement, and verify  
2. `.ai/rules/laravel.md` — Laravel 12 backend conventions  
3. `.ai/rules/api-contract.md` — JSON API alignment with the SPA  
4. `.ai/rules/fullstack-alignment.md` — mapping to sibling **react-structure**  
5. `.ai/rules/security.md` — security baseline  

## Skills / playbooks

| Path | Use when |
|------|----------|
| `.ai/skills/code/laravel-feature.md` | New CRUD feature, routes, resources |
| `.ai/skills/code/laravel-test.md` | Writing or fixing tests |
| `.ai/skills/code/fullstack-endpoint.md` | API + frontend contract together |

## Related frontend repo

Feature-based React app: **`react-structure`** (typically alongside this repo). Its AI hub is `react-structure/.ai/` and adapters `react-structure/CLAUDE.md`, `react-structure/.cursor/rules.md`.

## Cursor-specific

- `.cursor/rules.md` — short adapter  
- `.cursor/rules/*.mdc` — Cursor rules with globs  

## Language

Rules and prompts are **English** for maximum interoperability; project code/comments follow team preference.
