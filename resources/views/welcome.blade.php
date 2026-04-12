<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }} — API</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <style>
            :root {
                --bg: #0f1419;
                --card: #1a2332;
                --border: #2d3a4d;
                --text: #e7ecf3;
                --muted: #8b9cb3;
                --accent: #3b82f6;
                --accent-hover: #60a5fa;
            }
            * { box-sizing: border-box; }
            body {
                margin: 0;
                min-height: 100vh;
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
                background: var(--bg);
                color: var(--text);
                line-height: 1.6;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 1.5rem;
            }
            main {
                max-width: 36rem;
                width: 100%;
                background: var(--card);
                border: 1px solid var(--border);
                border-radius: 12px;
                padding: 2rem;
            }
            h1 {
                font-size: 1.5rem;
                font-weight: 600;
                margin: 0 0 0.5rem;
            }
            p { margin: 0 0 1rem; color: var(--muted); font-size: 0.9375rem; }
            ul { margin: 0 0 1.25rem; padding-left: 1.25rem; color: var(--muted); font-size: 0.9375rem; }
            li { margin-bottom: 0.35rem; }
            code {
                font-size: 0.8125rem;
                background: #0d1117;
                padding: 0.15rem 0.4rem;
                border-radius: 4px;
                border: 1px solid var(--border);
            }
            .actions { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 1.5rem; }
            a.btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.65rem 1.25rem;
                font-size: 0.9375rem;
                font-weight: 500;
                text-decoration: none;
                border-radius: 8px;
                transition: background 0.15s;
            }
            a.primary {
                background: var(--accent);
                color: #fff;
            }
            a.primary:hover { background: var(--accent-hover); }
            a.secondary {
                background: transparent;
                color: var(--text);
                border: 1px solid var(--border);
            }
            a.secondary:hover { border-color: var(--muted); }
        </style>
    </head>
    <body>
        <main>
            <h1>Tài liệu API (Swagger)</h1>
            <p>
                Ứng dụng này phục vụ REST API. Dùng <strong>L5 Swagger</strong> để xem schema OpenAPI,
                thử request và xem mô tả từng endpoint.
            </p>
            <ul>
                <li>Mở <strong>Swagger UI</strong> để khám phá và gọi thử API.</li>
                <li>JSON OpenAPI được tạo bởi package; nếu cập nhật annotation, chạy
                    <code>php artisan l5-swagger:generate</code> (hoặc bật <code>L5_SWAGGER_GENERATE_ALWAYS=true</code> khi dev).</li>
                <li>Đăng nhập JWT: <code>POST {{ url('/api/v1/auth/login') }}</code> (email/password) → dùng <code>Authorization: Bearer …</code> cho các route được bảo vệ.</li>
                <li>Ví dụ danh sách user (phân trang, cần JWT): <code>GET {{ url('/api/v1/users') }}</code></li>
            </ul>
            <div class="actions">
                <a class="btn primary" href="{{ url('/api/documentation') }}">Mở Swagger UI</a>
                <a class="btn secondary" href="{{ url('/api/v1/auth/login') }}">Endpoint login (JSON)</a>
            </div>
        </main>
    </body>
</html>
