<?php

namespace App\Http\Controllers;

use App\Models\ArticuloRoperia;
use Illuminate\Http\Request;

class ArticuloRoperiaController extends Controller
{
    public function index()
    {
        $assets = ['chart', 'animation'];
        $articulos = ArticuloRoperia::paginate(15);

        return view('articulos-roperia.index', compact('assets', 'articulos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|string',
            'talla_medida' => 'nullable|string|max:50',
            'costo_unitario' => 'required|numeric|min:0',
            'vida_util_dias' => 'required|integer|min:1',
            'estado' => 'required|string',
        ]);

        ArticuloRoperia::create($validated);

        return redirect()->route('articulos-roperia.index')
            ->with('success', 'Artículo de ropería creado exitosamente.');
    }

    public function update(Request $request, $id)
    {
        $articulo = ArticuloRoperia::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|string',
            'talla_medida' => 'nullable|string|max:50',
            'costo_unitario' => 'required|numeric|min:0',
            'vida_util_dias' => 'required|integer|min:1',
            'estado' => 'required|string',
        ]);

        $articulo->update($validated);

        return redirect()->route('articulos-roperia.index')
            ->with('success', 'Artículo de ropería actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $articulo = ArticuloRoperia::findOrFail($id);

        if ($articulo->inventarios()->count() > 0 || $articulo->asignaciones()->count() > 0) {
            return redirect()->route('articulos-roperia.index')
                ->with('error', 'No se puede eliminar el artículo porque tiene inventarios o asignaciones asociadas.');
        }

        $articulo->delete();

        return redirect()->route('articulos-roperia.index')
            ->with('success', 'Artículo de ropería eliminado exitosamente.');
    }
}
