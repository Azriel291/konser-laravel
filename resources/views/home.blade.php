@extends('layouts.app')

@section('title', 'Beranda Konser')

@section('content')
@php
    $auth = session('auth_user');
    $cardGradients = [
        'from-[#0064D2] via-[#155EEF] to-[#6941C6]',
        'from-[#0B1437] via-[#1E3A8A] to-[#0064D2]',
        'from-[#4F46E5] via-[#6941C6] to-[#9333EA]',
    ];
@endphp

{{-- Hero Banner ala tiket.com × Nexora --}}
<section class="tiket-hero-bg text-white rounded-3xl p-6 sm:p-10 mb-8 shadow-xl shadow-blue-900/15 relative overflow-hidden">
    <div class="absolute -top-20 -right-20 w-72 h-72 bg-[#FEDC00]/15 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -left-16 w-72 h-72 bg-indigo-400/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#FEDC00] text-[#0B1437] shadow-sm mb-4">
                <i class="bi bi-stars"></i> Official Concert &amp; Festival Ticketing
            </span>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-[42px] font-extrabold leading-tight text-white">
                Mau nonton konser apa <span class="text-[#FEDC00]">hari ini?</span>
            </h1>
            <p class="text-sm sm:text-base text-blue-100 mt-3 max-w-xl leading-relaxed">
                Temukan jadwal konser musik terbaik, pilih kategori tiket resmi, cek rundown artis, hingga pre-order merchandise langsung dari satu tempat.
            </p>

            {{-- Quick Search Bar ala tiket.com --}}
            <div class="mt-6 bg-white rounded-2xl p-2 shadow-lg flex flex-col sm:flex-row gap-2 max-w-xl">
                <div class="flex items-center gap-2.5 flex-1 px-3 py-2">
                    <i class="bi bi-search text-[#0064D2] text-base"></i>
                    <input type="text" id="heroQuickSearch" onkeyup="filterHeroAll()"
                           placeholder="Cari konser, artis, atau kota venue..."
                           class="w-full text-sm text-slate-800 placeholder-slate-400 focus:outline-none bg-transparent">
                </div>
                @if($auth)
                    <a href="{{ route('penonton.index') }}" class="px-5 py-2.5 bg-[#0064D2] hover:bg-[#004B9F] text-white font-bold text-sm rounded-xl text-center transition shrink-0">
                        Portal Saya <i class="bi bi-arrow-right ml-1"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 bg-[#0064D2] hover:bg-[#004B9F] text-white font-bold text-sm rounded-xl text-center transition shrink-0">
                        Masuk &amp; Pesan
                    </a>
                @endif
            </div>
        </div>

        {{-- Nexora-style Right Stats Highlight Card --}}
        <div class="lg:col-span-5">
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-5 grid grid-cols-2 gap-3">
                <div class="bg-white/10 rounded-xl p-4">
                    <div class="w-9 h-9 rounded-lg bg-[#FEDC00] text-[#0B1437] flex items-center justify-center mb-2">
                        <i class="bi bi-calendar-event-fill"></i>
                    </div>
                    <p class="font-display text-2xl font-extrabold text-white">{{ $konsers->count() }}</p>
                    <p class="text-xs text-blue-100">Konser Aktif</p>
                </div>
                <div class="bg-white/10 rounded-xl p-4">
                    <div class="w-9 h-9 rounded-lg bg-emerald-400 text-[#0B1437] flex items-center justify-center mb-2">
                        <i class="bi bi-mic-fill"></i>
                    </div>
                    <p class="font-display text-2xl font-extrabold text-white">{{ $rundowns->count() }}</p>
                    <p class="text-xs text-blue-100">Jadwal Artis</p>
                </div>
                <div class="bg-white/10 rounded-xl p-4">
                    <div class="w-9 h-9 rounded-lg bg-sky-300 text-[#0B1437] flex items-center justify-center mb-2">
                        <i class="bi bi-bag-heart-fill"></i>
                    </div>
                    <p class="font-display text-2xl font-extrabold text-white">{{ $merchList->count() }}</p>
                    <p class="text-xs text-blue-100">Merch Resmi</p>
                </div>
                <div class="bg-white/10 rounded-xl p-4">
                    <div class="w-9 h-9 rounded-lg bg-purple-300 text-[#0B1437] flex items-center justify-center mb-2">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <p class="font-display text-lg font-extrabold text-white">100%</p>
                    <p class="text-xs text-blue-100">E-Tiket Resmi</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Konser Aktif & Kategori Tiket ala tiket.com --}}
