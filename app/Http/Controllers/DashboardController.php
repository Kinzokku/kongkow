<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    // /dashboard -> diarahkan ke dashboard sesuai role
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->isHost()) {
            return redirect()->route('host.dashboard');
        }

        return redirect()->route('player.dashboard');
    }
}
