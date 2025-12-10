<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrainerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login'); // pastikan route login ada
        }

        if (Auth::user()->role !== 'trainer') {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
 