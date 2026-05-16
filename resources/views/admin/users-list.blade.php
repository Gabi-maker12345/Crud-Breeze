<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Gestão de Utilizadores</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="dashboard-wrapper">
    <header class="main-header">
        <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
            <div class="container-fluid">
                <div class="brand">
                    <div class="brand-logo"><i class="material-icons-round">account_circle</i></div>
                    <h1 class="brand-title">Painel do <span>Admin</span></h1>
                </div>

                <div class="ms-auto d-flex align-items-center">
                    <div class="text-end d-none d-sm-block me-3">
                        <div class="fw-bold mb-0" style="font-size: 0.9rem;">{{ auth()->user()->email }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">Sair</button>
                    </form>
                </div>
            </div>
        </nav>
    </header>

    <main class="container-fluid py-4">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
        @endif

        <div class="content-card shadow-sm p-4">
            <div class="row align-items-center mb-4">
                <div class="col-md-6">
                    <h2 class="section-title">Lista de Utilizadores</h2>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('users.deleteds') }}" class="btn btn-outline-secondary me-2">
                        <i class="material-icons-round align-middle">delete_outline</i> Lixeira
                    </a>

                    <button class="btn btn-primary shadow-primary me-2" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                        <i class="material-icons-round align-middle">add</i> Novo Utilizador
                    </button>

                    <a href="{{ route('subjects.index') }}" class="btn btn-primary shadow-primary me-2">
                        <i class="material-icons-round align-middle">auto_stories</i> Nova Disciplina
                    </a>

                    <button class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#listAdminModal">
                        <i class="material-icons-round align-middle">security</i> Ver Admins
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th>Identidade</th>
                            <th>Localização</th>
                            <th>Contato</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-table me-3">{{ substr($user->name, 0, 1) }}</div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $user->name }}</div>
                                        <div class="text-muted small">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge-soft-primary">
                                    <i class="material-icons-round">place</i> {{ $user->location }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $user->number }}</td>
                            <td>
                                <div class="action-buttons justify-content-center">
                                    <button class="btn-action btn-edit" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                        <i class="material-icons-round">edit</i>
                                    </button>
                                    
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#enrollModal{{ $user->id }}">
                                        <i class="material-icons-round">auto_stories</i>
                                    </button>

                                    <button class="btn-action btn-delete" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $user->id }}">
                                        <i class="material-icons-round">delete_sweep</i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

@foreach($users as $user)
    <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-header">
                        <h5 class="fw-bold">Editar Utilizador</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nome</label>
                            <input type="text" name="name" value="{{ $user->name }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" value="{{ $user->email }}" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Localização</label>
                                <input type="text" name="location" value="{{ $user->location }}" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Contato</label>
                                <input type="text" name="number" value="{{ $user->number }}" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="enrollModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('users.enroll') }}" method="POST">
                @csrf @method('POST')
                <input type="hidden" name="user_id" value="{{ $user->id }}">
                
                <div class="modal-header">
                    <h5 class="modal-title font-bold">Disciplinas de {{ $user->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body text-left">
                    <p class="text-gray-600 mb-3 text-sm">Selecione as disciplinas para este usuário:</p>
                    <div class="list-group">
                        @foreach($subjects as $subject)
                            <label class="list-group-item d-flex gap-2">
                                <input class="form-check-input" type="checkbox" name="subjects[]" value="{{ $subject->id }}"
                                    {{-- Verifica se ESTE usuário específico já tem ESTA disciplina --}}
                                    {{ $user->subjects->contains($subject->id) ? 'checked' : '' }}>
                                {{ $subject->SubjectName }}
                            </label>
                        @endforeach
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-success" style="background-color: #28a745 !important;">
                        Atualizar Matrículas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

    <div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-5 justify-content-center">
                <div class="icon-box-danger mb-4 justify-content-center" style="color: #dc3545;">
                    <i class="material-icons-round" style="font-size: 3rem;">warning</i>
                </div>
                <h4 class="fw-bold">Eliminar {{ $user->name }}?</h4>
                <p class="text-muted">O registo será enviado para a lixeira.</p>
                <div class="d-flex justify-content-center gap-2 mt-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">Confirmar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Novo Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3"><label class="form-label small fw-bold">Nome</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small fw-bold">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label small fw-bold">Endereço</label><input type="text" name="location" class="form-control"></div>
                        <div class="col-md-6 mb-3"><label class="form-label small fw-bold">Telefone</label><input type="text" name="number" class="form-control"></div>
                    </div>
                    <div class="mb-3"><label class="form-label small fw-bold">Senha</label><input type="password" name="password" class="form-control" required></div>
                    
                    <div class="form-check form-switch p-3 bg-light rounded-3 border">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="is_admin" value="1" id="checkIsAdmin">
                        <label class="form-check-label fw-bold text-dark" for="checkIsAdmin">
                            <i class="material-icons-round align-middle me-1 fs-6">admin_panel_settings</i> Definir como Administrador
                        </label>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary px-4 shadow-primary">Cadastrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="listAdminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold d-flex align-items-center">
                    <i class="material-icons-round me-2 text-dark">shield</i>
                    Administradores do Sistema
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>E-mail</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($admins as $adm)
                            <tr>
                                <td class="ps-4 fw-bold">#{{ $adm->id }}</td>
                                <td>
                                    {{ $adm->email }}
                                    @if($adm->id === auth()->id())
                                        <span class="badge bg-primary ms-2" style="font-size: 0.65rem;">VOCÊ</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($adm->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $adm->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger p-0" onclick="return confirm('Remover privilégios deste admin?')">
                                                <i class="material-icons-round">delete_forever</i>
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-link text-muted p-0" disabled title="Você não pode excluir sua própria conta">
                                            <i class="material-icons-round">block</i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">Nenhum administrador encontrado.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>