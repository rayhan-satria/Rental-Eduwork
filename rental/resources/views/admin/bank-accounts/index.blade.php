<x-app-layout>
    <x-slot name="title">Rekening</x-slot>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Rekening Tujuan Transfer</h2>
            <a href="{{ route('admin.bank-accounts.create') }}"
               class="px-4 py-2 bg-teal-700 text-white text-sm rounded-md hover:bg-teal-800">
                + Tambah Rekening
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif

            <p class="mb-4 text-sm text-zinc-300">Rekening yang berstatus Aktif tampil di halaman pembayaran customer.</p>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Bank</th>
                            <th class="px-4 py-3">Nomor Rekening</th>
                            <th class="px-4 py-3">Atas Nama</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($bankAccounts as $bankAccount)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $bankAccount->bank_name }}</td>
                                <td class="px-4 py-3">{{ $bankAccount->account_number }}</td>
                                <td class="px-4 py-3">{{ $bankAccount->account_holder }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $bankAccount->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                        {{ $bankAccount->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('admin.bank-accounts.edit', $bankAccount) }}"
                                           class="text-teal-700 font-medium hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('admin.bank-accounts.destroy', $bankAccount) }}"
                                              onsubmit="return confirm('Hapus rekening {{ $bankAccount->bank_name }} ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada rekening. Klik "Tambah Rekening" untuk menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 [&_p]:text-zinc-300">{{ $bankAccounts->links() }}</div>
        </div>
    </div>
</x-app-layout>
