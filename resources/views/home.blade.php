@extends('layouts.app')

@section('title', 'Beranda Konser')

@section('content')
@php
    $auth = session('auth_user');
@endphp
<div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-indigo-900 text-white rounded-2xl p-6 sm:p-8 mb-6 shadow-md flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-500/30 border border-indigo-400/40">TiketKonser.com</span>
        <h1 class="text-2xl sm:text-3xl font-bold mt-2">Jelajahi Konser Musik &amp; Jadwal Artis</h1>
        <p class="text-sm text-indigo-200 mt-1 max-w-2xl">
            Lihat jadwal konser aktif, harga kategori tiket, rundown artis, serta katalog merchandise resmi.
            @if(!$auth)
                Silakan login atau daftar untuk memesan tiket, merchandise, dan mengikuti Fan Voting.
            @endif
        </p>
    </div>
    <div class="flex flex-wrap gap-2">
        @if($auth)
            <a href="{{ route('penonton.index') }}" class="px-4 py-2.5 bg-white text-indigo-900 font-semibold text-sm rounded-lg hover:bg-indigo-50 shadow">
                Buka Portal Saya →
            </a>
        @else
            <a href="{{ route('login') }}" class="px-4 py-2.5 bg-indigo-500 hover:bg-indigo-600 text-white font-semibold text-sm rounded-lg shadow">
                Login untuk Pesan
            </a>
            <a href="{{ route('register') }}" class="px-4 py-2.5 bg-white text-slate-900 hover:bg-slate-100 font-semibold text-sm rounded-lg shadow">
                Daftar Akun
            </a>
        @endif
    </div>
</div>
<div class="mb-8">
    <div class="flex items-center justify-between mb-3">
        <h2 class="text-lg font-bold text-slate-900">Konser Aktif &amp; Kategori Tiket</h2>
        <a href="{{ route('konser.library') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat Selengkapnya →</a>
    </div>
    <div class="flex gap-5 overflow-x-auto pb-3 snap-x snap-mandatory">
        @forelse($konsers as $k)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col min-w-[320px] sm:min-w-[400px] max-w-[400px] shrink-0 snap-start">
                <div class="p-5 border-b border-slate-100 flex items-start justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-lg text-slate-900">{{ $k->NamaKonser }}</h3>
                        <p class="text-xs text-slate-500">{{ $k->LokasiVenue }} • {{ $k->TanggalKonser }} • Kapasitas {{ number_format($k->KapasitasTotal) }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $k->StatusKonser }}</span>
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Daftar Harga Tiket</p>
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
                        <a href="{{ route('penonton.index', ['tab' => 'tiket', 'konser_id' => $k->KonserID]) }}" class="mt-auto block text-center w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg">
                            Pesan Tiket Sekarang
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="mt-auto block text-center w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg">
                            Login untuk Beli Tiket
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-2 bg-white p-6 rounded-xl border text-center text-slate-500">Belum ada data konser.</div>
        @endforelse
    </div>
