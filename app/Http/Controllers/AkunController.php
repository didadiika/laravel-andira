<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Migrasi controller Akun CI3: ganti password & tentang software.
 * Halaman ganti_password_success / _pass_old_error / _pass_not_same CI3
 * digabung menjadi satu halaman dengan pesan flash.
 */
class AkunController extends Controller
{
    public function gantiPassword()
    {
        return view('akun.ganti-password');
    }

    public function gantiPasswordUpdate(Request $request)
    {
        $request->validate([
            'pass1' => ['required', 'string'],
            'pass2' => ['required', 'string', 'max:32'],
            'pass3' => ['required', 'string', 'max:32'],
        ]);

        $user = $request->user();

        if (! Hash::check($request->input('pass1'), $user->password)) {
            return redirect('akun/ganti-password')->with('pesan_error', 'Password lama anda salah!!!');
        }

        if ($request->input('pass2') !== $request->input('pass3')) {
            return redirect('akun/ganti-password')->with('pesan_error', 'Password baru anda tidak sama!!!');
        }

        $user->password = $request->input('pass3'); // di-hash otomatis oleh cast 'hashed'
        $user->save();

        return redirect('akun/ganti-password')->with('pesan_sukses', 'Password berhasil diubah!');
    }

    public function tentangSoftware()
    {
        return view('akun.tentang-software');
    }
}
