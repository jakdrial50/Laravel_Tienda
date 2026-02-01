<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Proveedor;

class ProductoController extends Controller
{
    public function index() {
        $productos = Producto::with(['categoria','proveedor'])->get();
        return view('productos.index', compact('productos'));
    }

    public function create() {
        $categorias = Categoria::all();
        $proveedores = Proveedor::all();
        return view('productos.create', compact('categorias','proveedores'));
    }

    public function store(Request $request) {
        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric|min:0.01',
            'categoria_id' => 'required',
            'proveedor_id' => 'required'
        ]);

        Producto::create($request->all());
        return redirect()->route('productos.index');
    }

    public function edit(Producto $producto) {
        $categorias = Categoria::all();
        $proveedores = Proveedor::all();
        return view('productos.edit', compact('producto','categorias','proveedores'));
    }

    public function update(Request $request, Producto $producto) {
        $request->validate([
            'nombre' => 'required',
            'precio' => 'numeric|min:0.01',
            'categoria_id' => 'required',
            'proveedor_id' => 'required'
        ]);

        $producto->update($request->all());
        return redirect()->route('productos.index');
    }

    public function destroy(Producto $producto) {
        $producto->delete();
        return redirect()->route('productos.index');
    }
}
