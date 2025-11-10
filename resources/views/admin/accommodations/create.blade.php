@extends('layouts.app')

@section('title', 'Agregar Alojamiento')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Agregar Nuevo Alojamiento</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.accommodations.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nombre del Alojamiento *</label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="price_per_night" class="form-label">Precio por Noche ($) *</label>
                                    <input type="number" 
                                           class="form-control @error('price_per_night') is-invalid @enderror" 
                                           id="price_per_night" 
                                           name="price_per_night" 
                                           value="{{ old('price_per_night') }}" 
                                           min="0" 
                                           step="0.01" 
                                           required>
                                    @error('price_per_night')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Descripción *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4" 
                                      required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="location" class="form-label">Ubicación *</label>
                                    <input type="text" 
                                           class="form-control @error('location') is-invalid @enderror" 
                                           id="location" 
                                           name="location" 
                                           value="{{ old('location') }}" 
                                           required>
                                    @error('location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="address" class="form-label">Dirección *</label>
                                    <input type="text" 
                                           class="form-control @error('address') is-invalid @enderror" 
                                           id="address" 
                                           name="address" 
                                           value="{{ old('address') }}" 
                                           required>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="bedrooms" class="form-label">Habitaciones *</label>
                                    <input type="number" 
                                           class="form-control @error('bedrooms') is-invalid @enderror" 
                                           id="bedrooms" 
                                           name="bedrooms" 
                                           value="{{ old('bedrooms') }}" 
                                           min="1" 
                                           required>
                                    @error('bedrooms')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="max_guests" class="form-label">Máx. Huéspedes *</label>
                                    <input type="number" 
                                           class="form-control @error('max_guests') is-invalid @enderror" 
                                           id="max_guests" 
                                           name="max_guests" 
                                           value="{{ old('max_guests') }}" 
                                           min="1" 
                                           required>
                                    @error('max_guests')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Estado *</label>
                                    <select class="form-control @error('status') is-invalid @enderror" 
                                            id="status" 
                                            name="status" 
                                            required>
                                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Activo</option>
                                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactivo</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="amenities_input" class="form-label">Servicios/Amenidades</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="amenities_input" 
                                   placeholder="Ej: WiFi, Aire Acondicionado, Piscina (separados por comas)">
                            <input type="hidden" name="amenities" id="amenities_hidden">
                            <div class="form-text">Separa los servicios con comas. Ejemplo: WiFi, Aire Acondicionado, Piscina</div>
                        </div>

                        <div class="mb-3">
                            <label for="images_input" class="form-label">URLs de Imágenes</label>
                            <textarea class="form-control" 
                                      id="images_input" 
                                      rows="3" 
                                      placeholder="Una URL por línea. Ejemplo:&#10;https://ejemplo.com/imagen1.jpg&#10;https://ejemplo.com/imagen2.jpg"></textarea>
                            <input type="hidden" name="images" id="images_hidden">
                            <div class="form-text">Una URL de imagen por línea.</div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('admin.accommodations.index') }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Guardar Alojamiento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle amenities
    const amenitiesInput = document.getElementById('amenities_input');
    const amenitiesHidden = document.getElementById('amenities_hidden');
    
    amenitiesInput.addEventListener('input', function() {
        const amenities = this.value.split(',').map(item => item.trim()).filter(item => item);
        amenitiesHidden.value = JSON.stringify(amenities);
    });
    
    // Handle images
    const imagesInput = document.getElementById('images_input');
    const imagesHidden = document.getElementById('images_hidden');
    
    imagesInput.addEventListener('input', function() {
        const images = this.value.split('\n').map(item => item.trim()).filter(item => item);
        imagesHidden.value = JSON.stringify(images);
    });
});
</script>
@endsection