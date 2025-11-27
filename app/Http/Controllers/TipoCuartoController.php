<?php

namespace App\Http\Controllers;

use App\Models\TipoCuarto;
use Illuminate\Http\Request;

class TipoCuartoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipos = TipoCuarto::withCount('cuartos')->latest()->get();
        return view('tipos-cuarto.index', compact('tipos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tipos-cuarto.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'capacidad_minima' => 'required|integer|min:1',
            'capacidad_maxima' => 'required|integer|min:1|gte:capacidad_minima',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:active,inactive',
        ]);

        TipoCuarto::create($validated);

        return redirect()->route('tipos-cuarto.index')
            ->with('success', 'Tipo de cuarto creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TipoCuarto $tipoCuarto)
    {
        $tipoCuarto->load('cuartos.alojamiento');
        return view('tipos-cuarto.show', compact('tipoCuarto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TipoCuarto $tipoCuarto)
    {
        return view('tipos-cuarto.edit', compact('tipoCuarto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TipoCuarto $tipoCuarto)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'capacidad_minima' => 'required|integer|min:1',
            'capacidad_maxima' => 'required|integer|min:1|gte:capacidad_minima',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:active,inactive',
        ]);

        $tipoCuarto->update($validated);

        return redirect()->route('tipos-cuarto.index')
            ->with('success', 'Tipo de cuarto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TipoCuarto $tipoCuarto)
    {
        try {
            $tipoCuarto->delete();
            return redirect()->route('tipos-cuarto.index')
                ->with('success', 'Tipo de cuarto eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('tipos-cuarto.index')
                ->with('error', 'No se puede eliminar el tipo de cuarto porque tiene cuartos asociados.');
        }
    }
}
