@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Dashboard</div>

                <div class="card-body">
                    <h5>Bienvenido, {{ Auth::user()->name }}!</h5>
                    <p>Tu rol: 
                        @foreach(Auth::user()->roles as $role)
                            <span class="badge bg-primary">{{ ucfirst($role->name) }}</span>
                        @endforeach
                    </p>
                    <hr>
                    <div class="d-flex gap-2">
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-primary">Ver Tareas</a>
                        @can('ver usuarios')
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Ver Usuarios</a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection