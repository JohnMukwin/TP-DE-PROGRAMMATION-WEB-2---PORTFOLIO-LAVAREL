<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
   public function handle(Request $request, Closure $next): Response
{
    // Si l'utilisateur est connecté ET qu'il est administrateur, on le laisse passer
    if (auth()->check() && auth()->user()->is_admin) {
        return $next($request);
    }
    
    // Sinon, on affiche une erreur 403 "Accès refusé"
    abort(403, 'Accès réservé aux administrateurs.');
}

}
