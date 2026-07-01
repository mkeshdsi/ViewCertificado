<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class ColaboradorOnly
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->usertype === 'Colaborador') {
            return $next($request);
        }

        abort(403, 'Acesso negado.');
    }
}