<section class="mb-10">
    <div class="flex items-end justify-between mb-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-[#0064D2]">Pilihan Terbaik</span>
            <h2 class="font-display text-xl sm:text-2xl font-extrabold text-[#0B1437]">Konser Aktif &amp; Kategori Tiket</h2>
        </div>
        <a href="{{ route('konser.library') }}" class="text-xs sm:text-sm font-bold text-[#0064D2] hover:text-[#004B9F] inline-flex items-center gap-1">
            Lihat Semua <i class="bi bi-chevron-right"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($konsers as $idx => $k)
            @php
                $minHarga = $k->kategoriTiket->min('Harga');
                $grad = $cardGradients[$idx % count($cardGradients)];
            @endphp
            <div class="home-konser-card nexora-card overflow-hidden flex flex-col"
                 data-search="{{ strtolower($k->NamaKonser . ' ' . $k->LokasiVenue . ' ' . $k->StatusKonser) }}">
                {{-- Visual Banner Header --}}
                <div class="bg-gradient-to-r {{ $grad }} p-5 text-white relative">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/20 backdrop-blur-sm text-white">
                            <i class="bi bi-broadcast mr-1"></i>{{ $k->StatusKonser }}
                        </span>
                        <span class="text-[11px] font-semibold text-white/85">
                            <i class="bi bi-people-fill mr-1"></i>{{ number_format($k->KapasitasTotal) }}
                        </span>
                    </div>
                    <h3 class="font-display font-bold text-lg leading-snug text-white">{{ $k->NamaKonser }}</h3>
                    <p class="text-xs text-white/85 mt-1.5 flex items-center gap-1.5">
                        <i class="bi bi-geo-alt-fill text-[#FEDC00]"></i> {{ $k->LokasiVenue }}
                    </p>
                    <p class="text-xs text-white/85 mt-1 flex items-center gap-1.5">
                        <i class="bi bi-calendar3 text-[#FEDC00]"></i> {{ \Carbon\Carbon::parse($k->TanggalKonser)->format('d M Y') }}
                    </p>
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
                           class="mt-auto block text-center w-full py-2.5 bg-[#0064D2] hover:bg-[#004B9F] text-white text-xs font-bold rounded-xl shadow-sm shadow-blue-600/20 transition">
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
</section>

