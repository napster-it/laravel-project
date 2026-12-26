<?php

namespace App\Providers;

use App\Models\Categorie;
use App\Models\Medicament;
use App\Models\User;
use App\Services\Journal;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(Login::class, fn (Login $e) => Journal::enregistrer('connexion', "Connexion de {$e->user->email}", $e->user));
        Event::listen(Logout::class, fn (Logout $e) => $e->user && Journal::enregistrer('deconnexion', "Déconnexion de {$e->user->email}", $e->user));

        $actions = ['created' => 'creation', 'updated' => 'modification', 'deleted' => 'suppression'];

        foreach ([User::class, Categorie::class, Medicament::class] as $modele) {
            foreach ($actions as $evenement => $action) {
                $modele::$evenement(function ($objet) use ($action) {
                    // Rien à journaliser hors session (seeders, inscription).
                    if (! auth()->check()) {
                        return;
                    }

                    // La déconnexion modifie seulement le jeton "se souvenir de moi".
                    if ($action === 'modification' && array_keys($objet->getChanges()) === ['remember_token']) {
                        return;
                    }

                    $nom = $objet->nom ?? $objet->email;
                    Journal::enregistrer($action, ucfirst($action) . ' : ' . class_basename($objet) . " « {$nom} »", $objet);
                });
            }
        }
    }
}
