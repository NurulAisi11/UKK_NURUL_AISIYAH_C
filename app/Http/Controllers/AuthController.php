<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginProses(Request $request)
    {
        $user = User::where('Username', $request->Username)->first();

        if ($user && $user->Password == $request->Password) {
            session(['user' => $user]);
            return redirect('/dashboard');
        } else {
            return back()->with('error', 'Username atau Password salah');
        }
    }

    public function logout()
    {
        session()->forget('user');
        return redirect('/');
    }

    public function register()
{
    return view('register');
}
}