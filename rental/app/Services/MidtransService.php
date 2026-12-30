<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

// Semua komunikasi dengan Midtrans ada di sini.
// Status pembayaran selalu ditanyakan langsung ke Midtrans dengan Server Key,
// tidak pernah dipercaya dari alamat URL yang bisa diubah orang.
class MidtransService
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'));
    }

    private function production(): bool
    {
        return (bool) config('services.midtrans.is_production');
    }

    private function http()
    {
        // Midtrans memakai Basic Auth: Server Key sebagai username, password kosong
        return Http::withBasicAuth(config('services.midtrans.server_key'), '')
            ->acceptJson()
            ->timeout(20);
    }

    // Membuat transaksi. Hasilnya berisi redirect_url, yaitu halaman bayar di Midtrans.
    public function createTransaction(string $orderId, int $amount, array $customer, string $finishUrl): array
    {
        $url = $this->production()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $response = $this->http()->post($url, [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => $customer,
            'callbacks' => ['finish' => $finishUrl],
        ]);

        if (! $response->successful() || ! $response->json('redirect_url')) {
            throw new \RuntimeException('Midtrans menolak permintaan: ' . $response->body());
        }

        return $response->json();
    }

    // Menanyakan status satu transaksi ke Midtrans
    public function status(string $orderId): array
    {
        $base = $this->production() ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';

        try {
            return $this->http()->get($base . '/v2/' . $orderId . '/status')->json() ?? [];
        } catch (ConnectionException $e) {
            // Internet putus atau Midtrans tidak menjawab: anggap belum ada kabar, jangan sampai error 500
            report($e);

            return [];
        }
    }

    // Menyamakan status pembayaran di database dengan status di Midtrans.
    // Hasil: 'lunas', 'menunggu', 'gagal', atau 'batal' (uang masuk, tapi pesanannya sudah dibatalkan).
    public function sync(Payment $payment): string
    {
        if ($payment->status === 'verified') {
            return $payment->booking->status === 'cancelled' ? 'batal' : 'lunas';
        }

        $data = $this->status($payment->gateway_order_id);
        $status = $data['transaction_status'] ?? null;
        $fraud = $data['fraud_status'] ?? 'accept';

        $berhasil = $status === 'settlement' || ($status === 'capture' && $fraud === 'accept');

        // Jumlah yang dibayar harus sama dengan tagihan
        if ($berhasil && (int) round((float) ($data['gross_amount'] ?? 0)) !== (int) $payment->amount) {
            return 'menunggu';
        }

        if ($berhasil) {
            DB::transaction(function () use ($payment) {
                $payment->update([
                    'status' => 'verified',
                    'rejection_reason' => null,
                    'paid_at' => now(),
                    'verified_at' => now(),
                ]);

                // Pembayaran sudah dikonfirmasi Midtrans, jadi tidak perlu diperiksa admin lagi
                if ($payment->booking->status === 'pending_payment') {
                    $payment->booking->update(['status' => 'approved']);
                }
            });

            return $payment->booking->status === 'cancelled' ? 'batal' : 'lunas';
        }

        if (in_array($status, ['expire', 'cancel', 'deny', 'failure'], true)) {
            $payment->update([
                'status' => 'rejected',
                'rejection_reason' => 'Pembayaran online tidak selesai (' . $status . ').',
                'verified_at' => now(),
            ]);

            return 'gagal';
        }

        return 'menunggu';
    }
}
