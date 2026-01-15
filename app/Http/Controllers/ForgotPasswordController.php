<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    // STEP 1: Tampilkan Form Input Email
    public function showEmailForm()
    {
        return view('auth.forgot-password');
    }

    // STEP 1 ACTION: Cek Email & Lanjut
    public function verifyEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tersebut tidak terdaftar dalam sistem kami.',
        ]);

        // Simpan email ke session sementara untuk dibawa ke halaman selanjutnya
        session(['reset_email' => $request->email]);

        return redirect()->route('password.reset.form');
    }

    // STEP 2: Tampilkan Form Password Baru
    public function showResetForm()
    {
        // Cek apakah ada email di session (agar tidak bisa ditembak langsung via URL)
        if (!session('reset_email')) {
            return redirect()->route('password.request')->withErrors(['email' => 'Silakan masukkan email terlebih dahulu.']);
        }

        return view('auth.reset-password');
    }

    // STEP 2 ACTION: Simpan Password Baru
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $email = session('reset_email');

        if (!$email) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesi habis, silakan ulangi proses.']);
        }

        // Update Password di Database
        $user = User::where('email', $email)->first();
        if ($user) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        // Hapus session email agar tidak nyangkut
        $request->session()->forget('reset_email');

        return redirect()->route('login')->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
    }
}