<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal de Acesso | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .selection-card { 
            background: white; border-radius: 24px; padding: 2.5rem; 
            border: 1px solid #e2e8f0; transition: 0.3s; text-decoration: none !important;
            display: block; text-align: center; color: #1e293b;
        }
        .selection-card:hover { transform: translateY(-10px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); border-color: #4f46e5; }
        .icon-box { width: 70px; height: 70px; border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; }
        .admin-theme { background: #1e293b; color: #f8fafc; }
        .user-theme { background: #4f46e5; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="fw-bold">Bem-vindo ao <span style="color: #4f46e5;">Portal de Acesso</span></h1>
            <p class="text-muted">Escolha o seu tipo de acesso para continuar</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <a href="{{ route('admin.login') }}" class="selection-card">
                    <div class="icon-box admin-theme"><i class="material-icons-round fs-1">admin_panel_settings</i></div>
                    <h4 class="fw-bold">Administrador</h4>
                    <p class="small text-muted">Gestão de usuários e relatórios</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('login') }}" class="selection-card">
                    <div class="icon-box user-theme"><i class="material-icons-round fs-1">person</i></div>
                    <h4 class="fw-bold">Aluno / Usuário</h4>
                    <p class="small text-muted">Acesse seu conteúdo e perfil</p>
                </a>
            </div>
        </div>
    </div>
</body>
</html>