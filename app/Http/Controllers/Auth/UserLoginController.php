<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Mail\OtpVerificationMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserLoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Show Login Form
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('login');
    }

    /*
    |--------------------------------------------------------------------------
    | Handle Login
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        // JSON zorunlu (AJAX login)
        if (!$request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid request type'
            ], 400);
        }

        // Validation
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        // Kullanıcı yok veya şifre yanlış
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => __('auth.invalid_credentials')
            ], 422);
        }

        /*
    |--------------------------------------------------------------------------
    | Hesap Pasifse → OTP Gönder
    |--------------------------------------------------------------------------
    */
        if ($user->is_active === false) {

            $otp = (string) random_int(100000, 999999);

            $user->update([
                'activation_code'       => $otp,
                'activation_expires_at' => now()->addMinutes(10),
            ]);

            // Kullanıcının locale değeri varsa onu kullan
            $locale = $user->locale ?? app()->getLocale();

            Mail::to($user->email)
                ->send(new OtpVerificationMail($otp, $locale));

            return response()->json([
                'status'  => 'inactive',
                'message' => __('auth.account_inactive')
            ]);
        }

        /*
    |--------------------------------------------------------------------------
    | Login İşlemi
    |--------------------------------------------------------------------------
    */
        Auth::login($user, $request->boolean('remember'));

        /*
    |--------------------------------------------------------------------------
    | Role Bazlı Redirect
    |--------------------------------------------------------------------------
    */
        $redirectRoute = $user->role === 'admin'
            ? route('admin.dashboard')
            : route('shop-v1');

        return response()->json([
            'status'   => 'success',
            'redirect' => $redirectRoute
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function verifyOtp(Request $request)
    {
        if (!$request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid request'
            ], 400);
        }

        $request->validate([
            'email' => 'required|email',
            'code'  => 'required|string'
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => __('auth.invalid_code')
            ], 422);
        }

        $storedCode  = (string) $user->activation_code;
        $enteredCode = trim($request->code);

        if (
            $storedCode !== $enteredCode ||
            !$user->activation_expires_at ||
            now()->greaterThan($user->activation_expires_at)
        ) {
            return response()->json([
                'status' => 'error',
                'message' => __('auth.invalid_code')
            ], 422);
        }

        $user->update([
            'is_active' => true,
            'activation_code' => null,
            'activation_expires_at' => null
        ]);

        Auth::login($user);

        return response()->json([
            'status' => 'success',
            'redirect' => route('home')
        ]);
    }
}
