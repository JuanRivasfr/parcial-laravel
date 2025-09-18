@extends('layouts.app')
@section('title','Informes de Ventas')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">Panel de Informes</h2>

    <!-- Estadísticas generales -->
    <div class="row g-4 mb-4">
        <div class="col-md-4 d-flex">
            <div class="card shadow-sm w-100 h-100 text-center">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h5 class="card-title">Total Ventas</h5>
                    <p class="display-6">{{ number_format($totalSales,0,',','.') }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 d-flex">
            <div class="card shadow-sm w-100 h-100 text-center">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h5 class="card-title">Número de Ventas</h5>
                    <p class="display-6">{{ $countSales }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 d-flex">
            <div class="card shadow-sm w-100 h-100 text-center">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h5 class="card-title">Clientes</h5>
                    <p>Mostrador: {{ $mostrador }}</p>
                    <p>Con cliente: {{ $conCliente }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficas fila superior -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-center">Ventas por tipo de producto</h5>
                    <div style="height:250px;">
                        <canvas id="chartProducts"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-center">Clientes</h5>
                    <div style="height:250px;">
                        <canvas id="chartClients"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfica fila inferior centrada -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-center">Ventas por ciudad</h5>
                    <div style="height:300px;">
                        <canvas id="chartCities"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Ventas por tipo de producto
    const ctxProducts = document.getElementById('chartProducts').getContext('2d');
    new Chart(ctxProducts, {
        type: 'bar',
        data: {
            labels: {!! json_encode($salesByType->pluck('type')) !!},
            datasets: [{
                label: 'Cantidad vendida',
                data: {!! json_encode($salesByType->pluck('total_qty')) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: { 
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero:true } }
        }
    });

    // Clientes (Mostrador vs Registrados)
    const ctxClients = document.getElementById('chartClients').getContext('2d');
    new Chart(ctxClients, {
        type: 'doughnut',
        data: {
            labels: ['Mostrador', 'Con cliente'],
            datasets: [{
                label: 'Clientes',
                data: [{{ $mostrador }}, {{ $conCliente }}],
                backgroundColor: [
                    'rgba(255, 206, 86, 0.6)',
                    'rgba(75, 192, 192, 0.6)'
                ],
                borderWidth: 1
            }]
        },
        options: { responsive:true, maintainAspectRatio:false }
    });

    // Ventas por ciudad
    const ctxCities = document.getElementById('chartCities').getContext('2d');
    new Chart(ctxCities, {
        type: 'pie',
        data: {
            labels: {!! json_encode($salesByCity->pluck('city')) !!},
            datasets: [{
                label: 'Ventas por ciudad',
                data: {!! json_encode($salesByCity->pluck('total_sales')) !!},
                backgroundColor: [
                    'rgba(255, 99, 132, 0.6)',
                    'rgba(54, 162, 235, 0.6)',
                    'rgba(255, 206, 86, 0.6)',
                    'rgba(75, 192, 192, 0.6)',
                    'rgba(153, 102, 255, 0.6)',
                    'rgba(255, 159, 64, 0.6)'
                ],
                borderWidth: 1
            }]
        },
        options: { responsive:true, maintainAspectRatio:false }
    });
</script>
@endsection
