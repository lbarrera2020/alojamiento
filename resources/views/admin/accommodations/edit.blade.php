@extends('layouts.app')

@section('title', 'Editar Alojamiento')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-edit"></i>
                            Editar Alojamiento
                        </h4>
                        <a href="{{ route('admin.accommodations.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i>
                            Volver
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.accommodations.update', $accommodation) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-home"></i>
                                    Nombre del Alojamiento *
                                </label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $accommodation->name) }}"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="price_per_night" class="form-label">
                                    <i class="fas fa-dollar-sign"></i>
                                    Precio por Noche *
                                </label>
                                <input type="number" 
                                       step="0.01"
                                       min="0"
                                       class="form-control @error('price_per_night') is-invalid @enderror" 
                                       id="price_per_night" 
                                       name="price_per_night" 
                                       value="{{ old('price_per_night', $accommodation->price_per_night) }}"
                                       required>
                                @error('price_per_night')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left"></i>
                                Descripción *
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4" 
                                      required>{{ old('description', $accommodation->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Ubicación *
                                </label>
                                <input type="text" 
                                       class="form-control @error('location') is-invalid @enderror" 
                                       id="location" 
                                       name="location" 
                                       value="{{ old('location', $accommodation->location) }}"
                                       required>
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="address" class="form-label">
                                    <i class="fas fa-address-card"></i>
                                    Dirección
                                </label>
                                <input type="text" 
                                       class="form-control @error('address') is-invalid @enderror" 
                                       id="address" 
                                       name="address" 
                                       value="{{ old('address', $accommodation->address) }}">
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="bedrooms" class="form-label">
                                    <i class="fas fa-bed"></i>
                                    Habitaciones *
                                </label>
                                <input type="number" 
                                       min="1"
                                       class="form-control @error('bedrooms') is-invalid @enderror" 
                                       id="bedrooms" 
                                       name="bedrooms" 
                                       value="{{ old('bedrooms', $accommodation->bedrooms) }}"
                                       required>
                                @error('bedrooms')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="max_guests" class="form-label">
                                    <i class="fas fa-users"></i>
                                    Máximo de Huéspedes *
                                </label>
                                <input type="number" 
                                       min="1"
                                       class="form-control @error('max_guests') is-invalid @enderror" 
                                       id="max_guests" 
                                       name="max_guests" 
                                       value="{{ old('max_guests', $accommodation->max_guests) }}"
                                       required>
                                @error('max_guests')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label">
                                    <i class="fas fa-toggle-on"></i>
                                    Estado *
                                </label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="active" {{ old('status', $accommodation->status) === 'active' ? 'selected' : '' }}>
                                        Activo
                                    </option>
                                    <option value="inactive" {{ old('status', $accommodation->status) === 'inactive' ? 'selected' : '' }}>
                                        Inactivo
                                    </option>
                                    <option value="maintenance" {{ old('status', $accommodation->status) === 'maintenance' ? 'selected' : '' }}>
                                        En Mantenimiento
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="amenities" class="form-label">
                                <i class="fas fa-list"></i>
                                Servicios (uno por línea)
                            </label>
                            <textarea class="form-control @error('amenities') is-invalid @enderror" 
                                      id="amenities" 
                                      name="amenities" 
                                      rows="4" 
                                      placeholder="WiFi&#10;Aire Acondicionado&#10;Cocina&#10;TV&#10;Estacionamiento">{{ old('amenities', is_array($accommodation->amenities) ? implode("\n", $accommodation->amenities) : '') }}</textarea>
                            @error('amenities')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Ingresa cada servicio en una línea separada</div>
                        </div>

                        <div class="mb-3">
                            <label for="images" class="form-label">
                                <i class="fas fa-images"></i>
                                URLs de Imágenes (una por línea)
                            </label>
                            <textarea class="form-control @error('images') is-invalid @enderror" 
                                      id="images" 
                                      name="images" 
                                      rows="3" 
                                      placeholder="/images/accommodation1.jpg&#10;/images/accommodation2.jpg">{{ old('images', is_array($accommodation->images) ? implode("\n", $accommodation->images) : '') }}</textarea>
                            @error('images')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Ingresa cada URL de imagen en una línea separada</div>
                        </div>

                        <!-- Preview actual del alojamiento -->
                        <div class="mb-4">
                            <h6>Vista Previa Actual:</h6>
                            <div class="card">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        @if(!empty($accommodation->images))
                                            <img src="{{ $accommodation->images[0] }}" class="img-fluid rounded-start h-100" style="object-fit: cover; max-height: 200px;" alt="{{ $accommodation->name }}">
                                        @else
                                            <div class="bg-light rounded-start h-100 d-flex align-items-center justify-content-center" style="min-height: 200px;">
                                                <i class="fas fa-home fa-3x text-muted"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h6 class="card-title">{{ $accommodation->name }}</h6>
                                            <p class="card-text small">{{ Str::limit($accommodation->description, 100) }}</p>
                                            <div class="row">
                                                <div class="col-6">
                                                    <small class="text-muted">
                                                        <i class="fas fa-map-marker-alt"></i> {{ $accommodation->location }}
                                                    </small>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted">
                                                        <i class="fas fa-bed"></i> {{ $accommodation->bedrooms }} habitaciones
                                                    </small>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <strong class="text-primary">${{ number_format($accommodation->price_per_night, 0, ',', '.') }} / noche</strong>
                                                <span class="badge bg-{{ $accommodation->status === 'active' ? 'success' : ($accommodation->status === 'inactive' ? 'danger' : 'warning') }} ms-2">
                                                    {{ ucfirst($accommodation->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('admin.accommodations.index') }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times"></i>
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Actualizar Alojamiento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection