<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Dashboard') }}</title>
    <style>
        body {
            margin: 0;
            padding: 2rem;
            color: #222;
            font-family: Arial, sans-serif;
        }

        main {
            max-width: 640px;
            margin: 5rem auto;
        }

        a {
            display: inline-block;
            padding: 0.65rem 1rem;
            color: #fff;
            background: #2563eb;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <main>
        <h1>{{ config('app.name', 'Dashboard') }}</h1>
        <p>Welcome. Log in to access your dashboard.</p>

        @auth
            <a href="{{ route('dashboard') }}">Log in</a>
        @else
            <a href="{{ route('login') }}">Log in</a>
        @endauth
    </main>
</body>
</html>