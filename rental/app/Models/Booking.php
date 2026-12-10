<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    // Daftar status pesanan dan labelnya dalam bahasa Indonesia
    public const STATUSES = [
        'pending_payment' => 'Menunggu Pembayaran',
        'waiting_verification' => 'Menunggu Verifikasi',
        'approved' => 'Disetujui',
        'ongoing' => 'Sedang Disewa',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    protected $fillable = [
        'booking_code',
        'user_id',
        'motorcycle_unit_id',
        'start_date',
        'end_date',
        'actual_return_date',
        'hold_expires_at',
        'duration_days',
        'daily_price',
        'total_price',
        'late_fee',
        'damage_fee',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'actual_return_date' => 'datetime',
            'hold_expires_at' => 'datetime',
            'duration_days' => 'integer',
            'daily_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'late_fee' => 'decimal:2',
            'damage_fee' => 'decimal:2',
        ];
    }

    // Label status dalam bahasa Indonesia, dipakai di tampilan: $booking->status_label
    // Hitung denda telat kalau motor dikembalikan pada waktu tertentu (default: sekarang).
    // Aturannya diatur admin di menu Pengaturan.
    public function calculateLateFee($returnedAt = null): int
    {
        $returnedAt = $returnedAt ?? now();
        $menitTelat = (int) floor(($returnedAt->getTimestamp() - $this->end_date->getTimestamp()) / 60);

        // Masih dalam toleransi
        if ($menitTelat <= Setting::lateGraceMinutes()) {
            return 0;
        }

        $hargaHarian = (int) $this->daily_price;

        // Telat lama: dihitung sewa tambahan, 1x harga harian per 24 jam (dibulatkan ke atas)
        if ($menitTelat > Setting::lateDailyAfterHours() * 60) {
            return (int) ceil($menitTelat / 1440) * $hargaHarian;
        }

        // Telat beberapa jam: per jam (dibulatkan ke atas), paling banyak seharga sewa 1 hari
        $jamTelat = (int) ceil($menitTelat / 60);

        return min($jamTelat * Setting::lateFeePerHour(), $hargaHarian);
    }

    // Total pembayaran sewa yang sudah diterima admin (DP, lunas, pelunasan)
    public function paidAmount(): int
    {
        return (int) $this->payments
            ->where('status', 'verified')
            ->whereIn('payment_type', ['dp', 'full_payment', 'balance_payment'])
            ->sum('amount');
    }

    // Sisa yang harus dilunasi saat mengambil motor
    public function remainingAmount(): int
    {
        return max(0, (int) $this->total_price - $this->paidAmount());
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function motorcycleUnit(): BelongsTo
    {
        return $this->belongsTo(MotorcycleUnit::class);
    }

    public function bookingInspections(): HasMany
    {
        return $this->hasMany(BookingInspection::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}