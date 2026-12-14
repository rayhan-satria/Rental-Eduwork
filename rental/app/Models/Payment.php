<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    // Pilihan alasan saat admin menolak pembayaran. "Lainnya" berarti admin menulis sendiri.
    public const REJECTION_REASONS = [
        'Foto bukti transfer buram atau tidak terbaca',
        'Nominal transfer tidak sesuai dengan tagihan',
        'Rekening tujuan transfer salah',
        'Bukti transfer bukan untuk pesanan ini',
        'Dana belum masuk ke rekening kami',
        'Lainnya',
    ];

    protected $fillable = [
        'booking_id',
        'payment_type',
        'amount',
        'payment_method',
        'payment_proof',
        'gateway_order_id',
        'gateway_redirect_url',
        'status',
        'rejection_reason',
        'verified_by',
        'paid_at',
        'submitted_at',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',        
            'paid_at' => 'datetime',
            'submitted_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
