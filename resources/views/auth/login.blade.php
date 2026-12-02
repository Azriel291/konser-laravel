@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="max-w-4xl mx-auto mt-4 nexora-card overflow-hidden grid grid-cols-1 md:grid-cols-12">
    {{-- Left Promo Panel ala tiket.com × Nexora --}}
    <div class="md:col-span-5 tiket-hero-bg text-white p-7 sm:p-8 flex flex-col justify-between">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-[#FEDC00] text-[#0B1437] mb-4">
                <i class="bi bi-ticket-perforated-fill"></i> TiketKonser.com
            </span>
            <h2 class="font-display text-2xl font-extrabold text-white leading-snug">
                Satu akun untuk semua konser favoritmu.
            </h2>
            <p class="text-xs text-blue-100 mt-3 leading-relaxed">
                Pesan tiket konser resmi, pre-order merchandise, ikuti Fan Voting, dan kelola e-tiket Anda dengan cepat.
            </p>
        </div>
        <div class="mt-8 space-y-2.5 text-xs text-blue-100">
            <div class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-[#FEDC00]"></i> Konfirmasi &amp; E-Tiket Instan</div>
            <div class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-[#FEDC00]"></i> Akses Portal Penonton, Crew &amp; Admin</div>
            <div class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-[#FEDC00]"></i> Terhubung Langsung ke DB_KonserMusik</div>
        </div>
    </div>

    {{-- Right Login Form --}}
    <div class="md:col-span-7 p-7 sm:p-8 bg-white">
        <h1 class="font-display text-2xl font-extrabold text-[#0B1437] mb-1">Masuk ke Akun</h1>
        <p class="text-xs text-slate-500 mb-6">Masuk sesuai peran akun Anda (<code>ADMIN</code>, <code>PENONTON</code>, atau <code>CREW</code>)</p>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                <input type="email" id="loginEmail" name="Email" value="{{ old('Email') }}" required
                       placeholder="contoh@email.com"
                       class="w-full rounded-xl border border-slate-200 bg-[#F7F9FC] px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#0064D2] focus:bg-white focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                <input type="password" name="Password" placeholder="Kosongkan jika akun dummy awal"
                       class="w-full rounded-xl border border-slate-200 bg-[#F7F9FC] px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#0064D2] focus:bg-white focus:outline-none">
                <p class="text-[11px] text-slate-400 mt-1.5">* Akun dummy awal yang belum memiliki password di database dapat login langsung dengan Email.</p>
            </div>
            <button type="submit" class="w-full bg-[#0064D2] hover:bg-[#004B9F] text-white font-bold py-2.5 rounded-xl text-sm shadow-md shadow-blue-600/20 transition">
                Masuk Sekarang <i class="bi bi-arrow-right ml-1"></i>
            </button>
        </form>

        <p class="text-xs text-center text-slate-500 mt-5">
            Belum punya akun? <a href="{{ route('register') }}" class="text-[#0064D2] font-bold hover:underline">Daftar sebagai Penonton</a>
        </p>

        @if($demoUsers->isNotEmpty())
            <div class="mt-6 pt-5 border-t border-slate-100">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2.5">Quick-Fill Akun Dummy (Uji Coba)</p>
                <div class="space-y-1.5 max-h-44 overflow-y-auto pr-1">
                    @foreach($demoUsers as $du)
                        <button type="button" onclick="document.getElementById('loginEmail').value='{{ $du->Email }}'"
                                class="w-full text-left px-3 py-2 rounded-xl bg-[#F7F9FC] hover:bg-[#EEF5FF] border border-slate-200/80 text-xs flex items-center justify-between transition">
                            <span class="font-semibold text-[#0B1437]">{{ $du->NamaLengkap }} <span class="text-slate-400 font-normal">({{ $du->Email }})</span></span>
                            <span class="px-2 py-0.5 rounded-full bg-white border border-slate-200 text-[#0064D2] font-bold text-[10px]">{{ $du->RoleUser }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
