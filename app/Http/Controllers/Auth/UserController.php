<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');  // Assurez-vous que cette vue existe
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            // L'utilisateur est authentifié
            return redirect()->intended('charge');
        }

        // Échec de l'authentification, rediriger avec un message d'erreur
        return redirect()->back()->withErrors(['error' => 'Les informations d\'identification sont incorrectes.']);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }
}
