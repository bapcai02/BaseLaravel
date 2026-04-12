# Docker stack (BaseLaravel)

## Services (`docker compose up -d`)

| Service | Role |
|---------|------|
| **nginx** | HTTP :8080 → `public/` → FastCGI `app:9000` |
| **app** | PHP-FPM **8.4** + **Supervisor**: `php-fpm`, `queue:work redis`, `schedule:work` |
| **mysql** | MySQL 8.0 (internal network; optional host `ports` in `docker-compose.yml`) |
| **redis** | Redis 7 + AOF (internal; optional host `ports`) |

## Env

Compose injects `DB_*`, `REDIS_HOST`, `CACHE_STORE=redis`, `SESSION_DRIVER=redis`, `QUEUE_CONNECTION=redis`. These override `.env` keys when set in the container environment.

## Commands

```bash
docker compose up -d
docker compose exec app php artisan migrate
docker compose exec app php artisan tinker
docker compose logs -f app
```

## PHP version

Image uses **PHP 8.4** so `composer.lock` (Symfony 8.x) installs cleanly. Local CLI can stay older; use `docker compose exec app php …` for Artisan.
