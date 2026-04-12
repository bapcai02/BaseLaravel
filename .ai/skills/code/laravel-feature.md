# Skill: Laravel feature scaffold

**ID:** `laravel:feature`  
**Trigger:** `scaffold`, `create feature`, `new resource`, `CRUD API`, `add endpoint`

## Goal

Add a backend feature with **routes → `BaseController` / API controller → FormRequest → Application use case → Domain port → Infrastructure adapter → (resources) → OpenAPI**, aligned with `react-structure` naming. On branch **`arch/clean-architecture-base`**, follow **`.ai/rules/clean-architecture.md`**. Controllers stay **thin**; follow **`.ai/rules/laravel.md` → Engineering standards**.

## Checklist

```
- [ ] Migration + model (if new entity)
- [ ] **Domain**: `app/Domain/<Context>/Contracts/*Interface` for persistence or external ports
- [ ] **Application**: `app/Application/<Context>/UseCases/*UseCase.php` (`execute()`), using Domain interfaces only
- [ ] **Infrastructure**: `app/Infrastructure/Persistence/<Context>/…` (Eloquent repo implementing the port) with `App\Traits\RepositoryTraits` + `buildQuery` (whitelist sort/search; escape LIKE wildcards)
- [ ] **Index/list API** (if applicable): `app/Http/Requests/<Context>/Index*Request` + pass `$request->validated()` into the use case
- [ ] **File uploads** (if applicable): `App\Traits\FileTrait` in Infrastructure or a use case—avoid `Model::delete()` clashes
- [ ] `AppServiceProvider`: bind **Domain interface** → **Infrastructure** implementation
- [ ] `app/OpenApi/<Feature>ControllerOpenApi.php` for Swagger
- [ ] `app/Http/Controllers/Api/<Context>/XController.php` — `$this->ok(...)` / `$this->created(...)`
- [ ] Protected routes: `auth:api`; refresh: `jwt.refresh`
- [ ] Routes in `routes/api.php` (prefix `v1`)
- [ ] API Resources when needed
- [ ] `php artisan l5-swagger:generate` after OpenAPI changes
- [ ] Policy + authorization
- [ ] `lang/{locale}/api.php` for user-visible strings
- [ ] Feature tests: envelope + 422 `error.details`
- [ ] Multi-step writes: `DB::transaction()` inside the **use case**
- [ ] Rate limiting on sensitive routes (see `.ai/rules/security.md`)
```

## File template (example entity `Product`)

| File | Role |
|------|------|
| `database/migrations/xxxx_create_products_table.php` | Schema |
| `app/Models/Product.php` | Eloquent model |
| `app/Domain/Product/Contracts/ProductRepositoryInterface.php` | Port |
| `app/Application/Product/UseCases/PaginateProductsUseCase.php` | Use case |
| `app/Infrastructure/Persistence/Product/EloquentProductRepository.php` | Adapter + `RepositoryTraits` |
| `app/Http/Controllers/Api/Product/ProductController.php` | HTTP |
| `app/OpenApi/ProductControllerOpenApi.php` | Swagger |
| `app/Http/Requests/Product/StoreProductRequest.php` | Validation |
| `app/Http/Requests/Product/UpdateProductRequest.php` | Validation |
| `app/Http/Resources/ProductResource.php` | JSON |
| `app/Policies/ProductPolicy.php` | Authorization |

## Route snippet (illustrative)

Register REST routes behind `auth:api` (JWT) and apply policy methods in the controller.

## After implementation

- Run `./vendor/bin/pint`
- Run `php artisan route:list --path=api`
- Run `php artisan l5-swagger:generate` (unless `L5_SWAGGER_GENERATE_ALWAYS=true`)
- Run `php artisan test`
- Document JSON fields for the matching `react-structure` `types/` and `*.api.ts`
