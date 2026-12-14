<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSiMEPAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('usuario_id')) {
            return redirect()->route('login');
        }

        abort_unless(in_array((int) $request->session()->get('tipo'), [1, 5, 6], true), 403);

        return $next($request);
    }
}
