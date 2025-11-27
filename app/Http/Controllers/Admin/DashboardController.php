<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cuarto;
use App\Models\Reserva;
use App\Models\Cliente;
use App\Models\PagoReserva;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $assets = ['chart', 'animation'];

        // Habitaciones disponibles
        $habitacionesDisponibles = Cuarto::where('estado', 'disponible')->count();

        // Reservas activas (que están en curso)
        $reservasActivas = Reserva::where('estado', 'confirmada')
            ->whereDate('fecha_checkin', '<=', now())
            ->whereDate('fecha_checkout', '>=', now())
            ->count();

        // Huéspedes del mes
        $huespedesDelMes = Cliente::whereHas('reservas', function($query) {
                $query->whereMonth('fecha_checkin', now()->month)
                      ->whereYear('fecha_checkin', now()->year);
            })->count();

        // Ingresos del mes
        $ingresosDelMes = PagoReserva::whereHas('reserva', function($query) {
                $query->whereMonth('fecha_checkin', now()->month)
                      ->whereYear('fecha_checkin', now()->year);
            })->sum('monto');

        // Total de habitaciones
        $totalHabitaciones = Cuarto::count();

        // Total de reservas
        $totalReservas = Reserva::count();

        // Total de clientes
        $totalClientes = Cliente::count();

        return view('admin.dashboard', compact(
            'assets',
            'habitacionesDisponibles',
            'reservasActivas',
            'huespedesDelMes',
            'ingresosDelMes',
            'totalHabitaciones',
            'totalReservas',
            'totalClientes'
        ));
    }
}
