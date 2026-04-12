# Skill: Full-stack endpoint change

**ID:** `fullstack:endpoint`  
**Trigger:** `sync frontend`, `API for react`, `same feature both repos`, `breaking API`

## Steps

1. **Contract** — Write the request/response JSON (field names and types). Match `react-structure` TypeScript interfaces.
2. **Backend** — Implement in Laravel (routes, validation, resources, auth).
3. **Frontend** — Update `src/features/<feature>/api/*.api.ts`, hooks, and types in sibling repo.
4. **Verify** — `php artisan test` here; `npm run validate` in `react-structure` if touching that repo.

## Checklist

```
- [ ] Laravel: route + controller + request + resource
- [ ] Laravel: tests for 200/401/403/422 as applicable
- [ ] React: types + API functions + query/mutation hooks
- [ ] Document breaking changes for deploy order (API first vs SPA first)
```

## Deploy order (when breaking)

- Prefer **backward-compatible** API first, then ship SPA.
- If unavoidable, coordinate **maintenance window** or **versioned** API path.
