<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    /**
     * Afficher la liste des administrateurs.
     */
    public function index(): View
    {
        $admins = User::where('role', 'admin')
            ->latest()
            ->get();

        return view('admin.users.index', compact('admins'));
    }

    /**
     * Créer un nouvel administrateur.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validation des données
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        // Création du compte administrateur
        $admin = new User();

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];
        $admin->password = $validated['password'];
        $admin->role = 'admin';

        $admin->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Administrateur créé avec succès !');
    }

    /**
     * Supprimer un administrateur.
     */
    public function destroy(User $user): RedirectResponse
    {
        // Vérifier que le compte est bien un administrateur
        abort_unless($user->role === 'admin', 404);

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Administrateur supprimé avec succès !');
    }
}
