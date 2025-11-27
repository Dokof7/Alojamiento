<?php

namespace App\Http\Controllers;

use App\Models\CategoriaProducto;
use Illuminate\Http\Request;

class CategoriaProductoController extends Controller
{
    public function index()
    {
        $assets = ['chart', 'animation'];
        $categorias = CategoriaProducto::withCount('productos')->paginate(15);

        return view('categorias-producto.index', compact('assets', 'categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias_producto,nombre',
            'descripcion' => 'nullable|string',
            'estado' => 'required|string',
        ]);

        CategoriaProducto::create($validated);

        return redirect()->route('categorias-producto.index')
            ->with('success', 'Categoría creada exitosamente.');
    }

    public function update(Request $request, $id)
    {
        $categoria = CategoriaProducto::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias_producto,nombre,' . $id . ',id_categoria',
            'descripcion' => 'nullable|string',
            'estado' => 'required|string',
        ]);

        $categoria->update($validated);

        return redirect()->route('categorias-producto.index')
            ->with('success', 'Categoría actualizada exitosamente.');
    }

    public function destroy($id)
    {
        $categoria = CategoriaProducto::findOrFail($id);
        
        if ($categoria->productos()->count() > 0) {
            return redirect()->route('categorias-producto.index')
                ->with('error', 'No se puede eliminar la categoría porque tiene productos asociados.');
        }

        $categoria->delete();

        return redirect()->route('categorias-producto.index')
            ->with('success', 'Categoría eliminada exitosamente.');
    }
}
