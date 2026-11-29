@extends('layouts.guest')
@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-[#f6f8fc]">
    <div class="w-full max-w-md bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-8">
        <h1 class="text-lg font-bold text-[#172033]">Lupa password?</h1>
        <p class="mt-3 text-xs leading-relaxed text-[#657087]">
            Reset password dilakukan oleh pengelola. Praktikan menghubungi asisten kelasnya,
            sedangkan asisten dan dosen menghubungi Admin Laboratorium. Setelah password diatur ulang,
            Anda dapat masuk kembali dengan password yang diberikan.
        </p>
        <a href="{{ route('login') }}" class="mt-6 inline-flex items-center justify-center w-full px-4 py-2.5 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold transition">Kembali ke halaman masuk</a>
    </div>
</div>
@endsection
