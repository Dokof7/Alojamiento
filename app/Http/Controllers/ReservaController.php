<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Cliente;
use App\Models\Cuarto;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservas = Reserva::with(['cliente', 'cuarto.alojamiento'])->latest()->get();
        return view('reservas.index', compact('reservas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::where('estado', 'active')->get();
        $cuartos = Cuarto::with(['alojamiento', 'tipoCuarto'])
                         ->where('estado', 'disponible')
                         ->get();
        return view('reservas.create', compact('clientes', 'cuartos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Obtener cuarto con relaciones
        $cuarto = Cuarto::with('tipoCuarto')->findOrFail($request->id_cuarto);

        $validated = $request->validate([
            'id_cliente' => 'required|exists:clientes,id_cliente',
            'id_cuarto' => 'required|exists:cuartos,id_cuarto',
            'fecha_checkin' => 'required|date|after_or_equal:today',
            'fecha_checkout' => 'required|date|after:fecha_checkin',
            'num_personas' => [
                'required',
                'integer',
                'min:' . $cuarto->tipoCuarto->capacidad_minima,
                'max:' . $cuarto->tipoCuarto->capacidad_maxima,
            ],
            'notas' => 'nullable|string',
        ]);

        // Calcular precio total estimado
        $checkin = Carbon::parse($validated['fecha_checkin']);
        $checkout = Carbon::parse($validated['fecha_checkout']);
        $dias = $checkout->diffInDays($checkin);

        $precio_base = $dias * $cuarto->precio_base_noche;
        $personas_extra = max(0, $validated['num_personas'] - $cuarto->tipoCuarto->capacidad_minima);
        $precio_extra = $personas_extra * $cuarto->precio_persona_adicional * $dias;

        $validated['precio_total_estimado'] = $precio_base + $precio_extra;
        $validated['estado'] = 'pendiente';
        $validated['fecha_creacion'] = now();

        Reserva::create($validated);

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reserva $reserva)
    {
        $reserva->load(['cliente', 'cuarto.tipoCuarto.alojamiento', 'pagos', 'huespedes', 'pedidosProductos']);
        return view('reservas.show', compact('reserva'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reserva $reserva)
    {
        $clientes = Cliente::where('estado', 'active')->get();
        $cuartos = Cuarto::with(['alojamiento', 'tipoCuarto'])->where('estado', 'disponible')->get();
        return view('reservas.edit', compact('reserva', 'clientes', 'cuartos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reserva $reserva)
    {
        $cuarto = Cuarto::with('tipoCuarto')->findOrFail($request->id_cuarto);

        $validated = $request->validate([
            'id_cliente' => 'required|exists:clientes,id_cliente',
            'id_cuarto' => 'required|exists:cuartos,id_cuarto',
            'fecha_checkin' => 'required|date',
            'fecha_checkout' => 'required|date|after:fecha_checkin',
            'num_personas' => [
                'required',
                'integer',
                'min:' . $cuarto->tipoCuarto->capacidad_minima,
                'max:' . $cuarto->tipoCuarto->capacidad_maxima,
            ],
            'estado' => 'required|in:pendiente,checkin_realizado,checkout_realizado,cancelada',
            'notas' => 'nullable|string',
        ]);

        // Recalcular precio si cambió algo relevante
        $checkin = Carbon::parse($validated['fecha_checkin']);
        $checkout = Carbon::parse($validated['fecha_checkout']);
        $dias = $checkout->diffInDays($checkin);

        $precio_base = $dias * $cuarto->precio_base_noche;
        $personas_extra = max(0, $validated['num_personas'] - $cuarto->tipoCuarto->capacidad_minima);
        $precio_extra = $personas_extra * $cuarto->precio_persona_adicional * $dias;

        $validated['precio_total_estimado'] = $precio_base + $precio_extra;
        $validated['fecha_modificacion'] = now();

        $reserva->update($validated);

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reserva $reserva)
    {
        try {
            $reserva->delete();
            return redirect()->route('reservas.index')
                ->with('success', 'Reserva eliminada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('reservas.index')
                ->with('error', 'No se puede eliminar la reserva porque tiene pagos asociados.');
        }
    }
}
