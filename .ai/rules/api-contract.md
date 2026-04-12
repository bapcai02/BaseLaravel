# HTTP API — JSON contracts (frontend alignment)

The SPA in **`react-structure`** uses **native `fetch`**, **Bearer tokens** (see its `auth.middleware.ts`), and typed `*.api.ts` + `types/`.

## Response envelope (this API)

- **Success:** `{ "success": true, "message": "…", "data": …, "meta": … }`
  - `data` is **`{}`** when there is no payload (JSON object).
  - **`meta`** is **`{}`** when unused; for **paginated lists**, `data` is the **array of items** and **`meta.pagination`** holds `current_page`, `last_page`, `per_page`, `total`, `from`, `to`.
- **Failure:** `{ "success": false, "message": "…", "error": { "code": <http_status>, "details": … } }`
  - `error.code` is the **HTTP status** (e.g. 400, 401, 422, 500).
  - `error.details` is **`null`** for simple errors, or a **validation / field map** (e.g. Laravel-style) for **422**.

`App\Enums\ApiErrorCode` is used in PHP (`ApiException`, domain code) but is **not** duplicated as a top-level JSON field; clients should use **`error.code`** (HTTP) plus `message` / `details`.

## Consistency

1. Pick **one JSON naming style** for API attributes and apply everywhere:
   - **camelCase** — easiest for TypeScript consumers, or
   - **snake_case** — Laravel default; then document that frontend maps fields.
2. Use **stable, versioned paths** when breaking changes are likely (`/api/v1/...`).
3. **Paginated lists**: **`data`** = array of rows; **`meta.pagination`** = page metadata (not Laravel’s default nested `data.data` paginator JSON).

## Errors

- Validation: **422** — `error.details` contains field → messages. Map in `format-error` / TanStack Form.
- Unauthorized: **401**; forbidden: **403**; not found: **404**.

## Auth

- This API uses **JWT** (`php-open-source-saver/jwt-auth`): the React app sends **`Authorization: Bearer <token>`** (see `react-structure` auth middleware). Keep expiry/refresh behavior in sync across repos.
- Do not leak stack traces in JSON error bodies in production.

## Documentation

When adding or changing endpoints, note **method, path, request body, response shape, and auth** in the task summary so the frontend can be updated in the same change set or a follow-up.
