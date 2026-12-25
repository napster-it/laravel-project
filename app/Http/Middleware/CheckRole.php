<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Vérifier si l'utilisateur possède un rôle autorisé.
     */
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        // Récupérer l'utilisateur connecté
        $user = $request->user();

        // Vérifier son rôle
        if (!$user || !in_array($user->role, $roles, true)) {
            abort(403, 'Accès interdit.');
        }

        // Autoriser l'accès
        return $next($request);
    }
}
