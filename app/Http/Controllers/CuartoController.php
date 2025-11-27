<?php

namespace App\Http\Controllers;

use App\Models\Cuarto;
use App\Models\Alojamiento;
use App\Models\TipoCuarto;
use Illuminate\Http\Request;

class CuartoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cuartos = Cuarto::with(['alojamiento', 'tipoCuarto'])->latest()->get();
        return view('cuartos.index', compact('cuartos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $alojamientos = Alojamiento::where('estado', 'active')->get();
        $tipos = TipoCuarto::where('estado', 'active')->get();
        return view('cuartos.create', compact('alojamientos', 'tipos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_alojamiento' => 'required|exists:alojamientos,id_alojamiento',
            'id_tipo' => 'required|exists:tipos_cuarto,id_tipo',
            'numero_cuarto' => 'required|string|max:255',
            'precio_base_noche' => 'required|numeric|min:0',
            'precio_persona_adicional' => 'required|numeric|min:0',
            'piso' => 'nullable|integer',
            'tiene_vista' => 'boolean',
            'estado' => 'required|in:disponible,ocupado,mantenimiento',
            'notas' => 'nullable|string',
        ]);

        $validated['tiene_vista'] = $request->has('tiene_vista');

        Cuarto::create($validated);

        return redirect()->route('cuartos.index')
            ->with('success', 'Cuarto creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cuarto $cuarto)
    {
        $cuarto->load(['alojamiento', 'tipoCuarto', 'reservas.cliente']);
        return view('cuartos.show', compact('cuarto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cuarto $cuarto)
    {
        $alojamientos = Alojamiento::where('estado', 'active')->get();
        $tipos = TipoCuarto::where('estado', 'active')->get();
        return view('cuartos.edit', compact('cuarto', 'alojamientos', 'tipos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cuarto $cuarto)
    {
        $validated = $request->validate([
            'id_alojamiento' => 'required|exists:alojamientos,id_alojamiento',
            'id_tipo' => 'required|exists:tipos_cuarto,id_tipo',
            'numero_cuarto' => 'required|string|max:255',
            'precio_base_noche' => 'required|numeric|min:0',
            'precio_persona_adicional' => 'required|numeric|min:0',
            'piso' => 'nullable|integer',
            'tiene_vista' => 'boolean',
            'estado' => 'required|in:disponible,ocupado,mantenimiento',
            'notas' => 'nullable|string',
        ]);

        $validated['tiene_vista'] = $request->has('tiene_vista');

        $cuarto->update($validated);

        return redirect()->route('cuartos.index')
            ->with('success', 'Cuarto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cuarto $cuarto)
    {
        try {
            $cuarto->delete();
            return redirect()->route('cuartos.index')
                ->with('success', 'Cuarto eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('cuartos.index')
                ->with('error', 'No se puede eliminar el cuarto porque tiene reservas asociadas.');
        }
    }
}
