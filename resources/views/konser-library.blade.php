@extends('layouts.app')

@section('title', 'Daftar Semua Konser')

@section('content')
@php
    $auth = session('auth_user');
    $cardGradients = [
        'from-[#0064D2] via-[#155EEF] to-[#6941C6]',
        'from-[#0B1437] via-[#1E3A8A] to-[#0064D2]',
        'from-[#4F46E5] via-[#6941C6] to-[#9333EA]',
    ];
@endphp

<div class="tiket-hero-bg text-white rounded-3xl p-6 sm:p-8 mb-8 shadow-lg flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#FEDC00] hover:underline mb-2">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
        <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-white">Semua Konser Musik</h1>
        <p class="text-sm text-blue-100 mt-1">Jelajahi seluruh jadwal konser, lokasi venue, dan kategori tiket resmi</p>
    </div>
    <div class="w-full md:w-80 bg-white rounded-2xl p-1.5 shadow-md flex items-center gap-2">
        <i class="bi bi-search text-[#0064D2] ml-2.5 text-sm"></i>
        <input type="text" id="searchKonserInput" onkeyup="filterKonserLibrary()"
               placeholder="Cari nama konser, lokasi, status..."
               class="w-full py-2 pr-3 text-sm text-slate-800 placeholder-slate-400 focus:outline-none bg-transparent">
    </div>
</div>

<div id="konserLibraryGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($konsers as $idx => $k)
        @php
            $minHarga = $k->kategoriTiket->min('Harga');
            $grad = $cardGradients[$idx % count($cardGradients)];
        @endphp
        <div class="konser-card nexora-card overflow-hidden flex flex-col"
             data-search="{{ strtolower($k->NamaKonser . ' ' . $k->LokasiVenue . ' ' . $k->StatusKonser) }}">
            <div class="bg-gradient-to-r {{ $grad }} p-5 text-white">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/20 backdrop-blur-sm">{{ $k->StatusKonser }}</span>
                    <span class="text-[11px] font-semibold text-white/85"><i class="bi bi-people-fill mr-1"></i>{{ number_format($k->KapasitasTotal) }}</span>
                </div>
                <h2 class="font-display font-bold text-lg text-white leading-snug">{{ $k->NamaKonser }}</h2>
                <p class="text-xs text-white/85 mt-1.5"><i class="bi bi-geo-alt-fill text-[#FEDC00] mr-1"></i>{{ $k->LokasiVenue }}</p>
                <p class="text-xs text-white/85 mt-0.5"><i class="bi bi-calendar3 text-[#FEDC00] mr-1"></i>{{ \Carbon\Carbon::parse($k->TanggalKonser)->format('d M Y') }}</p>
            </div>
            <div class="p-5 flex-1 flex flex-col">
                @if($minHarga !== null)
                    <div class="mb-3 pb-3 border-b border-slate-100 flex items-baseline justify-between">
                        <span class="text-xs text-slate-500">Mulai dari</span>
                        <span class="font-display font-extrabold text-lg text-[#0064D2]">Rp {{ number_format((float)$minHarga, 0, ',', '.') }}</span>
                    </div>
                @endif
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Kategori Tiket</p>
                <div class="space-y-2 mb-5 flex-1 {{ $k->kategoriTiket->count() > 3 ? 'max-h-40 overflow-y-auto pr-1' : '' }}">
                    @forelse($k->kategoriTiket as $kat)
                        <div class="flex items-center justify-between p-2.5 rounded-xl bg-[#F7F9FC] border border-slate-100 text-xs">
                            <div>
                                <span class="font-bold text-[#0B1437]">{{ $kat->NamaKategori }}</span>
                                <span class="text-[11px] text-slate-500 ml-1">(Sisa {{ $kat->sisa_kuota }})</span>
                            </div>
                            <span class="font-bold text-[#0064D2]">Rp {{ number_format((float)$kat->Harga, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada kategori tiket.</p>
                    @endforelse
                </div>

                @if($auth)
                    <a href="{{ route('penonton.index', ['tab' => 'tiket', 'konser_id' => $k->KonserID]) }}"
                       class="mt-auto block text-center w-full py-2.5 bg-[#0064D2] hover:bg-[#004B9F] text-white text-xs font-bold rounded-xl shadow-sm transition">
                        Pesan Tiket Sekarang <i class="bi bi-arrow-right ml-1"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="mt-auto block text-center w-full py-2.5 bg-[#0B1437] hover:bg-[#0064D2] text-white text-xs font-bold rounded-xl transition">
                        Masuk untuk Beli Tiket
                    </a>
                @endif
            </div>
        </div>
    @empty
        <div class="col-span-3 nexora-card p-8 text-center text-slate-500">Belum ada data konser.</div>
    @endforelse
</div>

<script>
    function filterKonserLibrary() {
        const q = document.getElementById('searchKonserInput').value.toLowerCase().trim();
        const sortBy = document.getElementById('sortKonserSelect').value;
        const grid = document.getElementById('konserLibraryGrid');
        const cards = Array.from(grid.querySelectorAll('.konser-card'));

        cards.forEach(card => {
            const text = card.getAttribute('data-search') || '';
            card.style.display = text.includes(q) ? '' : 'none';
        });

        if (sortBy !== 'default') {
            cards.sort((a, b) => (a.dataset[sortBy] || '').localeCompare(b.dataset[sortBy] || ''));
            cards.forEach(c => grid.appendChild(c));
        }
    }
</script>
@endsection
