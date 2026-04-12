# Skill: Laravel tests

**ID:** `laravel:test`  
**Trigger:** `test`, `pest`, `phpunit`, `feature test`, `coverage`

## Conventions

- Prefer **feature tests** for HTTP APIs (`getJson`, `postJson`, `actingAs`).
- Use **factories** (`Model::factory()`) for setup.
- Assert **status**, **JSON structure**, and **database** state when relevant.

## Minimal API test pattern

1. **JWT:** `PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth::fromUser($user)` and `getJson($url, ['Authorization' => 'Bearer '.$token])` (see `tests/Feature/Api/UserIndexTest.php`). Or `actingAs` only if the route uses session guard.
2. Call HTTP helper with payload.
3. `assertStatus`, `assertJsonPath` / `assertJsonFragment`.
4. `assertDatabaseHas` / `assertDatabaseMissing` for side effects.

## Commands

```bash
php artisan test
php artisan test --filter=ProductTest
```

Use Docker if local PHP < 8.3 (see `agent-behavior.md`).
