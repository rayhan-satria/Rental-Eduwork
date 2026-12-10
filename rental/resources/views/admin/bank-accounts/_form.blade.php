{{-- Form rekening, dipakai halaman tambah dan edit --}}
<div class="space-y-5">
    <div>
        <label for="bank_name" class="block text-sm font-medium text-gray-700">Nama bank</label>
        <input type="text" id="bank_name" name="bank_name" required maxlength="50"
            value="{{ old('bank_name', $bankAccount->bank_name) }}" placeholder="Contoh: BCA"
            class="mt-1 block w-full rounded-md border-gray-300">
        @error('bank_name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="account_number" class="block text-sm font-medium text-gray-700">Nomor rekening</label>
        <input type="text" id="account_number" name="account_number" required maxlength="30" inputmode="numeric"
            value="{{ old('account_number', $bankAccount->account_number) }}"
            class="mt-1 block w-full rounded-md border-gray-300">
        @error('account_number') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="account_holder" class="block text-sm font-medium text-gray-700">Atas nama</label>
        <input type="text" id="account_holder" name="account_holder" required maxlength="100"
            value="{{ old('account_holder', $bankAccount->account_holder) }}" placeholder="Contoh: Roda Dua Rental"
            class="mt-1 block w-full rounded-md border-gray-300">
        @error('account_holder') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <label class="flex items-center gap-2">
        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-teal-700 focus:ring-teal-600"
            @checked(old('is_active', $bankAccount->is_active))>
        <span class="text-sm text-gray-700">Aktif (tampil di halaman pembayaran customer)</span>
    </label>

    <div class="flex items-center gap-3">
        <button type="submit" class="px-5 py-2 rounded-md bg-teal-700 text-white font-semibold hover:bg-teal-800">Simpan</button>
        <a href="{{ route('admin.bank-accounts.index') }}" class="text-gray-600 hover:underline">Batal</a>
    </div>
</div>
