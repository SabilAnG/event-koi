@extends('layouts.admin')
@section('title', 'Edit Pengguna')

@section('content')
<div class="max-w-3xl space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Edit Pengguna',
        'subtitle' => $user->email,
        'back' => route('admin.users.index'),
        'backLabel' => 'Kembali ke daftar pengguna',
    ])

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="card p-5 sm:p-6 space-y-5">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="label">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input name="name" value="{{ old('name', $user->name) }}" class="input" required>
            </div>
            <div>
                <label class="label">Email <span class="text-rose-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input" required>
            </div>
            <div>
                <label class="label">Nomor Telepon</label>
                <input name="phone" value="{{ old('phone', $user->phone) }}" class="input" placeholder="+62...">
            </div>
            <div>
                <label class="label">Role <span class="text-rose-500">*</span></label>
                <select name="role" class="input" required>
                    @php $userRole = $user->roles->first()?->name; @endphp
                    @foreach ($roles as $r)
                        <option value="{{ $r }}" @selected(old('role', $userRole) === $r)>{{ $r }}</option>
                    @endforeach
                </select>
                <p class="help-text">Role menentukan hak akses pengguna di sistem.</p>
            </div>
            <div>
                <label class="label">Status Akun <span class="text-rose-500">*</span></label>
                <select name="status" class="input" required>
                    @php $currentStatus = $user->status?->value; @endphp
                    @foreach ($statuses as $s)
                        <option value="{{ $s->value }}" @selected(old('status', $currentStatus) === $s->value)>{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.users.index') }}" class="btn-ghost">Batal</a>
            <button class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
