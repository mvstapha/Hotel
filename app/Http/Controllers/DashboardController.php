<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use App\Models\Chambre;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $totalClients = Utilisateur::whereHas('role', function ($query) {
            $query->where('name', 'client');
        })->count();

        $totalChambres = Chambre::count();

        $totalReservations = Reservation::count();

        $reservationsEnAttente = Reservation::where('status', 'pending')->count();

        $reservationsConfirmees = Reservation::where('status', 'booked')->count();

        $revenusTotaux = Reservation::where('status', 'booked')->sum('total_price');

        $reservationsAujourdhui = Reservation::whereDate('created_at', today())->count();

        $revenusAujourdhui = Reservation::where('status', 'booked')
            ->whereDate('created_at', today())
            ->sum('total_price');


        $reservationsCeMois = Reservation::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $revenusCeMois = Reservation::where('status', 'booked')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_price');


        $reservationsCetteAnnee = Reservation::whereYear('created_at', now()->year)->count();

        $revenusCetteAnnee = Reservation::where('status', 'booked')
            ->whereYear('created_at', now()->year)
            ->sum('total_price');


        return response()->json([
            'general' => [
                'total_clients' => $totalClients,
                'total_chambres' => $totalChambres,
                'total_reservations' => $totalReservations,
                'reservations_en_attente' => $reservationsEnAttente,
                'reservations_confirmees' => $reservationsConfirmees,
                'revenus_totaux' => $revenusTotaux,
            ],

            'aujourdhui' => [
                'reservations' => $reservationsAujourdhui,
                'revenus' => $revenusAujourdhui,
            ],

            'ce_mois' => [
                'reservations' => $reservationsCeMois,
                'revenus' => $revenusCeMois,
            ],

            'cette_annee' => [
                'reservations' => $reservationsCetteAnnee,
                'revenus' => $revenusCetteAnnee,
            ],
        ]);
    }
}
