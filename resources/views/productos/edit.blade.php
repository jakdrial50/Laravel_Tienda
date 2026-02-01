@extends('layouts.app')

@section('contenido')

<h2 class="mb-4">Editar Producto</h2>
@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('productos.update', $producto) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input 
            type="text" 
            name="nombre" 
            class="form-control"
            value="{{ old('nombre', $producto->nombre) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input 
            type="number" 
            step="0.01" 
            name="precio" 
            class="form-control"
            value="{{ old('precio', $producto->precio) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Categoría</label>
        <select name="categoria_id" class="form-select">
            <option value="">Seleccione</option>
            @foreach($categorias as $c)
                <option 
                    value="{{ $c->id }}"
                    {{ old('categoria_id', $producto->categoria_id) == $c->id ? 'selected' : '' }}>
                    {{ $c->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Proveedor</label>
        <select name="proveedor_id" class="form-select">
            <option value="">Seleccione</option>
            @foreach($proveedores as $p)
                <option 
                    value="{{ $p->id }}"
                    {{ old('proveedor_id', $producto->proveedor_id) == $p->id ? 'selected' : '' }}>
                    {{ $p->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary">Actualizar</button>
    <a href="{{ route('productos.index') }}" class="btn btn-secondary">
        Cancelar
    </a>
</form>
