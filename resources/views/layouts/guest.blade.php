<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Titik Main') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: #f7f8fa;
            color: #263449;
            font-size: 14px;
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px 16px;
        }

        .auth-container {
            width: 100%;
            max-width: 430px;
        }

        .auth-brand {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            text-decoration: none;
        }

        .auth-brand-mark {
            width: 38px;
            height: 38px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f26a21;
            color: #fff;
            border-radius: 9px;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .auth-brand-name {
            color: #263449;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .auth-card {
            padding: 32px;
            background: #fff;
            border: 1px solid #edf0f3;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(38, 52, 73, .05);
        }

        .auth-heading {
            margin-bottom: 26px;
        }

        .auth-heading h2 {
            margin-bottom: 7px;
            color: #263449;
            font-size: 23px;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .auth-heading p {
            margin: 0;
            color: #778195;
            font-size: 13px;
            line-height: 1.6;
        }

        .auth-card label {
            color: #354258;
            font-size: 13px;
            font-weight: 600;
        }

        .auth-card input:not([type="checkbox"]) {
            width: 100%;
            min-height: 42px;
            margin-top: 7px;
            padding: 9px 12px;
            border: 1px solid #dfe4ea;
            border-radius: 7px;
            font-size: 13px;
            box-shadow: none;
        }

        .auth-card input:focus {
            border-color: #f26a21;
            outline: none;
            box-shadow: 0 0 0 3px rgba(242, 106, 33, .12);
        }

        .auth-card input[type="checkbox"] {
            accent-color: #f26a21;
        }

        .auth-card button,
        .auth-card .btn-primary {
            min-height: 42px;
            border: 1px solid #f26a21;
            border-radius: 7px;
            background: #f26a21;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
        }

        .auth-card button:hover,
        .auth-card .btn-primary:hover {
            border-color: #d95713;
            background: #d95713;
        }

        .auth-footer {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #edf0f3;
            color: #778195;
            font-size: 12px;
        }

        .auth-footer a {
            color: #f26a21;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer a:hover {
            color: #d95713;
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 25px 20px;
            }

            .auth-heading h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>
    <main class="auth-page">
        <div class="auth-container">
            <a href="{{ url('/') }}" class="auth-brand">
                <span class="auth-brand-mark">TM</span>
                <span class="auth-brand-name">TITIK MAIN</span>
            </a>

            <div class="auth-card">
                {{ $slot }}
            </div>
        </div>
    </main>
</body>
</html>
