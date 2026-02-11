<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ClearOldSessionMessages
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        
        // Efface les messages flash après la réponse
        if ($request->session()->has('error') || $request->session()->has('success')) {
            // Les messages flash seront automatiquement effacés après la prochaine requête
            // Si vous voulez les effacer immédiatement :
            // $request->session()->forget(['error', 'success', 'warning']);
        }
        
        return $response;
    }
}