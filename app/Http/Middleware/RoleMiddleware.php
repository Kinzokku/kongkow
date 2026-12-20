<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    // Dipakai di route: ->middleware('role:admin'), $role = role yang boleh masuk
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->user();

        // Akun dinonaktifkan admin saat masih login -> paksa keluar
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('login')->with('error', __('Your account has been deactivated.'));
        }

        if ($user->role != $role) {
            abort(403);
        }

        return $next($request);
    }
}
