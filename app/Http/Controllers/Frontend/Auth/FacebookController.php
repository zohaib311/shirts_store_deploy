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

class FacebookController extends Controller
{
    public function getFacebookRequest(Request $request)
    {
        return Socialite::driver('facebook')->redirect();
    }
    public function returnFacebookRequest(Request $request)
    {

        try {
            // ❗ Check if user cancelled login
            if (!$request->has('code')) {
                return redirect()->route('loginPage')
                    ->with('login_error', 'Facebook login was cancelled');
            }

            $facebookUser = Socialite::driver('facebook')->user();

            dd($facebookUser);
            // Find existing user
            $user = User::where('email', $facebookUser->email)->first();
            if (!$user) {
                $user = User::updateOrCreate(
                    [
                        'facebook_id' => $facebookUser->id,

                    ],
                    [
                        'name' => $facebookUser->name,
                        'email' => $facebookUser->email,
                        'password' => bcrypt(Str::random(16))
                    ]
                );
                Mail::to($user["email"])->send(new WelcomeUserMail($user));
            }

            Auth::login($user);

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('customer.dashboard');
        } catch (\Exception $e) {

            // Optional: log error for debugging
            Log::error('Facebook Login Error: ' . $e->getMessage());

            return redirect()->route('loginPage')
                ->with('login_error', 'Facebook login failed. Please try again.');
        }
    }
}
