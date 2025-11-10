@extends('layouts.app')

@section('title', 'Gestión de Reservas - Admin')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>
                    <i class="fas fa-calendar-check"></i>
                    Gestión de Reservas
                </h2>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Volver al Dashboard
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Estadísticas rápidas -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $reservations->total() }}</h4>
                                    <p class="mb-0">Total Reservas</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-calendar-check fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $reservations->where('status', 'confirmed')->count() }}</h4>
                                    <p class="mb-0">Confirmadas</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $reservations->where('status', 'completed')->count() }}</h4>
                                    <p class="mb-0">Completadas</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-check-double fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $reservations->where('status', 'cancelled')->count() }}</h4>
                                    <p class="mb-0">Canceladas</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-times fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($reservations->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-list"></i>
                            Lista de Reservas
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Cliente</th>
                                        <th>Alojamiento</th>
                                        <th>Fechas</th>
                                        <th>Huéspedes</th>
                                        <th>Total</th>
                                        <th>Estado</th>
                                        <th>Fecha Reserva</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reservations as $reservation)
                                        <tr>
                                            <td>
                                                <strong>#{{ $reservation->id }}</strong>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $reservation->user->name }}</strong><br>
                                                    <small class="text-muted">{{ $reservation->user->email }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $reservation->accommodation->name }}</strong><br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-map-marker-alt"></i>
                                                        {{ $reservation->accommodation->location }}
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>Entrada:</strong> {{ \Carbon\Carbon::parse($reservation->check_in)->format('d/m/Y') }}<br>
                                                    <strong>Salida:</strong> {{ \Carbon\Carbon::parse($reservation->check_out)->format('d/m/Y') }}
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-info">
                                                    <i class="fas fa-users"></i>
                                                    {{ $reservation->guests }}
                                                </span>
                                            </td>
                                            <td>
                                                <strong class="text-success">
                                                    ${{ number_format($reservation->total_price, 0, ',', '.') }}
                                                </strong>
                                            </td>
                                            <td>
                                                @php
                                                    $now = \Carbon\Carbon::now();
                                                    $checkIn = \Carbon\Carbon::parse($reservation->check_in);
                                                    $checkOut = \Carbon\Carbon::parse($reservation->check_out);
                                                @endphp

                                                @if($reservation->status === 'cancelled')
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times"></i>
                                                        Cancelada
                                                    </span>
                                                @elseif($now < $checkIn)
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-clock"></i>
                                                        Confirmada
                                                    </span>
                                                @elseif($now >= $checkIn && $now <= $checkOut)
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check"></i>
                                                        En curso
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-check-double"></i>
                                                        Completada
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y H:i') }}
                                                </small>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.reservations.show', $reservation) }}" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="Ver detalles">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Paginación -->
                @if($reservations->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $reservations->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No hay reservas registradas</h4>
                    <p class="text-muted">Las reservas aparecerán aquí cuando los usuarios comiencen a hacer reservas</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection