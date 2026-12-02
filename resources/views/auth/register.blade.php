@extends('layouts.app')

@section('title', 'Daftar Penonton')

@section('content')
<div class="max-w-4xl mx-auto mt-4 nexora-card overflow-hidden grid grid-cols-1 md:grid-cols-12">
    <div class="md:col-span-5 tiket-hero-bg text-white p-7 sm:p-8 flex flex-col justify-between">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-[#FEDC00] text-[#0B1437] mb-4">
                <i class="bi bi-person-plus-fill"></i> Daftar Gratis
            </span>
            <h2 class="font-display text-2xl font-extrabold text-white leading-snug">
                Gabung dan nikmati pengalaman konser terbaik.
            </h2>
            <p class="text-xs text-blue-100 mt-3 leading-relaxed">
                Akun baru otomatis terdaftar sebagai <strong>PENONTON</strong> dan bisa langsung memesan tiket serta merchandise resmi.
            </p>
        </div>
        <div class="mt-8 space-y-2.5 text-xs text-blue-100">
            <div class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-[#FEDC00]"></i> Pesan Tiket Lebih Cepat</div>
            <div class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-[#FEDC00]"></i> Pre-Order Merchandise Resmi</div>
            <div class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-[#FEDC00]"></i> Ikuti Fan Voting Eksklusif</div>
        </div>
    </div>

    <div class="md:col-span-7 p-7 sm:p-8 bg-white">
        <h1 class="font-display text-2xl font-extrabold text-[#0B1437] mb-1">Daftar Akun Penonton</h1>
        <p class="text-xs text-slate-500 mb-5">Isi data diri Anda untuk mulai memesan tiket konser</p>

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="NamaLengkap" value="{{ old('NamaLengkap') }}" required placeholder="Nama lengkap Anda"
                       class="w-full rounded-xl border border-slate-200 bg-[#F7F9FC] px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#0064D2] focus:bg-white focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                <input type="email" name="Email" value="{{ old('Email') }}" required placeholder="contoh@email.com"
                       class="w-full rounded-xl border border-slate-200 bg-[#F7F9FC] px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#0064D2] focus:bg-white focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">No. HP (Opsional)</label>
                <input type="text" name="NoHP" value="{{ old('NoHP') }}" placeholder="0812xxxxxxxx"
                       class="w-full rounded-xl border border-slate-200 bg-[#F7F9FC] px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#0064D2] focus:bg-white focus:outline-none">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                    <input type="password" name="Password" required minlength="4" placeholder="Min. 4 karakter"
                           class="w-full rounded-xl border border-slate-200 bg-[#F7F9FC] px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#0064D2] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Password</label>
                    <input type="password" name="Password_confirmation" required minlength="4" placeholder="Ulangi password"
                           class="w-full rounded-xl border border-slate-200 bg-[#F7F9FC] px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#0064D2] focus:bg-white focus:outline-none">
                </div>
            </div>
            <button type="submit" class="w-full bg-[#0064D2] hover:bg-[#004B9F] text-white font-bold py-2.5 rounded-xl text-sm shadow-md shadow-blue-600/20 transition">
                Daftar Sekarang <i class="bi bi-arrow-right ml-1"></i>
            </button>
        </form>

        <p class="text-xs text-center text-slate-500 mt-5">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-[#0064D2] font-bold hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
