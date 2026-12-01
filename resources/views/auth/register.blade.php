@extends('layouts.app')

@section('title', 'Register Penonton')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 mt-4">
    <h1 class="text-2xl font-bold text-slate-900 mb-1">Daftar Akun Penonton</h1>
    <p class="text-xs text-slate-500 mb-5">Akun baru otomatis terdaftar dengan role <code>PENONTON</code></p>

    <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
            <input type="text" name="NamaLengkap" value="{{ old('NamaLengkap') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
            <input type="email" name="Email" value="{{ old('Email') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">No. HP (Opsional)</label>
            <input type="text" name="NoHP" value="{{ old('NoHP') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Password</label>
            <input type="password" name="Password" required minlength="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Konfirmasi Password</label>
            <input type="password" name="Password_confirmation" required minlength="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg text-sm shadow">
            Daftar Sekarang
        </button>
    </form>

    <p class="text-xs text-center text-slate-500 mt-4">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Login di sini</a>
    </p>
</div>
@endsection
