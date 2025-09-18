@extends('layouts.app')
@section('title','Editar Producto')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h2 class="card-title mb-4 text-center">Editar Producto</h2>

            <form action="{{ route('products.update',$product) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name',$product->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description',$product->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" name="price" step="0.01" class="form-control" value="{{ old('price',$product->price) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tipo</label>
                    <select name="type" class="form-select" required>
                        <option value="empanada" {{ old('type',$product->type)=='empanada'?'selected':'' }}>Empanada</option>
                        <option value="papa" {{ old('type',$product->type)=='papa'?'selected':'' }}>Papa rellena</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button class="btn btn-success">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
