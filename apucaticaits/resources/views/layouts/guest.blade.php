<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Apucaticaits - Autenticação</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html, body {
            height: 100%;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }

        body {
            background: url('{{ asset("images/fundo-auth.gif") }}') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Figtree', sans-serif;
        }

        .auth-container {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 20px;
        }

        .auth-title {
            font-size: 40px;
            font-weight: 800;
            color: #6f42c1;
            text-shadow: 0px 0px 12px rgba(0,0,0,0.5);
            letter-spacing: 2px;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            background: #ffffffdd;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 22px rgba(0,0,0,0.25);
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            border: 1px solid #ccc !important;
            border-radius: 6px !important;
        }

        button,
        .btn-primary,
        .btn-purple,
        .hover\:bg-gray-700 {
            background: #6f42c1 !important;
            color: white !important;
            border-radius: 6px !important;
        }

        button:hover {
            background: #5b34a3 !important;
        }
    </style>
</head>

<body>

<div class="auth-container">

    <div class="auth-title">APUCATICAITS</div>

    <div class="auth-card">
        {{ $slot }}
    </div>

</div>

</body>
</html>
