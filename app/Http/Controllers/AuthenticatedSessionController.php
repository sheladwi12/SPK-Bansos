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
     * Tampilkan halaman login
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // validasi login
        $request->authenticate();

        // regenerate session (security)
        $request->session()->regenerate();

        $user = Auth::user();

        // 🔥 REDIRECT BERDASARKAN ROLE
        if ($user->role === 'kepala_desa') {
            return redirect()->intended('/dashboard-kades');
        }

        if ($user->role === 'petugas') {
            return redirect()->intended('/dashboard-petugas');
        }

        // fallback kalau role tidak dikenali
        return redirect()->intended('/dashboard');
    }

    /**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}