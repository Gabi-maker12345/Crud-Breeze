<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Lixeira de Usuários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-danger">Usuários Deletados</h5>
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary">Voltar</a>
        </div>
        <div class="card-body">
            @if ($trash->isEmpty())
                <div class="text-center py-4">
                    <i class="material-icons-round fs-1 text-muted">delete_sweep</i>
                    <p class="mt-2">A lixeira está vazia.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Email</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($trash as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td class="text-center">
                                    <form action="{{ route('users.restore', $user->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-success" title="Restaurar"><i class="material-icons-round">restore</i></button>
                                    </form>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#forceDelete{{ $user->id }}"><i class="material-icons-round">dangerous</i></button>
                                </td>
                            </tr>
                            {{-- Modal Force Delete --}}
                            <div class="modal fade" id="forceDelete{{ $user->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-body text-center p-4">
                                            <h6>Apagar <b>{{ $user->name }}</b> permanentemente?</h6>
                                            <form action="{{ route('users.forceDelete', $user->id) }}" method="POST" class="mt-3">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Não</button>
                                                <button type="submit" class="btn btn-danger">Sim, apagar tudo</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>