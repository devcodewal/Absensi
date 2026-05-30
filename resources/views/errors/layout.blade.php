<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') - @yield('short_title') | Absensi SMK BINUSA</title>
    <link rel="icon" href="{{ asset('images/binusa.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        /* Exact Filament v3 background colors */
        :root {
            --bg: #f8fafc;
            --card: #ffffff;
            --text-heading: #0f172a;
            --text-sub: #64748b;
            --code-color: #3b82f6;
            --btn: #1e293b;
            --btn-text: #ffffff;
            --border: rgba(15, 23, 42, 0.06);
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0f172a;
                --card: #1e293b;
                --text-heading: #f1f5f9;
                --text-sub: #94a3b8;
                --border: rgba(255, 255, 255, 0.06);
                --btn: #3b82f6;
            }
        }

        body {
            background-color: var(--bg);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            -webkit-font-smoothing: antialiased;
        }

        .card {
            background: var(--card);
            border-radius: 18px;
            padding: 48px 36px 40px;
            max-width: 380px;
            width: 100%;
            text-align: center;
            border: 1px solid var(--border);
            box-shadow: 0 4px 32px rgba(15, 23, 42, 0.06);
        }

        .logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            margin: 0 auto 24px auto;
            display: block;
        }

        .error-code {
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--code-color);
            line-height: 1;
            margin-bottom: 10px;
            letter-spacing: -0.04em;
        }

        .error-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-heading);
            margin-bottom: 10px;
        }

        .error-desc {
            font-size: 0.875rem;
            color: var(--text-sub);
            line-height: 1.65;
            margin-bottom: 28px;
        }

        .btn {
            display: inline-block;
            background-color: var(--btn);
            color: var(--btn-text);
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            padding: 11px 26px;
            border-radius: 999px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="card">
        <img src="{{ asset('images/binusa.png') }}" class="logo" alt="SMK BINUSA">
        <div class="error-code">@yield('code')</div>
        <h1 class="error-title">@yield('title')</h1>
        <p class="error-desc">@yield('description')</p>
        <a href="@yield('url', url('/absensi'))" target="_self" class="btn">@yield('action', 'Kembali ke Beranda')</a>
    </div>
</body>
</html>
