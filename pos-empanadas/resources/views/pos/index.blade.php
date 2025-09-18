@extends('layouts.app')
@section('title','POS')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 text-center">Punto de Venta</h1>

    <form action="{{ route('pos.sell') }}" method="POST">
        @csrf

        <!-- Selección tipo cliente -->
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-body">
                <h5 class="card-title">Tipo de Cliente</h5>
                <div class="d-flex gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="client_type" id="mostrador" value="mostrador" checked>
                        <label class="form-check-label" for="mostrador">Mostrador</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="client_type" id="existing" value="existing">
                        <label class="form-check-label" for="existing">Cliente existente</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="client_type" id="new" value="new">
                        <label class="form-check-label" for="new">Nuevo cliente</label>
                    </div>
                </div>

                <!-- Cliente existente -->
                <div id="existing_client_box" class="mt-3" style="display:none;">
                    <label>Selecciona cliente</label>
                    <select name="client_id" class="form-select">
                        <option value="">-- Selecciona --</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} {{ $c->city ? '(' . $c->city . ')' : '' }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Nuevo cliente -->
                <div id="new_client_box" class="mt-3" style="display:none;">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label>Tipo documento</label>
                            <input type="text" class="form-control" name="new_client[type_doc]" placeholder="CC, NIT...">
                        </div>
                        <div class="col-md-4">
                            <label>Número documento</label>
                            <input type="text" class="form-control" name="new_client[num_doc]">
                        </div>
                        <div class="col-md-4">
                            <label>Nombre</label>
                            <input type="text" class="form-control" name="new_client[name]">
                        </div>
                        <div class="col-md-4">
                            <label>Dirección</label>
                            <input type="text" class="form-control" name="new_client[address]">
                        </div>
                        <div class="col-md-4">
                            <label>Ciudad</label>
                            <input type="text" class="form-control" name="new_client[city]">
                        </div>
                        <div class="col-md-4">
                            <label>Teléfono</label>
                            <input type="text" class="form-control" name="new_client[phone]">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de productos -->
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title mb-3">Productos</h5>
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $p)
                        <tr>
                            <td>{{ $p->name }}</td>
                            <td>{{ number_format($p->price,0,',','.') }}</td>
                            <td>
                                <input type="hidden" name="product_id[]" value="{{ $p->id }}">
                                <input type="number" name="quantity[]" min="0" value="0" class="form-control" style="width:100px">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <button class="btn btn-success w-100 mt-3">Registrar venta</button>
            </div>
        </div>
    </form>
</div>

<script>
document.querySelectorAll('input[name="client_type"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.getElementById('existing_client_box').style.display = (this.value === 'existing') ? 'block' : 'none';
        document.getElementById('new_client_box').style.display = (this.value === 'new') ? 'block' : 'none';
    });
});
</script>
@endsection
