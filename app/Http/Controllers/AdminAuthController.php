<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    // Display the admin login page
    public function showLogin()
    {
        return view('admin.login');
    }

    // Process admin login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {

            if (Auth::user()->is_admin) {
                $request->session()->regenerate();

return redirect()->route('restaurants.index');
            }

            Auth::logout();

            return back()->withErrors([
                'email' => 'You are not authorized to access the admin area.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ]);
    }

    // Admin logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}