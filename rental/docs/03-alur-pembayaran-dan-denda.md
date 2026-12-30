# Alur Pesanan, Pembayaran, dan Denda

Dokumen ini menjelaskan cara kerja pesanan dari dibuat sampai selesai, cara hitung harga dan denda, serta cara menyiapkan Midtrans untuk pengembangan. Angka yang ditulis di sini adalah nilai bawaan. Admin bisa mengubahnya di menu **Pengaturan**.

## 1. Status pesanan

| Status | Kode di database | Kapan terjadi |
|---|---|---|
| Menunggu Pembayaran | `pending_payment` | Customer baru membuat pesanan. Ada batas bayar 2 jam |
| Menunggu Verifikasi | `waiting_verification` | Customer mengunggah bukti transfer manual |
| Disetujui | `approved` | Admin menyetujui bukti transfer, atau pembayaran Midtrans berhasil |
| Sedang Disewa | `ongoing` | Admin klik **Motor diambil** |
| Selesai | `completed` | Admin klik **Motor dikembalikan** |
| Dibatalkan | `cancelled` | Customer membatalkan, atau batas bayar lewat |

Alur normal:

```
Menunggu Pembayaran
   ├─ bayar online (Midtrans) berhasil ──────────────┐
   └─ unggah bukti transfer → Menunggu Verifikasi    │
          ├─ admin Setujui ──────────────────────────┤
          └─ admin Tolak → kembali Menunggu Pembayaran
                                                     ▼
                                                 Disetujui
                                                     │ admin: Motor diambil (pelunasan sisa)
                                                     ▼
                                               Sedang Disewa
                                                     │ admin: Motor dikembalikan (denda dihitung)
                                                     ▼
                                                  Selesai
```

Pesanan **Menunggu Pembayaran** yang lewat batas 2 jam otomatis menjadi **Dibatalkan**. Pengecekannya berjalan setiap kali halaman pesanan, Pesanan Masuk, atau dashboard admin dibuka (`Booking::cancelExpired()`). Pesanan dengan pembayaran Midtrans yang masih diproses (kurang dari 1 hari) tidak ikut dibatalkan.

## 2. Pembayaran

Customer memilih **DP** atau **Lunas**.

- DP = persen DP x total sewa, dibulatkan ke atas. Bawaan 30%.
- Sisa pembayaran dilunasi saat mengambil motor. Admin memilih Tunai atau Transfer bank, dan sistem mencatatnya sebagai pembayaran `balance_payment`.

Ada dua cara bayar:

| | Bayar online (Midtrans) | Transfer manual |
|---|---|---|
| Cara | Halaman bayar Midtrans: QRIS, virtual account, e-wallet | Transfer ke rekening di menu **Rekening**, lalu unggah foto bukti |
| Konfirmasi | Otomatis | Admin memeriksa lalu Setujui atau Tolak (dengan alasan) |
| Kode | `MidtransController`, `MidtransService` | `PaymentController`, `Admin\BookingController` |

Status lunas dari Midtrans **tidak** diambil dari alamat URL, karena URL bisa diubah orang. `MidtransService::sync()` selalu bertanya langsung ke API Midtrans memakai Server Key, lalu mencocokkan jumlah yang dibayar dengan tagihan. Jumlah tagihan juga dihitung di server, bukan dikirim dari browser.

## 3. Harga sewa

Minimal sewa 24 jam. Rumusnya ada di `Booking::priceBreakdown()` dan dipakai di form booking (JavaScript) maupun saat pesanan disimpan, supaya angka di layar sama dengan tagihan.

```
total = (hari penuh x harga harian) + biaya jam tambahan
```

Biaya jam tambahan, untuk sisa waktu di luar hari penuh:

| Kelebihan | Biaya |
|---|---|
| Sampai 15 menit | Gratis (toleransi) |
| Sampai 6 jam | Rp 30.000 per jam, dibulatkan ke atas, maksimal seharga 1 hari |
| Lebih dari 6 jam | Seharga 1 hari |

Contoh untuk motor Rp 150.000 per hari:

