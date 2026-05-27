<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $roles)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $allowed = collect(explode('|', $roles))->map(fn ($role) => trim($role));

        if (! $allowed->contains(Auth::user()->role)) {
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
