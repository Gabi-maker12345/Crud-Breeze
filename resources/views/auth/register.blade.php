<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Criar Conta | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    <style>
        body { background: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; padding: 2rem 0; }
        .register-card { background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden; max-width: 500px; width: 100%; }
        .register-header { background: #4f46e5; padding: 2rem; text-align: center; color: white; }
        .register-body { padding: 2.5rem; }
        .form-control { border-radius: 10px; padding: 0.70rem 1rem; border: 1px solid #e2e8f0; font-size: 0.9rem; }
        .form-control:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
        .btn-register { background: #4f46e5; color: white; border: none; padding: 0.75rem; border-radius: 10px; width: 100%; font-weight: 600; transition: 0.3s; margin-top: 1rem; }
        .btn-register:hover { background: #4338ca; transform: translateY(-2px); }
        .form-label { font-size: 0.85rem; font-weight: 700; color: #475569; margin-bottom: 0.4rem; }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="register-header">
            <i class="material-icons-round fs-1">person_add</i>
            <h3 class="fw-bold mt-2">Criar Nova Conta</h3>
            <p class="mb-0 opacity-75">Preencha os dados para se cadastrar</p>
        </div>
        <div class="register-body">
            
            @if ($errors->any())
                <div class="alert alert-danger border-0 small py-2">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nome Completo</label>
                    <input type="text" name="name" class="form-control" placeholder="Seu nome" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">E-mail Institucional</label>
                    <input type="email" name="email" class="form-control" placeholder="exemplo@email.com" value="{{ old('email') }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Localização</label>
                        <input type="text" name="location" class="form-control" placeholder="Cidade/UF" value="{{ old('location') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contato (Celular)</label>
                        <input type="text" name="number" class="form-control" placeholder="(00) 00000-0000" value="{{ old('number') }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Confirmar Senha</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-register shadow">Finalizar Cadastro</button>

                <div class="text-center mt-4">
                    <span class="small text-muted">Já possui uma conta?</span>
                    <a href="{{ route('login') }}" class="small text-decoration-none fw-bold text-primary ms-1">Entrar aqui</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>