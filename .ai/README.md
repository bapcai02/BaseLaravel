# AI configuration hub (canonical)

**English** is used for all rules, skills, and prompts so any coding assistant (Cursor, Claude, Copilot, Windsurf, etc.) can parse them reliably.

## Layout

| Path | Purpose |
|------|---------|
| `prompts/agent-behavior.md` | How the agent should plan, validate, and respond |
| `rules/*.md` | Deep reference: Laravel, API contracts, security, full-stack alignment, optional [clean-architecture.md](rules/clean-architecture.md) |
| `skills/code/*.md` | Task playbooks: scaffold Laravel features, tests, cross-repo endpoints |

## Thin adapters (do not duplicate rules)

Adapters only **summarize and point** here:

- Repository root: `AGENTS.md`, `CLAUDE.md`
- Cursor: `.cursor/rules.md` and `.cursor/rules/*.mdc`

## Frontend twin repo

The SPA follows **feature-based architecture** documented in the sibling project:

- Path (typical): `../react-structure` next to this repo
- See that repo’s `.ai/README.md` and `README.md` for React/TanStack conventions

When changing APIs, keep **request/response shapes** in sync with `react-structure` feature `api/` and `types/`.

## Người dùng (tiếng Việt)

Mọi hướng dẫn chi tiết cho AI nằm trong thư mục này. File ở root (`AGENTS.md`, `CLAUDE.md`) chỉ là cổng vào — sửa nội dung chuẩn trong `.ai/`.
