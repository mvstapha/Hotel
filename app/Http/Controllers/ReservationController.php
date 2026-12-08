<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Reservation;
use App\Models\Chambre;
use App\Models\Utilisateur;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['utilisateur', 'chambre'])->get();

        return response()->json($reservations);
    }

    public function show($id)
    {
        $reservation = Reservation::with(['utilisateur', 'chambre'])
            ->findOrFail($id);

        return response()->json($reservation);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'sometimes|exists:utilisateurs,id',//sometimes doesnt even send anything but nullable send null 
            'room_id' => 'required|exists:chambres,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'number_of_guests' => 'required|integer|min:1',
        ]);

        $user = $request->user();

        // Client create his reservation himself
        if ($user->role->name === 'client') {
            $userId = $user->id;
        } else {
            // Receptionniste creates the reservation
            $client = Utilisateur::whereHas('role', function ($query) {
                $query->where('name', 'client');
            })
                ->where('id', $validated['user_id'] ?? 0)
                ->first();

            if (!$client || $client->role->name !== 'client') {
                return response()->json([
                    'message' => 'Client introuvable'
                ], 404);
            }

            $userId = $client->id;
        }

        $chambre = Chambre::findOrFail($validated['room_id']);

        if ($chambre->typeChambre->max_capacity < $validated['number_of_guests']) {
            return response()->json([
                'message' => 'La capacité de cette chambre est insuffisante'
            ], 422);
        }

        $reservationExistante = Reservation::where('room_id', $chambre->id)
            ->where('check_in', '<', $validated['check_out'])
            ->where('check_out', '>', $validated['check_in'])
            ->exists();

        if ($reservationExistante) {
            return response()->json([
                'message' => 'Cette chambre est déjà réservée pour cette période'
            ], 422);
        }

        $nombreNuits = (strtotime($validated['check_out']) - strtotime($validated['check_in'])) / 86400;

        $totalPrice = $chambre->price_per_night * $nombreNuits;

        $reservation = Reservation::create([
            'user_id' => $userId,
            'room_id' => $chambre->id,
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'number_of_guests' => $validated['number_of_guests'],
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Réservation créée avec succès',
            'reservation' => $reservation
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);

        $validated = $request->validate([
            'check_in' => 'sometimes|date|after_or_equal:today',
            'check_out' => 'sometimes|date|after:' . ($request->check_in ?? $reservation->check_in),
            'number_of_guests' => 'sometimes|integer|min:1',
            'status' => ['sometimes', Rule::in(['pending', 'booked', 'rejected', 'cancelled'])],
        ]);

        // Vérifier la capacité et disponibilité si les dates ou la chambre changent
        $checkIn = $validated['check_in'] ?? $reservation->check_in;
        $checkOut = $validated['check_out'] ?? $reservation->check_out;

        $reservationExistante = Reservation::where('room_id', $reservation->room_id)
            ->where('id', '!=', $reservation->id)
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->exists();

        if ($reservationExistante) {
            return response()->json([
                'message' => 'Cette chambre est déjà réservée pour cette période'
            ], 422);
        }

        $reservation->update($validated);

        return response()->json([
            'message' => 'Réservation modifiée avec succès',
            'reservation' => $reservation
        ]);
    }

    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);

        $reservation->delete();

        return response()->json([
            'message' => 'Réservation supprimée avec succès'
        ]);
    }

    public function myReservations(Request $request)
    {
        $reservations = Reservation::with('chambre')
            ->where('user_id', $request->user()->id)
            ->get();

        return response()->json($reservations);
    }

    public function cancel(Request $request, $id)
    {
        $reservation = Reservation::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $reservation->update([
            'status' => 'cancelled'
        ]);

        return response()->json([
            'message' => 'Réservation annulée avec succès'
        ]);
    }
}
