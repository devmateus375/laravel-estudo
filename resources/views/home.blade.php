<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Início | {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #f3f6f5;
            color: #192e2b;
            font-family: system-ui, sans-serif;
        }

        main {
            width: min(100%, 760px);
            padding: clamp(32px, 8vw, 80px);
            border: 1px solid #cbdad5;
            border-radius: 24px;
            background: #fff;
        }

        h1 {
            margin: 0;
            font-size: clamp(2rem, 6vw, 4rem);
            line-height: 1.1;
            overflow-wrap: anywhere;
        }

        .account { margin-top: 24px; }
        .account a { color: #38655c; }
        .account a + a { margin-left: 16px; }

        button {
            padding: 10px 16px;
            border: 0;
            border-radius: 8px;
            background: #1d4ed8;
            color: #fff;
            font: inherit;
            cursor: pointer;
        }

        p {
            margin: 0 0 16px;
            color: #38655c;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <main>
        <p>Página inicial</p>
        <h1>Boas-vindas ao {{ config('app.name') }}</h1>
        @if (session('status'))
            <div role="status" style="margin-top: 24px">{{ session('status') }}</div>
        @endif
        <div class="account">
            @auth
                <p>Olá, {{ auth()->user()->name }}!</p>
                @can('acessar-admin')
                    <p><a href="{{ route('admin.index') }}">Painel administrativo</a></p>
                @endcan
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Sair</button>
                </form>
            @else
                <a href="{{ route('login') }}">Entrar</a>
                <a href="{{ route('register') }}">Criar conta</a>
            @endauth
        </div>
    </main>
</body>
</html>
