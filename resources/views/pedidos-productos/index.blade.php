<x-app-layout :assets="$assets ?? []">
<div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Lista de Pedidos de Productos</h4>
                    </div>
                    <div class="card-action">
                        <a href="{{ route('pedidos-productos.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nuevo Pedido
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

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Reserva</th>
                                    <th>Cliente</th>
                                    <th>Fecha Pedido</th>
                                    <th>Fecha Entrega</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th>Entregado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pedidos as $pedido)
                                    <tr>
                                        <td>{{ $pedido->id_pedido }}</td>
                                        <td>
                                            @if($pedido->reserva)
                                                <a href="{{ route('reservas.show', $pedido->reserva->id_reserva) }}">
                                                    Reserva #{{ $pedido->reserva->id_reserva }}
                                                </a>
                                            @else
                                                <span class="text-muted">Sin reserva</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($pedido->reserva && $pedido->reserva->cliente)
                                                {{ $pedido->reserva->cliente->nombre }} {{ $pedido->reserva->cliente->apellido }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $pedido->fecha_pedido ? $pedido->fecha_pedido->format('d/m/Y') : '-' }}</td>
                                        <td>{{ $pedido->fecha_entrega ? $pedido->fecha_entrega->format('d/m/Y') : '-' }}</td>
                                        <td>${{ number_format($pedido->total, 2) }}</td>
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
                                        <td>
                                            @if($pedido->entregado)
                                                <span class="badge bg-success">Sí</span>
                                            @else
                                                <span class="badge bg-secondary">No</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('pedidos-productos.show', $pedido->id_pedido) }}"
                                                   class="btn btn-sm btn-info" title="Ver">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('pedidos-productos.edit', $pedido->id_pedido) }}"
                                                   class="btn btn-sm btn-warning" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('pedidos-productos.destroy', $pedido->id_pedido) }}"
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('¿Está seguro de eliminar este pedido?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No hay pedidos registrados</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $pedidos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
