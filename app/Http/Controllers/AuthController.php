<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    function register(Request $request)
    {
        $data = $request->validate([
            "username" => ['string', 'min:3', 'required'],
            "email" => ['string', 'min:5', 'required', 'unique:users,email'],
            "password" => ['string', 'min:8', 'required', 'confirmed'],
        ]);
        $newuser = User::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => bcrypt($data['password'])
        ]);
        Auth::login($newuser);
        return redirect()->route('dashboard');
    }

    function registerpage()
    {
        return $this->redirectIfAuthenticated('register');
    }

    function loginpage()
    {
        return $this->redirectIfAuthenticated('welcome');
    }

    function login(Request $request)
    {
        $data = $request->validate([
            "email" => ['required', 'email', 'min:5'],
            "password" => ['required', 'min:8'],
        ]);

        $user = User::where("email", $data["email"])->first();

        if (!$user || !Hash::check($data["password"], $user->password)) {
            return back()->withErrors([
                'login' => 'Invalid email or password.',
            ])->onlyInput('email');
        }

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function redirectIfAuthenticated(string $view)
    {
        if (Auth::check()) {
            return redirect()->back();
        }
        return view($view);
    }
}
