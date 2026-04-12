# Laravel 12 — backend conventions

## Stack assumptions

- **Laravel 12**, **PHP ^8.3** (see `composer.json`; aligns with `php-open-source-saver/jwt-auth`).
- Prefer **Eloquent** over raw SQL unless there is a measured need.

## Structure

- **Clean Architecture branch** (`arch/clean-architecture-base`): follow **`.ai/rules/clean-architecture.md`** — `app/Domain/` (entities, repository ports), `app/Application/…/UseCases/`, `app/Infrastructure/` (adapters), `app/Interfaces/Http/` (controllers + Form Requests). Controllers call **use cases** only.
- **Routes**: `routes/web.php`, `routes/api.php` — thin; delegate to controllers.
- **Repositories (persistence adapters)**: define the port in **`App\Domain\{Context}\Repositories\*RepositoryInterface`**; implement with Eloquent under **`App\Infrastructure\Persistence\Eloquent\…`** (e.g. `UserRepository`) using `App\Traits\RepositoryTraits` with **`baseQuery(): Builder`** + **`buildQuery(Builder $query, array $filters): Builder`** (plain conditionals on `$filters`). Bind interface → implementation in **`AppServiceProvider`**.
  - **`$filters`**: pass **validated** input from the Form Request (or an explicit array built in the **use case**)—do not pass raw `Request::all()` into `buildQuery`.
  - **Index / list endpoints**: reuse the query-key pattern from `IndexUserRequest` when applicable: `search`, `searchFields`, `orderBy`, `sortedBy`, plus `per_page` / `page` capped via `App\Constants\Pagination` and `pagination_per_page()` helper.
  - **LIKE / user search terms**: escape wildcard characters so users cannot hijack the pattern—e.g. `addcslashes($term, '%_\\')` before `'%'.$escaped.'%'`.
  - **Trait caveats**: `createMultiple()` uses `Model::insert()` (no model events, casts, or `updated_at` unless columns are set manually). `multiDelete([])` returns `0` without running a delete query.
- **Shared traits (`app/Traits/`)**: keep reusable cross-domain behavior here (not under `app/Support/Traits/` unless it is non-trait support code).
  - **`App\Traits\RepositoryTraits`**: CRUD/list helpers (`paginateByFilters`, `firstByFilters`, `multiDelete`, …)—all filterable paths go through `buildQuery()`.
  - **`App\Traits\FileTrait`**: optional helpers for `Storage` (upload, delete, base64 image, video)—use when a service handles files; prefer explicit disk/visibility awareness for production.
- **API auth**: **JWT** via `php-open-source-saver/jwt-auth` — guard `api` (`auth:api`), middleware `jwt.refresh` for token refresh. `User` implements `JWTSubject`. Run `php artisan jwt:secret` and set `JWT_SECRET` in `.env`.
- **OpenAPI docs**: one file per API controller under `app/OpenApi/` (e.g. `AuthControllerOpenApi.php`, `UserControllerOpenApi.php`) — tag, security scheme, schemas, and `PathItem`s for that controller. Global `OpenApiInfo.php` for API metadata. Keep controllers free of `#[OA\…]` blocks.
- **API docs (L5 Swagger)**: OpenAPI 3 attributes under `app/OpenApi/` (`OpenApiInfo.php`, `*ControllerOpenApi.php`); UI at `/api/documentation`. Regenerate: `php artisan l5-swagger:generate` (or `L5_SWAGGER_GENERATE_ALWAYS` locally).
- **Requests**: shared base `app/Interfaces/Http/Requests/BaseFormRequest`; feature requests under `app/Interfaces/Http/Requests/{Domain}/`. Validation errors use the standard API envelope via `BootstrapApiExceptions`.
- **Application layer**: **use cases** under `app/Application/{Context}/UseCases/` — orchestrate Domain ports; no HTTP. Flow: `Controller → UseCase → Repository port` (adapter in Infrastructure).
- **API JSON envelope**: success `{ success, message, data, meta }`; errors `{ success, message, error: { code, details } }` via `App\Support\ApiResponder` and `App\Interfaces\Http\Controllers\Api\BaseController` (`ok()`, `created()`, …). For **mutations that touch the DB**, use **`DB::beginTransaction()`** → work → **`DB::commit()`**; in **`catch`**: **`DB::rollBack()`** then **`throw $e`** — do not branch on exception types in controllers; **`App\Exceptions\BootstrapApiExceptions`** maps them to the JSON envelope (validation, auth, 404, `ApiException`, generic 500, …).
- **Exceptions**: `App\Exceptions\ApiException` for domain errors; `App\Exceptions\BootstrapApiExceptions` registers API JSON rendering in `bootstrap/app.php` (validation, 404, auth, throttle, 500).
- **Enums / constants**: `app/Enums/` (e.g. `ApiErrorCode`), `app/Constants/` (e.g. `Pagination`).
- **Helpers**: `app/Support/helpers.php` (autoloaded) + optional classes under `app/Support/` (e.g. `ArrayUtility`).
- **Locales**: API-facing copy in `lang/{locale}/api.php` (use `__('api.*')`). Published Laravel strings live under `lang/en/*.php`. **OpenAPI `#[OA\…]` attributes cannot call `__()`** (not constant expressions); keep Swagger descriptions as static strings or maintain a separate YAML spec if docs must be fully translated.
- **Controllers**: **API** under `app/Interfaces/Http/Controllers/Api/{Domain}/`; shared `App\Interfaces\Http\Controllers\Api\BaseController` at `app/Interfaces/Http/Controllers/Api/BaseController.php`. Controllers **only** HTTP in/out (delegate to **use cases**); **no business rules** and **no direct DB access**.
- **Validation**: **Form Request** classes per `Interfaces/Http/Requests/{Domain}/` (see above).
- **Transformation**: **API Resources** (`app/Interfaces/Http/Resources/`) for consistent JSON when you add them.
- **Domain / app logic**: **Use cases** (or small **Actions** / model methods when trivial) — not in routes or controllers.
- **Authorization**: **Policies** + `$this->authorize()` or middleware.

