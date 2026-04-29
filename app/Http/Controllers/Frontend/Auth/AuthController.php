<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeUserMail;
use App\Models\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{


    public function registerForm()
    {
        return view('pages.auth.register');
    }
    public function register(Request $request)
    {


        $user = $request->validate([
            "name" => 'required',
            "email" => 'required|email',
            "password" => 'required|confirmed',
        ]);


        // dd($user);

        $userSave = User::where('email', $request->email)->first();

        if (!$userSave) {
            User::create($user);
            Mail::to($user["email"])->send(new WelcomeUserMail($user));
            return redirect()->route('loginPage');
        } else {
            return redirect()
                ->route('loginPage')
                ->with('login_error', 'User Already Registered! Try to login with password Or (Google)');
        }
    }

    public function loginForm()
    {
        return view('pages.auth.login');
    }

    public function login(Request $request)
    {
        $user = $request->validate([
            "email" => 'required|email',
            "password" => 'required',
        ]);

        $check = Auth::attempt($user);
        if ($check) {
            return redirect()->route('products');
        }
        $userExists = User::where('email', $request->email)->exists();
        if (!$userExists) {
            return redirect()
                ->route('loginPage')
                ->with('login_error', 'User Not Found');
        } elseif (!$check) {
            return redirect()
                ->route('loginPage')
                ->with('login_error', 'Username or Password is not Correct.');
        }
    }

    public function logout()
    {

        Auth::logout();
        return redirect()->route('loginPage');
    }
}
