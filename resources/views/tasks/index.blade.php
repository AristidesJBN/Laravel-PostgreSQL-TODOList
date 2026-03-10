<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Lista de Tarefas</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>body { padding-top: 40px; }</style>
</head>
<body class="bg-light">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="mb-4">Lista de Tarefas</h1>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ url('/tasks') }}" method="POST" class="mb-4">
                @csrf
                <div class="input-group">
                    <input type="text" name="title" class="form-control" placeholder="Nova tarefa" required>
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">Adicionar</button>
                    </div>
                </div>
            </form>

            <ul class="list-group">
                @forelse($tasks as $task)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            @if($task->is_completed)
                                <span class="text-muted"><s>{{ $task->title }}</s></span>
                            @else
                                {{ $task->title }}
                            @endif
                        </div>
                        <div>
                            @if(!$task->is_completed)
                                <form action="{{ url('/tasks/'.$task->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-success">Concluir</button>
                                </form>
                            @endif

                            <form action="{{ url('/tasks/'.$task->id) }}" method="POST" style="display:inline-block; margin-left:6px;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Deletar tarefa?')">Excluir</button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="list-group-item">Nenhuma tarefa encontrada.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
