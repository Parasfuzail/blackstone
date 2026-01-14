<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Authenticate
{
    /**
     * Handle an incoming request.
     */
     public function handle( Request $request, Closure $next ): Response
     {
        if ( Auth::guard( 'admin' )->user() ) {
            return $next($request);
        }
        if ( $request->ajax() || $request->wantsJson() ) {
            return response('Unauthorized.', 401);
        } else {
            return redirect(url( 'admin/login' ));
        }
    }
}
