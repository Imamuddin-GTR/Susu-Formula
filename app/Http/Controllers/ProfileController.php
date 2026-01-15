<?php

namespace App\Http\Controllers;

use App\Models\User; // Pastikan Model User di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile');
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user(); // Mendefinisikan user secara eksplisit

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 
                'email', 
                'max:255', 
                Rule::unique('users')->ignore($user->id),
            ],
        ]);

        // Sekarang error "undefined method update" harusnya hilang
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function password(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user(); // Definisikan lagi disini

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diganti!');
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'delete_password' => ['required', 'current_password'], // Validasi password saat ini
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        Auth::logout(); // Logout user

        $user->delete(); // Hapus data dari database

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Akun Anda berhasil dihapus.');
    }
}