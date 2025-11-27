<?php

namespace App\Http\Controllers;

use App\Models\PedidoProducto;
use App\Models\Producto;
use App\Models\Reserva;
use Illuminate\Http\Request;

class PedidoProductoController extends Controller
{
    public function index()
    {
        $assets = ['chart', 'animation'];
        $pedidos = PedidoProducto::with(['reserva.cliente'])
            ->orderBy('fecha_pedido', 'desc')
            ->paginate(15);

        return view('pedidos-productos.index', compact('assets', 'pedidos'));
    }

    public function create()
    {
        $assets = ['chart', 'animation'];
        $reservas = Reserva::with('cliente')->where('estado', 'confirmada')->get();
        $productos = Producto::all();

        return view('pedidos-productos.create', compact('assets', 'reservas', 'productos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_reserva' => 'required|exists:reservas,id_reserva',
            'fecha_pedido' => 'required|date',
            'fecha_entrega' => 'nullable|date',
            'subtotal' => 'required|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'estado' => 'required|string',
            'observaciones' => 'nullable|string',
        ]);

        $pedido = PedidoProducto::create($validated);

        return redirect()->route('pedidos-productos.show', $pedido->id_pedido)
            ->with('success', 'Pedido creado exitosamente.');
    }

    public function show($id)
    {
        $assets = ['chart', 'animation'];
        $pedido = PedidoProducto::with(['reserva.cliente'])->findOrFail($id);

        return view('pedidos-productos.show', compact('assets', 'pedido'));
    }

    public function edit($id)
    {
        $assets = ['chart', 'animation'];
        $pedido = PedidoProducto::findOrFail($id);
        $reservas = Reserva::with('cliente')->get();
        $productos = Producto::all();

        return view('pedidos-productos.edit', compact('assets', 'pedido', 'reservas', 'productos'));
    }

    public function update(Request $request, $id)
    {
        $pedido = PedidoProducto::findOrFail($id);
        
        $validated = $request->validate([
            'id_reserva' => 'required|exists:reservas,id_reserva',
            'fecha_pedido' => 'required|date',
            'fecha_entrega' => 'nullable|date',
            'entregado' => 'boolean',
            'subtotal' => 'required|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'estado' => 'required|string',
            'observaciones' => 'nullable|string',
        ]);

        $pedido->update($validated);

        return redirect()->route('pedidos-productos.show', $pedido->id_pedido)
            ->with('success', 'Pedido actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $pedido = PedidoProducto::findOrFail($id);
        $pedido->delete();

        return redirect()->route('pedidos-productos.index')
            ->with('success', 'Pedido eliminado exitosamente.');
    }
}
