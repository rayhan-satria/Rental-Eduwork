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
    // Rincian harga sewa dari waktu mulai sampai waktu selesai.
    // Hari penuh x harga harian, ditambah biaya jam tambahan dengan aturan yang sama seperti denda telat.
    public static function priceBreakdown(int $dailyPrice, $startAt, $endAt): array
    {
        $totalMenit = (int) ceil(($endAt->getTimestamp() - $startAt->getTimestamp()) / 60);
        $hari = intdiv($totalMenit, 1440);
        $menitLebih = $totalMenit - $hari * 1440;

        $jamLebih = 0;
        $biayaLebih = 0;

        if ($menitLebih > Setting::lateGraceMinutes()) {
            $jamLebih = (int) ceil($menitLebih / 60);
            $biayaLebih = $menitLebih > Setting::lateDailyAfterHours() * 60
                ? $dailyPrice
                : min($jamLebih * Setting::lateFeePerHour(), $dailyPrice);
        }

        return [
            'days' => $hari,
            'extra_hours' => $jamLebih,
            'extra_fee' => $biayaLebih,
            'total' => $hari * $dailyPrice + $biayaLebih,
        ];
    }

    // Contoh: "1 hari 2 jam"
    public function getDurationLabelAttribute(): string
    {
        $menit = (int) ceil(($this->end_date->getTimestamp() - $this->start_date->getTimestamp()) / 60);
        $hari = intdiv($menit, 1440);
        $jam = (int) ceil(($menit - $hari * 1440) / 60);

        return trim(($hari ? $hari . ' hari ' : '') . ($jam ? $jam . ' jam' : '')) ?: '0 jam';
    }

    // Biaya jam tambahan yang sudah tersimpan di total harga
    public function getExtraFeeAttribute(): int
    {
        return max(0, (int) $this->total_price - (int) $this->daily_price * (int) $this->duration_days);
    }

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

    public const CATATAN_KEDALUWARSA = 'Dibatalkan otomatis karena batas waktu pembayaran sudah lewat.';

    // Pesanan belum dibayar yang batas waktunya sudah lewat.
    // Pesanan dengan pembayaran online yang masih diproses (kurang dari 1 hari) dibiarkan dulu,
    // supaya customer yang sedang membayar di Midtrans tidak dibatalkan di tengah jalan.
    public function scopeKedaluwarsa($query)
    {
        return $query
            ->where('status', 'pending_payment')
            ->whereNotNull('hold_expires_at')
            ->where('hold_expires_at', '<', now())
            ->whereDoesntHave('payments', fn ($payments) => $payments
                ->where('status', 'pending')
                ->where('submitted_at', '>', now()->subDay()));
    }

    // Pesanan yang membuat unit tidak bisa dipesan orang lain di jadwal yang sama.
    // Pesanan yang belum dibayar ikut mengunci selama batas waktunya belum lewat,
    // atau selama pembayaran online-nya masih diproses (aturannya sama dengan scopeKedaluwarsa).
    public function scopeMengunciUnit($query)
    {
        return $query->where(fn ($query) => $query
            ->whereIn('status', ['waiting_verification', 'approved', 'ongoing'])
            ->orWhere(fn ($query) => $query
                ->where('status', 'pending_payment')
                ->where(fn ($query) => $query
                    ->where('hold_expires_at', '>', now())
                    ->orWhereHas('payments', fn ($payments) => $payments
                        ->where('status', 'pending')
                        ->where('submitted_at', '>', now()->subDay())))));
    }

    // Batalkan semua pesanan yang kedaluwarsa. Mengembalikan jumlah pesanan yang dibatalkan.
    public static function cancelExpired(): int
    {
        return static::kedaluwarsa()->update([
            'status' => 'cancelled',
            'notes' => self::CATATAN_KEDALUWARSA,
        ]);
    }

    // Sama seperti di atas, tapi untuk satu pesanan yang sedang dibuka
    public function cancelIfExpired(): void
    {
        if (static::kedaluwarsa()->whereKey($this->getKey())->exists()) {
            $this->update([
                'status' => 'cancelled',
                'notes' => self::CATATAN_KEDALUWARSA,
            ]);
        }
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