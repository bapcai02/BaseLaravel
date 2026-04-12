# Clean architecture (this repo)

Branch **`arch/clean-architecture-base`** uses a **ports & adapters** style layout under `app/`. Dependency rule: **outer layers depend inward**; `Domain` avoids Laravel except at explicit mapping boundaries (prefer mapping in Infrastructure).

## Layers

| Layer | Path | Responsibility |
|-------|------|----------------|
| **Domain** | `app/Domain/{BoundedContext}/` | **Entities** (`Entities/`), **repository ports** (`Repositories/*Interface`), **value objects** (`ValueObjects/`). No HTTP. Prefer no Eloquent in domain types. |
| **Application** | `app/Application/{BoundedContext}/` | **Use cases** (`UseCases/`, one class per use case with `execute()`), optional **DTOs** (`DTOs/`). Orchestrates ports; no framework UI. |
| **Infrastructure** | `app/Infrastructure/` | **Adapters**: Eloquent repositories (`Persistence/Eloquent/`), integrations (`Services/`), mailers, etc. |
| **Interfaces** | `app/Interfaces/Http/…` | **Controllers**, **Form Requests** — call Application use cases only. |
| **Providers** | `app/Providers/` | Service container bindings (e.g. port → adapter). |

## Bindings

Register **Domain interfaces → Infrastructure implementations** in `AppServiceProvider` (or a dedicated provider).

## Pragmatic notes

- Eloquent **`Model`** remains the persistence record; the **repository adapter** maps to **domain entities** when returning data from the domain port (e.g. user list returns `LengthAwarePaginator` of `Domain\User\Entities\User`).
- **`RepositoryTraits`** live on infrastructure repositories to avoid duplicating query helpers.
- JWT today is used inside **Application** auth use cases (Laravel guard); extracting a `TokenPort` is optional for later.

## Adding a feature

1. Port in `Domain/…/Repositories` if persistence or external IO is involved.  
2. Use case(s) in `Application/…/UseCases`.  
3. Adapter in `Infrastructure/…`.  
4. Controller + Form Request under `Interfaces/Http/…`.  
5. Bind interface → implementation.
