@extends('layouts.app')
@section('title','Admin')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 text-center">Panel de Administración</h1>

    <div class="row g-4">
        <!-- Gestión de productos -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Gestión de Productos</h5>
                    <p class="card-text text-muted">Crea, edita o elimina productos del sistema.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary w-100">
                        Ir a productos
                    </a>
                </div>
            </div>
        </div>

        <!-- Gestión de clientes -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Gestión de Clientes</h5>
                    <p class="card-text text-muted">Administra los datos de tus clientes registrados.</p>
                    <a href="{{ route('clients.index') }}" class="btn btn-success w-100">
                        Ir a clientes
                    </a>
                </div>
            </div>
        </div>

        <!-- Informes de ventas -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Informes de Ventas</h5>
                    <p class="card-text text-muted">Consulta las estadísticas y reportes de ventas.</p>
                    <a href="{{ route('admin.reports') }}" class="btn btn-warning w-100">
                        Ver informes
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
