@extends('layouts.guest')
@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-[#f6f8fc]">
    <div class="w-full max-w-md bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-8 text-center">
        <div class="text-5xl font-black text-[#1d4ed8]">403</div>
        <h1 class="mt-3 text-lg font-bold text-[#172033]">Akses Ditolak</h1>
        <p class="mt-2 text-xs leading-relaxed text-[#657087]">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk halaman ini.' }}</p>
        <a href="{{ auth()->check() ? route(auth()->user()->homeRoute()) : route('login') }}" class="mt-6 inline-flex items-center justify-center w-full px-4 py-2.5 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold transition">{{ auth()->check() ? 'Kembali ke beranda' : 'Ke halaman masuk' }}</a>
    </div>
</div>
@endsection