## Patterns

- Use **route model binding** where possible.
- Use **`declare(strict_types=1);`** in new PHP files if the project already does; match existing files.
- Prefer **explicit return types** on new methods.
- Use **`config()`** and **env only in config files** — not scattered in app code.
- After substantive PHP changes, run **`./vendor/bin/pint`** (Laravel Pint is a project dev dependency; aligns with **PSR-12**-style formatting).

## Engineering standards (mandatory)

### Layering

- **Controller**: HTTP in/out only—validate via Form Request, call an **Application use case**, return envelope (`BaseController`). No business branching beyond authorization entry points.
- **Application (use cases)**: one class per use case (`execute()`), transactions when needed, coordination of **Domain ports** (repository interfaces, gateways).
- **Repository adapter (Infrastructure)**: **persistence** (Eloquent through `baseQuery` / `buildQuery`). No raw SQL unless justified—use **parameter binding** if you must use `DB::select`.

### Code style & maintainability

- **Classes** `PascalCase` (`PaginateUsersForIndexUseCase`); **methods** `camelCase`.
- Avoid **long methods**—keep under **~50 lines**; extract private methods or small action classes when a method grows.
- Avoid **hardcoded strings** for magic values, statuses, and config keys—use **`config()`**, **`App\Constants\*`**, **`App\Enums\*`**, or `lang` keys as appropriate.

### Input, validation, trust

- **Never trust** raw client input. **All** external input goes through **Form Requests** (or validated DTOs built in the **use case** from already-validated data).
- **API** uses the shared **JSON envelope** and **`BootstrapApiExceptions`** for errors (see `api-contract.md`).

### Web vs API (CSRF & output)

- **Blade / web**: use **`{{ }}`** (escaped) by default; use `{!! !!}` only when content is trusted. Enable **CSRF** for session-based **web** forms (`VerifyCsrfToken`).
- **Stateless JSON API** (this project: **JWT**): no session CSRF; protect with **auth**, **validation**, **throttling**, and **HTTPS** in production.

### Data access & performance

- Avoid **N+1**: eager load with **`with()`** / constrained eager loads when returning related models.
- **`select()`** only columns needed when lists are heavy or wide tables.
- **Paginate** large lists; avoid loading full collections for UI or export unless required.
- **Cache** read-heavy, stable queries when profiling shows benefit (use Laravel cache + clear on writes).

### Schema & modeling

- Prefer **migrations** for schema; define **relationships** explicitly (`hasOne`, `hasMany`, `belongsTo`, `belongsToMany`, etc.) on models and use them from **repository adapters** / use cases as appropriate.

### API design

- **RESTful** routes and verbs where practical; consistent **JSON** shape (`success`, `message`, `data`, `meta` / `error`).
- **Security and clarity** over shortcuts—see `.ai/rules/security.md`.

### Async, logging, and ops (when relevant)

- Prefer **queued Jobs** for slow or unreliable side effects (mail, heavy IO, third-party APIs); keep the HTTP request fast and transactional boundaries clear.
- **Log** for diagnostics; never log secrets, full tokens, or raw passwords. Use structured context without PII where possible.
- **CORS / cookies**: if the SPA is on another origin, configure `config/cors.php` (and session/Sanctum only if you add cookie-based auth later).

## Naming

- Controllers: `ThingController`
- Requests: `StoreThingRequest`, `UpdateThingRequest`
- Resources: `ThingResource`, `ThingCollection`
- Use cases: `PaginateThingsUseCase` (PascalCase + `UseCase` suffix)
- Domain ports: `ThingRepositoryInterface` in `App\Domain\{Context}\Contracts`
- Infrastructure: `EloquentThingRepository` implementing that port

## Config & environment

- Never commit `.env`. Document new keys in `.env.example`.
