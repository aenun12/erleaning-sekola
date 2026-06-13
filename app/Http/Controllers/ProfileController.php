<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{ 
    public function index(Request $request): View
    {
        $user = $request->user();

        // Deteksi Role dan arahkan ke view masing-masing
        if ($user->guru) {
            return view('guru.profil.index', compact('user'));
        } elseif ($user->siswa) {
            return view('siswa.profil.index', compact('user'));
        }

        return view('admin.profil.index', compact('user'));
    }

    public function edit(Request $request): View
    {
        $user = $request->user();

        if ($user->guru) {
            return view('guru.profil.edit', compact('user'));
        } elseif ($user->siswa) {
            return view('siswa.profil.edit', compact('user'));
        }

        return view('admin.profil.edit', compact('user'));
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // 1. Update Username
        $user->username = $request->validated('username');

        // 2. Handle Upload Foto Profil
        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $user->foto = $request->file('foto')->store('profil', 'public');
        }

        $user->save();

        // 3. Update Data Spesifik Berdasarkan Role
        // Pastikan validasi di ProfileUpdateRequest sudah mengizinkan input 'nip'
        if ($user->guru) {
            $user->guru->update([
                'nama' => $request->validated('nama'),
                'nip' => $request->validated('nip') ?? $user->guru->nip,
            ]);
        } elseif ($user->admin) {
            $user->admin->update([
                'nama' => $request->validated('nama'),
                'nip' => $request->validated('nip') ?? $user->admin->nip, // Update NIP untuk Admin
            ]);
        } elseif ($user->siswa) {
            $user->siswa->update([
                'nama' => $request->validated('nama')
            ]);
        }

        return Redirect::route('profile.index')->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        
        if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
        }

        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}