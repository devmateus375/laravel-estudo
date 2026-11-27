<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar | {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #f3f6f5; color: #192e2b; font-family: system-ui, sans-serif; }
        main { width: min(100%, 480px); padding: clamp(24px, 5vw, 40px); border: 1px solid #cbdad5; border-radius: 24px; background: #fff; }
        h1 { margin: 16px 0 24px; }
        a { color: #38655c; }
        form { display: grid; gap: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        input, button { width: 100%; padding: 10px 12px; border: 1px solid #78958d; border-radius: 8px; font: inherit; }
        button { background: #1d4ed8; color: #fff; font-weight: 600; cursor: pointer; }
        [aria-invalid="true"] { border-color: #a12626; }
        .error { margin: 6px 0 0; color: #a12626; }
    </style>
</head>
<body>
    <main>
        <a href="{{ route('home') }}">Voltar ao início</a>
        <h1>Entrar</h1>
        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        <form method="post" action="{{ route('login.store') }}">
            @csrf

            <div>
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email') <p class="error" id="email-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password">Senha</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password') <p class="error" id="password-error">{{ $message }}</p> @enderror
            </div>

            <button type="submit">Entrar</button>
        </form>

        <p>Ainda não tem conta? <a href="{{ route('register') }}">Criar conta</a></p>
    </main>
</body>
</html>
