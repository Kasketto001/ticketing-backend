<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $r)
    {
        $r->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if (Auth::attempt($r->only('email', 'password'))) {
            $r->session()->regenerate();
            if (auth()->user()->role !== 'admin') {
                Auth::logout();
                return back()->withErrors(['email' => 'Accesso negato. Solo gli amministratori possono accedere.']);
            }
            return redirect()->intended('/admin');
        }
        return back()->withErrors(['email' => 'Credenziali non valide']);
    }
}
