# Security — Laravel API

## Must

- **Validate all input** via Form Requests or equivalent—**do not trust** the client; treat every payload as untrusted until validated.
- **Authorize** every mutating action (policies, gates, or middleware).
- **Mass assignment**: use `$fillable` / `$guarded` deliberately; never blindly `request()->all()` into models.
- **SQL**: use query builder / Eloquent bindings; never concatenate user input into SQL.
- **Headers**: set sensible defaults (e.g. `Content-Security-Policy` where applicable for mixed setups).
- **Responses**: JSON APIs use the standard envelope; for **Blade**, escape output with **`{{ }}`** unless the string is known-safe.

## Secrets

- Keys, passwords, and third-party tokens **only** in `.env` / secret stores — never in source, logs, or client-visible errors. Never expose `.env` or secrets in repo or screenshots.

## Rate limiting

- Apply **throttling** to authentication and sensitive routes (`RateLimiter` / middleware).

## Dependencies

- Run `composer audit` when changing dependencies; address reported vulnerabilities when practical.