{{-- Jadwal Rundown Artis --}}
<section class="nexora-card overflow-hidden mb-10">
    <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#0064D2]">Lineup &amp; Schedule</span>
            <h2 class="font-display font-bold text-lg text-[#0B1437]">Jadwal Rundown Artis</h2>
            <p class="text-xs text-slate-500">Data real-time dari SQL Server View <code>VW_JadwalRundownKonser</code></p>
        </div>
        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <select id="filterRundownKonser" onchange="filterRundown()"
                    class="rounded-xl border border-slate-200 bg-[#F7F9FC] px-3 py-2 text-xs focus:ring-2 focus:ring-[#0064D2] focus:bg-white focus:outline-none">
                <option value="">Semua Konser</option>
                @foreach($rundowns->pluck('NamaKonser')->unique() as $nk)
                    <option value="{{ strtolower($nk) }}">{{ $nk }}</option>
                @endforeach
            </select>
            <div class="relative flex-1 sm:w-64">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="searchRundownInput" onkeyup="filterRundown()"
                       placeholder="Cari artis, genre, panggung..."
                       class="w-full rounded-xl border border-slate-200 bg-[#F7F9FC] pl-8 pr-3 py-2 text-xs focus:ring-2 focus:ring-[#0064D2] focus:bg-white focus:outline-none">
            </div>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F7F9FC] text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-3.5">Konser</th>
                    <th class="px-6 py-3.5">Artis</th>
                    <th class="px-6 py-3.5">Genre</th>
                    <th class="px-6 py-3.5">Panggung</th>
                    <th class="px-6 py-3.5">Waktu Tampil</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($rundowns as $r)
                    <tr class="rundown-row hover:bg-[#EEF5FF]/40 transition"
                        data-konser="{{ strtolower($r->NamaKonser) }}"
                        data-search="{{ strtolower($r->NamaKonser . ' ' . $r->NamaArtis . ' ' . $r->Genre . ' ' . $r->NamaPanggung) }}">
                        <td class="px-6 py-3.5 font-semibold text-[#0B1437]">{{ $r->NamaKonser }}</td>
                        <td class="px-6 py-3.5 font-bold text-[#0064D2]">
                            <div class="flex items-center gap-3">
                                <img src="{{ \App\Models\Artis::photoUrlByName($r->NamaArtis) }}"
                                     alt="{{ $r->NamaArtis }}"
                                     class="w-10 h-10 rounded-full object-cover border border-slate-200 shadow-xs shrink-0 bg-slate-100">
                                <span>{{ $r->NamaArtis }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-medium">{{ $r->Genre }}</span>
                            <span class="text-slate-400 ml-1">{{ $r->NegaraAsal }}</span>
                        </td>
                        <td class="px-6 py-3.5 text-xs font-medium text-slate-700">{{ $r->NamaPanggung }}</td>
                        <td class="px-6 py-3.5 text-xs text-slate-600 whitespace-nowrap font-medium">
                            <i class="bi bi-clock text-[#0064D2] mr-1"></i>
                            {{ \Carbon\Carbon::parse($r->JamMulai)->format('d M Y, H:i') }} — {{ \Carbon\Carbon::parse($r->JamSelesai)->format('H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada jadwal rundown.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- Katalog Merchandise Resmi --}}
<section class="nexora-card p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#6941C6]">Official Store</span>
            <h2 class="font-display font-bold text-lg text-[#0B1437]">Katalog Merchandise Resmi</h2>
            <p class="text-xs text-slate-500">Pre-order online dan ambil langsung di booth venue konser</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="relative w-full sm:w-64">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="searchMerchInput" onkeyup="filterMerch()"
                       placeholder="Cari merchandise atau konser..."
                       class="w-full rounded-xl border border-slate-200 bg-[#F7F9FC] pl-8 pr-3 py-2 text-xs focus:ring-2 focus:ring-[#0064D2] focus:bg-white focus:outline-none">
            </div>
            @if(!$auth)
                <a href="{{ route('login') }}" class="text-xs font-bold text-[#0064D2] hover:underline whitespace-nowrap">Login Pre-Order →</a>
            @else
                <a href="{{ route('penonton.index', ['tab' => 'merch']) }}" class="text-xs font-bold text-[#0064D2] hover:underline whitespace-nowrap">Pesan Merch →</a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($merchList as $m)
            @php
                $itemLower = strtolower((string)$m->NamaItem);
                $merchImg = (str_contains($itemLower, 'totebag') || str_contains($itemLower, 'tas'))
                    ? asset('images/merch-totebag.jpg')
                    : asset('images/merch-tshirt.jpg');
            @endphp
            <div class="merch-card rounded-2xl border border-slate-200/80 bg-[#F7F9FC] hover:bg-white hover:shadow-md transition overflow-hidden flex flex-col justify-between"
                 data-search="{{ strtolower($m->NamaItem . ' ' . ($m->konser->NamaKonser ?? '')) }}">
                <div class="h-40 bg-slate-100 overflow-hidden">
                    <img src="{{ $merchImg }}" alt="{{ $m->NamaItem }}" class="w-full h-full object-cover">
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-[11px] font-bold text-[#0064D2] bg-[#EEF5FF] px-2.5 py-0.5 rounded-full">
                            {{ $m->konser->NamaKonser ?? '-' }}
                        </span>
                        <span class="text-[11px] font-semibold text-slate-500">Sisa {{ $m->sisa_stok }}</span>
                    </div>
                    <h3 class="font-display font-bold text-[#0B1437] text-base">{{ $m->NamaItem }}</h3>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200/70 flex items-center justify-between">
                    <span class="font-display font-extrabold text-[#0064D2] text-base">Rp {{ number_format((float)$m->Harga, 0, ',', '.') }}</span>
                    @if($auth)
                        <a href="{{ route('penonton.index', ['tab' => 'merch']) }}" class="px-3 py-1.5 rounded-lg bg-[#0064D2] hover:bg-[#004B9F] text-white text-xs font-bold transition">
                            Pre-Order
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg bg-slate-200 hover:bg-[#0064D2] text-slate-700 hover:text-white text-xs font-bold transition">
                            Masuk
                        </a>
                    @endif
                </div>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-500 col-span-3 text-center py-6">Belum ada katalog merchandise.</p>
        @endforelse
    </div>
</section>

<script>
    function filterHeroAll() {
        const q = document.getElementById('heroQuickSearch').value.toLowerCase().trim();
        document.querySelectorAll('.home-konser-card').forEach(el => {
            el.style.display = (el.getAttribute('data-search') || '').includes(q) ? '' : 'none';
        });
    }
    function filterRundown() {
        const q = document.getElementById('searchRundownInput').value.toLowerCase().trim();
        document.querySelectorAll('.rundown-row').forEach(row => {
            row.style.display = (row.getAttribute('data-search') || '').includes(q) ? '' : 'none';
        });
    }
    function filterMerch() {
        const q = document.getElementById('searchMerchInput').value.toLowerCase().trim();
        document.querySelectorAll('.merch-card').forEach(card => {
            card.style.display = (card.getAttribute('data-search') || '').includes(q) ? '' : 'none';
        });
    }
</script>
@endsection
