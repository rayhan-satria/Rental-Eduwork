<x-app-layout>
    <x-slot name="title">Edit Syarat dan Ketentuan</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Syarat dan Ketentuan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <p class="mb-4 text-sm text-gray-600">
                Klik di dalam kotak kuning lalu ketik seperti biasa. Tekan Enter untuk menambah poin baru.
                Tampilan di sini sama dengan yang dilihat customer.
            </p>

            @error('terms_html')
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded-md">{{ $message }}</div>
            @enderror

            {{-- Tombol format sederhana --}}
            <div class="mb-3 flex flex-wrap gap-2">
                <button type="button" data-perintah="bold" class="px-3 py-1 rounded border border-gray-300 bg-white text-sm font-bold hover:bg-gray-50">Tebal</button>
                <button type="button" data-perintah="italic" class="px-3 py-1 rounded border border-gray-300 bg-white text-sm italic hover:bg-gray-50">Miring</button>
                <button type="button" data-perintah="insertOrderedList" class="px-3 py-1 rounded border border-gray-300 bg-white text-sm hover:bg-gray-50">Daftar bernomor</button>
                <button type="button" data-perintah="insertUnorderedList" class="px-3 py-1 rounded border border-gray-300 bg-white text-sm hover:bg-gray-50">Daftar titik</button>
                <button type="button" data-perintah="undo" class="px-3 py-1 rounded border border-gray-300 bg-white text-sm hover:bg-gray-50">Urungkan</button>
            </div>

            <form method="POST" action="{{ route('admin.terms.update') }}" id="form-syarat">
                @csrf
                @method('PUT')
                <input type="hidden" name="terms_html" id="terms_html">

                <div id="editor-syarat" contenteditable="true"
                    class="bg-yellow-50 border-2 border-yellow-300 rounded-xl p-5 focus:outline-none focus:border-teal-600">{!! $termsHtml !!}</div>

                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <button type="submit" class="px-5 py-2 rounded-md bg-teal-700 text-white font-semibold hover:bg-teal-800">Simpan</button>
                    <a href="{{ route('terms.index') }}" class="text-gray-600 hover:underline">Batal</a>
                </div>
            </form>

            <form method="POST" action="{{ route('admin.terms.reset') }}" class="mt-8"
                onsubmit="return confirm('Kembalikan ke isi bawaan? Semua hasil edit akan hilang.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm text-red-600 hover:underline">Kembalikan ke isi bawaan</button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            var editor = document.getElementById('editor-syarat');

            document.querySelectorAll('[data-perintah]').forEach(function (tombol) {
                tombol.addEventListener('click', function () {
                    editor.focus();
                    document.execCommand(tombol.dataset.perintah, false, null);
                });
            });

            // Saat disimpan, isi kotak kuning disalin ke kolom tersembunyi supaya ikut terkirim
            document.getElementById('form-syarat').addEventListener('submit', function () {
                document.getElementById('terms_html').value = editor.innerHTML;
            });
        })();
    </script>
</x-app-layout>
