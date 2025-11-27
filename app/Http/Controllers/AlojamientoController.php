<?php

namespace App\Http\Controllers;

use App\Models\Alojamiento;
use Illuminate\Http\Request;

class AlojamientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alojamientos = Alojamiento::withCount('cuartos')->latest()->get();
        return view('alojamientos.index', compact('alojamientos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('alojamientos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string',
            'telefono' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'descripcion' => 'nullable|string',
            'numero_estrellas' => 'nullable|integer|min:1|max:5',
            'estado' => 'required|in:active,inactive',
        ]);

        Alojamiento::create($validated);

        return redirect()->route('alojamientos.index')
            ->with('success', 'Alojamiento creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Alojamiento $alojamiento)
    {
        $alojamiento->load('cuartos.tipoCuarto');
        return view('alojamientos.show', compact('alojamiento'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alojamiento $alojamiento)
    {
        return view('alojamientos.edit', compact('alojamiento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alojamiento $alojamiento)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string',
            'telefono' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'descripcion' => 'nullable|string',
            'numero_estrellas' => 'nullable|integer|min:1|max:5',
            'estado' => 'required|in:active,inactive',
        ]);

        $alojamiento->update($validated);

        return redirect()->route('alojamientos.index')
            ->with('success', 'Alojamiento actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alojamiento $alojamiento)
    {
        try {
            $alojamiento->delete();
            return redirect()->route('alojamientos.index')
                ->with('success', 'Alojamiento eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('alojamientos.index')
                ->with('error', 'No se puede eliminar el alojamiento porque tiene cuartos asociados.');
        }
    }
}
