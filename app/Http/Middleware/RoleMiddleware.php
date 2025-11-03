<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next,String $role): Response
    {
        if($request->user()->role!=$role){
            // El usuario NO tiene el rol
            abort(403,'Accion no autorizada');
        }

        return $next($request);
    }
}
