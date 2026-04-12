# BaseLaravel

API starter on **Laravel 12** and **PHP ^8.3**: JWT (`php-open-source-saver/jwt-auth`), **Clean Architecture** layout on branch `arch/clean-architecture-base` (Domain → Application use cases → Infrastructure adapters), `App\Traits\RepositoryTraits` for Eloquent repos, OpenAPI (L5 Swagger), and a consistent JSON envelope.

Conventions: [`.ai/`](.ai/README.md). Clean-architecture notes: [`.ai/rules/clean-architecture.md`](.ai/rules/clean-architecture.md). Adapters: [`AGENTS.md`](AGENTS.md), [`CLAUDE.md`](CLAUDE.md).

## Requirements

- **PHP 8.3+** and Composer, or **Docker** only (recommended if your host PHP is older).
- Typical PHP extensions: bcmath, ctype, curl, dom, fileinfo, json, mbstring, openssl, pdo, tokenizer, xml.

## Quick setup (local)

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan jwt:secret --force
php artisan migrate
```

- **`JWT_SECRET`**: required for login/refresh; the command above writes it to `.env`. Never commit `.env`.
- **`APP_KEY`**: from `key:generate`.

`.env.example` defaults to SQLite; adjust `DB_*` for MySQL/PostgreSQL.

## Docker

```bash
docker compose up -d
docker compose exec app php artisan migrate
docker compose exec app php artisan jwt:secret --force
```

HTTP via nginx: **`http://localhost:8080`** (or `APP_PORT` in `.env`). Details: [`.ai/rules/docker.md`](.ai/rules/docker.md).

Run Artisan and tests inside the container:

```bash
docker compose exec app php artisan test
docker compose exec app ./vendor/bin/pint
```

## API

- Prefix: **`/api/v1`** (see [`routes/api.php`](routes/api.php)).
- Auth: **`Authorization: Bearer <access_token>`** after `POST /api/v1/auth/login`.
- Success JSON: `success`, `message`, `data`, `meta` (paginated lists: `data` is an array; `meta.pagination` has `current_page`, `total`, etc.).
- Error JSON: `success`, `message`, `error: { code, details }` (`code` is the HTTP status).

Full contract: [`.ai/rules/api-contract.md`](.ai/rules/api-contract.md).

## Swagger

- UI: **`/api/documentation`** (after generation).
- Generate: `php artisan l5-swagger:generate`
- OpenAPI attribute files: [`app/OpenApi/`](app/OpenApi/)

## Quality checks

```bash
./vendor/bin/pint
php artisan test
```

## Project layout (Clean Architecture)

| Path | Role |
|------|------|
| `app/Domain/{Context}/Contracts/` | Repository and other **ports** (interfaces) |
| `app/Application/{Context}/UseCases/` | **Use cases** (`execute()`), application orchestration |
| `app/Infrastructure/Persistence/…` | **Adapters** (e.g. Eloquent repositories implementing Domain contracts) |
| `app/Http/Controllers/Api/{Auth\|User\|…}/` | HTTP **controllers** (call use cases only) |
| `app/Http/Requests/{Auth\|User\|…}/` | Form requests |
| `app/Traits/` | `RepositoryTraits`, `FileTrait`, … |
| `app/OpenApi/` | OpenAPI attributes |
| `app/Support/ApiResponder.php` | JSON envelope helpers |

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
