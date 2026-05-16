@extends('layouts.admin')
@section('title', 'Rekening Baru')

@section('content')
<div class="max-w-3xl space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Rekening Bank Baru',
        'subtitle' => 'Tambah rekening tujuan transfer manual',
        'back' => route('admin.bank-accounts.index'),
        'backLabel' => 'Kembali ke daftar rekening',
    ])
    <form method="POST" action="{{ route('admin.bank-accounts.store') }}" class="card p-5 sm:p-6 space-y-5">
        @include('admin.bank-accounts._form')
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.bank-accounts.index') }}" class="btn-ghost">Batal</a>
            <button class="btn-primary">Simpan Rekening</button>
        </div>
    </form>
</div>
@endsection
