<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Jalankan autentikasi bawaan Laravel
        $request->authenticate();
    
        // Regenerasi session biar aman
        $request->session()->regenerate();
    
        // Cek role user dan arahkan
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif (Auth::user()->role === 'staff') {
            return redirect()->route('staff.dashboard'); 
        }
    
        // default fallback
        return redirect()->intended('dashboard');
    }
     


    /**
     * Destroy an authenticated session.
     */
 public function destroy(Request $request)
{
    Auth::guard('web')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // redirect ke halaman welcome
    return redirect('/');
}

}