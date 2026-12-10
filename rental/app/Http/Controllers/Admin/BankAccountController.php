<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BankAccountController extends Controller
{
    public function index()
    {
        $bankAccounts = BankAccount::orderBy('bank_name')->paginate(10);

        return view('admin.bank-accounts.index', compact('bankAccounts'));
    }

    public function create()
    {
        return view('admin.bank-accounts.create', ['bankAccount' => new BankAccount(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        BankAccount::create($this->validateBankAccount($request));

        return redirect()
            ->route('admin.bank-accounts.index')
            ->with('success', 'Rekening berhasil ditambahkan.');
    }

    public function edit(BankAccount $bankAccount)
    {
        return view('admin.bank-accounts.edit', compact('bankAccount'));
    }

    public function update(Request $request, BankAccount $bankAccount)
    {
        $bankAccount->update($this->validateBankAccount($request, $bankAccount));

        return redirect()
            ->route('admin.bank-accounts.index')
            ->with('success', 'Rekening berhasil diperbarui.');
    }

    public function destroy(BankAccount $bankAccount)
    {
        $bankAccount->delete();

        return redirect()
            ->route('admin.bank-accounts.index')
            ->with('success', 'Rekening berhasil dihapus.');
    }

    private function validateBankAccount(Request $request, ?BankAccount $bankAccount = null)
    {
        $data = $request->validate(
            [
                'bank_name' => ['required', 'string', 'max:50'],
                'account_number' => [
                    'required', 'string', 'max:30', 'regex:/^[0-9 ]+$/',
                    Rule::unique('bank_accounts', 'account_number')->ignore($bankAccount),
                ],
                'account_holder' => ['required', 'string', 'max:100'],
            ],
            ['account_number.regex' => 'Nomor rekening hanya boleh berisi angka.'],
            [
                'bank_name' => 'Nama bank',
                'account_number' => 'Nomor rekening',
                'account_holder' => 'Nama pemilik rekening',
            ]
        );

        // Kotak centang yang tidak dicentang tidak ikut terkirim, jadi dibaca terpisah
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
