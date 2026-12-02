@extends('layouts.app')

@section('title', 'Halaman Penonton')

@section('content')
@php
    $activeTab = request()->query('tab', 'event');
@endphp
<div class="mb-6 tiket-hero-bg text-white p-6 rounded-3xl shadow-lg flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[11px] font-bold bg-[#FEDC00] text-[#0B1437] mb-2">
            <i class="bi bi-ticket-perforated-fill"></i> Portal Penonton
        </span>
        <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-white">Halo, {{ $authUser['NamaLengkap'] }}!</h1>
        <p class="text-sm text-blue-100 mt-1">Jelajahi konser, pesan tiket resmi, beli merchandise, dan ikuti Fan Voting</p>
    </div>
    <div class="flex items-center gap-2.5 bg-white/15 backdrop-blur-md border border-white/20 px-4 py-2.5 rounded-2xl text-xs">
        <div class="w-8 h-8 rounded-full bg-[#FEDC00] text-[#0B1437] font-display font-bold flex items-center justify-center">
            {{ strtoupper(substr($authUser['NamaLengkap'], 0, 1)) }}
        </div>
        <div>
            <p class="font-bold text-white leading-tight">{{ $authUser['NamaLengkap'] }}</p>
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#FEDC00]">{{ $authUser['RoleUser'] }}</span>
        </div>
    </div>
</div>
<div class="flex flex-wrap gap-2 mb-6">
    @foreach([
        'event' => ['label' => '1. Event, Rundown & Venue', 'icon' => 'bi-calendar-event'],
        'tiket' => ['label' => '2. Pesan Tiket & Tiket Saya', 'icon' => 'bi-ticket-perforated'],
        'merch' => ['label' => '3. Merchandise & Pickup', 'icon' => 'bi-bag-heart'],
        'voting' => ['label' => '4. Fan Voting', 'icon' => 'bi-bar-chart-fill'],
    ] as $key => $item)
        <a href="{{ route('penonton.index', ['user_id' => $selectedUserId, 'tab' => $key]) }}"
           class="px-4 py-2.5 rounded-full text-xs sm:text-sm font-bold transition inline-flex items-center gap-1.5 {{ $activeTab === $key ? 'bg-[#0064D2] text-white shadow-md shadow-blue-600/20' : 'bg-white text-slate-600 border border-slate-200 hover:bg-[#EEF5FF] hover:text-[#0064D2]' }}">
            <i class="bi {{ $item['icon'] }}"></i> {{ $item['label'] }}
        </a>
    @endforeach
