@extends('layouts.app')

@section('title', 'Detalles de Reserva #' . $reservation->id)

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>
                    <i class="fas fa-calendar-check"></i>
                    Detalles de Reserva #{{ $reservation->id }}
                </h2>
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Volver a Reservas
                </a>
            </div>

            <div class="row">
                <!-- Información del Cliente -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-user"></i>
                                Información del Cliente
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-4 font-weight-bold">Nombre:</div>
                                <div class="col-sm-8">{{ $reservation->user->name }}</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4 font-weight-bold">Email:</div>
                                <div class="col-sm-8">{{ $reservation->user->email }}</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4 font-weight-bold">Rol:</div>
                                <div class="col-sm-8">
                                    <span class="badge bg-{{ $reservation->user->role === 'admin' ? 'danger' : 'primary' }}">
                                        {{ ucfirst($reservation->user->role) }}
                                    </span>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4 font-weight-bold">Registrado:</div>
                                <div class="col-sm-8">{{ \Carbon\Carbon::parse($reservation->user->created_at)->format('d/m/Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estado de la Reserva -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle"></i>
                                Estado de la Reserva
                            </h5>
                        </div>
                        <div class="card-body">
                            @php
                                $now = \Carbon\Carbon::now();
                                $checkIn = \Carbon\Carbon::parse($reservation->check_in);
                                $checkOut = \Carbon\Carbon::parse($reservation->check_out);
                                $nights = $checkIn->diffInDays($checkOut);
                            @endphp

                            <div class="row">
                                <div class="col-sm-4 font-weight-bold">Estado:</div>
                                <div class="col-sm-8">
                                    @if($reservation->status === 'cancelled')
                                        <span class="badge bg-danger fs-6">
                                            <i class="fas fa-times"></i>
                                            Cancelada
                                        </span>
                                    @elseif($now < $checkIn)
                                        <span class="badge bg-warning fs-6">
                                            <i class="fas fa-clock"></i>
                                            Confirmada
                                        </span>
                                    @elseif($now >= $checkIn && $now <= $checkOut)
                                        <span class="badge bg-success fs-6">
                                            <i class="fas fa-check"></i>
                                            En curso
                                        </span>
                                    @else
                                        <span class="badge bg-secondary fs-6">
                                            <i class="fas fa-check-double"></i>
                                            Completada
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4 font-weight-bold">Reservado:</div>
                                <div class="col-sm-8">{{ \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y H:i') }}</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4 font-weight-bold">Noches:</div>
                                <div class="col-sm-8">{{ $nights }} {{ $nights === 1 ? 'noche' : 'noches' }}</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4 font-weight-bold">Total:</div>
                                <div class="col-sm-8">
                                    <strong class="text-success fs-5">
                                        ${{ number_format($reservation->total_price, 0, ',', '.') }}
                                    </strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información del Alojamiento -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-home"></i>
                        Alojamiento Reservado
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            @if(!empty($reservation->accommodation->images))
                                <img src="{{ $reservation->accommodation->images[0] }}" 
                                     class="img-fluid rounded" 
                                     alt="{{ $reservation->accommodation->name }}"
                                     style="max-height: 250px; width: 100%; object-fit: cover;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 250px;">
                                    <i class="fas fa-home fa-4x text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h4>{{ $reservation->accommodation->name }}</h4>
                            <p class="text-muted">{{ $reservation->accommodation->description }}</p>
                            
                            <div class="row mb-3">
                                <div class="col-sm-6">
                                    <strong>Ubicación:</strong><br>
                                    <i class="fas fa-map-marker-alt text-primary"></i>
                                    {{ $reservation->accommodation->location }}
                                </div>
                                <div class="col-sm-6">
                                    <strong>Dirección:</strong><br>
                                    {{ $reservation->accommodation->address ?? 'No especificada' }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <strong>Habitaciones:</strong><br>
                                    <i class="fas fa-bed text-primary"></i>
                                    {{ $reservation->accommodation->bedrooms }}
                                </div>
                                <div class="col-sm-4">
                                    <strong>Máx. Huéspedes:</strong><br>
                                    <i class="fas fa-users text-primary"></i>
                                    {{ $reservation->accommodation->max_guests }}
                                </div>
                                <div class="col-sm-4">
                                    <strong>Precio/Noche:</strong><br>
                                    <i class="fas fa-dollar-sign text-success"></i>
                                    ${{ number_format($reservation->accommodation->price_per_night, 0, ',', '.') }}
                                </div>
                            </div>

                            @if(!empty($reservation->accommodation->amenities))
                                <div class="mb-3">
                                    <strong>Servicios:</strong><br>
                                    @foreach($reservation->accommodation->amenities as $amenity)
                                        <span class="badge bg-light text-dark me-1 mb-1">
                                            <i class="fas fa-check text-success"></i>
                                            {{ $amenity }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detalles de la Reserva -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-alt"></i>
                        Detalles de la Reserva
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-plus fa-2x mb-2"></i>
                                    <h6>Check-in</h6>
                                    <h5>{{ \Carbon\Carbon::parse($reservation->check_in)->format('d/m/Y') }}</h5>
                                    <small>{{ \Carbon\Carbon::parse($reservation->check_in)->format('l') }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-minus fa-2x mb-2"></i>
                                    <h6>Check-out</h6>
                                    <h5>{{ \Carbon\Carbon::parse($reservation->check_out)->format('d/m/Y') }}</h5>
                                    <small>{{ \Carbon\Carbon::parse($reservation->check_out)->format('l') }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-users fa-2x mb-2"></i>
                                    <h6>Huéspedes</h6>
                                    <h5>{{ $reservation->guests }}</h5>
                                    <small>{{ $reservation->guests === 1 ? 'Persona' : 'Personas' }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-moon fa-2x mb-2"></i>
                                    <h6>Noches</h6>
                                    <h5>{{ $nights }}</h5>
                                    <small>{{ $nights === 1 ? 'Noche' : 'Noches' }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($reservation->notes)
                        <div class="mt-4">
                            <h6><i class="fas fa-sticky-note"></i> Notas del Cliente:</h6>
                            <div class="alert alert-info">
                                {{ $reservation->notes }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection