<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Mail\WelcomeUserMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;

class GoogleController extends Controller
{
    public function getGoogleRequest(Request $request)
    {
        return Socialite::driver('google')->redirect();
    }
    public function returnGoogleRequest(Request $request)
    {

        try {
            // ❗ Check if user cancelled login
            if (!$request->has('code')) {
                return redirect()->route('loginPage')
                    ->with('message', 'Google login was cancelled');
            }

            $googleUser = Socialite::driver('google')->user();


            // Find existing user
            $user = User::where('email', $googleUser->email)->first();

            if (!$user) {
                $user = User::create([
                    'google_id' => $googleUser->id,
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'password' => bcrypt(Str::random(16)),
                ]);
            } elseif (!$user->google_id) {
                $user->google_id = $googleUser->id;
                $user->save();
            }

            Auth::login($user);

            // Do not block login if SMTP is down.
            try {
                Mail::to($user->email)->send(new WelcomeUserMail([
                    'name' => $user->name,
                    'email' => $user->email,
                ]));
            } catch (\Exception $mailException) {
                Log::warning('Google welcome email failed: ' . $mailException->getMessage());
            }

            if ($user->role === 'admin') {
                return redirect()->route('admin');
            }

            return redirect()->route('customer.dashboard');
        } catch (\Exception $e) {

            // Optional: log error for debugging
            Log::error('Google Login Error: ' . $e->getMessage());

            return redirect()->route('loginPage')
                ->with('message', 'Google login failed. Please try again.');
        }
    }
}
