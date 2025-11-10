<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ReservationController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $reservations = Auth::user()->reservations()->with('accommodation')->get();
        return view('reservations.index', compact('reservations'));
    }

    public function create(Accommodation $accommodation)
    {
        return view('reservations.create', compact('accommodation'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'accommodation_id' => 'required|exists:accommodations,id',
            'check_in' => 'required|date|after:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $accommodation = Accommodation::findOrFail($request->accommodation_id);

        // Verificar capacidad
        if ($request->guests > $accommodation->max_guests) {
            return back()->withErrors([
                'guests' => 'El número de huéspedes excede la capacidad máxima del alojamiento.'
            ]);
        }

        // Verificar disponibilidad
        if (!$accommodation->isAvailable($request->check_in, $request->check_out)) {
            return back()->withErrors([
                'check_in' => 'El alojamiento no está disponible en las fechas seleccionadas.'
            ]);
        }

        // Calcular precio total
        $checkIn = \Carbon\Carbon::parse($request->check_in);
        $checkOut = \Carbon\Carbon::parse($request->check_out);
        $nights = $checkIn->diffInDays($checkOut);
        $totalPrice = $accommodation->price_per_night * $nights;

        $reservation = Reservation::create([
            'user_id' => Auth::id(),
            'accommodation_id' => $request->accommodation_id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'guests' => $request->guests,
            'total_price' => $totalPrice,
            'status' => 'confirmed',
            'notes' => $request->notes,
        ]);

        return redirect()->route('reservations.index')
            ->with('success', 'Reserva creada exitosamente.');
    }

    public function show(Reservation $reservation)
    {
        if (!Auth::check() || Auth::id() !== $reservation->user_id) {
            abort(403, 'No tienes permisos para ver esta reserva.');
        }
        
        return view('reservations.show', compact('reservation'));
    }

    public function destroy(Reservation $reservation)
    {
        if (!Auth::check() || Auth::id() !== $reservation->user_id) {
            abort(403, 'No tienes permisos para cancelar esta reserva.');
        }
        
        $reservation->update(['status' => 'cancelled']);

        return redirect()->route('reservations.index')
            ->with('success', 'Reserva cancelada exitosamente.');
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            $totalAccommodations = Accommodation::count();
            $activeAccommodations = Accommodation::active()->count();
            $totalReservations = Reservation::count();
            $pendingReservations = Reservation::where('status', 'pending')->count();
            
            return view('admin.dashboard', compact(
                'totalAccommodations', 
                'activeAccommodations', 
                'totalReservations', 
                'pendingReservations'
            ));
        } else {
            $activeReservations = $user->reservations()->active()->count();
            $totalReservations = $user->reservations()->count();
            $recentReservations = $user->reservations()
                ->with('accommodation')
                ->latest()
                ->take(3)
                ->get();
            
            return view('dashboard', compact(
                'activeReservations', 
                'totalReservations', 
                'recentReservations'
            ));
        }
    }

    // Métodos para administradores
    public function adminIndex()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'No tienes permisos para acceder a esta página.');
        }

        $reservations = Reservation::with(['user', 'accommodation'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.reservations.index', compact('reservations'));
    }

    public function adminShow(Reservation $reservation)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'No tienes permisos para acceder a esta página.');
        }

        $reservation->load(['user', 'accommodation']);
        return view('admin.reservations.show', compact('reservation'));
    }
}