<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Afficher le formulaire de connexion.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Authentifier un utilisateur.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validation des données
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Vérifier les identifiants
        if (Auth::attempt($credentials)) {

            // Régénérer la session pour la sécurité
            $request->session()->regenerate();

            // Rediriger vers la page d'accueil
            return redirect('/')
                ->with('success', 'Connexion réussie !');
        }

        // Identifiants incorrects
        return back()
            ->withErrors([
                'email' => 'Adresse e-mail ou mot de passe incorrect.',
            ])
            ->onlyInput('email');
    }

    /**
     * Déconnecter l'utilisateur.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        // Invalider l'ancienne session
        $request->session()->invalidate();

        // Générer un nouveau token CSRF
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Vous êtes déconnecté.');
    }
}
