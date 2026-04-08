<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request $request): $request = 
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->user_statut == 2){
            return $next($request);
        } else {
            return redirect('/');
        }          
    }
}
