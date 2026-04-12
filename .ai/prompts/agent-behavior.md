# Agent behavior — Laravel backend

> How AI assistants should work in this repository.

## Always

- Prefer **small, focused changes**; do not refactor unrelated code.
- Follow **all rules** in `.ai/rules/` for this repo.
- Match **API contracts** expected by the sibling `react-structure` app when building HTTP APIs.
- Use **English** for code, comments where needed, commit messages, and AI-facing docs.

## Workflow — plan first, then code

1. **Understand** — clarify ambiguous requirements.
2. **Plan** — list files to create or change, steps, edge cases, auth implications.
3. **Implement** — Laravel conventions, typed return values, Form Requests for validation.
4. **Verify** — run checks that exist in the project (see below). Fix failures before finishing.

### Plan template

```
## Plan

**Goal:** …

**Files:**
- [ ] …

**Approach:**
1. …
2. …

**Edge cases:** validation, authorization, empty collections, errors
**Risks:** breaking API for frontend consumers
```

## Verification commands (run when applicable)

```bash
php artisan test
./vendor/bin/pint --test
php artisan route:list
```

If the host PHP version is below 8.3, use **Docker** (example):

```bash
docker run --rm -v "$PWD":/app -w /app composer:2 php artisan test
docker run --rm -v "$PWD":/app -w /app composer:2 ./vendor/bin/pint --test
```

## When responding

- Keep prose **brief** unless the user asks for depth.
- **Fix** broken code you touch; do not only describe the fix.
- For API work, mention **how the JSON shape maps** to frontend types when relevant.

## Do not

- Skip authorization checks on mutating routes.
- Return inconsistent JSON keys (stick to camelCase or snakeCase project-wide — see `api-contract.md`).
- Commit secrets or real `.env` values.
- Duplicate long rule text inside adapter files (`CLAUDE.md`, `AGENTS.md`, `.cursor/rules.md`).
