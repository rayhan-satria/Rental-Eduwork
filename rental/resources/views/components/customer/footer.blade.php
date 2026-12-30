<footer class="bg-zinc-950 border-t border-white/10 text-white mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            {{-- Brand --}}
            <div>
                <h2 class="text-xl font-bold text-white">
                    Roda Dua Rental
                </h2>

                <p class="text-sm text-zinc-400 mt-3 leading-relaxed">
                    Solusi praktis untuk kebutuhan transportasi Anda.
                    Pilih motor, tentukan jadwal, dan nikmati perjalanan.
                </p>
            </div>

            {{-- Navigasi --}}
            <div>
                <h3 class="font-semibold text-white mb-3">
                    Navigasi
                </h3>

                <ul class="space-y-2 text-sm text-zinc-400">
                    <li>
                        <a href="{{ route('catalog.index') }}"
                           class="hover:text-white hover:underline transition">
                            Katalog Motor
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('bookings.index') }}"
                           class="hover:text-white hover:underline transition">
                            Pesanan Saya
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('terms.index') }}"
                           class="hover:text-white hover:underline transition">
                            Syarat dan Ketentuan
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h3 class="font-semibold text-white mb-3">
                    Informasi
                </h3>

                <p class="text-sm text-zinc-400 leading-relaxed">
                    Butuh bantuan terkait penyewaan?
                    Hubungi tim Roda Dua Rental untuk informasi lebih lanjut.
                </p>
                
                <ul class="list-none">
                    <li>
                        <p class="text-sm text-zinc-400 my-2">
                            Jl. Tukad Yeh Aya No. 45, Banjar Tegal Kuwalon, Kel. Panjer, Kec. Denpasar Selatan, Kota Denpasar, Bali 80225
                        </p>
                    </li>
                    <li>
                        <a
                            href="https://wa.me/821068185211?text={{ urlencode('Halo, saya ingin menyewa motor. Apakah ada unit tersedia?') }}"
                            class="text-sm
                            text-zinc-400
                            leading-relaxed
                            hover:text-white hover:underline
                            transition"
                            target="_blank"
                            rel="noopener noreferrer"
                            >
                            Whatsapp
                        </a>
                    </li>
                    <li class="my-2">    
                        <a
                            href="mailto:admin@rental.test"
                            class="text-sm
                                text-zinc-400 
                                leading-relaxed 
                                hover:text-white hover:underline 
                                transition
                                mt-2"
                            target="_blank"
                            rel="noopener noreferrer"
                            >
                            Email
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 mt-8 pt-5 text-center">
            <p class="text-xs text-zinc-400">
                &copy; {{ date('Y') }} Roda Dua Rental.
                Hak cipta dilindungi.
            </p>
        </div>

    </div>
</footer>
