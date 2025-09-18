@extends('layouts.app')
@section('title','Productos')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Productos</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Nuevo Producto</a>
    </div>

    @if($products->isEmpty())
        <div class="alert alert-info text-center">No hay productos registrados.</div>
    @else
        <div class="row g-4">
            @foreach($products as $p)
                <div class="col-md-4">
                    <div class="card shadow-sm h-100 border-0">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title">{{ $p->name }}</h5>
                                <p class="card-text mb-1"><strong>Precio:</strong> {{ number_format($p->price,0,',','.') }}</p>
                                <p class="card-text mb-1"><strong>Tipo:</strong> {{ ucfirst($p->type) }}</p>
                            </div>
                            <div class="mt-3 d-flex gap-2">
                                <a href="{{ route('products.edit', $p) }}" class="btn btn-warning w-50">Editar</a>
                                <form action="{{ route('products.destroy', $p) }}" method="POST" class="w-50">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger w-100" onclick="return confirm('¿Borrar este producto?')">Borrar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
