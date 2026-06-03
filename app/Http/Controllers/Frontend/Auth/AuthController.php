<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpVerificationMail;
use App\Models\Auth\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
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
            "email" => 'required|email|unique:users,email',
            "password" => 'required|confirmed',
        ]);

        // Generate OTP
        $user['otp'] = random_int(100000, 999999);

        // OTP Expiry Time
        $user['otp_expires_at'] = Carbon::now()->addMinutes(5);

        // User not verified yet
        $user['is_verified'] = false;

        try {
            User::create($user);
        } catch (\Exception $e) {
            Log::error('Registration failed while creating user: ' . $e->getMessage());
            return redirect()
                ->back()
                ->withInput()
                ->with('message', 'We could not create your account right now. Please try again.');
        }

        try {
            Mail::to($user["email"])->send(new OtpVerificationMail($user));

            return redirect()
                ->route('optVerifyPage')
                ->with('otp_email', $user['email'])
                ->with('message', 'An OTP has been sent to your email. Please verify your account.');
        } catch (\Exception $e) {
            Log::error('Registration OTP mail failed: ' . $e->getMessage());

            return redirect()
                ->route('optVerifyPage')
                ->with('otp_email', $user['email'])
                ->with('message', 'Account created, but OTP email could not be sent right now. Please use Resend OTP after fixing mail settings.');
        }
    }

    public function loginForm()
    {
        return view('pages.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            "email" => 'required|email',
            "password" => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return redirect()
                ->route('loginPage')
                ->with('message', 'User Not Found');
        }

        if (!Hash::check($credentials['password'], $user->password)) {
            return redirect()
                ->route('loginPage')
                ->with('message', 'Username or Password is not Correct.');
        }

        if (!$user->is_verified) {
            $user->otp = random_int(100000, 999999);
            $user->otp_expires_at = Carbon::now()->addMinutes(5);
            $user->save();

            $mailData = [
                'name' => $user->name,
                'email' => $user->email,
                'otp' => $user->otp,
            ];

            try {
                Mail::to($user->email)->send(new OtpVerificationMail($mailData));
                return redirect()
                    ->route('optVerifyPage')
                    ->with('otp_email', $user->email)
                    ->with('message', 'Your account is not verified. A new OTP has been sent to your email.');
            } catch (\Exception $e) {
                Log::error('Login OTP mail failed: ' . $e->getMessage());
                return redirect()
                    ->route('optVerifyPage')
                    ->with('otp_email', $user->email)
                    ->with('message', 'Your account is not verified and OTP email could not be sent. Please fix mail settings and use resend.');
            }
        }

        Auth::login($user);

        if ($user->role === 'admin') {
            return redirect()->route('admin');
        }

        return redirect()->route('customer.dashboard');
    }

    public function logout()
    {

        Auth::logout();
        return redirect()->route('loginPage');
    }
}
