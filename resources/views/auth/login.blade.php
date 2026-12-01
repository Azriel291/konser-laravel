@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 mt-4">
    <h1 class="text-2xl font-bold text-slate-900 mb-1">Login TiketKonser.com</h1>
    <p class="text-xs text-slate-500 mb-5">Masuk sesuai peran akun Anda (<code>ADMIN</code>, <code>PENONTON</code>, atau <code>CREW</code>)</p>

    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
            <input type="email" id="loginEmail" name="Email" value="{{ old('Email') }}" required
                   placeholder="contoh@email.com"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Password</label>
            <input type="password" name="Password" placeholder="Kosongkan jika akun dummy lama"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
            <p class="text-[11px] text-slate-400 mt-1">* Akun dummy awal yang belum memiliki password di database dapat login langsung dengan Email.</p>
        </div>
        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg text-sm shadow">
            Masuk
        </button>
    </form>

    <p class="text-xs text-center text-slate-500 mt-4">
        Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">Daftar sebagai Penonton</a>
    </p>

    @if($demoUsers->isNotEmpty())
        <div class="mt-6 pt-5 border-t border-slate-100">
            <p class="text-xs font-semibold text-slate-500 mb-2">Quick-Fill Akun Dummy (untuk Uji Coba):</p>
            <div class="space-y-1.5">
                @foreach($demoUsers as $du)
                    <button type="button" onclick="document.getElementById('loginEmail').value='{{ $du->Email }}'"
                            class="w-full text-left px-3 py-1.5 rounded-lg bg-slate-50 hover:bg-indigo-50 border border-slate-200 text-xs flex items-center justify-between">
                        <span class="font-medium text-slate-800">{{ $du->NamaLengkap }} <span class="text-slate-400">({{ $du->Email }})</span></span>
                        <span class="px-1.5 py-0.5 rounded bg-slate-200 text-slate-700 font-semibold text-[10px]">{{ $du->RoleUser }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
