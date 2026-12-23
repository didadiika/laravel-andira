<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Pemakaian di route: ->middleware('level:Admin') atau 'level:Admin,Superadmin'. */
class CekLevel
{
    public function handle(Request $request, Closure $next, string ...$level): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->level, $level, true)) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
