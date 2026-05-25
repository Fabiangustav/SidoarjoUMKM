<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AuthenticatedSessionController extends Controller
{
    // HALAMAN LOGIN
    public function create()
    {
        return view('auth.login');
    }

    // LOGIN
   public function store(Request $request)
{
    $request->validate([
        'firebase_token' => 'required|string',
        'email' => 'required|email',
    ]);

    $verifyUrl = 'https://identitytoolkit.googleapis.com/v1/accounts:lookup?key=' . env('FIREBASE_API_KEY');

    $verify = Http::post($verifyUrl, [
        'idToken' => $request->firebase_token
    ]);

    if ($verify->failed() || empty($verify['users'])) {
        return back()->withErrors(['email' => 'Token Firebase tidak valid.']);
    }

    $firebaseUser = $verify['users'][0];

    $user = \App\Models\User::firstOrCreate(
        ['email' => $firebaseUser['email']],
        [
            'name' => $firebaseUser['displayName'] ?? explode('@', $firebaseUser['email'])[0],
            'password' => bcrypt(Str::random(32)),
            'firebase_uid' => $firebaseUser['localId'],
            'role' => 'buyer',
        ]
    );

    // PAKSA ROLE ADMIN untuk email kamu
    if ($user->email === 'sultangamiing18@gmail.com') {
        $user->role = 'admin';
        $user->save();
    }

    Auth::login($user);
    $request->session()->regenerate();

    // Redirect sesuai role
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'seller') {
        return redirect()->route('seller.dashboard');
    } else {
        return redirect()->route('home');
    }
}
    // LOGOUT
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}