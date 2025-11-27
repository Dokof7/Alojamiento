<x-app-layout :assets="$assets ?? []">
<div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Detalles del Pedido #{{ $pedido->id_pedido }}</h4>
                    </div>
                    <div class="card-action">
                        <a href="{{ route('pedidos-productos.edit', $pedido->id_pedido) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="{{ route('pedidos-productos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">Información del Pedido</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th style="width: 40%;">ID Pedido:</th>
                                    <td>{{ $pedido->id_pedido }}</td>
                                </tr>
                                <tr>
                                    <th>Reserva:</th>
                                    <td>
                                        @if($pedido->reserva)
                                            <a href="{{ route('reservas.show', $pedido->reserva->id_reserva) }}">
                                                Reserva #{{ $pedido->reserva->id_reserva }}
                                            </a>
                                        @else
                                            <span class="text-muted">Sin reserva</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Cliente:</th>
                                    <td>
                                        @if($pedido->reserva && $pedido->reserva->cliente)
                                            {{ $pedido->reserva->cliente->nombre }} {{ $pedido->reserva->cliente->apellido }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Fecha Pedido:</th>
                                    <td>{{ $pedido->fecha_pedido ? $pedido->fecha_pedido->format('d/m/Y H:i') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Fecha Entrega:</th>
                                    <td>{{ $pedido->fecha_entrega ? $pedido->fecha_entrega->format('d/m/Y H:i') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Estado:</th>
                                    <td>
                                        <span class="badge
                                            @if($pedido->estado == 'pendiente') bg-warning
                                            @elseif($pedido->estado == 'procesando') bg-info
                                            @elseif($pedido->estado == 'completado') bg-success
                                            @elseif($pedido->estado == 'cancelado') bg-danger
                                            @else bg-secondary
                                            @endif">
                                            {{ ucfirst($pedido->estado) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Entregado:</th>
                                    <td>
                                        @if($pedido->entregado)
                                            <span class="badge bg-success">Sí</span>
                                        @else
                                            <span class="badge bg-secondary">No</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5 class="mb-3">Resumen Financiero</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th style="width: 40%;">Subtotal:</th>
                                    <td>${{ number_format($pedido->subtotal, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Descuento:</th>
                                    <td>${{ number_format($pedido->descuento, 2) }}</td>
                                </tr>
                                <tr>
                                    <th class="h5">Total:</th>
                                    <td class="h5 text-primary">${{ number_format($pedido->total, 2) }}</td>
                                </tr>
                            </table>

                            @if($pedido->observaciones)
                                <h5 class="mb-3 mt-4">Observaciones</h5>
                                <div class="alert alert-info">
                                    {{ $pedido->observaciones }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Creado: {{ $pedido->created_at ? $pedido->created_at->format('d/m/Y H:i') : '-' }} |
                            Actualizado: {{ $pedido->updated_at ? $pedido->updated_at->format('d/m/Y H:i') : '-' }}
                        </small>
                        <form action="{{ route('pedidos-productos.destroy', $pedido->id_pedido) }}" method="POST"
                              onsubmit="return confirm('¿Está seguro de eliminar este pedido?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Eliminar Pedido
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
