<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileUserController extends Controller
{
    /**
     * Menampilkan halaman profil user
     */
    public function showProfile()
    {
        $user = auth()->user(); // Mengambil user yang sedang login
        return view('user.profileUser.profileUser', compact('user'));
    }

    /**
     * Mengupdate data profil user
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'phone_number' => 'nullable|string|max:20|regex:/^([0-9\s\-\+\(\)]*)$/',
            'ktp_number' => 'nullable|string|size:16|regex:/^[0-9]{16}$/|unique:users,ktp_number,' . auth()->id(),
            'address' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh user lain.',
            'phone_number.regex' => 'Format nomor telepon tidak valid.',
            'phone_number.max' => 'Nomor telepon maksimal 20 karakter.',
            'ktp_number.size' => 'Nomor KTP harus tepat 16 digit.',
            'ktp_number.regex' => 'Nomor KTP hanya boleh berisi angka.',
            'ktp_number.unique' => 'Nomor KTP sudah terdaftar.',
            'address.max' => 'Alamat maksimal 500 karakter.',
        ]);

        // Ambil user yang sedang login
        $user = auth()->user();

        // Update data user
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'ktp_number' => $request->ktp_number,
            'address' => $request->address,
        ]);

        // Redirect kembali dengan pesan sukses
        return redirect()->route('user.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Mengupdate lokasi user
     */
    public function updateLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], [
            'latitude.required' => 'Koordinat lintang wajib diisi.',
            'latitude.numeric' => 'Koordinat lintang harus berupa angka.',
            'latitude.between' => 'Koordinat lintang harus berada antara -90 dan 90.',
            'longitude.required' => 'Koordinat bujur wajib diisi.',
            'longitude.numeric' => 'Koordinat bujur harus berupa angka.',
            'longitude.between' => 'Koordinat bujur harus berada antara -180 dan 180.',
        ]);

        // Ambil user yang sedang login
        $user = auth()->user();

        // Update lokasi user
        $user->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        // Redirect kembali dengan pesan sukses
        return redirect()->route('user.profile')
            ->with('success', 'Lokasi berhasil disimpan.');
    }

    /**
     * Mengupdate password user
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = auth()->user();

        // Periksa password saat ini
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini tidak benar.'
            ]);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->route('user.profile')
            ->with('success', 'Password berhasil diperbarui.');
    }
}