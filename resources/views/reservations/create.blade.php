@extends('layouts.app')

@section('title', 'Crear Reserva - ' . $accommodation->name)

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Accommodation Info Card -->
            <div class="card mb-4">
                <div class="row g-0">
                    <div class="col-md-4">
                        @if(!empty($accommodation->images))
                            <img src="{{ $accommodation->images[0] }}" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="{{ $accommodation->name }}">
                        @else
                            <div class="bg-light rounded-start h-100 d-flex align-items-center justify-content-center">
                                <i class="fas fa-home fa-3x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title">{{ $accommodation->name }}</h5>
                            <p class="card-text">{{ $accommodation->description }}</p>
                            <p class="card-text">
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt"></i> {{ $accommodation->location }}
                                </small>
                            </p>
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted">
                                        <i class="fas fa-bed"></i> {{ $accommodation->bedrooms }} habitaciones
                                    </small>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">
                                        <i class="fas fa-users"></i> Hasta {{ $accommodation->max_guests }} huéspedes
                                    </small>
                                </div>
                            </div>
                            <div class="mt-3">
                                <h6 class="text-primary">${{ number_format($accommodation->price_per_night, 0, ',', '.') }} / noche</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reservation Form -->
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-calendar-check"></i>
                        Crear Reserva
                    </h4>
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

                    <form action="{{ route('reservations.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="accommodation_id" value="{{ $accommodation->id }}">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="check_in" class="form-label">
                                    <i class="fas fa-calendar-alt"></i>
                                    Fecha de Entrada *
                                </label>
                                <input type="date" 
                                       class="form-control @error('check_in') is-invalid @enderror" 
                                       id="check_in" 
                                       name="check_in" 
                                       value="{{ old('check_in') }}"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       required>
                                @error('check_in')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="check_out" class="form-label">
                                    <i class="fas fa-calendar-alt"></i>
                                    Fecha de Salida *
                                </label>
                                <input type="date" 
                                       class="form-control @error('check_out') is-invalid @enderror" 
                                       id="check_out" 
                                       name="check_out" 
                                       value="{{ old('check_out') }}"
                                       min="{{ date('Y-m-d', strtotime('+2 days')) }}"
                                       required>
                                @error('check_out')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="guests" class="form-label">
                                    <i class="fas fa-users"></i>
                                    Número de Huéspedes *
                                </label>
                                <select class="form-select @error('guests') is-invalid @enderror" 
                                        id="guests" 
                                        name="guests" 
                                        required>
                                    <option value="">Seleccionar...</option>
                                    @for($i = 1; $i <= $accommodation->max_guests; $i++)
                                        <option value="{{ $i }}" {{ old('guests') == $i ? 'selected' : '' }}>
                                            {{ $i }} {{ $i == 1 ? 'huésped' : 'huéspedes' }}
                                        </option>
                                    @endfor
                                </select>
                                @error('guests')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="total_cost" class="form-label">
                                    <i class="fas fa-dollar-sign"></i>
                                    Costo Total
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="total_cost" 
                                       value="Seleccione las fechas"
                                       readonly>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">
                                <i class="fas fa-sticky-note"></i>
                                Notas Adicionales
                            </label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3" 
                                      placeholder="Solicitudes especiales, comentarios, etc.">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Amenities Display -->
                        @if(!empty($accommodation->amenities))
                            <div class="mb-4">
                                <h6>Servicios Incluidos:</h6>
                                <div class="row">
                                    @foreach($accommodation->amenities as $amenity)
                                        <div class="col-md-4 col-sm-6 mb-2">
                                            <span class="badge bg-light text-dark">
                                                <i class="fas fa-check text-success"></i>
                                                {{ $amenity }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('accommodations.index') }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-arrow-left"></i>
                                Volver
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-calendar-check"></i>
                                Confirmar Reserva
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
    const checkInInput = document.getElementById('check_in');
    const checkOutInput = document.getElementById('check_out');
    const totalCostInput = document.getElementById('total_cost');
    const pricePerNight = {{ $accommodation->price_per_night }};

    function calculateTotal() {
        const checkIn = new Date(checkInInput.value);
        const checkOut = new Date(checkOutInput.value);
        
        if (checkIn && checkOut && checkOut > checkIn) {
            const timeDiff = checkOut.getTime() - checkIn.getTime();
            const nights = Math.ceil(timeDiff / (1000 * 3600 * 24));
            const total = nights * pricePerNight;
            
            totalCostInput.value = `$${total.toLocaleString('es-CO')} (${nights} ${nights === 1 ? 'noche' : 'noches'})`;
        } else {
            totalCostInput.value = 'Seleccione las fechas';
        }
    }

    function updateCheckOutMin() {
        if (checkInInput.value) {
            const checkInDate = new Date(checkInInput.value);
            checkInDate.setDate(checkInDate.getDate() + 1);
            checkOutInput.min = checkInDate.toISOString().split('T')[0];
            
            // Clear check-out if it's before the new minimum
            if (checkOutInput.value && new Date(checkOutInput.value) <= new Date(checkInInput.value)) {
                checkOutInput.value = '';
            }
        }
        calculateTotal();
    }

    checkInInput.addEventListener('change', updateCheckOutMin);
    checkOutInput.addEventListener('change', calculateTotal);

    // Initial calculation
    calculateTotal();
});
</script>
@endsection