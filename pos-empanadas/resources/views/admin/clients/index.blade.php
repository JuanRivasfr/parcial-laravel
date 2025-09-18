@extends('layouts.app')
@section('title','Clientes')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center d-flex justify-content-between align-items-center">
        Clientes
        <a href="{{ route('clients.create') }}" class="btn btn-primary">Nuevo</a>
    </h2>

    <div class="row g-4">
        @foreach($clients as $c)
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $c->name }}</h5>
                    <p class="card-text">
                        Documento: {{ $c->document_type }} {{ $c->document_number }}<br>
                        Ciudad: {{ $c->city ?? '-' }}<br>
                        Teléfono: {{ $c->phone ?? '-' }}
                    </p>
                    <a href="{{ route('clients.edit', $c) }}" class="btn btn-warning w-100 mb-2">Editar</a>
                    <form action="{{ route('clients.destroy', $c) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger w-100" onclick="return confirm('¿Borrar cliente?')">Borrar</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
