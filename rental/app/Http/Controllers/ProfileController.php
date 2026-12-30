<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        // Admin memakai kerangka halaman admin, customer memakai tampilan customer
        $halaman = $request->user()->role === 'admin' ? 'profile.edit' : 'profile.customer';

        return view($halaman, [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validated();

        $hasNewDocuments = $request->hasFile('ktp_image')
            || $request->hasFile('sim_image');
        
        $oldKtp = $user->ktp_image;
        $oldSim = $user->sim_image;

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        if ($request->hasFile('ktp_image')) {
            $user->ktp_image = $request->file('ktp_image')
                ->store('documents/ktp', 'public');
        }

        if ($request->hasFile('sim_image')) {
            $user->sim_image = $request->file('sim_image')
                ->store('documents/sim', 'public');
        }

        if ($hasNewDocuments && $user->role === 'customer') {
            $user->is_verified = false;
            $user->verification_note = null;
        }
        
        $user->save();

        // Hapus file lama setelah database berhasil diperbarui
        if ($request->hasFile('ktp_image') && $oldKtp) {
            Storage::disk('public')->delete($oldKtp);
        }

        if ($request->hasFile('sim_image') && $oldSim) {
            Storage::disk('public')->delete($oldSim);
        }

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }
    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Riwayat pesanan harus tetap ada untuk laporan, jadi akunnya tidak bisa dihapus
        if ($user->bookings()->exists() || $user->bookingInspections()->exists()) {
            return back()->withErrors([
                'password' => 'Akun ini punya riwayat pesanan, jadi tidak bisa dihapus. Hubungi admin kalau butuh bantuan.',
            ], 'userDeletion');
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
