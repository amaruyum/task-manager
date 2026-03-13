@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Detalle de Tarea</h5>
                </div>

                <div class="card-body">
                    <h4>{{ $task->title }}</h4>
                    <p class="text-muted">{{ $task->description ?? 'Sin descripción.' }}</p>
                    <hr>
                    <p><strong>Estado:</strong>
                        <span class="badge bg-{{ $task->status === 'completada' ? 'success' : ($task->status === 'en_progreso' ? 'warning' : 'secondary') }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </p>
                    <p><strong>Fecha límite:</strong> {{ $task->due_date ?? 'No definida' }}</p>
                    <p><strong>Creada:</strong> {{ $task->created_at->format('d/m/Y H:i') }}</p>
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Volver</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection