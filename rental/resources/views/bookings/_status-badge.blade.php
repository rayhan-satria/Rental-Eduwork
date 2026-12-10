{{-- Label status pesanan dengan warna. Pemakaian: @include('bookings._status-badge', ['booking' => $booking]) --}}
@php
    $warnaStatus = [
        'pending_payment' => 'bg-yellow-100 text-yellow-800',
        'waiting_verification' => 'bg-blue-100 text-blue-800',
        'approved' => 'bg-teal-100 text-teal-800',
        'ongoing' => 'bg-teal-100 text-teal-800',
        'completed' => 'bg-green-100 text-green-800',
        'cancelled' => 'bg-gray-200 text-gray-700',
    ];

    // Pesanan kembali "menunggu pembayaran" karena bukti transfer terakhirnya ditolak admin.
    // Di database statusnya tetap pending_payment, hanya labelnya yang dibuat lebih jelas.
    $pembayaranTerakhir = $booking->payments->sortByDesc('id')->first();
    $pembayaranDitolak = $booking->status === 'pending_payment'
        && $pembayaranTerakhir
        && $pembayaranTerakhir->status === 'rejected';
@endphp

@if ($pembayaranDitolak)
    <span class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap bg-red-100 text-red-800">
        Pembayaran Ditolak
    </span>
@else
    <span class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $warnaStatus[$booking->status] ?? 'bg-gray-200 text-gray-700' }}">
        {{ $booking->status_label }}
    </span>
@endif
