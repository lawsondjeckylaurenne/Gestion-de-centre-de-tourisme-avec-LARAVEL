<?php

// app/Http/Controllers/ReservationController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'depart' => 'required|string',
            'destination' => 'required|string',
            'telephone' => 'required|string',
            'options' => 'required|string',
            'prix' => 'required|string',
        ]);

        // Création d'un nouvel enregistrement de réservation avec les données du formulaire
        $reservation = new Reservation();
        $reservation->nom = $request->nom;
        $reservation->email = $request->email;
        $reservation->depart = $request->depart;
        $reservation->destination = $request->destination;
        $reservation->numero = $request->telephone;
        $reservation->option = $request->options;
        $reservation->prix = $request->prix;
        $reservation->save();

        // Redirection avec un message de succès
        return redirect('/payement')->with('success', 'Votre réservation a été enregistrée avec succès !');
    }

    public function index()
    {
        $reservations = Reservation::latest()->get();
        return view('reservations.charge', compact('reservations'));
    }

    public function edit($id_reservation)
    {
        $reservation = Reservation::findOrFail($id_reservation);
        return view('reservations.edit', compact('reservation'));
    }

    public function update(Request $request, $id_reservation)
    {
        $reservation = Reservation::findOrFail($id_reservation);
        $reservation->update($request->all());
        return redirect()->route('charge')->with('success', 'Réservation mise à jour avec succès');
    }

    public function destroy($id_reservation)
    {
        $reservation = Reservation::findOrFail($id_reservation);
        $reservation->delete();
        return redirect()->route('charge')->with('success', 'Réservation annulée avec succès');
    }
}
