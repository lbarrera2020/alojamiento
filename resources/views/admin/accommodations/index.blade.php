@extends('layouts.app')

@section('title', 'Gestión de Alojamientos')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-home"></i> Gestión de Alojamientos</h1>
                    <p class="text-muted">Administra todos los alojamientos de la plataforma</p>
                </div>
                <div>
                    <a href="{{ route('admin.accommodations.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Agregar Alojamiento
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($accommodations as $accommodation)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    @if($accommodation->images && count($accommodation->images) > 0)
                        <img src="{{ $accommodation->images[0] }}" class="card-img-top" alt="{{ $accommodation->name }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="fas fa-image text-muted" style="font-size: 50px;"></i>
                        </div>
                    @endif
                    
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">{{ $accommodation->name }}</h5>
                            <span class="badge bg-{{ $accommodation->status === 'active' ? 'success' : 'secondary' }}">
                                {{ $accommodation->status === 'active' ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                        
                        <p class="card-text text-muted flex-grow-1">{{ Str::limit($accommodation->description, 100) }}</p>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-map-marker-alt"></i> {{ $accommodation->location }}
                            </small><br>
                            <small class="text-muted">
                                <i class="fas fa-bed"></i> {{ $accommodation->bedrooms }} hab. | 
                                <i class="fas fa-users"></i> {{ $accommodation->max_guests }} huéspedes
                            </small><br>
                            <strong class="text-primary">${{ number_format($accommodation->price_per_night, 0) }}/noche</strong>
                        </div>

                        @if($accommodation->amenities && count($accommodation->amenities) > 0)
                            <div class="mb-3">
                                @foreach(array_slice($accommodation->amenities, 0, 3) as $amenity)
                                    <span class="badge bg-light text-dark me-1">{{ $amenity }}</span>
                                @endforeach
                                @if(count($accommodation->amenities) > 3)
                                    <span class="badge bg-secondary">+{{ count($accommodation->amenities) - 3 }}</span>
                                @endif
                            </div>
                        @endif
                        
                        <div class="d-grid gap-2">
                            <div class="btn-group" role="group">
                                <a href="{{ route('accommodations.show', $accommodation) }}" 
                                   class="btn btn-outline-info btn-sm" 
                                   target="_blank">
                                    <i class="fas fa-eye"></i> Ver
                                </a>
                                <a href="{{ route('admin.accommodations.edit', $accommodation) }}" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-home fa-3x text-muted mb-3"></i>
                    <h3 class="text-muted">No hay alojamientos registrados</h3>
                    <p class="text-muted">Agrega el primer alojamiento para comenzar.</p>
                    <a href="{{ route('admin.accommodations.create') }}" class="btn btn-success btn-lg">
                        <i class="fas fa-plus"></i> Agregar Primer Alojamiento
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    @if($accommodations->count() > 0)
        <div class="row mt-4">
            <div class="col-12">
                <div class="card bg-light">
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <h4 class="text-primary">{{ $accommodations->count() }}</h4>
                                <small class="text-muted">Total Alojamientos</small>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-success">{{ $accommodations->where('status', 'active')->count() }}</h4>
                                <small class="text-muted">Activos</small>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-secondary">{{ $accommodations->where('status', 'inactive')->count() }}</h4>
                                <small class="text-muted">Inactivos</small>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-info">${{ number_format($accommodations->avg('price_per_night'), 0) }}</h4>
                                <small class="text-muted">Precio Promedio</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection