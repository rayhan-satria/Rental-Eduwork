@extends('layouts.customer')

@section('title', 'Syarat dan Ketentuan')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ url()->previous() }}"
            class="text-sm text-teal-700 hover:underline">
            &larr; Kembali
        </a>

        <h1 class="text-3xl font-bold mb-6 text-center">
            Syarat dan Ketentuan
        </h1>

        <h2 class="text-xl font-semibold mb-4 text-center">
            Roda Dua Rental
        </h2>

        <h3 class="text-lg font-semibold mb-2 text-center">
            Terakhir Diperbarui: 04 Desember 2026
        </h3>

        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 mb-6">
            <p class="text-yellow-800 text-sm">
                Dengan melakukan pendaftaran, pemesanan, pembayaran, atau menggunakan layanan Roda Dua Rental, pelanggan dianggap telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan berikut:
            </p>

            <ol class="list-decimal list-inside mt-4 text-sm text-gray-700">
                <li>
                    <strong>Ketentuan Umum:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Roda Dua Rental merupakan layanan penyewaan sepeda motor yang menyediakan berbagai pilihan kendaraan roda dua untuk kebutuhan pelanggan.</li>
                        <li>Pelanggan wajib membaca dan memahami seluruh syarat dan ketentuan sebelum melakukan pemesanan.</li>
                        <li>Pelanggan yang menggunakan layanan harus berusia minimal 18 tahun atau memenuhi persyaratan usia sesuai ketentuan hukum yang berlaku.</li>
                        <li>Pelanggan wajib memberikan informasi identitas dengan benar, lengkap, dan dapat dipertanggungjawabkan.</li>
                        <li>Pelanggan dilarang menggunakan identitas orang lain untuk melakukan pendaftaran atau  pemesanan tanpa izin yang sah.</li>
                        <li>Roda Dua Rental berhak menolak atau membatalkan pemesanan apabila ditemukan indikasi penipuan, pemalsuan identitas, penyalahgunaan layanan, atau pelanggaran ketentuan.</li>
                        <li>Seluruh komunikasi dan transaksi penyewaan dilakukan melalui saluran resmi yang ditentukan oleh Roda Dua Rental.</li>
                    </ol>    
                </li>
                <li class="mt-2">
                    <strong>Persyaratan Pendaftaran dan Identitas:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Pelanggan wajib memiliki akun pada sistem Roda Dua Rental untuk melakukan pemesanan.</li>
                        <li>Pelanggan wajib mengisi informasi berikut secara benar:
                            <ul class="list-disc list-inside ml-8">
                                <li>Nama lengkap.</li>
                                <li>Alamat Email aktif.</li>
                                <li>Nomor telepon yang dapat dihubungi.</li>
                                <li>Alamat tempat tinggal.</li>
                            </ul>
                        </li>
                        <li>Pelanggan wajib mengunggah dokumen identitas berupa:
                            <ul class="list-disc list-inside ml-8">
                                <li>Kartu Tanda Penduduk (KTP) yang masih berlaku.</li>
                                <li>Surat Izin Mengemudi (SIM-C) yang masih berlaku dan sesuai dengan ketentuan umum.</li>
                            </ul>
                        </li>
                        <li>Foto dokumen harus terlihat jelas, tidak terpotong, tidak buram, dan dapat dibaca.</li>
                        <li>Dokumen yang diunggah harus merupakan dokumen asli milik pelanggan.</li>
                        <li>Pelanggan bertanggung jawab atas kebenaran dan keabsahan seluruh dokumen yang diberikan.</li>
                        <li>Roda Dua Rental berhak melakukan pemeriksaan dan verifikasi terhadap informasi serta dokumen pelanggan.</li>
                        <li>Akun pelanggan yang belum memenuhi persyaratan verifikasi dapat dibatasi untuk melakukan pemesanan.</li>
                        <li>Roda Dua Rental berhak meminta dokumen tambahan apabila diperlukan untuk proses verifikasi.</li>
                        <li>Pelanggan wajib memperbarui informasi akun apabila terdapat perubahan data pribadi atau dokumen identitas.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Ketentuan Pemesanan (<em>Booking</em>):</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Pemesanan kendaraan dilakukan melalui sistem Roda Dua Rental.</li>
                        <li>Pelanggan wajib memilih kendaraan dan unit motor yang tersedia pada sistem.</li>
                        <li>Pelanggan wajib menentukan tanggal dan waktu mulai serta berakhirnya masa sewa.</li>
                        <li>Durasi penyewaan minimal adalah 24 jam.</li>
                        <li>Harga sewa harian yang ditampilkan pada sistem menjadi dasar perhitungan biaya penyewaan.</li>
                        <li>Total biaya penyewaan dihitung berdasarkan harga sewa harian dan durasi penyewaan yang telah ditentukan.</li>
                        <li>Sistem dapat membulatkan durasi penyewaan ke atas berdasarkan satuan hari sesuai perhitungan durasi yang berlaku.</li>
                        <li>Harga yang digunakan dalam suatu pemesanan akan dicatat pada saat booking dibuat.</li>
                        <li>Pelanggan wajib memeriksa kembali kendaraan, tanggal, waktu, durasi, dan total biaya sebelum mengirimkan pesanan.</li>
                        <li>Pemesanan yang telah dikirimkan belum otomatis menjadi persetujuan penyewaan.</li>
                        <li>Status pemesanan dapat berubah sesuai proses pembayaran dan verifikasi oleh admin.</li>
                        <li>Ketersediaan kendaraan dapat berubah apabila terdapat pemesanan lain yang telah memenuhi ketentuan sistem.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Batas Waktu Pemesanan:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Setiap pemesanan yang baru dibuat memiliki batas waktu penyelesaian pembayaran selama 2 jam sejak pemesanan dibuat.</li>
                        <li>Selama periode tersebut, unit dapat ditahan sementara sesuai mekanisme sistem.</li>
                        <li>Pelanggan wajib menyelesaikan pembayaran dan mengunggah bukti pembayaran sebelum batas waktu berakhir.</li>
                        <li>Apabila pelanggan tidak menyelesaikan persyaratan pembayaran dalam batas waktu tersebut, pemesanan dapat dibatalkan secara otomatis oleh sistem.</li>
                        <li>Setelah pemesanan dibatalkan, unit dapat kembali ditawarkan kepada pelanggan lain.</li>
                        <li>Pelanggan yang ingin menyewa kembali setelah pemesanan dibatalkan, wajib membuat pemesanan baru.</li>
                        <li>Roda Dua Rental tidak menjamin unti yang sebelumnya dipilih masih tersedia setelah masa penahanan berakhir.</li>    
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Ketentuan Pembayaran:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Pembayaran dilakukan melalui metode pembayaran yang tersedia atau ditentukan oleh Roda Dua Rental.</li>
                        <li>Pelanggan dapat memilih pembayaran uang muka (DP) atau pembayaran penuh sesuai pilihan yang disediakan sistem.</li>
                        <li>Besaran DP standar adalah <strong>30% dari total biaya penyewaan</strong></li>
                        <li>Pelanggan yang memilih pembayaran DP wajib melunasi sisa pembayaran sesuai instruksi admin dan sebelum kendaraan dikembalikan.</li>
                        <li>Pelanggan yang memilih pembayaran penuh wajib membayar seluruh biaya penyewaan diawal.</li>
                        <li>Pelanggan wajib mengunggah bukti pembayaran yang benar, jelas, dan sesuai dengan jumlah transaksi.</li>
                        <li>Bukti pembayaran palsu, hasil manipulasi, atau bukti transaksi yang tidak sesuai dapat menyebabkan penolakan pembayaran dan pembatalan pemesanan.</li>
                        <li>Pembayaran baru dianggap sah setelah diperiksa dan dikonfirmasi oleh admin.</li>
                        <li>Pelanggan wajib menyimpan bukti transaksi sebagai arsip pribadi.</li>
                        <li>Apabila terjadi kesalahan nominal atau transaksi, pelanggan wajib segera menghubungi admin.</li>
                        <li>Roda Dua Rental berhak menolak bukti pembayaran yang tidak dapat diverifikasi.</li>
                        <li>Biaya tambahan yang timbul selama masa penyewaan, seperti denda keterlambatan, atau biaya kerusakan, wajib diselesaikan sesuai hasil pemeriksaan dan ketentuan yang berlaku.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Verifikasi dan Persetujuan Pemesanan:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Setiap pembayaran dan dokumen persyaratan dapat diperiksa oleh admin Roda Dua Rental.</li>
                        <li>Admin berhak menerima atau menolak bukti pembayaran berdasarkan hasil pemeriksaan.</li>
                        <li>Admin berhak menyetujui atau menolak pemesanan berdasarkan ketersediaan kendaraan, kelengkapan dokumen, dan hasil verifikasi pelanggan.</li>
                        <li>Pemesanan dinyatakan disetujui setelah statusnya diperbarui menjadi disetujui oleh sistem atau admin.</li>
                        <li>Pelanggan tidak diperbolehkan mengambil atau menggunakan kendaraan sebelum memperoleh persetujuan resmi.</li>
                        <li>Apabila terdapat ketidaksesuaian data atau dokumen, admin dapat meminta pelanggan melakukan perbaikan.</li>
                        <li>Roda Dua Rental berhak membatalkan pemesanan apabila ditemukan pelanggaran atau informasi yang tidak benar.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Ketentuan Pengambilan Kendaraan:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Kendaraan hanya dapat diambil oleh pelanggan yang terdaftar dan telah memperoleh persetujuan pemesanan.</li>
                        <li>Pelanggan wajib menunjukkan identitas asli apabila diminta oleh petugas.</li>
                        <li>Pelanggan wajib memastikan bahwa seluruh persyaratan pembayaran telah dipenuhi sebelum kendaraan diserahkan.</li>
                        <li>Sebelum kendaraan diserahkan, pelanggan bersama petugas wajib melakukan pemeriksaan kondisi kendaraan.</li>
                        <li>Pemeriksaan awal dapat mencakup:
                            <ul class="list-disc list-inside ml-8">
                                <li>Kondisi fisik bodi dan bagian kendaraan.</li>
                                <li>Kondisi ban dan roda.</li>
                                <li>Kondisi lampu dan sistem kelistrikan.</li>
                                <li>Kondisi spion dan perlengkapan kendaraan.</li>
                                <li>Kondisi rem dan komponen keselamatan.</li>
                                <li>Kilometer kendaraan.</li>
                                <li>Level bahan bakar.</li>
                            </ul>
                        </li>
                        <li>Kondisi kendaraan sebelum diserahkan akan dicatat dalam formulir atau sistem pemeriksaan awal.</li>
                        <li>Dokumentasi foto dapat dilakukan sebagai bukti kondisi kendaraan sebelum penyewaan.</li>
                        <li>Pelanggan wajib memastikan kendaraan dalam kondisi yang sesuai sebelum menerima kendaraan.</li>
                        <li>Apabila ditemukan kerusakan atau ketidaksesuaian sebelum pengambilan, pelanggan wajib melaporkannya kepada petugas agar dicatat.</li>
                        <li>Dengan menerima kendaraan, pelanggan dianggap telah menyetujui kondisi kendaraan yang tercatat dalam pemeriksaan awal.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Ketentuan Penggunaan Kendaraan:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Kendaraan hanya boleh digunakan oleh pelanggan yang terdaftar dalam pemesanan.</li>
                        <li>Pelanggan dilarang memindahtangankan, menyewakan kembali, menggadaikan, atau memberikan kendaraan kepada pihak lain tanpa persetujuan tertulis dari Roda Dua Rental.</li>
                        <li>Pelanggan wajib memiliki SIM C yang masih berlaku selama menggunakan kendaraan.</li>
                        <li>Pelanggan wajib mematuhi peraturan lalu lintas dan ketentuan hukum yang berlaku.</li>
                        <li>Pelanggan wajib menggunakan helm berstandar keselamatan dan perlengkapan berkendara yang sesuai.</li>
                        <li>Pelanggan wajib menggunakan kendaraan secara wajar dan bertanggung jawab.</li>
                        <li>Pelanggan dilarang menggunakan kendaraan untuk:
                            <ul class="list-disc list-inside ml-8">
                                <li>Tindakan kriminal atau kegiatan yang melanggar hukum.</li>
                                <li>Balapan liar atau kegiatan berbahaya.</li>
                                <li>Mengangkut barang terlarang.</li>
                                <li>Mengangkut beban melebihi kapasitas kendaraan.</li>
                                <li>Kegiatan yang dapat merusak atau membahayakan kendaraan.</li>
                            </ul>
                        </li>
                        <li>Pelanggan dilarang mengubah bentuk, spesifikasi, atau komponen kendaraan tanpa persetujuan Roda Dua Rental.</li>
                        <li>Pelanggan dilarang menggunakan kendaraan di luar batas wilayah yang diizinkan apabila terdapat pembatasan wilayah penyewaan.</li>
                        <li>Pelanggan wajib menjaga kebersihan dan keamanan kendaraan selama masa penyewaan.</li>
                        <li>Pelanggan wajib menggunakan bahan bakar sesuai spesifikasi kendaraan.</li>
                        <li>Pelanggan wajib segera melaporkan apabila kendaraan mengalami gangguan teknis, kecelakaan, kehilangan, atau kerusakan selama masa penyewaan.</li>
                        <li>Pelanggan dilarang melakukan perbaikan besar atau mengganti komponen kendaraan tanpa persetujuan admin, kecuali tindakan darurat yang diperlukan untuk keselamatan.</li>
                        <li>Pelanggan bertanggung jawab atas penggunaan kendaraan selama kendaraan berada dalam penguasaannya, sesuai ketentuan hukum dan hasil pemeriksaan.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Ketentuan Masa Sewa dan Pengembalian:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Masa penyewaan dimulai sesuai tanggal dan waktu yang tercantum dalam pemesanan.</li>
                        <li>Masa penyewaan berakhir sesuai tanggal dan waktu pengembalian yang telah disepakati.</li>
                        <li>Pelanggan wajib mengembalikan kendaraan tepat waktu.</li>
                        <li>Pengembalian kendaraan dilakukan di lokasi yang ditentukan oleh Roda Dua Rental atau sesuai kesepakatan dengan admin.</li>
                        <li>Pelanggan wajib mengembalikan kendaraan beserta perlengkapan yang diterima saat pengambilan.</li>
                        <li>Kendaraan harus dikembalikan dalam kondisi yang wajar dan sesuai dengan catatan pemeriksaan awal, dengan memperhitungkan pemakaian normal.</li>
                        <li>Pelanggan wajib memberitahukan kepada admin apabila berpotensi terlambat mengembalikan kendaraan.</li>
                        <li>Pemberitahuan keterlambatan tidak otomatis menghapus kewajiban pembayaran denda.</li>
                        <li>Perpanjangan masa sewa harus memperoleh persetujuan admin sebelum masa sewa berakhir.</li>
                        <li>Perpanjangan hanya dapat diberikan apabila unit tidak memiliki jadwal penyewaan lain atau kendala operasional.</li>
                        <li>Pelanggan tidak diperbolehkan menganggap masa sewa otomatis diperpanjang tanpa persetujuan admin.</li>
                        <li>Pengembalian kendaraan akan disertai pemeriksaan akhir oleh petugas.</li>
                        <li>Kondisi kendaraan setelah penyewaan akan dibandingkan dengan catatan pemeriksaan awal.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Ketentuan Denda Keterlambatan:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Pelanggan yang mengembalikan kendaraan melewati waktu yang telah disepakati dapat dikenakan denda keterlambatan.</li>
                        <li>Toleransi keterlambatan diberikan selama maksimal 1 jam setelah waktu pengembalian yang ditentukan.</li>
                        <li>Keterlambatan lebih dari 1 jam hingga maksimal 5 jam dikenakan denda sebesar 15% dari harga sewa harian untuk setiap jam keterlambatan.</li>
                        <li>Apabila keterlambatan melebihi 5 jam, perhitungan denda menggunakan biaya perpanjangan satu hari penuh untuk periode keterlambatan tersebut, menggantikan akumulasi denda per jam.</li>
                        <li>Denda keterlambatan dihitung berdasarkan waktu pengembalian aktual yang tercatat.</li>
                        <li>Pelanggan wajib menyelesaikan pembayaran denda sesuai hasil perhitungan dan verifikasi admin.</li>
                        <li>Apabila pelanggan membutuhkan tambahan waktu penyewaan, pelanggan wajib mengajukan perpanjangan dan memperoleh persetujuan admin.</li>
                        <li>Ketentuan denda tetap berlaku apabila keterlambatan terjadi tanpa pemberitahuan atau tanpa persetujuan perpanjangan.</li>
                        <li>Pengecualian dapat dipertimbangkan oleh admin apabila terjadi keadaan khusus yang dapat dibuktikan dan berada di luar kendali pelanggan.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Kerusakan dan Kehilangan Kendaraan:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Pelanggan wajib menjaga kendaraan selama masa penyewaan.</li>
                        <li>Kerusakan yang ditemukan saat pemeriksaan akhir akan dibandingkan dengan kondisi kendaraan pada pemeriksaan awal.</li>
                        <li>Kerusakan akibat pemakaian normal tidak otomatis menjadi tanggung jawab pelanggan.</li>
                        <li>Kerusakan akibat kelalaian, penyalahgunaan, kecelakaan yang menjadi tanggung jawab pelanggan, atau tindakan pelanggan dapat dikenakan biaya ganti rugi.</li>
                        <li>Penentuan kerusakan dilakukan berdasarkan pemeriksaan dan dokumentasi kondisi kendaraan.</li>
                        <li>Apabila ditemukan kerusakan, petugas dapat membuat laporan kerusakan yang memuat:
                            <ul class="list-disc list-inside ml-8">
                                <li>Deskripsi kerusakan.</li>
                                <li>Dokumentasi foto.</li>
                                <li>Estimasi biaya perbaikan.</li>
                                <li>Biaya akhir setelah pemeriksaan lebih lanjut.</li>
                            </ul>
                        </li>
                        <li>Besaran biaya kerusakan ditentukan berdasarkan tingkat kerusakan dan biaya perbaikan yang dapat dipertanggungjawabkan.</li>
                        <li>Pelanggan berhak memperoleh informasi mengenai hasil pemeriksaan dan rincian biaya yang dibebankan.</li>
                        <li>Pelanggan wajib menyelesaikan biaya kerusakan yang telah ditetapkan berdasarkan hasil pemeriksaan dan ketentuan yang berlaku.</li>
                        <li>Apabila kendaraan hilang selama masa penyewaan, pelanggan wajib segera melapor kepada admin dan pihak berwenang.</li>
                        <li>Tanggung jawab atas kehilangan atau kerusakan ditentukan berdasarkan fakta kejadian, hasil pemeriksaan, ketentuan hukum, dan ketentuan perlindungan kendaraan yang berlaku.</li>
                        <li>Pelanggan dilarang menyembunyikan atau mengabaikan kejadian kerusakan maupun kehilangan kendaraan.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Kecelakaan dan Keadaan Darurat:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Apabila terjadi kecelakaan, pelanggan wajib mengutamakan keselamatan diri sendiri dan pihak lain.</li>
                        <li>Pelanggan wajib segera menghubungi pihak berwenang apabila kecelakaan membutuhkan penanganan resmi.</li>
                        <li>Pelanggan wajib memberitahukan kejadian kepada admin Roda Dua Rental sesegera mungkin.</li>
                        <li>Pelanggan wajib memberikan informasi yang benar mengenai kronologi kejadian.</li>
                        <li>Pelanggan dilarang meninggalkan kendaraan dalam kondisi berbahaya atau tanpa pengamanan yang wajar.</li>
                        <li>Biaya dan tanggung jawab yang timbul akibat kecelakaan akan ditentukan berdasarkan hasil pemeriksaan, bukti kejadian, ketentuan hukum, serta perlindungan asuransi apabila tersedia.</li>
                        <li>Pelanggan dilarang membuat kesepakatan ganti rugi atas nama Roda Dua Rental tanpa persetujuan pihak yang berwenang.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Pembatalan Pesanan:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Pelanggan dapat mengajukan pembatalan pemesanan dengan menghubungi admin melalui saluran resmi.</li>
                        <li>Pengajuan pembatalan wajib menyertakan informasi kode booking dan alasan pembatalan.</li>
                        <li>Pembatalan pemesanan akan diproses setelah diperiksa oleh admin.</li>
                        <li>Pemesanan yang belum memenuhi batas waktu pembayaran dapat dibatalkan sesuai ketentuan batas waktu booking.</li>
                        <li>Pemesanan yang telah disetujui dapat memiliki ketentuan pembatalan tersendiri.</li>
                        <li>Pengembalian dana, apabila memenuhi syarat, diproses berdasarkan kebijakan pembatalan dan hasil verifikasi admin.</li>
                        <li>Waktu dan metode pengembalian dana akan diinformasikan oleh admin.</li>
                        <li>Biaya administrasi atau potongan pembatalan hanya dapat diberlakukan apabila telah diinformasikan dan disetujui sesuai kebijakan yang berlaku.</li>
                        <li>Roda Dua Rental berhak membatalkan pemesanan apabila:
                            <ul class="list-disc list-inside ml-8">
                                <li>Pelanggan memberikan informasi atau dokumen palsu.</li>
                                <li>Pelanggan tidak memenuhi persyaratan penyewaan.</li>
                                <li>Pembayaran tidak dapat diverifikasi.</li>
                                <li>Terjadi gangguan operasional atau kendaraan tidak layak digunakan.</li>
                                <li>Ditemukan indikasi penyalahgunaan layanan.</li>
                            </ul>
                        </li>
                        <li>Apabila pembatalan dilakukan oleh Roda Dua Rental karena kendaraan tidak dapat disediakan, penyelesaian pembayaran akan dilakukan sesuai kebijakan pengembalian dana yang berlaku.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Kebijakan Pengembalian Dana:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Pengembalian dana hanya dapat diproses setelah permohonan diperiksa dan disetujui oleh admin.</li>
                        <li>Pelanggan wajib memberikan informasi transaksi yang diperlukan untuk proses pengembalian dana.</li>
                        <li>Pengembalian dana dilakukan melalui metode yang ditentukan atau disepakati oleh Roda Dua Rental.</li>
                        <li>Pengembalian dana dapat dikenakan penyesuaian apabila terdapat biaya yang sah dan telah diinformasikan sebelumnya.</li>
                        <li>Roda Dua Rental akan menginformasikan status pengajuan pengembalian dana kepada pelanggan.</li>
                        <li>Pelanggan wajib memastikan informasi rekening atau metode penerimaan dana yang diberikan sudah benar.</li>
                        <li>Pengembalian dana tidak dapat diproses apabila transaksi tidak dapat dibuktikan atau terdapat indikasi penipuan.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Hak dan Kewajiban Pelanggan:</strong>
                    <li class="list-disc list-inside mt-2 ml-4">Hak Pelanggan:
                        <ol class="list-decimal list-inside ml-8">
                            <li>Memperoleh informasi kendaraan, harga, dan ketentuan penyewaan secara jelas.</li>
                            <li>Memperoleh kendaraan sesuai unit yang telah disetujui dalam pemesanan.</li>
                            <li>Mendapatkan informasi mengenai hasil verifikasi pembayaran dan pemesanan.</li>
                            <li>Melakukan pemeriksaan kendaraan sebelum menerima kendaraan.</li>
                            <li>Mendapatkan informasi mengenai denda atau biaya tambahan beserta dasar perhitungannya.</li>
                            <li>Mengajukan pertanyaan, keluhan, atau keberatan melalui saluran resmi.</li>
                        </ol>
                    </li>
                    <li class="list-disc list-inside mt-2 ml-4">Kewajiban Pelanggan:
                        <ol class="list-decimal list-inside ml-8">
                            <li>Memberikan informasi dan dokumen yang benar.</li>
                            <li>Melakukan pembayaran sesuai ketentuan.</li>
                            <li>Menggunakan kendaraan secara bertanggung jawab.</li>
                            <li>Mematuhi peraturan lalu lintas dan hukum yang berlaku.</li>
                            <li>Menjaga kendaraan selama masa penyewaan.</li>
                            <li>Mengembalikan kendaraan sesuai jadwal dan lokasi yang disepakati.</li>
                            <li>Membayar biaya tambahan yang sah dan telah diverifikasi.</li>
                            <li>Melaporkan kerusakan, kecelakaan, atau kehilangan kendaraan.</li>
                            <li>Mematuhi seluruh syarat dan ketentuan penyewaan.</li>
                        </ol>
                    </li>
                </li>
                <li class="mt-2">
                    <strong>Hak dan Kewajiban Roda Dua Rental:</strong>
                    <li class="list-disc list-inside mt-2 ml-4">Hak Roda Dua Rental:
                        <ol class="list-decimal list-inside ml-8">
                            <li>Memeriksa identitas dan dokumen pelanggan.</li>
                            <li>Menolak pemesanan yang tidak memenuhi persyaratan.</li>
                            <li>Memverifikasi pembayaran sebelum menyetujui pemesanan.</li>
                            <li>Melakukan pemeriksaan kendaraan sebelum dan sesudah penyewaan.</li>
                            <li>Menagih biaya keterlambatan atau kerusakan sesuai ketentuan.</li>
                            <li>Membatasi atau menghentikan layanan apabila ditemukan pelanggaran.</li>
                        </ol>
                    </li>
                    <li class="list-disc list-inside mt-2 ml-4">Kewajiban Roda Dua Rental:
                        <ol class="list-decimal list-inside ml-8">
                            <li>Menyediakan informasi kendaraan dan harga secara jelas.</li>
                            <li>Mengupayakan penyediaan kendaraan sesuai pemesanan yang telah disetujui.</li>
                            <li>Melakukan pemeriksaan kondisi kendaraan sebelum diserahkan.</li>
                            <li>Menyampaikan informasi mengenai pembayaran dan status pemesanan.</li>
                            <li>Menyampaikan rincian biaya tambahan berdasarkan hasil pemeriksaan.</li>
                            <li>Menangani keluhan pelanggan secara wajar dan profesional.</li>
                            <li>Mengelola informasi pelanggan sesuai kebijakan privasi dan ketentuan hukum yang berlaku.</li>
                        </ol>
                    </li>
                </li>
                <li class="mt-2">
                    <strong>Perlindungan Data Pribadi:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Roda Dua Rental mengumpulkan data pelanggan untuk keperluan pendaftaran, verifikasi identitas, pemesanan, pembayaran, dan operasional penyewaan.</li>
                        <li>Data yang dapat dikumpulkan meliputi nama, alamat email, nomor telepon, alamat, foto KTP, foto SIM, serta informasi transaksi.</li>
                        <li>Data pelanggan digunakan sesuai tujuan pengumpulan dan ketentuan hukum perlindungan data pribadi yang berlaku.</li>
                        <li>Roda Dua Rental wajib menjaga keamanan data pelanggan dengan langkah pengamanan yang wajar.</li>
                        <li>Data pelanggan tidak boleh digunakan untuk tujuan yang tidak berkaitan dengan layanan tanpa dasar pemrosesan yang sah.</li>
                        <li>Akses terhadap dokumen identitas pelanggan dibatasi kepada pihak yang memiliki kewenangan dan kebutuhan operasional.</li>
                        <li>Roda Dua Rental tidak menjual data pribadi pelanggan kepada pihak lain.</li>
                        <li>Data dapat diberikan kepada pihak berwenang apabila diwajibkan oleh hukum.</li>
                        <li>Pelanggan bertanggung jawab memastikan data yang diberikan merupakan data yang benar dan sah.</li>
                        <li>Pelanggan dapat mengajukan permintaan terkait data pribadinya melalui saluran resmi, sepanjang sesuai dengan ketentuan hukum dan kebutuhan penyimpanan data yang sah.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Gangguan Layanan dan Keadaan Kahar (<em>Force Majeure</em>):</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Keadaan kahar merupakan kejadian di luar kendali wajar para pihak yang dapat menghambat pelaksanaan penyewaan.</li>
                        <li>Keadaan tersebut dapat mencakup bencana alam, kebakaran, kerusuhan, perang, wabah, gangguan sistem berskala besar, atau kebijakan pemerintah.</li>
                        <li>Pihak yang mengalami keadaan kahar wajib memberitahukan kondisi tersebut kepada pihak lainnya sesegera mungkin.</li>
                        <li>Penyelesaian pemesanan yang terdampak akan dibicarakan secara wajar dengan mempertimbangkan kondisi dan ketentuan hukum yang berlaku.</li>
                        <li>Keadaan kahar tidak otomatis menghapus kewajiban pembayaran atau tanggung jawab yang telah timbul sebelum kejadian tersebut.</li>
                        <li>Roda Dua Rental akan berupaya memberikan informasi mengenai perubahan jadwal atau penyelesaian transaksi yang terdampak.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Pengaduan dan Penyelesaian Perselisihan:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Pelanggan dapat menyampaikan keluhan melalui kontak resmi Roda Dua Rental.</li>
                        <li>Pengaduan sebaiknya menyertakan kode booking, kronologi kejadian, dan bukti pendukung.</li>
                        <li>Roda Dua Rental akan melakukan pemeriksaan terhadap pengaduan yang diterima.</li>
                        <li>Para pihak akan mengutamakan penyelesaian secara musyawarah.</li>
                        <li>Apabila tidak tercapai kesepakatan, penyelesaian dilakukan sesuai ketentuan hukum yang berlaku di Republik Indonesia.</li>
                        <li>Setiap pihak tetap memiliki hak dan kewajiban sebagaimana diatur oleh peraturan perundang-undangan.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Perubahan Syarat dan Ketentuan:</strong>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Roda Dua Rental dapat memperbarui syarat dan ketentuan apabila terdapat perubahan kebijakan operasional, layanan, atau peraturan yang berlaku.</li>
                        <li>Perubahan akan diinformasikan melalui sistem atau saluran resmi.</li>
                        <li>Tanggal pembaruan akan dicantumkan pada halaman syarat dan ketentuan.</li>
                        <li>Pelanggan disarankan membaca kembali syarat dan ketentuan sebelum melakukan pemesanan.</li>
                        <li>Perubahan tidak dimaksudkan untuk menghapus hak atau kewajiban yang telah timbul sebelumnya secara tidak sah.</li>
                    </ol>
                </li>
                <li class="mt-2">
                    <strong>Persetujuan Pelanggan:</strong>
                    <li class="list-none">
                        Dengan syarat dan ketentuan berikut, pelanggan menyatakan bahwa:
                    </li>
                    <ol class="list-decimal list-inside mt-2 ml-4">
                        <li>Saya telah membaca dan memahami seluruh syarat dan ketentuan penyewaan.</li>
                        <li>Saya menyatakan bahwa informasi dan dokumen yang saya berikan adalah benar dan sah.</li>
                        <li>Saya bersedia mengikuti prosedur verifikasi identitas dan pembayaran.</li>
                        <li>Saya memahami ketentuan durasi penyewaan, batas waktu pembayaran, dan denda keterlambatan.</li>
                        <li>Saya bersedia bertanggung jawab atas penggunaan kendaraan selama masa penyewaan sesuai ketentuan yang berlaku.</li>
                        <li>Saya bersedia memenuhi kewajiban pembayaran atas biaya tambahan yang sah dan telah diverifikasi.</li>
                        <li>Saya menyetujui pemrosesan data pribadi untuk keperluan layanan sesuai kebijakan privasi dan ketentuan hukum yang berlaku.</li>
                    </ol>
                    <li class="list-none mt-2">
                        <strong>
                            Dengan melanjutkan pemesanan, pelanggan dianggap telah memberikan persetujuan terhadap syarat dan ketentuan ini
                        </strong>
                    </li>
                </li>
            </ol>
            <hr class="mt-2">
            <p class="mt-4 font-bold">Roda Dua Rental</p>
            <p class="mt-2 font-bold">Layanan Penyewaan Sepeda Motor</p>
            <p class="mt-2"><strong>Kontak Resmi:</strong> 081122334455</p>
            <p><strong>Alamat <em>E-mail</em>:</strong> admin@rental.test</p>
            <p><strong>Alamat Operasional:</strong> Jl. Tukad Yeh Aya No. 45, Banjar Tegal Kuwalon, Kel. Panjer, Kec. Denpasar Selatan, Kota Denpasar, Bali 80225</p>
        </div>
    </div>
@endsection