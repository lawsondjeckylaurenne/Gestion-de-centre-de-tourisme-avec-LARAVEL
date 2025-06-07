<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\client;

class SignController extends Controller
{
    public function signup(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'nom' => 'required|string|max:255',
            'mail' => 'required|email|unique:clients,email',
            'numero' => 'required|string|max:255',
            'password' => 'required|string|min:4|confirmed',
        ]);

        // Création d'un nouvel enregistrement client avec les données du formulaire
        $client = new client();
        $client->nom = $request->nom;
        $client->email = $request->mail;
        $client->numero = $request->numero;
        $client->password = bcrypt($request->password);
        $client->save();

        // Redirection avec un message de succès
        return redirect('/acceuil')->with('success', 'Votre inscription a été effectuée avec succès !');
    }
}
