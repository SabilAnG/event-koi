@extends('layouts.app')
@section('title', 'Verifikasi Email')

@section('content')
<div class="mx-auto max-w-2xl px-4 py-12">
    <div class="card p-8 sm:p-10 text-center">
        <div class="mx-auto h-20 w-20 rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white flex items-center justify-center shadow-lg">
            <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>

        <h1 class="mt-5 text-2xl sm:text-3xl font-bold text-slate-800">Cek Email Anda</h1>
        <p class="mt-3 text-sm text-slate-600 max-w-md mx-auto">
            Kami telah mengirim tautan verifikasi ke
            <strong class="text-slate-800">{{ auth()->user()->email }}</strong>.
            Klik tautan di email tersebut untuk mengaktifkan akun Anda.
        </p>

        <div class="mt-6 inline-flex items-center gap-2 rounded-full bg-amber-50 border border-amber-200 px-4 py-2 text-xs text-amber-700">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Tautan kadaluarsa dalam 60 menit
        </div>

        {{-- Resend form --}}
        <form method="POST" action="{{ route('verification.send') }}" class="mt-8 pt-6 border-t border-slate-100">
            @csrf
            <p class="text-sm text-slate-500 mb-3">Tidak menerima email?</p>
            <button class="btn-primary">
                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Kirim Ulang Tautan
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-slate-100 text-xs text-slate-500 space-y-1.5">
            <p>💡 <strong>Tips:</strong></p>
            <p>· Cek folder <strong>Spam/Promosi</strong> jika tidak ada di Inbox</p>
            <p>· Pastikan email <code class="kbd">{{ auth()->user()->email }}</code> benar</p>
            <p>· Email pengirim: <code class="kbd">{{ config('mail.from.address') }}</code></p>
        </div>

        <div class="mt-6 pt-6 border-t border-slate-100">
            <form method="POST" action="{{ route('logout') }}" class="inline">@csrf
                <button class="text-xs text-slate-500 hover:text-rose-600">← Keluar & ganti akun</button>
            </form>
        </div>
    </div>

    {{-- Dev hint --}}
    @if (app()->environment('local'))
        <div class="mt-4 rounded-xl bg-slate-900 text-slate-200 p-4 text-xs">
            <p class="font-semibold text-amber-400 mb-1">🛠️ Development Mode</p>
            <p>Lihat email yang dikirim di <a href="http://localhost:8025" target="_blank" class="text-emerald-400 underline">MailHog UI (localhost:8025)</a></p>
        </div>
    @endif
</div>
@endsection
