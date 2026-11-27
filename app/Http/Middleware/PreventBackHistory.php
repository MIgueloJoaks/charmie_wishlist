<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventBackHistory
{
    /**
     * Handle an incoming request.
     *
     * Previene que el navegador almacene las páginas protegidas en la memoria caché (BFCache).
     * De este modo, si el usuario cierra sesión y pulsa el botón "Atrás", el navegador se ve obligado
     * a consultar al servidor y es redirigido inmediatamente a la pantalla de login.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Aplicar cabeceras anti-caché a respuestas estándar
        $response->headers->set('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');

        return $response;
    }
}