</div>
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-8">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="font-bold text-slate-900">Jadwal Rundown Artis</h2>
            <p class="text-xs text-slate-500">Data diambil langsung dari SQL Server View <code>VW_JadwalRundownKonser</code></p>
        </div>
        <input type="text" id="searchRundownInput" onkeyup="filterRundown()"
               placeholder="Cari artis, konser, genre, atau panggung..."
               class="w-full sm:w-72 rounded-lg border border-slate-300 px-3 py-1.5 text-xs focus:ring-2 focus:ring-indigo-500">
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                <tr>
                    <th class="px-4 py-3">Konser</th>
                    <th class="px-4 py-3">Artis</th>
                    <th class="px-4 py-3">Genre</th>
                    <th class="px-4 py-3">Panggung</th>
                    <th class="px-4 py-3">Waktu Tampil</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($rundowns as $r)
                    <tr class="rundown-row hover:bg-slate-50" data-search="{{ strtolower($r->NamaKonser . ' ' . $r->NamaArtis . ' ' . $r->Genre . ' ' . $r->PanggungTampil) }}">
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $r->NamaKonser }}</td>
                        <td class="px-4 py-3 font-semibold text-indigo-700">{{ $r->NamaArtis }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $r->Genre }} ({{ $r->NegaraAsal }})</td>
                        <td class="px-4 py-3 text-xs">{{ $r->PanggungTampil }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">{{ \Carbon\Carbon::parse($r->JamMulai)->format('d M Y, H:i') }} — {{ \Carbon\Carbon::parse($r->JamSelesai)->format('H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada jadwal rundown.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <div>
            <h2 class="font-bold text-slate-900">Katalog Merchandise Resmi</h2>
            <p class="text-xs text-slate-500">Pre-order online dan ambil langsung di booth venue konser</p>
        </div>
        <div class="flex items-center gap-3">
            <input type="text" id="searchMerchInput" onkeyup="filterMerch()"
                   placeholder="Cari merchandise atau konser..."
                   class="w-full sm:w-64 rounded-lg border border-slate-300 px-3 py-1.5 text-xs focus:ring-2 focus:ring-indigo-500">
            @if(!$auth)
                <a href="{{ route('login') }}" class="text-xs font-semibold text-indigo-600 hover:underline whitespace-nowrap">Login untuk Pre-Order →</a>
            @endif
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 {{ $merchList->count() > 9 ? 'max-h-[540px] overflow-y-auto pr-1' : '' }}">
        @forelse($merchList as $m)
            @php
                $itemLower = strtolower((string)$m->NamaItem);
                $iconBg = 'from-indigo-500 to-purple-600';
                $emoji = '🛍️';
                if (str_contains($itemLower, 'kaos') || str_contains($itemLower, 't-shirt') || str_contains($itemLower, 'baju')) {
                    $iconBg = 'from-sky-500 to-indigo-600';
                    $emoji = '👕';
                } elseif (str_contains($itemLower, 'hoodie') || str_contains($itemLower, 'jaket')) {
                    $iconBg = 'from-slate-700 to-slate-900';
                    $emoji = '🧥';
                } elseif (str_contains($itemLower, 'totebag') || str_contains($itemLower, 'tas')) {
                    $iconBg = 'from-amber-500 to-orange-600';
                    $emoji = '👜';
                } elseif (str_contains($itemLower, 'topi') || str_contains($itemLower, 'cap')) {
                    $iconBg = 'from-emerald-500 to-teal-600';
                    $emoji = '🧢';
                } elseif (str_contains($itemLower, 'lightstick') || str_contains($itemLower, 'lanyard')) {
                    $iconBg = 'from-pink-500 to-rose-600';
                    $emoji = '✨';
                }
            @endphp
            <div class="merch-card rounded-xl border border-slate-200 bg-slate-50 overflow-hidden flex flex-col"
                 data-search="{{ strtolower($m->NamaItem . ' ' . ($m->konser->NamaKonser ?? '')) }}">
                <div class="h-28 bg-gradient-to-br {{ $iconBg }} flex items-center justify-center text-4xl shadow-inner">
                    <span>{{ $emoji }}</span>
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="text-xs text-indigo-600 font-semibold">{{ $m->konser->NamaKonser ?? '-' }}</p>
                        <h3 class="font-bold text-slate-900 mt-0.5">{{ $m->NamaItem }}</h3>
                    </div>
                    <div class="flex items-center justify-between mt-3 pt-2 border-t border-slate-200/70">
                        <span class="font-bold text-slate-900">Rp {{ number_format((float)$m->Harga, 0, ',', '.') }}</span>
                        <span class="text-xs text-slate-500">Sisa stok: {{ $m->sisa_stok }}</span>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada merchandise.</p>
        @endforelse
    </div>
</div>

<script>
    function filterRundown() {
        const q = document.getElementById('searchRundownInput').value.toLowerCase().trim();
        document.querySelectorAll('.rundown-row').forEach(row => {
            const text = row.getAttribute('data-search') || '';
            row.style.display = text.includes(q) ? '' : 'none';
        });
    }

    function filterMerch() {
        const q = document.getElementById('searchMerchInput').value.toLowerCase().trim();
        document.querySelectorAll('.merch-card').forEach(card => {
            const text = card.getAttribute('data-search') || '';
            card.style.display = text.includes(q) ? '' : 'none';
        });
    }
</script>
@endsection
