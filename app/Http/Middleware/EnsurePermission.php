<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsurePermission
{
    public function handle(Request $request, Closure $next, string ...$permissions)
    {
        $user = $request->user();
        abort_unless($user, 401);

        foreach ($permissions as $p) {
            if ($user->hasPermission($p)) return $next($request);
        }
        abort(403, 'You do not have permission to perform this action.');
    }
}
