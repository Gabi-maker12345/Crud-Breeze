<x-app-layout>
    <x-slot name="header">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Minha Área') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 shadow-xl sm:rounded-lg">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">Olá, {{ auth()->user()->name }}</h3>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#enrollModal" style="background-color: #28a745 !important;">
                        Nova Matrícula
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @forelse(auth()->user()->fresh()->subjects as $subject)
                        <div class="p-4 border-l-4 border-green-500 bg-gray-50 rounded-r-lg shadow-sm flex justify-between items-center">
                            <span class="text-sm font-semibold text-gray-700">{{ $subject->SubjectName }}</span>
                            <span class="text-[10px] bg-green-100 text-green-700 px-2 py-1 rounded-full uppercase font-bold">Ativo</span>
                        </div>
                    @empty
                        <div class="col-span-3 text-center py-10 bg-gray-50 rounded-lg border-2 border-dashed">
                            <p class="text-gray-500">Ainda não tens nenhuma disciplina matriculada.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="enrollModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('users.enroll') }}" method="POST">
                    @csrf @method('POST')
                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                    
                    <div class="modal-header">
                        <h5 class="modal-title">Selecionar Disciplinas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    
                    <div class="modal-body">
                        <div class="list-group">
                            @foreach($subjects as $subject)
                                <label class="list-group-item d-flex gap-2">
                                    <input class="form-check-input" type="checkbox" name="subjects[]" value="{{ $subject->id }}"
                                        {{ auth()->user()->subjects->contains($subject->id) ? 'checked' : '' }}>
                                    {{ $subject->SubjectName }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" style="background-color: #28a745 !important;">Salvar Matrículas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>