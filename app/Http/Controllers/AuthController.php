<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // GET /sign_up  -> show the form
    public function showSignUp()
    {
        return view('sign_up');
    }

    // POST /sign_up -> create the account
    public function signUp(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create($data); // password is hashed automatically by the User model cast

        return redirect()->route('login')
            ->with('message', 'Account created, please sign in.')
            ->with('email', $data['email']);
    }

    // GET /login -> show the form
    public function showSignIn()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('sign_in');
    }

    // POST /login -> check credentials
    public function signIn(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        return back()->with('error', 'Email or password is wrong')->with('email', $request->email);
    }

    public function home()
    {
        return view('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
