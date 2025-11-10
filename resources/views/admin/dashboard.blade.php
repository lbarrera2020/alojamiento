@extends('layouts.app')

@section('title', 'Panel de Administración')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1><i class="fas fa-cogs"></i> Panel de Administración</h1>
            <p class="text-muted">Bienvenido al panel administrativo, {{ Auth::user()->name }}</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Total Alojamientos</h5>
                            <h2 class="card-text">{{ $totalAccommodations }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-home fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Alojamientos Activos</h5>
                            <h2 class="card-text">{{ $activeAccommodations }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Total Reservas</h5>
                            <h2 class="card-text">{{ $totalReservations }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Reservas Pendientes</h5>
                            <h2 class="card-text">{{ $pendingReservations }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Cards -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Gestión de Alojamientos</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Administra los alojamientos disponibles en la plataforma.</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.accommodations.create') }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Agregar Nuevo Alojamiento
                        </a>
                        <a href="{{ route('admin.accommodations.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list"></i> Ver Todos los Alojamientos
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Estadísticas Rápidas</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-primary">{{ number_format(($activeAccommodations / max($totalAccommodations, 1)) * 100, 1) }}%</h4>
                                <small class="text-muted">Alojamientos Activos</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-warning">{{ $pendingReservations }}</h4>
                            <small class="text-muted">Pendientes de Revisar</small>
                        </div>
                    </div>
                    <hr>
                    <div class="d-grid">
                        <a href="{{ route('accommodations.index') }}" class="btn btn-outline-info">
                            <i class="fas fa-eye"></i> Ver Vista de Usuario
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> Acciones Rápidas</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="d-grid">
                                <a href="{{ route('admin.accommodations.create') }}" class="btn btn-success btn-lg">
                                    <i class="fas fa-plus-circle"></i><br>
                                    <small>Nuevo Alojamiento</small>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="d-grid">
                                <a href="{{ route('admin.accommodations.index') }}" class="btn btn-primary btn-lg">
                                    <i class="fas fa-edit"></i><br>
                                    <small>Editar Alojamientos</small>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="d-grid">
                                <a href="{{ route('admin.reservations.index') }}" class="btn btn-warning btn-lg">
                                    <i class="fas fa-calendar-check"></i><br>
                                    <small>Gestionar Reservas</small>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="d-grid">
                                <a href="{{ route('accommodations.index') }}" class="btn btn-info btn-lg">
                                    <i class="fas fa-globe"></i><br>
                                    <small>Vista Pública</small>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection