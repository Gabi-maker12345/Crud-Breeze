<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Gestão de Disciplinas</title>
    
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
                    <div class="brand-logo"><i class="material-icons-round" style="color: #28a745;">auto_stories</i></div>
                    <h1 class="brand-title">Gestão de <span>Disciplinas</span></h1>
                </div>

                <div class="ms-auto d-flex align-items-center">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary me-3">Voltar ao Painel</a>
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
            <div class="alert alert-success border-0 shadow-sm mb-4" style="background-color: #d4edda; color: #155724;">
                {{ session('success') }}
            </div>
        @endif

        <div class="content-card shadow-sm p-4">
            <div class="row align-items-center mb-4">
                <div class="col-md-6">
                    <h2 class="section-title">Disciplinas Ativas</h2>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#addSubjectModal" style="background-color: #28a745; border-color: #28a745;">
                        <i class="material-icons-round align-middle">add</i> Nova Disciplina
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th>Nome da Disciplina</th>
                            <th>Código / Ref</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subjects as $subject)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-table me-3" style="background-color: #eafaf1; color: #28a745;">
                                        {{ substr($subject->SubjectName, 0, 1) }}
                                    </div>
                                    <div class="fw-bold text-dark">{{ $subject->SubjectName }}</div>
                                </div>
                            </td>
                            <td><span class="badge" style="background-color: #eafaf1; color: #28a745; padding: 0.5em 1em;">#{{ $subject->id }}</span></td>
                            <td>
                                <div class="action-buttons justify-content-center">
                                    <button class="btn-action btn-edit" data-bs-toggle="modal" data-bs-target="#editSubjectModal{{ $subject->id }}">
                                        <i class="material-icons-round">edit</i>
                                    </button>
                                    
                                    <button class="btn-action btn-delete" data-bs-toggle="modal" data-bs-target="#deleteSubjectModal{{ $subject->id }}">
                                        <i class="material-icons-round">delete_sweep</i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">Nenhuma disciplina cadastrada.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

@foreach($subjects as $subject)
    <div class="modal fade" id="editSubjectModal{{ $subject->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-header">
                        <h5 class="fw-bold">Editar Disciplina</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nome da Disciplina</label>
                            <input type="text" name="name" value="{{ $subject->name }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" style="background-color: #28a745;">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteSubjectModal{{ $subject->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-5">
                <div class="icon-box-danger mb-4" style="color: #dc3545;">
                    <i class="material-icons-round" style="font-size: 3rem;">warning</i>
                </div>
                <h4 class="fw-bold">Remover {{ $subject->name }}?</h4>
                <p class="text-muted">Esta ação não pode ser desfeita.</p>
                <div class="d-flex justify-content-center gap-2 mt-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">Confirmar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

<div class="modal fade" id="addSubjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('subjects.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Nova Disciplina</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nome da Disciplina</label>
                        <input type="text" name="SubjectName" class="form-control" placeholder="Ex: Matemática" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success px-4" style="background-color: #28a745;">Cadastrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>