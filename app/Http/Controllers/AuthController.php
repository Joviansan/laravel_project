<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function login()
    {
        if (Auth::check()) {
            return back();
        }

        return view('auth.login'); 
        // File harus ada di: resources/views/auth/login.blade.php
    }

    /**
     * Proses login
     */
    public function authenticate(Request $request)
    {
        if (Auth::check()) {
            return back();
        }

        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Cek status user
            // if ($user->status === 'submitted') {
              //  Auth::logout();
               // return back()->withErrors([
               //     'email' => 'Akun Anda masih menunggu persetujuan admin.',
               // ]);
           // }
        
            if ($user->status === 'rejected') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda telah ditolak admin.',
                ]);
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Tampilkan halaman register
     */
    public function registerView()
    {
        if (Auth::check()) {
            return back();
        }

        return view('auth.register'); 
        // File harus ada di: resources/views/auth/register.blade.php
    }

    /**
     * Proses register
     */
    public function register(Request $request)
{
    if (Auth::check()) {
        return back();
    }

    // Validasi tanpa konfirmasi password
    $validated = $request->validate([
        'name'     => ['required', 'string', 'max:255'],
        'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:6'], // ❌ hapus 'confirmed'
    ]);

    User::create([
        'name'     => $validated['name'],
        'email'    => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role_id'  => 2,           // default role: orangtua
        'status'   => 'submitted', // default pending approval
    ]);

    // Setelah register, langsung arahkan ke halaman login
    return redirect('/')->with('success', 'Akun berhasil dibuat.');
}



    /**
     * Logout
     */
    public function logout(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/');
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('');
    }
}
