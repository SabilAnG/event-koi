<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BankAccountController extends Controller
{
    public function index(): View
    {
        $accounts = BankAccount::orderBy('sort_order')->orderBy('bank_name')->paginate(20);
        return view('admin.bank-accounts.index', compact('accounts'));
    }

    public function create(): View
    {
        return view('admin.bank-accounts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        BankAccount::create($this->validateData($request));
        return redirect()->route('admin.bank-accounts.index')->with('success', 'Rekening bank ditambahkan.');
    }

    public function edit(BankAccount $bankAccount): View
    {
        return view('admin.bank-accounts.edit', ['account' => $bankAccount]);
    }

    public function update(Request $request, BankAccount $bankAccount): RedirectResponse
    {
        $bankAccount->update($this->validateData($request));
        return redirect()->route('admin.bank-accounts.index')->with('success', 'Rekening bank diperbarui.');
    }

    public function destroy(BankAccount $bankAccount): RedirectResponse
    {
        $bankAccount->delete();
        return redirect()->route('admin.bank-accounts.index')->with('success', 'Rekening bank dihapus.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'bank_name'      => 'required|string|max:80',
            'account_number' => 'required|string|max:50',
            'account_holder' => 'required|string|max:120',
            'branch'         => 'nullable|string|max:120',
            'instructions'   => 'nullable|string|max:500',
            'is_active'      => 'nullable|boolean',
            'sort_order'     => 'nullable|integer|min:0',
        ]);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        return $data;
    }
}
