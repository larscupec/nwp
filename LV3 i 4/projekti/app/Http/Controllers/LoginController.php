<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
            $podaci = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($podaci)) {
            $request->session()->regenerate(); // zaštita od fiksacije sesije
            return redirect()->intended(route('projects.index'));
        }

        return back()->withErrors(['email' => 'Pogrešan e-mail ili lozinka.'])->onlyInput('email');
    }
    
    public function destroy()
    {
        Auth::logout();

        return redirect()->route('login');
    }
}
