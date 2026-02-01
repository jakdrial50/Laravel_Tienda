@extends('layouts.app')

@section('contenido')

<h2 class="mb-4">Nuevo Producto</h2>

<form method="POST" action="{{ route('productos.store') }}">
@csrf

<div class="mb-3">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Precio</label>
    <input type="number" step="0.01" name="precio" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Categoría</label>
    <select name="categoria_id" class="form-select">
        <option value="">Seleccione</option>
        @foreach($categorias as $c)
            <option value="{{ $c->id }}">{{ $c->nombre }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Proveedor</label>
    <select name="proveedor_id" class="form-select">
        <option value="">Seleccione</option>
        @foreach($proveedores as $p)
            <option value="{{ $p->id }}">{{ $p->nombre }}</option>
        @endforeach
    </select>
</div>

<button class="btn btn-success">Guardar</button>
<a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>

</form>

@endsection
