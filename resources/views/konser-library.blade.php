@extends('layouts.app')

@section('title', 'Daftar Semua Konser')

@section('content')
@php
    $auth = session('auth_user');
@endphp

<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <a href="{{ route('home') }}" class="text-xs font-semibold text-indigo-600 hover:underline">← Kembali ke Beranda</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">Semua Konser Musik</h1>
        <p class="text-sm text-slate-500">Jelajahi seluruh jadwal konser, lokasi venue, dan kategori tiket yang tersedia</p>
    </div>
    <div class="w-full sm:w-80">
        <input type="text" id="searchKonserInput" onkeyup="filterKonserLibrary()"
               placeholder="Cari nama konser, lokasi, atau status..."
               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-xs focus:ring-2 focus:ring-indigo-500">
    </div>
</div>

<div id="konserLibraryGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($konsers as $k)
        <div class="konser-card bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col"
             data-search="{{ strtolower($k->NamaKonser . ' ' . $k->LokasiVenue . ' ' . $k->StatusKonser) }}">
            <div class="p-5 border-b border-slate-100 flex items-start justify-between gap-3">
                <div>
                    <h2 class="font-bold text-lg text-slate-900">{{ $k->NamaKonser }}</h2>
                    <p class="text-xs text-slate-500">{{ $k->LokasiVenue }} • {{ $k->TanggalKonser }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Kapasitas: {{ number_format($k->KapasitasTotal) }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $k->StatusKonser }}</span>
            </div>
            <div class="p-5 flex-1 flex flex-col">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Kategori Tiket</p>
                <div class="space-y-2 mb-4 flex-1 {{ $k->kategoriTiket->count() > 3 ? 'max-h-40 overflow-y-auto pr-1' : '' }}">
                    @forelse($k->kategoriTiket as $kat)
                        <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 border border-slate-100 text-sm">
                            <div>
                                <span class="font-semibold text-slate-900">{{ $kat->NamaKategori }}</span>
                                <span class="text-xs text-slate-500 ml-1">(Sisa: {{ $kat->sisa_kuota }})</span>
                            </div>
                            <span class="font-bold text-indigo-600">Rp {{ number_format((float)$kat->Harga, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada kategori tiket.</p>
                    @endforelse
                </div>

                @if($auth)
                    <a href="{{ route('penonton.index', ['tab' => 'tiket', 'konser_id' => $k->KonserID]) }}"
                       class="mt-auto block text-center w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg">
                        Pesan Tiket Sekarang
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="mt-auto block text-center w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg">
                        Login untuk Beli Tiket
                    </a>
                @endif
            </div>
        </div>
    @empty
        <div class="col-span-3 bg-white p-8 rounded-xl border text-center text-slate-500">Belum ada data konser.</div>
    @endforelse
</div>

<script>
    function filterKonserLibrary() {
        const q = document.getElementById('searchKonserInput').value.toLowerCase().trim();
        document.querySelectorAll('.konser-card').forEach(card => {
            const text = card.getAttribute('data-search') || '';
            card.style.display = text.includes(q) ? '' : 'none';
        });
    }
</script>
@endsection
