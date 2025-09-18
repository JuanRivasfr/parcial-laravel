@extends('layouts.app')
@section('title','Editar Cliente')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title mb-4 text-center">Editar Cliente</h2>

            <form action="{{ route('clients.update', $client) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Tipo documento</label>
                    <input type="text" name="document_type" class="form-control" value="{{ old('document_type', $client->document_type) }}">
                </div>
                <div class="mb-3">
                    <label>Número documento</label>
                    <input type="text" name="document_number" class="form-control" value="{{ old('document_number', $client->document_number) }}">
                </div>
                <div class="mb-3">
                    <label>Nombre</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name',$client->name) }}" required>
                </div>
                <div class="mb-3">
                    <label>Dirección</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address',$client->address) }}">
                </div>
                <div class="mb-3">
                    <label>Ciudad</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city',$client->city) }}">
                </div>
                <div class="mb-3">
                    <label>Teléfono</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone',$client->phone) }}">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('clients.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button class="btn btn-success">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
