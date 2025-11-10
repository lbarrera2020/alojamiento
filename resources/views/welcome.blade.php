@extends('layouts.app')

@section('title', 'Bienvenido - Alojamientos')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Encuentra tu alojamiento perfecto</h1>
                <p class="lead mb-4">Descubre increíbles alojamientos para tu próxima aventura. Desde acogedoras casas hasta lujosas villas.</p>
                <a href="{{ route('accommodations.index') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-search"></i> Explorar Alojamientos
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-home" style="font-size: 200px; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</section>

<!-- Featured Accommodations -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="h1 mb-3">Alojamientos Destacados</h2>
                <p class="lead text-muted">Los mejores lugares para hospedarte</p>
            </div>
        </div>

        <div class="row">
            @forelse($featuredAccommodations as $accommodation)
                <div class="col-md-4 mb-4">
                    <div class="card card-accommodation h-100">
                        @if($accommodation->images && count($accommodation->images) > 0)
                            <img src="{{ $accommodation->images[0] }}" class="card-img-top" alt="{{ $accommodation->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-image text-muted" style="font-size: 50px;"></i>
                            </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $accommodation->name }}</h5>
                            <p class="card-text text-muted flex-grow-1">{{ Str::limit($accommodation->description, 100) }}</p>
                            
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt"></i> {{ $accommodation->location }}
                                </small><br>
                                <small class="text-muted">
                                    <i class="fas fa-bed"></i> {{ $accommodation->bedrooms }} habitación(es) | 
                                    <i class="fas fa-users"></i> {{ $accommodation->max_guests }} huéspedes
                                </small>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price-tag">${{ number_format($accommodation->price_per_night, 0) }}/noche</span>
                                <a href="{{ route('accommodations.show', $accommodation) }}" class="btn btn-primary">
                                    Ver Detalles
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="lead text-muted">No hay alojamientos disponibles en este momento.</p>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.accommodations.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Agregar Primer Alojamiento
                            </a>
                        @endif
                    @endauth
                </div>
            @endforelse
        </div>

        @if($featuredAccommodations->count() > 0)
            <div class="row mt-4">
                <div class="col-12 text-center">
                    <a href="{{ route('accommodations.index') }}" class="btn btn-outline-primary btn-lg">
                        Ver Todos los Alojamientos <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Features Section -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="h1">¿Por qué elegirnos?</h2>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <div class="mb-3">
                    <i class="fas fa-shield-alt text-primary" style="font-size: 50px;"></i>
                </div>
                <h4>Reservas Seguras</h4>
                <p class="text-muted">Tus reservas están protegidas con los más altos estándares de seguridad.</p>
            </div>
            
            <div class="col-md-4 text-center mb-4">
                <div class="mb-3">
                    <i class="fas fa-headset text-primary" style="font-size: 50px;"></i>
                </div>
                <h4>Soporte 24/7</h4>
                <p class="text-muted">Estamos aquí para ayudarte en cualquier momento que nos necesites.</p>
            </div>
            
            <div class="col-md-4 text-center mb-4">
                <div class="mb-3">
                    <i class="fas fa-star text-primary" style="font-size: 50px;"></i>
                </div>
                <h4>Calidad Garantizada</h4>
                <p class="text-muted">Todos nuestros alojamientos pasan por un riguroso proceso de selección.</p>
            </div>
        </div>
    </div>
</section>
@endsection