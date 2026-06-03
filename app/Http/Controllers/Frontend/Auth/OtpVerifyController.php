<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpVerificationMail;
use App\Models\Auth\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OtpVerifyController extends Controller
{
    public function otpCheck(Request $request)
    {
        return view('pages.auth.otp-verify');
    }

    public function verify(Request $request)
    {
        $payload = $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $user = User::where('email', $payload['email'])->first();

        if (!$user) {
            return redirect()
                ->route('registerPage')
                ->with('message', 'Account not found. Please register first.');
        }

        if (empty($user->otp) || empty($user->otp_expires_at)) {
            return redirect()
                ->route('optVerifyPage')
                ->with('otp_email', $user->email)
                ->with('message', 'No active OTP found. Please request a new OTP.');
        }

        if (Carbon::parse($user->otp_expires_at)->lt(now())) {
            return redirect()
                ->route('optVerifyPage')
                ->with('otp_email', $user->email)
                ->with('otp_error', 'OTP is incorrect or expired. Please request a new OTP.');
        }

        if ((string) $user->otp !== (string) $payload['otp']) {
            return redirect()
                ->back()
                ->withInput()
                ->with('otp_email', $user->email)
                ->with('otp_error', 'OTP is incorrect or expired. Please try again.');
        }

        $user->update([
            'is_verified' => true,
            'otp' => null,
            'otp_expires_at' => null,
        ]);

        Auth::login($user);

        if ($user->role === 'admin') {
            return redirect()->route('admin');
        }

        return redirect()->route('customer.dashboard');
    }

    public function resend(Request $request)
    {
        $payload = $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $payload['email'])->first();

        if (!$user) {
            return redirect()
                ->route('registerPage')
                ->with('message', 'Account not found. Please register first.');
        }

        $newOtp = random_int(100000, 999999);
        $user->otp = $newOtp;
        $user->otp_expires_at = now()->addMinutes(5);
        $user->save();

        $mailData = [
            'name' => $user->name,
            'email' => $user->email,
            'otp' => $newOtp,
        ];

        try {
            Mail::to($user->email)->send(new OtpVerificationMail($mailData));

            return redirect()
                ->route('optVerifyPage')
                ->with('otp_email', $user->email)
                ->with('message', 'A new OTP has been sent to your email.');
        } catch (\Exception $e) {
            Log::error('Resend OTP mail failed: ' . $e->getMessage());

            return redirect()
                ->route('optVerifyPage')
                ->with('otp_email', $user->email)
                ->with('message', 'OTP was regenerated, but email sending failed. Please fix mail settings and retry.');
        }
    }
}
