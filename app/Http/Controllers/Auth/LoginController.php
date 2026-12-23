<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Langganan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Migrasi controller Login CI3 (login admin, login superadmin, logout). */
class LoginController extends Controller
{
    public function index()
    {
        if (Langganan::maintenanceAktif()) {
            return redirect()->route('maintenance');
        }

        // Sama seperti view login CI3: floor(sisa detik / 1 hari)
        return view('auth.login', ['sisaHari' => Langganan::sisaHari(false)]);
    }

    public function loginSuper()
    {
        return view('auth.login-super');
    }

    public function aksiLogin(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('username', $data['username'])->first();

        if (! $user) {
            return back()->with('message', 'Username tidak ditemukan')->withInput($request->only('username'));
        }

        // Di CI3 form login Admin dikunci saat masa berlaku habis; di sini dicek juga di server.
        if (! $user->isSuperadmin()) {
            if (Langganan::maintenanceAktif()) {
                return redirect()->route('maintenance');
            }
            if (Langganan::sisaHari(false) < 0) {
                return back()->with('message', 'Masa berlaku hosting program anda sudah habis.');
            }
        }

        if (! Auth::attempt(['username' => $data['username'], 'password' => $data['password']])) {
            return back()->with('message', 'Password salah!')->withInput($request->only('username'));
        }

        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
