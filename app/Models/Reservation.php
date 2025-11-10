<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'accommodation_id',
        'check_in',
        'check_out',
        'guests',
        'total_price',
        'status',
        'notes'
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'total_price' => 'decimal:2'
    ];

    // Relación con usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con alojamiento
    public function accommodation()
    {
        return $this->belongsTo(Accommodation::class);
    }

    // Scope para reservas activas
    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'cancelled');
    }

    // Calcular número de noches
    public function getNightsAttribute()
    {
        return $this->check_in->diffInDays($this->check_out);
    }

    // Calcular precio total automáticamente
    public static function boot()
    {
        parent::boot();
        
        static::creating(function ($reservation) {
            if (!$reservation->total_price) {
                $nights = $reservation->check_in->diffInDays($reservation->check_out);
                $reservation->total_price = $reservation->accommodation->price_per_night * $nights;
            }
        });
    }
}