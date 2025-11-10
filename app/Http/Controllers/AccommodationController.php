<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccommodationController extends Controller
{
    public function index()
    {
        $accommodations = Accommodation::active()->get();
        return view('accommodations.index', compact('accommodations'));
    }

    public function show(Accommodation $accommodation)
    {
        return view('accommodations.show', compact('accommodation'));
    }

    // Métodos para administrador
    public function adminIndex()
    {
        $this->authorize('admin-only');
        $accommodations = Accommodation::all();
        return view('admin.accommodations.index', compact('accommodations'));
    }

    public function create()
    {
        $this->authorize('admin-only');
        return view('admin.accommodations.create');
    }

    public function store(Request $request)
    {
        $this->authorize('admin-only');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price_per_night' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'bedrooms' => 'required|integer|min:1',
            'max_guests' => 'required|integer|min:1',
            'amenities' => 'nullable|string',
            'images' => 'nullable|string',
            'status' => 'required|in:active,inactive,maintenance',
        ]);

        // Procesar amenidades: convertir texto separado por líneas a array
        $amenities = [];
        if ($request->amenities) {
            $amenities = array_filter(
                array_map('trim', explode("\n", $request->amenities)),
                function($item) {
                    return !empty($item);
                }
            );
        }

        // Procesar imágenes: convertir texto separado por líneas a array
        $images = [];
        if ($request->images) {
            $images = array_filter(
                array_map('trim', explode("\n", $request->images)),
                function($item) {
                    return !empty($item);
                }
            );
        }

        // Crear el alojamiento
        $accommodation = Accommodation::create([
            'name' => $request->name,
            'description' => $request->description,
            'price_per_night' => $request->price_per_night,
            'location' => $request->location,
            'address' => $request->address,
            'bedrooms' => $request->bedrooms,
            'max_guests' => $request->max_guests,
            'amenities' => $amenities,
            'images' => $images,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.accommodations.index')
            ->with('success', 'Alojamiento creado exitosamente.');
    }

    public function edit(Accommodation $accommodation)
    {
        $this->authorize('admin-only');
        return view('admin.accommodations.edit', compact('accommodation'));
    }

    public function update(Request $request, Accommodation $accommodation)
    {
        $this->authorize('admin-only');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price_per_night' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'bedrooms' => 'required|integer|min:1',
            'max_guests' => 'required|integer|min:1',
            'amenities' => 'nullable|string',
            'images' => 'nullable|string',
            'status' => 'required|in:active,inactive,maintenance',
        ]);

        // Procesar amenidades: convertir texto separado por líneas a array
        $amenities = [];
        if ($request->amenities) {
            $amenities = array_filter(
                array_map('trim', explode("\n", $request->amenities)),
                function($item) {
                    return !empty($item);
                }
            );
        }

        // Procesar imágenes: convertir texto separado por líneas a array
        $images = [];
        if ($request->images) {
            $images = array_filter(
                array_map('trim', explode("\n", $request->images)),
                function($item) {
                    return !empty($item);
                }
            );
        }

        // Actualizar el alojamiento
        $accommodation->update([
            'name' => $request->name,
            'description' => $request->description,
            'price_per_night' => $request->price_per_night,
            'location' => $request->location,
            'address' => $request->address,
            'bedrooms' => $request->bedrooms,
            'max_guests' => $request->max_guests,
            'amenities' => $amenities,
            'images' => $images,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.accommodations.index')
            ->with('success', 'Alojamiento actualizado exitosamente.');
    }

    private function authorize($permission)
    {
        if ($permission === 'admin-only' && !Auth::user()->isAdmin()) {
            abort(403, 'No tienes permisos para realizar esta acción.');
        }
    }
}