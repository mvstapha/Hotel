<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response //Response means the data type this function should return which is a json response
    {
        $user = $request->user();

        if (!$user || !$user->role || !in_array($user->role->name, $roles)) {
            return response()->json([
                'message' => 'Accès non autorisé'
            ], 403);
        }
        return $next($request);
    }
}

// ...roles gives the ability to assign multiple values in that single argument

// ... the first 2 params are assigned automatically by laravel so u only assign manually the paramter ...roles
