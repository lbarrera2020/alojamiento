<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Accommodation;

class AccommodationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accommodations = [
            [
                'name' => 'Casa Moderna en el Centro',
                'description' => 'Hermosa casa moderna ubicada en el corazón de la ciudad. Totalmente equipada con todas las comodidades necesarias para una estancia perfecta.',
                'price_per_night' => 120.00,
                'location' => 'Centro de la Ciudad',
                'address' => 'Av. Principal 123, Centro',
                'bedrooms' => 3,
                'max_guests' => 6,
                'amenities' => ['WiFi', 'Aire Acondicionado', 'Cocina Completa', 'TV', 'Estacionamiento'],
                'images' => ['/images/casa1.jpg', '/images/casa1-2.jpg'],
                'status' => 'active'
            ],
            [
                'name' => 'Apartamento Vista al Mar',
                'description' => 'Espectacular apartamento con vista panorámica al mar. Ideal para parejas o familias pequeñas que buscan relajarse.',
                'price_per_night' => 95.00,
                'location' => 'Zona Costera',
                'address' => 'Malecón 456, Zona Costera',
                'bedrooms' => 2,
                'max_guests' => 4,
                'amenities' => ['WiFi', 'Balcón', 'Cocina', 'TV', 'Vista al Mar'],
                'images' => ['/images/apto1.jpg', '/images/apto1-2.jpg'],
                'status' => 'active'
            ],
            [
                'name' => 'Villa de Lujo con Piscina',
                'description' => 'Exclusiva villa de lujo con piscina privada y jardín. Perfecta para grupos grandes y eventos especiales.',
                'price_per_night' => 250.00,
                'location' => 'Zona Residencial',
                'address' => 'Urbanización El Paraíso, Lote 10',
                'bedrooms' => 5,
                'max_guests' => 10,
                'amenities' => ['WiFi', 'Piscina', 'Jardín', 'Barbacoa', 'Estacionamiento para 3 autos', 'Aire Acondicionado'],
                'images' => ['/images/villa1.jpg', '/images/villa1-2.jpg'],
                'status' => 'active'
            ],
            [
                'name' => 'Estudio Acogedor',
                'description' => 'Pequeño pero cómodo estudio perfecto para viajeros solos o parejas. Excelente ubicación y precio.',
                'price_per_night' => 65.00,
                'location' => 'Zona Universitaria',
                'address' => 'Calle Estudiantes 789',
                'bedrooms' => 1,
                'max_guests' => 2,
                'amenities' => ['WiFi', 'Kitchenette', 'TV', 'Transporte Público Cercano'],
                'images' => ['/images/estudio1.jpg'],
                'status' => 'active'
            ],
            [
                'name' => 'Casa Rural con Encanto',
                'description' => 'Acogedora casa rural rodeada de naturaleza. Ideal para desconectar del bullicio de la ciudad.',
                'price_per_night' => 85.00,
                'location' => 'Zona Rural',
                'address' => 'Camino Rural Km 5',
                'bedrooms' => 2,
                'max_guests' => 5,
                'amenities' => ['WiFi', 'Chimenea', 'Jardín', 'Zona de Barbacoa', 'Vistas a la Naturaleza'],
                'images' => ['/images/rural1.jpg', '/images/rural1-2.jpg'],
                'status' => 'active'
            ]
        ];

        foreach ($accommodations as $accommodation) {
            Accommodation::create($accommodation);
        }
    }
}