| Durasi | Total |
|---|---|
| 1 hari | Rp 150.000 |
| 1 hari 10 menit | Rp 150.000 |
| 1 hari 2 jam | Rp 210.000 |
| 1 hari 7 jam | Rp 300.000 |
| 2 hari 3 jam | Rp 390.000 |

## 4. Denda keterlambatan

Dihitung di `Booking::calculateLateFee()` saat admin klik **Motor dikembalikan**. Waktu kembali dicatat otomatis oleh server, tidak bisa diketik admin.

| Telat | Denda |
|---|---|
| Sampai 15 menit | Gratis |
| Lebih dari 15 menit sampai 6 jam | Rp 30.000 per jam, dibulatkan ke atas, maksimal seharga 1 hari |
| Lebih dari 6 jam | 1x harga harian untuk tiap 24 jam, dibulatkan ke atas |

Contoh untuk motor Rp 150.000 per hari: telat 20 menit Rp 30.000, telat 2 jam 10 menit Rp 90.000, telat 7 jam Rp 150.000, telat 30 jam Rp 300.000.

## 5. Pengaturan yang bisa diubah admin

Disimpan di tabel `settings` (`Setting::get()` dan `Setting::set()`).

| Kunci | Bawaan | Dipakai untuk |
|---|---|---|
| `dp_percent` | 30 | Persen DP |
| `late_grace_minutes` | 15 | Toleransi jam tambahan dan denda |
| `late_fee_per_hour` | 30000 | Tarif jam tambahan dan denda per jam |
| `late_daily_after_hours` | 6 | Batas jam sebelum dihitung 1 hari |
| `terms_html` | kosong | Syarat dan Ketentuan hasil edit admin. Kosong berarti pakai isi bawaan |

### Hari libur

Admin mengatur tanggal tutup di **Pengaturan > Atur Hari Libur** (tabel `settings`, kunci `hari_libur`). Di tanggal itu motor tidak bisa diambil atau dikembalikan. Sewa yang melewati hari libur tetap boleh. Pesanan yang sudah ada tidak dibatalkan otomatis, admin hanya diberi tahu kode pesanannya.

Setiap perubahan pengaturan, hari libur, rekening, syarat ketentuan, dan tindakan admin pada pesanan tercatat di menu **Riwayat Aktivitas** (tabel `activity_logs`). Catatan ini tidak bisa diubah atau dihapus dari aplikasi.

## 6. Menyiapkan Midtrans untuk pengembangan

1. Daftar atau login di dashboard Midtrans, lalu pindah Environment ke **Sandbox**.
2. Buka **Settings > Access Keys**, salin Server Key dan Client Key (diawali `SB-Mid-`).
3. Isi di file `.env` (bukan `.env.example`, dan jangan di-commit):

```
MIDTRANS_SERVER_KEY=SB-Mid-server-...
MIDTRANS_CLIENT_KEY=SB-Mid-client-...
MIDTRANS_IS_PRODUCTION=false
```

4. Jalankan `php artisan config:clear`, lalu restart `php artisan serve`.

Tanpa kunci, tombol Bayar online menampilkan pesan "belum diaktifkan" dan transfer manual tetap berjalan.

**Cara tes bayar QRIS di Sandbox:** klik **Bayar sekarang**, di halaman Midtrans klik kanan gambar QR lalu **Copy Image Address**. Buka simulator QRIS Midtrans Sandbox (alamatnya ada di dokumentasi Midtrans, bagian *Testing Payment on Sandbox*), tempel alamat gambarnya, lalu bayar. Kembali ke halaman pesanan, statusnya menjadi Disetujui.

**Belum dikerjakan:** notifikasi otomatis (webhook) dari Midtrans. Selama website masih berjalan di laptop, status diperbarui saat customer kembali dari halaman Midtrans atau klik **Saya sudah bayar, cek status**.

## 7. Zona waktu

Website memakai WITA (`Asia/Makassar`) karena rental berada di Bali. Bisa diganti lewat `APP_TIMEZONE` di `.env`.

## 8. Tes otomatis

```
php artisan test
```

- `tests/Feature/HargaDanDendaTest.php`: rumus harga per jam tambahan dan denda telat
- `tests/Feature/KeamananPesananTest.php`: customer hanya bisa mengakses pesanannya sendiri, dan halaman admin tertutup untuk customer
