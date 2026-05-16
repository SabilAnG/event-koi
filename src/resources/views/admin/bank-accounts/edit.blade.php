@extends('layouts.admin')
@section('title', 'Edit Rekening')

@section('content')
<div class="max-w-3xl space-y-5">
    @include('admin._partials.page-header', [
        'title' => $account->bank_name.' · '.$account->account_number,
        'subtitle' => 'Edit rekening bank tujuan',
        'back' => route('admin.bank-accounts.index'),
        'backLabel' => 'Kembali ke daftar rekening',
    ])
    <form method="POST" action="{{ route('admin.bank-accounts.update', $account) }}" class="card p-5 sm:p-6 space-y-5">
        @method('PUT')
        @include('admin.bank-accounts._form')
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.bank-accounts.index') }}" class="btn-ghost">Batal</a>
            <button class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
