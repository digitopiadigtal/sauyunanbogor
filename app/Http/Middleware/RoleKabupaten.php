<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleKabupaten
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            abort(403);
        }

        // hanya PPL yang korluh (penyuluh kabupaten)
        if ($user->role !== 'ppl' || !$user->is_korluh) {
            abort(403, 'Akses khusus Penyuluh Kabupaten');
        }

        return $next($request);
    }
}
