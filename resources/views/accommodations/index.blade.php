@extends('layouts.app')

@section('title', 'Todos los Alojamientos')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1><i class="fas fa-home"></i> Alojamientos Disponibles</h1>
            <p class="text-muted">Encuentra el lugar perfecto para tu próxima estadía</p>
        </div>
    </div>

    <div class="row">
        @forelse($accommodations as $accommodation)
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
                        <p class="card-text text-muted flex-grow-1">{{ Str::limit($accommodation->description, 120) }}</p>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-map-marker-alt"></i> {{ $accommodation->location }}
                            </small><br>
                            <small class="text-muted">
                                <i class="fas fa-bed"></i> {{ $accommodation->bedrooms }} habitación(es) | 
                                <i class="fas fa-users"></i> {{ $accommodation->max_guests }} huéspedes
                            </small>
                        </div>

                        @if($accommodation->amenities && count($accommodation->amenities) > 0)
                            <div class="mb-3">
                                @foreach(array_slice($accommodation->amenities, 0, 3) as $amenity)
                                    <span class="badge bg-secondary me-1">{{ $amenity }}</span>
                                @endforeach
                                @if(count($accommodation->amenities) > 3)
                                    <span class="badge bg-light text-dark">+{{ count($accommodation->amenities) - 3 }} más</span>
                                @endif
                            </div>
                        @endif
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price-tag">${{ number_format($accommodation->price_per_night, 0) }}/noche</span>
                            <div>
                                <a href="{{ route('accommodations.show', $accommodation) }}" class="btn btn-outline-primary btn-sm me-1">
                                    Ver Detalles
                                </a>
                                @auth
                                    <a href="{{ route('reservations.create', $accommodation) }}" class="btn btn-primary btn-sm">
                                        Reservar
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-home fa-3x text-muted mb-3"></i>
                    <h3 class="text-muted">No hay alojamientos disponibles</h3>
                    <p class="text-muted">Regresa pronto para ver nuevas opciones.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection