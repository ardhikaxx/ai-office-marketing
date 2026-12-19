<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akses ini khusus untuk Administrator.'], 403);
            }

            return redirect()
                ->route('dashboard')
                ->with('error', 'Halaman tersebut hanya dapat diakses oleh Administrator.');
        }

        return $next($request);
    }
}
