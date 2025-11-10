@extends('layouts.app')

@section('title', 'Mis Reservas')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>
                    <i class="fas fa-calendar-check"></i>
                    Mis Reservas
                </h2>
                <a href="{{ route('accommodations.index') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Nueva Reserva
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($reservations->count() > 0)
                <div class="row">
                    @foreach($reservations as $reservation)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100">
                                @if(!empty($reservation->accommodation->images))
                                    <img src="{{ $reservation->accommodation->images[0] }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $reservation->accommodation->name }}">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="fas fa-home fa-3x text-muted"></i>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ $reservation->accommodation->name }}</h5>
                                    <p class="card-text">
                                        <small class="text-muted">
                                            <i class="fas fa-map-marker-alt"></i>
                                            {{ $reservation->accommodation->location }}
                                        </small>
                                    </p>

                                    <div class="mb-3">
                                        <div class="row">
                                            <div class="col-6">
                                                <small class="text-muted">Check-in:</small><br>
                                                <strong>{{ \Carbon\Carbon::parse($reservation->check_in)->format('d/m/Y') }}</strong>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Check-out:</small><br>
                                                <strong>{{ \Carbon\Carbon::parse($reservation->check_out)->format('d/m/Y') }}</strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="row">
                                            <div class="col-6">
                                                <small class="text-muted">Huéspedes:</small><br>
                                                <strong>{{ $reservation->guests }}</strong>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Total:</small><br>
                                                <strong class="text-success">${{ number_format($reservation->total_price, 0, ',', '.') }}</strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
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
                                                Pendiente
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

                                        <small class="text-muted d-block mt-1">
                                            Reservado el {{ \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y') }}
                                        </small>
                                    </div>

                                    @if($reservation->notes)
                                        <div class="mb-3">
                                            <small class="text-muted">Notas:</small>
                                            <p class="small">{{ $reservation->notes }}</p>
                                        </div>
                                    @endif

                                    <div class="mt-auto">
                                        @if($reservation->status !== 'cancelled' && $now < $checkIn)
                                            <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas cancelar esta reserva?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="fas fa-times"></i>
                                                    Cancelar Reserva
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No tienes reservas aún</h4>
                    <p class="text-muted">Explora nuestros alojamientos y crea tu primera reserva</p>
                    <a href="{{ route('accommodations.index') }}" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                        Buscar Alojamientos
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection