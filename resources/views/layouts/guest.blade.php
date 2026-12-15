<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            margin: 0;
            font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            background:
                radial-gradient(800px 600px at 0% 0%, rgba(16, 185, 129, 0.15), transparent 60%),
                radial-gradient(800px 600px at 100% 100%, rgba(20, 184, 166, 0.12), transparent 60%),
                #f0fdf4;
        }

        .login-card {
            width: 100%;
            max-width: 28rem;
            background: #ffffff;
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow:
                0 25px 50px -12px rgba(5, 150, 105, 0.15),
                0 0 0 1px rgba(16, 185, 129, 0.08);
            border: 1px solid rgba(16, 185, 129, 0.12);
        }

        .login-card h1 {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            color: #064e3b;
            margin: 0 0 0.375rem;
        }

        .login-card p.subtitle {
            text-align: center;
            color: #64748b;
            font-size: 0.875rem;
            margin: 0 0 2rem;
        }

        .login-card .brand-badge {
            margin: 0 auto 1rem;
            display: flex;
            height: 3.5rem;
            width: 3.5rem;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            background: linear-gradient(135deg, #10b981, #059669);
            box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.4);
            color: #ffffff;
        }

        .login-card form {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .login-card label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #334155;
            margin-bottom: 0.375rem;
        }

        .login-card input[type="email"],
        .login-card input[type="password"] {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 0.875rem;
            color: #0f172a;
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
            font-family: inherit;
        }

        .login-card input:focus {
            border-color: #10b981;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        }

        .login-card .row-between {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .login-card a.link {
            color: #059669;
            font-size: 0.75rem;
            font-weight: 500;
            text-decoration: none;
        }

        .login-card a.link:hover {
            color: #047857;
            text-decoration: underline;
        }

        .login-card .remember {
            display: inline-flex;
            align-items: center;
            cursor: pointer;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: #64748b;
        }

        .login-card .remember input {
            width: 1rem;
            height: 1rem;
            accent-color: #10b981;
            cursor: pointer;
        }

        .login-card button[type="submit"] {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            border: none;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        }

        .login-card button[type="submit"]:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.45);
        }

        .login-card .error {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 0.5rem;
        }

        .login-card .status {
            color: #059669;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="login-page">
        <div class="login-card">
            {{ $slot }}
        </div>
    </div>
</body>

</html>