</div>
@if($activeTab === 'event')
<div class="space-y-6">
    @forelse($konsers as $k)
        <div class="nexora-card overflow-hidden">
            <div class="bg-gradient-to-r from-[#0064D2] via-[#155EEF] to-[#0B1437] text-white p-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#FEDC00] text-[#0B1437]">{{ $k->StatusKonser }}</span>
                    <h2 class="font-display text-xl font-extrabold text-white mt-2">{{ $k->NamaKonser }}</h2>
                    <p class="text-sm text-blue-100 mt-1"><i class="bi bi-geo-alt-fill text-[#FEDC00] mr-1"></i>{{ $k->LokasiVenue }} • {{ $k->TanggalKonser }} • Kapasitas {{ number_format($k->KapasitasTotal) }}</p>
                </div>
                <a href="{{ route('penonton.index', ['user_id' => $selectedUserId, 'tab' => 'tiket', 'konser_id' => $k->KonserID]) }}"
                   class="px-5 py-2.5 bg-white text-[#0064D2] font-bold text-sm rounded-xl hover:bg-[#EEF5FF] shadow-sm transition">
                    Beli Tiket <i class="bi bi-arrow-right ml-1"></i>
                </a>
            </div>

            <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm mb-3 uppercase tracking-wider">Rundown Artis</h3>
                    <div class="space-y-2.5">
                        @forelse($k->rundowns as $r)
                            <div class="p-3 rounded-lg bg-slate-50 border border-slate-100">
                                <p class="font-semibold text-sm text-slate-900">{{ $r->artis->NamaArtis ?? 'Artis #' . $r->ArtisID }}</p>
                                <p class="text-xs text-slate-500">{{ $r->NamaPanggung }} • {{ \Carbon\Carbon::parse($r->JamMulai)->format('d M Y, H:i') }} - {{ \Carbon\Carbon::parse($r->JamSelesai)->format('H:i') }}</p>
                                @if($r->artis)
                                    <p class="text-[11px] text-indigo-600 mt-0.5">{{ $r->artis->Genre }} ({{ $r->artis->NegaraAsal }})</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">Belum ada jadwal rundown.</p>
                        @endforelse
                    </div>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-sm mb-3 uppercase tracking-wider">Titik Lokasi &amp; Kepadatan</h3>
                    <div class="space-y-2.5">
                        @forelse($k->titikLokasi as $loc)
                            @php
                                $crowdClass = match(strtoupper((string)$loc->StatusKepadatan)) {
                                    'PADAT', 'PENUH' => 'bg-rose-100 text-rose-800',
                                    'SEDANG', 'RAMAI' => 'bg-amber-100 text-amber-800',
                                    default => 'bg-emerald-100 text-emerald-800',
                                };
                            @endphp
                            <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between gap-2">
                                <div>
                                    <p class="font-semibold text-sm text-slate-900">{{ $loc->NamaTitik }}</p>
                                    <p class="text-xs text-slate-500">{{ $loc->KategoriLokasi }} • {{ $loc->KoordinatPeta }}</p>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $crowdClass }}">
                                    {{ $loc->StatusKepadatan }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">Belum ada titik lokasi.</p>
                        @endforelse
                    </div>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-sm mb-3 uppercase tracking-wider">Pengumuman Venue</h3>
                    <div class="space-y-2.5">
                        @forelse($k->pengumuman as $ann)
                            <div class="p-3 rounded-lg bg-amber-50/70 border border-amber-200/70">
                                <p class="font-semibold text-sm text-amber-950">{{ $ann->Judul }}</p>
                                <p class="text-xs text-amber-900 mt-1">{{ $ann->IsiPengumuman }}</p>
                                <p class="text-[11px] text-amber-700 mt-1.5">{{ $ann->WaktuPublikasi }} • Oleh: {{ $ann->creator->NamaLengkap ?? 'Admin' }}</p>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">Belum ada pengumuman.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white p-8 rounded-xl border border-slate-200 text-center text-slate-500">Belum ada data konser.</div>
    @endforelse
</div>
@endif
@if($activeTab === 'tiket')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 h-fit">
        <h2 class="text-lg font-bold text-slate-900 mb-1">Pesan Tiket Konser</h2>
        <p class="text-xs text-slate-500 mb-4">Menjalankan <code>EXEC SP_TambahPemesanan</code></p>
        <form action="{{ route('penonton.pesan-tiket') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="UserID" value="{{ $selectedUserId }}">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori Tiket</label>
                <select name="KategoriID" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->KategoriID }}" {{ ($selectedKategoriId ?? 0) === (int)$kat->KategoriID ? 'selected' : '' }}>
                            {{ $kat->konser->NamaKonser ?? '-' }} — {{ $kat->NamaKategori }} (Rp {{ number_format((float)$kat->Harga, 0, ',', '.') }} | Sisa: {{ $kat->sisa_kuota }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah Tiket</label>
                <input type="number" name="Jumlah" min="1" max="20" value="1" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Metode Pembayaran</label>
                <select name="MetodeBayar" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="QRIS">QRIS</option>
                    <option value="TRANSFER_BANK">TRANSFER_BANK</option>
                    <option value="EWALLET">EWALLET</option>
                    <option value="VIRTUAL_ACCOUNT">VIRTUAL_ACCOUNT</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-lg text-sm shadow">
                Pesan Tiket Sekarang
            </button>
        </form>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Tiket Saya ({{ $myTickets->count() }})</h2>
            <p class="text-xs text-slate-500">Klik tombol salin untuk menyalin <code>KodeTiket</code> ke Gate Check-In</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($myTickets as $t)
                @php
                    $payBadge = match($t->pemesanan->StatusPembayaran ?? '') {
                        'LUNAS' => 'bg-emerald-100 text-emerald-800',
                        'DITOLAK' => 'bg-rose-100 text-rose-800',
                        default => 'bg-amber-100 text-amber-800',
                    };
                    $tktBadge = $t->StatusTiket === 'TERPAKAI' ? 'bg-slate-200 text-slate-700' : 'bg-indigo-100 text-indigo-800';
                @endphp
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50">
                    <div>
                        <p class="text-xs text-indigo-600 font-semibold">{{ $t->kategori->konser->NamaKonser ?? '-' }}</p>
                        <p class="font-bold text-slate-900">{{ $t->kategori->NamaKategori ?? '-' }} <span class="text-xs font-normal text-slate-500">(Order #{{ $t->PemesananID }})</span></p>
                        <div class="flex flex-wrap items-center gap-2 mt-1.5">
                            <span class="font-mono text-xs bg-slate-100 border border-slate-200 px-2.5 py-1 rounded text-slate-800">{{ $t->KodeTiket }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $payBadge }}">{{ $t->pemesanan->StatusPembayaran ?? '-' }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $tktBadge }}">{{ $t->StatusTiket }}</span>
                        </div>
                    </div>
                    <button type="button" onclick="copyText('{{ $t->KodeTiket }}')"
                            class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg whitespace-nowrap">
                        Salin Kode
                    </button>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">User ini belum memiliki tiket.</div>
            @endforelse
        </div>
    </div>
</div>
@endif
@if($activeTab === 'merch')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 h-fit">
        <h2 class="text-lg font-bold text-slate-900 mb-1">Pesan Merchandise</h2>
        <p class="text-xs text-slate-500 mb-4">Menjalankan <code>EXEC SP_PesanMerchandise</code></p>
        <form action="{{ route('penonton.pesan-merch') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="UserID" value="{{ $selectedUserId }}">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Item Merchandise</label>
                <select name="MerchID" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach($merchList as $m)
                        <option value="{{ $m->MerchID }}">
                            {{ $m->NamaItem }} — {{ $m->konser->NamaKonser ?? '-' }} (Rp {{ number_format((float)$m->Harga, 0, ',', '.') }} | Sisa: {{ $m->sisa_stok }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah</label>
                <input type="number" name="Jumlah" min="1" max="20" value="1" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Metode Bayar</label>
                <select name="MetodeBayar" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="QRIS">QRIS</option>
                    <option value="EWALLET">EWALLET</option>
                    <option value="TRANSFER_BANK">TRANSFER_BANK</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-lg text-sm shadow">
                Pesan Merchandise
            </button>
        </form>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Order Merchandise Saya ({{ $myMerchOrders->count() }})</h2>
            <p class="text-xs text-slate-500">Tunjukkan <code>KodePickup</code> di booth venue konser saat pengambilan</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($myMerchOrders as $ord)
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50">
                    <div>
                        <p class="font-bold text-slate-900">{{ $ord->merchandise->NamaItem ?? 'Merch #' . $ord->MerchID }} <span class="text-xs font-normal text-slate-500">x{{ $ord->Jumlah }}</span></p>
                        <p class="text-xs text-slate-500">Total: <strong>Rp {{ number_format((float)$ord->TotalHarga, 0, ',', '.') }}</strong> • {{ $ord->MetodeBayar }}</p>
                        <div class="flex flex-wrap items-center gap-2 mt-1.5">
                            <span class="font-mono text-xs bg-indigo-50 border border-indigo-200 px-2.5 py-1 rounded text-indigo-900">{{ $ord->KodePickup }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">{{ $ord->StatusPickup }}</span>
                        </div>
                    </div>
                    <button type="button" onclick="copyText('{{ $ord->KodePickup }}')"
                            class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg whitespace-nowrap">
                        Salin Pickup
                    </button>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Belum ada pesanan merchandise untuk user ini.</div>
            @endforelse
        </div>
    </div>
</div>
@endif
@if($activeTab === 'voting')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @forelse($votings as $v)
        @php
            $userVote = $v->suara->firstWhere('UserID', $selectedUserId);
        @endphp
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <p class="text-xs font-semibold text-indigo-600">{{ $v->konser->NamaKonser ?? '-' }}</p>
            <h2 class="text-lg font-bold text-slate-900 mt-0.5">{{ $v->JudulPolling }}</h2>
            <p class="text-xs text-slate-500 mb-4">Batas Waktu: {{ $v->BatasWaktu }} • Total Suara: {{ $v->suara->count() }}</p>

            @if($userVote)
                <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 mb-4">
                    User ini sudah memberikan suara untuk: <strong>{{ $userVote->PilihanOpsi }}</strong>
                </div>
            @endif

            <form action="{{ route('penonton.voting') }}" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="VotingID" value="{{ $v->VotingID }}">
                <input type="hidden" name="UserID" value="{{ $selectedUserId }}">
                <div class="space-y-2">
                    @foreach($v->parsed_options as $opt)
                        <label class="flex items-center gap-3 p-3 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer">
                            <input type="radio" name="PilihanOpsi" value="{{ $opt }}" required class="text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm font-medium text-slate-800">{{ $opt }}</span>
                        </label>
                    @endforeach
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm shadow">
                    Kirim Suara (SP_SubmitVoting)
                </button>
            </form>
        </div>
    @empty
        <div class="col-span-2 bg-white p-8 rounded-xl border border-slate-200 text-center text-slate-500">Belum ada sesi Fan Voting.</div>
    @endforelse
</div>
@endif
@endsection
