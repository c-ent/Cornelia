<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    //
    public function showLoginForm()
    {
    return view('auth.login');
    }

    public function login(Request $request)
    {

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ] );
        
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = auth()->user();
            
            switch ($user->role->name) {
                case 'superadmin':
                    return redirect()->route('superadmin.home');
                case 'admin':
                    return redirect()->route('admin.home');
                case 'user':
                    return redirect()->route('user.home');
                default:
                    return redirect()->route('user.home'); // Default fallback route
            }
        }

        // One message for both cases, so the form doesn't reveal which emails are registered.
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
        
    }
       

}


