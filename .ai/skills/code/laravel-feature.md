# Skill: Laravel feature scaffold

**ID:** `laravel:feature`  
**Trigger:** `scaffold`, `create feature`, `new resource`, `CRUD API`, `add endpoint`

## Goal

Add a backend feature with **routes → `BaseController` / API controller → FormRequest → Service → RepositoryInterface → (resources) → OpenAPI**, aligned with `react-structure` naming. Controllers stay **thin** (no business logic, no direct DB); follow **`.ai/rules/laravel.md` → Engineering standards**.

## Checklist

```
- [ ] Migration + model (if new entity)
- [ ] Layer-first files for domain **`<Feature>`**: `app/Repositories/<Feature>/Contracts/*Interface`, `app/Repositories/<Feature>/Eloquent/*Repository`, `app/Services/<Feature>/*Service.php`, `app/Http/Requests/<Feature>/*Request.php`, `app/Transform/<Feature>/*Resource.php` (extend `JsonResource`). Use `App\Traits\RepositoryTraits` + `buildQuery` (implement filters with straightforward conditionals; whitelist columns for sort/search; escape `LIKE` wildcards on user text).
- [ ] **Index/list API** (if applicable): `Index*Request` with search/sort + pagination rules (mirror `IndexUserRequest` / `Pagination`); controller passes `$request->validated()` into service → repository `paginateForIndex` (or equivalent) so `buildQuery` only sees validated keys.
- [ ] **File uploads** (if applicable): `use App\Traits\FileTrait` in the service (or a dedicated action), not on Eloquent models—avoid clashing with `Model::delete()`.
- [ ] `AppServiceProvider` (or domain provider) bind `*RepositoryInterface` → Eloquent repository class
- [ ] `app/OpenApi/<Feature>ControllerOpenApi.php` for Swagger (paths + schemas for that controller; not on the controller class)
- [ ] `app/Http/Controllers/Api/<Feature>/XController.php` extending `BaseController` — return `$this->success(...)` (pass `201` for create) or throw `ApiException` for errors
- [ ] Protected routes: `Route::middleware('auth:api')`; refresh: `jwt.refresh`. Document in `app/OpenApi/AuthControllerOpenApi.php` (or matching `*ControllerOpenApi.php`).
- [ ] Routes in routes/api.php (prefix `v1`, middleware)
- [ ] API Resources when you need transformed JSON (optional if paginator/models are enough)
- [ ] `php artisan l5-swagger:generate` after OpenAPI changes
- [ ] Policy + authorization (failed path uses `BaseFormRequest::failedAuthorization` envelope)
- [ ] User-visible API strings: `lang/{locale}/api.php` + `__('api.*')` (not raw literals in controllers/`ApiResponder` defaults)
- [ ] Feature tests: success envelope (`meta` present) + 422 with `error.code` 422 and `error.details`; add/update **Model factories** for test data
- [ ] **Mutations** that touch multiple writes: wrap in **`DB::transaction()` inside the Service** (not in the controller)
- [ ] **Sensitive routes** (login, password reset): apply **rate limiting** (see `.ai/rules/security.md`)
```

## File template (example entity `Product`)

| File | Role |
|------|------|
| `database/migrations/xxxx_create_products_table.php` | Schema |
| `app/Models/Product.php` | Eloquent |
| `app/Repositories/Product/Contracts/ProductRepositoryInterface.php` | Persistence contract (e.g. `paginateForIndex`) |
| `app/Repositories/Product/Eloquent/ProductRepository.php` | `App\Traits\RepositoryTraits` + `buildQuery` |
| `app/Http/Controllers/Api/Product/ProductController.php` | HTTP layer |
| `app/OpenApi/ProductControllerOpenApi.php` | Swagger for that controller |
| `app/Http/Requests/Product/StoreProductRequest.php` | Validation |
| `app/Http/Requests/Product/UpdateProductRequest.php` | Validation |
| `app/Services/Product/ProductService.php` | Orchestration |
| `app/Transform/Product/ProductResource.php` | JSON field shape |
| `app/Policies/ProductPolicy.php` | Authorization |

## Route snippet (illustrative)

Register REST routes behind `auth:api` (JWT) and apply policy methods in the controller.

## After implementation

- Run `./vendor/bin/pint`
- Run `php artisan route:list --path=api`
- Run `php artisan l5-swagger:generate` (unless `L5_SWAGGER_GENERATE_ALWAYS=true`)
- Run `php artisan test`
- Document JSON fields for the matching `react-structure` `types/` and `*.api.ts`
