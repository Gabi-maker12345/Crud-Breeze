<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    <style>
        body { background: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; }
        .login-card { background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden; max-width: 450px; width: 100%; }
        .login-header { background: #4f46e5; padding: 2.5rem; text-align: center; color: white; }
        .login-body { padding: 2.5rem; }
        .form-control { border-radius: 10px; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; }
        .btn-login { background: #4f46e5; color: white; border: none; padding: 0.75rem; border-radius: 10px; width: 100%; font-weight: 600; transition: 0.3s; }
        .btn-login:hover { background: #4338ca; transform: translateY(-2px); }
        .divider { display: flex; align-items: center; text-align: center; margin: 1.5rem 0; color: #cbd5e1; }
        .divider::before, .divider::after { content: ''; flex: 1; border-bottom: 1px solid #e2e8f0; }
        .divider:not(:empty)::before { margin-right: .5em; }
        .divider:not(:empty)::after { margin-left: .5em; }
        .btn-outline-register { border: 2px solid #4f46e5; color: #4f46e5; padding: 0.75rem; border-radius: 10px; width: 100%; font-weight: 600; text-decoration: none; display: block; text-align: center; transition: 0.3s; }
        .btn-outline-register:hover { background: #f5f3ff; color: #4338ca; border-color: #4338ca; }
    </style>
</head>
<body>
    <div class="login-card shadow-lg">
        <div class="login-header">
            <i class="material-icons-round fs-1">lock</i>
            <h3 class="fw-bold mt-2">Acesso ao Sistema</h3>
            <p class="mb-0 opacity-75">Bem-vindo de volta!</p>
        </div>
        <div class="login-body">
            @if ($errors->any())
                <div class="alert alert-danger border-0 small">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">E-mail</label>
                    <input type="email" name="email" class="form-control" placeholder="seu@email.com" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Senha</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Lembrar-me</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small text-decoration-none text-primary">Esqueceu a senha?</a>
                    @endif
                </div>

                <button type="submit" class="btn-login shadow-sm mb-3">Entrar no Portal</button>
            </form>

            <div class="divider small fw-bold uppercase">Ou</div>

            <a href="{{ route('register') }}" class="btn-outline-register">
                Criar Nova Conta
            </a>
            
            <div class="text-center mt-4">
                <a href="/" class="text-muted small text-decoration-none d-flex align-items-center justify-content-center">
                    <i class="material-icons-round fs-6 me-1">arrow_back</i> Voltar ao início
                </a>
            </div>
        </div>
    </div>
</body>
</html>