@extends('layouts.app')

@section('contenido')

<h2 class="mb-3">Listado de Productos</h2>

<a href="{{ route('productos.create') }}" class="btn btn-primary mb-3">
    Nuevo Producto
</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Categoría</th>
            <th>Proveedor</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @foreach($productos as $p)
        <tr>
            <td>{{ $p->nombre }}</td>
            <td>${{ $p->precio }}</td>
            <td>{{ $p->categoria->nombre }}</td>
            <td>{{ $p->proveedor->nombre }}</td>
            <td>
                <a href="{{ route('productos.edit',$p) }}" class="btn btn-warning btn-sm">
                    Editar
                </a>

                <form action="{{ route('productos.destroy',$p) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">
                        Eliminar
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@endsection

