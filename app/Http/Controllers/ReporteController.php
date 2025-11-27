<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reserva;
use App\Models\Cliente;
use App\Models\Cuarto;
use App\Models\Alojamiento;
use App\Models\PagoReserva;
use App\Models\Producto;
use App\Models\PedidoProducto;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    /**
     * Display reports dashboard
     */
    public function index()
    {
        return view('reportes.index');
    }

    /**
     * Occupancy Report - Reporte de Ocupación
     */
    public function ocupacion(Request $request)
    {
        $fecha_inicio = $request->input('fecha_inicio', now()->startOfMonth()->toDateString());
        $fecha_fin = $request->input('fecha_fin', now()->endOfMonth()->toDateString());
        $id_alojamiento = $request->input('id_alojamiento');

        // Get all accommodations for filter
        $alojamientos = Alojamiento::where('estado', 'active')->get();

        // Build query
        $query = Reserva::whereBetween('fecha_checkin', [$fecha_inicio, $fecha_fin])
                        ->whereIn('estado', ['pendiente', 'checkin_realizado', 'checkout_realizado']);

        if ($id_alojamiento) {
            $query->whereHas('cuarto', function($q) use ($id_alojamiento) {
                $q->where('id_alojamiento', $id_alojamiento);
            });
        }

        $reservas = $query->with(['cuarto.alojamiento', 'cliente'])->get();

        // Calculate statistics
        $totalCuartos = Cuarto::where('estado', 'available')
                              ->when($id_alojamiento, function($q) use ($id_alojamiento) {
                                  $q->where('id_alojamiento', $id_alojamiento);
                              })
                              ->count();

        $cuartosOcupados = $reservas->where('estado', 'checkin_realizado')->count();
        $porcentajeOcupacion = $totalCuartos > 0 ? ($cuartosOcupados / $totalCuartos) * 100 : 0;

        // Group by accommodation
        $ocupacionPorAlojamiento = $reservas->groupBy('cuarto.id_alojamiento')
            ->map(function($grupo) {
                return [
                    'alojamiento' => $grupo->first()->cuarto->alojamiento->nombre,
                    'total_reservas' => $grupo->count(),
                    'checkin_realizado' => $grupo->where('estado', 'checkin_realizado')->count(),
                    'checkout_realizado' => $grupo->where('estado', 'checkout_realizado')->count(),
                ];
            });

        return view('reportes.ocupacion', compact(
            'reservas',
            'alojamientos',
            'fecha_inicio',
            'fecha_fin',
            'id_alojamiento',
            'totalCuartos',
            'cuartosOcupados',
            'porcentajeOcupacion',
            'ocupacionPorAlojamiento'
        ));
    }

    /**
     * Revenue Report - Reporte de Ingresos
     */
    public function ingresos(Request $request)
    {
        $fecha_inicio = $request->input('fecha_inicio', now()->startOfMonth()->toDateString());
        $fecha_fin = $request->input('fecha_fin', now()->endOfMonth()->toDateString());
        $tipo_reporte = $request->input('tipo_reporte', 'diario'); // diario, mensual, anual

        // Get reservations with payments
        $reservas = Reserva::whereBetween('fecha_checkin', [$fecha_inicio, $fecha_fin])
                           ->with(['pagos', 'cuarto.alojamiento'])
                           ->get();

        // Calculate totals
        $totalReservas = $reservas->sum('precio_total_estimado');
        $totalPagado = $reservas->sum(function($reserva) {
            return $reserva->pagos->where('estado_pago', 'completed')->sum('monto_pago');
        });
        $totalPendiente = $totalReservas - $totalPagado;

        // Group by date based on report type
        $ingresosPorPeriodo = $reservas->groupBy(function($reserva) use ($tipo_reporte) {
            $fecha = Carbon::parse($reserva->fecha_checkin);
            switch($tipo_reporte) {
                case 'mensual':
                    return $fecha->format('Y-m');
                case 'anual':
                    return $fecha->format('Y');
                default:
                    return $fecha->format('Y-m-d');
            }
        })->map(function($grupo) {
            return [
                'total_reservas' => $grupo->count(),
                'total_estimado' => $grupo->sum('precio_total_estimado'),
                'total_pagado' => $grupo->sum(function($r) {
                    return $r->pagos->where('estado_pago', 'completed')->sum('monto_pago');
                }),
            ];
        });

        // Group by accommodation
        $ingresosPorAlojamiento = $reservas->groupBy('cuarto.id_alojamiento')
            ->map(function($grupo) {
                return [
                    'alojamiento' => $grupo->first()->cuarto->alojamiento->nombre,
                    'total_reservas' => $grupo->count(),
                    'total_estimado' => $grupo->sum('precio_total_estimado'),
                    'total_pagado' => $grupo->sum(function($r) {
                        return $r->pagos->where('estado_pago', 'completed')->sum('monto_pago');
                    }),
                ];
            });

        // Payment methods breakdown
        $ingresosPorMetodo = DB::table('pagos_reserva')
            ->join('reservas', 'pagos_reserva.id_reserva', '=', 'reservas.id_reserva')
            ->whereBetween('reservas.fecha_checkin', [$fecha_inicio, $fecha_fin])
            ->where('pagos_reserva.estado_pago', 'completed')
            ->select('pagos_reserva.metodo_pago', DB::raw('SUM(monto_pago) as total'))
            ->groupBy('pagos_reserva.metodo_pago')
            ->get();

        return view('reportes.ingresos', compact(
            'fecha_inicio',
            'fecha_fin',
            'tipo_reporte',
            'totalReservas',
            'totalPagado',
            'totalPendiente',
            'ingresosPorPeriodo',
            'ingresosPorAlojamiento',
            'ingresosPorMetodo'
        ));
    }

    /**
     * Reservations Report - Reporte de Reservas
     */
    public function reservas(Request $request)
    {
        $fecha_inicio = $request->input('fecha_inicio', now()->startOfMonth()->toDateString());
        $fecha_fin = $request->input('fecha_fin', now()->endOfMonth()->toDateString());
        $estado = $request->input('estado');

        $query = Reserva::whereBetween('fecha_checkin', [$fecha_inicio, $fecha_fin])
                        ->with(['cliente', 'cuarto.alojamiento', 'cuarto.tipoCuarto']);

        if ($estado) {
            $query->where('estado', $estado);
        }

        $reservas = $query->get();

        // Statistics
        $totalReservas = $reservas->count();
        $reservasPendientes = $reservas->where('estado', 'pendiente')->count();
        $reservasCheckin = $reservas->where('estado', 'checkin_realizado')->count();
        $reservasFinalizadas = $reservas->where('estado', 'checkout_realizado')->count();
        $reservasCanceladas = $reservas->where('estado', 'cancelada')->count();

        // Average stay duration
        $promedioNoches = $reservas->avg(function($reserva) {
            return $reserva->fecha_checkin->diffInDays($reserva->fecha_checkout);
        });

        // Group by room type
        $reservasPorTipo = $reservas->groupBy('cuarto.id_tipo')
            ->map(function($grupo) {
                return [
                    'tipo' => $grupo->first()->cuarto->tipoCuarto->nombre,
                    'cantidad' => $grupo->count(),
                    'total_ingresos' => $grupo->sum('precio_total_estimado'),
                ];
            });

        return view('reportes.reservas', compact(
            'reservas',
            'fecha_inicio',
            'fecha_fin',
            'estado',
            'totalReservas',
            'reservasPendientes',
            'reservasCheckin',
            'reservasFinalizadas',
            'reservasCanceladas',
            'promedioNoches',
            'reservasPorTipo'
        ));
    }

    /**
     * Clients Report - Reporte de Clientes
     */
    public function clientes(Request $request)
    {
        $tipo_reporte = $request->input('tipo_reporte', 'mas_reservas'); // mas_reservas, mas_gastos, nuevos

        $clientes = Cliente::with(['reservas' => function($query) {
            $query->with('pagos');
        }])->get();

        // Calculate client statistics
        $clientesData = $clientes->map(function($cliente) {
            $totalReservas = $cliente->reservas->count();
            $totalGastado = $cliente->reservas->sum(function($reserva) {
                return $reserva->pagos->where('estado_pago', 'completed')->sum('monto_pago');
            });
            $ultimaReserva = $cliente->reservas->sortByDesc('fecha_checkin')->first();

            return [
                'cliente' => $cliente,
                'total_reservas' => $totalReservas,
                'total_gastado' => $totalGastado,
                'ultima_reserva' => $ultimaReserva ? $ultimaReserva->fecha_checkin : null,
                'estado' => $cliente->estado,
            ];
        });

        // Sort based on report type
        switch($tipo_reporte) {
            case 'mas_gastos':
                $clientesData = $clientesData->sortByDesc('total_gastado');
                break;
            case 'nuevos':
                $clientesData = $clientesData->sortByDesc('cliente.fecha_registro');
                break;
            default: // mas_reservas
                $clientesData = $clientesData->sortByDesc('total_reservas');
                break;
        }

        // Statistics
        $totalClientes = $clientes->count();
        $clientesActivos = $clientes->where('estado', 'active')->count();
        $clientesInactivos = $clientes->where('estado', 'inactive')->count();

        return view('reportes.clientes', compact(
            'clientesData',
            'tipo_reporte',
            'totalClientes',
            'clientesActivos',
            'clientesInactivos'
        ));
    }

    /**
     * Inventory Report - Reporte de Inventario
     */
    public function inventario(Request $request)
    {
        $categoria = $request->input('categoria');

        $query = Producto::with(['categoria', 'proveedor']);

        if ($categoria) {
            $query->where('id_categoria', $categoria);
        }

        $productos = $query->get();

        // Calculate statistics
        $totalProductos = $productos->count();
        $productosActivos = $productos->where('estado', 'active')->count();
        $productosInactivos = $productos->where('estado', 'inactive')->count();
        $stockBajo = $productos->filter(function($producto) {
            return $producto->stock_actual <= $producto->stock_minimo;
        });

        // Products with low stock
        $productosBajoStock = $stockBajo->sortBy('stock_actual');

        // Most consumed products (from orders)
        $productosMasVendidos = DB::table('pedidos_productos')
            ->join('productos', 'pedidos_productos.id_producto', '=', 'productos.id_producto')
            ->select('productos.nombre', DB::raw('SUM(pedidos_productos.cantidad) as total_vendido'))
            ->groupBy('productos.id_producto', 'productos.nombre')
            ->orderByDesc('total_vendido')
            ->limit(10)
            ->get();

        return view('reportes.inventario', compact(
            'productos',
            'categoria',
            'totalProductos',
            'productosActivos',
            'productosInactivos',
            'productosBajoStock',
            'productosMasVendidos'
        ));
    }
}
