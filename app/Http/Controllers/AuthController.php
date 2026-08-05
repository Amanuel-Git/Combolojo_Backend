<?php

namespace App\Http\Controllers;

use App\Mail\OTPMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone_number',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['fullname'],
            'email' => $data['email'],
            'phone_number' => $data['phone'],
            'password' => Hash::make($data['password']),
        ]);

        $otp = (string) rand(100000, 999999);
        $user->otp_code = $otp;
        $user->otp_expires_at = now()->addMinutes(10);
        $user->otp_attempts = 0;
        $user->otp_last_attempt_at = null;
        $user->save();

        Mail::to($user->email)->send(new OTPMail($otp));

        return response()->json([
            'message' => 'Registration successful. Check your email for the verification code.',
            'email' => $user->email,
        ], 201);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|exists:users,email',
            'otp' => 'required|digits:6',
        ]);

        $user = User::where('email', $request->email)->firstOrFail();

        if (! $user->otp_code
            || $user->otp_code !== $request->otp
            || ! $user->otp_expires_at
            || $user->otp_expires_at->isPast()) {
            return response()->json([
                'message' => 'The OTP is invalid or expired.',
            ], 422);
        }

        $user->email_verified_at = now();
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->otp_attempts = 0;
        $user->otp_last_attempt_at = now();
        $user->save();

        Auth::login($user);

        return response()->json([
            'message' => 'OTP verified. Redirect to home.',
            'redirect' => url('/home'),
            'user' => $user,
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string',
            'remember' => 'boolean',
        ]);

        $credentials = [
            'phone_number' => $request->phone,
            'password' => $request->password,
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return response()->json([
                'message' => 'The provided credentials are incorrect.',
            ], 422);
        }

        $request->session()->regenerate();

        return response()->json([
            'message' => 'Login successful',
            'user' => Auth::user(),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Logout successful',
        ]);
    }
}
