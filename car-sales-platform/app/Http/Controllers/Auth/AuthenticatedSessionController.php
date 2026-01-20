<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\DummyDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class AuthenticatedSessionController extends Controller
{
    /**
     * Check if database is available
     */
    private function isDatabaseAvailable()
    {
        try {
            DB::connection()->getPdo();
            return DB::connection()->getDatabaseName() !== null;
        } catch (Exception $e) {
            return false;
        }
    }

    public function store(Request $request)
    {
        // If database is down, deny login with friendly message
        if (!$this->isDatabaseAvailable()) {
            return back()->withErrors([
                'email' => 'Database is currently unavailable. You can browse vehicles but cannot login at this time.',
            ])->onlyInput('email');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        try {
            if (Auth::attempt($credentials, $request->boolean('remember'))) {
                $request->session()->regenerate();

                return redirect()->intended(route('admin.dashboard'));
            }

            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        } catch (Exception $e) {
            return back()->withErrors([
                'email' => 'Database connection error. Please try again later.',
            ])->onlyInput('email');
        }
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
