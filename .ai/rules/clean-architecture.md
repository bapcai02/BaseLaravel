# Clean architecture (this repo)

Branch **`arch/clean-architecture-base`** uses a **ports & adapters** style layout under `app/`. Dependency rule: **outer layers depend inward**; `Domain` has no Laravel imports.

## Layers

| Layer | Path | Responsibility |
|-------|------|----------------|
| **Domain** | `app/Domain/{BoundedContext}/` | Contracts (ports), entities/value objects when you add them. No Eloquent, no HTTP. |
| **Application** | `app/Application/{BoundedContext}/UseCases/` | One class per use case (`execute()`). Orchestrates ports; no framework UI. |
| **Infrastructure** | `app/Infrastructure/` | Adapters: Eloquent repositories, external APIs, mailers, etc. |
| **Presentation** | `app/Http/…` | Controllers, Form Requests, API Resources — call Application use cases only. |

## Bindings

Register **Domain interfaces → Infrastructure implementations** in `AppServiceProvider` (or a dedicated provider).

## Pragmatic notes

- Eloquent **`Model`** may remain the persistence shape; stricter DDD can map to domain entities inside the repository adapter.
- **`RepositoryTraits`** live on infrastructure repositories to avoid duplicating query helpers.
- JWT today is used inside **Application** auth use cases (Laravel guard); extracting a `TokenPort` is optional for later.

## Adding a feature

1. Port in `Domain/…/Contracts` if persistence or external IO is involved.  
2. Use case(s) in `Application/…/UseCases`.  
3. Adapter in `Infrastructure/…`.  
4. Controller + Form Request under `Http/…`.  
5. Bind interface → implementation.
