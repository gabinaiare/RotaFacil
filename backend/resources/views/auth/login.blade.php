<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <meta name="theme-color" content="#102A40">
    <title>Entrar • Rota Fácil</title>
    <link rel="icon" href="{{ asset('assets/favicon-rota-facil.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/icon-192.png') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/desktop.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laravel.css') }}">
</head>

<body class="pagina-acesso pagina-login">
    <div class="aplicativo">
        <header class="topo-acesso">
            <img src="{{ asset('assets/logo-rota-facil.png') }}" alt="Rota Fácil">

            <section class="apresentacao-acesso">
                <small>NO SEU RITMO</small>
                <h2>Você escolhe a rota.<br>A gente organiza.</h2>
                <p>Defina destinos, horários e valores. Cada viagem com o transporte e os assentos que você precisa.</p>
            </section>
        </header>

        <main>
            <span class="selo selo-motorista"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="3" width="16" height="16" rx="3"></rect><path d="M4 10h16M12 3v7M7 19v2M17 19v2M7 14h1M16 14h1"></path></svg><span>ESPAÇO DO MOTORISTA</span></span>
            <h1>Seu dia na direção</h1>
            <p class="introducao">Entre para cuidar das viagens e receba com tranquilidade.</p>

            @if (session('status'))
                <p class="sucesso-formulario">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <label>
                    Login ou e-mail
                    <input type="text" name="login" value="{{ old('login') }}" placeholder="Seu login ou e-mail" autocomplete="username" required>
                </label>
                @error('login')
                    <p class="erro-formulario">{{ $message }}</p>
                @enderror

                <label>
                    Senha
                    <span class="campo-senha">
                        <input type="password" name="password" placeholder="Digite sua senha" autocomplete="current-password" required>
                        <button type="button" class="olhinho-senha" aria-label="Mostrar senha" aria-pressed="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path><circle cx="12" cy="12" r="3"></circle><path class="risco-senha" d="M3 3l18 18" style="display: none"></path></svg></button>
                    </span>
                </label>
                @error('password')
                    <p class="erro-formulario">{{ $message }}</p>
                @enderror

                <a class="link-acesso recuperar-senha" href="{{ route('senha.pedir') }}">Esqueci minha senha</a>
                <button type="submit" class="botao">Entrar no meu painel</button>
            </form>
         <p class="observacao-acesso">Primeira vez aqui? <a href="{{ route('cadastro') }}">Criar conta de motorista</a></p>        </main>
       </div>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
        }
    </script>
    <script src="{{ asset('js/senha.js') }}" defer></script>
</body>
</html>