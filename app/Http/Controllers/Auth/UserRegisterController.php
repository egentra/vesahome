<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserRegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Show Register Form
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('register');
    }

    /*
    |--------------------------------------------------------------------------
    | Handle Register
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        // ✅ Validation
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => ['required','regex:/^\+[1-9]\d{6,14}$/'],
            'password' => 'required|min:8|confirmed',
        ]);

        // Telefon normalize
        $phone = preg_replace('/\s+/', '', $validated['phone']);

        // Kullanıcı oluştur
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $phone,
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'is_active' => false,
        ]);

        // Otomatik login
        Auth::login($user);

        return redirect()->route('home')
            ->with('success', 'Kayıt başarıyla oluşturuldu.');
    }
}
