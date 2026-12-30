<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Daftar pelanggan: yang menunggu verifikasi dan yang sudah terverifikasi
    public function index()
    {
        // Nama halaman dibedakan supaya kedua daftar bisa dipindah halamannya sendiri-sendiri
        $pendingUsers = User::where('role', 'customer')
            ->where('is_verified', false)
            ->latest()
            ->paginate(10, ['*'], 'menunggu')
            ->withQueryString();

        $verifiedUsers = User::where('role', 'customer')
            ->where('is_verified', true)
            ->latest()
            ->paginate(10, ['*'], 'terverifikasi')
            ->withQueryString();

        return view('admin.customers.index', compact('pendingUsers', 'verifiedUsers'));
    }

    public function verify(User $user)
    {
        abort_unless($user->role === 'customer', 404);

        if ($user->is_verified) {
            return back()->with('error', 'Pelanggan sudah diverifikasi.');
        }

        if (!$user->ktp_image || !$user->sim_image) {
            return back()->with(
                'error',
                'Dokumen KTP dan SIM pelanggan belum lengkap.'
            );
        }

        $user->update([
            'is_verified' => true,
        ]);

        return back()->with(
            'success',
            'Pelanggan berhasil diverifikasi.'
        );
    }

    public function reject(Request $request, User $user)
    {
        abort_unless($user->role === 'customer', 404);

        if ($user->is_verified) {
            return back()->with('error', 'Pelanggan sudah terverifikasi.');
        }

        $validated = $request->validate([
            'verification_note' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        if (!$user->phone_number) {
            return back()->with(
                'error',
                'Nomor telepon pelanggan belum tersedia.'
            );
        }

        $user->update([
            'verification_note' => $validated['verification_note'],
        ]);

        $phone = preg_replace('/\D/', '', $user->phone_number);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $message = 'Halo, ' . $user->name . ".\n\n"
            . "Mohon maaf, verifikasi akun rental motor Anda belum dapat kami setujui.\n\n"
            . "Alasan: " . $validated['verification_note'] . "\n\n"
            . "Silakan periksa dan unggah ulang dokumen Anda melalui halaman profil. Terima kasih.";

        $whatsappUrl = 'https://wa.me/' . $phone
            . '?text=' . urlencode($message);

        return redirect()->away($whatsappUrl);
    }
}
