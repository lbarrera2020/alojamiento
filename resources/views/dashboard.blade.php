@extends('layouts.app')

@section('title', 'Mi Dashboard')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1><i class="fas fa-tachometer-alt"></i> Mi Dashboard</h1>
            <p class="text-muted">Bienvenido, {{ Auth::user()->name }}</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Reservas Activas</h5>
                            <h2 class="card-text">{{ $activeReservations }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Total Reservas</h5>
                            <h2 class="card-text">{{ $totalReservations }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-list fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Alojamientos</h5>
                            <h2 class="card-text"><i class="fas fa-search"></i></h2>
                        </div>
                        <div class="align-self-center">
                            <a href="{{ route('accommodations.index') }}" class="btn btn-light">Explorar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Reservations -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-clock"></i> Reservas Recientes</h5>
                    <a href="{{ route('reservations.index') }}" class="btn btn-primary btn-sm">
                        Ver Todas
                    </a>
                </div>
                <div class="card-body">
                    @forelse($recentReservations as $reservation)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                            <div>
                                <h6 class="mb-1">{{ $reservation->accommodation->name }}</h6>
                                <small class="text-muted">
                                    <i class="fas fa-calendar"></i> 
                                    {{ $reservation->check_in->format('d/m/Y') }} - {{ $reservation->check_out->format('d/m/Y') }}
                                </small><br>
                                <small class="text-muted">
                                    <i class="fas fa-users"></i> {{ $reservation->guests }} huéspedes
                                </small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-{{ $reservation->status === 'confirmed' ? 'success' : ($reservation->status === 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($reservation->status) }}
                                </span><br>
                                <strong>${{ number_format($reservation->total_price, 0) }}</strong>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No tienes reservas aún</h5>
                            <p class="text-muted">¡Explora nuestros alojamientos y haz tu primera reserva!</p>
                            <a href="{{ route('accommodations.index') }}" class="btn btn-primary">
                                <i class="fas fa-search"></i> Explorar Alojamientos
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection