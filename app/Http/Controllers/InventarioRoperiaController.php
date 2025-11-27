<?php

namespace App\Http\Controllers;

use App\Models\InventarioRoperia;
use App\Models\ArticuloRoperia;
use App\Models\Alojamiento;
use Illuminate\Http\Request;

class InventarioRoperiaController extends Controller
{
    public function index()
    {
        $assets = ['chart', 'animation'];
        $inventarios = InventarioRoperia::with(['articulo', 'alojamiento'])
            ->orderBy('fecha_ultima_actualizacion', 'desc')
            ->paginate(15);

        $articulos = ArticuloRoperia::where('estado', 'activo')->orderBy('nombre')->get();
        $alojamientos = Alojamiento::orderBy('nombre')->get();

        return view('inventario-roperia.index', compact('assets', 'inventarios', 'articulos', 'alojamientos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_articulo' => 'required|exists:articulo_roperia,id_articulo',
            'id_alojamiento' => 'required|exists:alojamientos,id_alojamiento',
            'cantidad_total' => 'required|integer|min:0',
            'cantidad_disponible' => 'required|integer|min:0',
            'cantidad_en_uso' => 'required|integer|min:0',
            'cantidad_lavanderia' => 'required|integer|min:0',
            'cantidad_danada' => 'required|integer|min:0',
            'fecha_ultima_actualizacion' => 'required|date',
        ]);

        InventarioRoperia::create($validated);

        return redirect()->route('inventario-roperia.index')
            ->with('success', 'Inventario de ropería creado exitosamente.');
    }

    public function update(Request $request, $id)
    {
        $inventario = InventarioRoperia::findOrFail($id);

        $validated = $request->validate([
            'id_articulo' => 'required|exists:articulo_roperia,id_articulo',
            'id_alojamiento' => 'required|exists:alojamientos,id_alojamiento',
            'cantidad_total' => 'required|integer|min:0',
            'cantidad_disponible' => 'required|integer|min:0',
            'cantidad_en_uso' => 'required|integer|min:0',
            'cantidad_lavanderia' => 'required|integer|min:0',
            'cantidad_danada' => 'required|integer|min:0',
            'fecha_ultima_actualizacion' => 'required|date',
        ]);

        $inventario->update($validated);

        return redirect()->route('inventario-roperia.index')
            ->with('success', 'Inventario de ropería actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $inventario = InventarioRoperia::findOrFail($id);
        $inventario->delete();

        return redirect()->route('inventario-roperia.index')
            ->with('success', 'Inventario de ropería eliminado exitosamente.');
    }
}
