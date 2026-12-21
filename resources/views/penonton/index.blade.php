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
        'tiket_saya' => ['label' => '2. Tiket & Merch Saya (' . ($myTickets->count() + $myMerchOrders->count()) . ')', 'icon' => 'bi-qr-code'],
        'tiket' => ['label' => '3. Pesan Tiket', 'icon' => 'bi-ticket-perforated'],
        'merch' => ['label' => '4. Merchandise', 'icon' => 'bi-bag-heart'],
        'voting' => ['label' => '5. Fan Voting', 'icon' => 'bi-bar-chart-fill'],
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
                            <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 flex items-center gap-3">
                                <img src="{{ \App\Models\Artis::photoUrlByName($r->artis->NamaArtis ?? '') }}"
                                     alt="{{ $r->artis->NamaArtis ?? 'Artis' }}"
                                     class="w-11 h-11 rounded-full object-cover border border-slate-200 shrink-0 bg-white">
                                <div class="min-w-0">
                                    <p class="font-semibold text-sm text-slate-900 truncate">{{ $r->artis->NamaArtis ?? 'Artis #' . $r->ArtisID }}</p>
                                    <p class="text-xs text-slate-500">{{ $r->NamaPanggung }} • {{ \Carbon\Carbon::parse($r->JamMulai)->format('d M Y, H:i') }} - {{ \Carbon\Carbon::parse($r->JamSelesai)->format('H:i') }}</p>
                                    @if($r->artis)
                                        <p class="text-[11px] text-indigo-600 mt-0.5">{{ $r->artis->Genre }} ({{ $r->artis->NegaraAsal }})</p>
                                    @endif
                                </div>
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
                            <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between gap-2 min-h-[76px]">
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
                                <p class="text-[11px] text-amber-700 mt-1.5">{{ \Carbon\Carbon::parse($ann->WaktuPublikasi)->format('d M Y, H:i') }} • Oleh: {{ $ann->creator->NamaLengkap ?? 'Admin' }}</p>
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
@php
    $konserPreviewMap = $konsers->keyBy('KonserID')->map(function ($k) {
        return [
            'id' => $k->KonserID,
            'nama' => $k->NamaKonser,
            'lokasi' => $k->LokasiVenue,
            'tanggal' => $k->TanggalKonser,
            'status' => $k->StatusKonser,
            'kategoris' => $k->kategoriTiket->map(fn ($kat) => [
                'id' => $kat->KategoriID,
                'nama' => $kat->NamaKategori,
                'harga' => number_format((float) $kat->Harga, 0, ',', '.'),
                'sisa' => $kat->sisa_kuota,
            ])->values(),
            'artis' => $k->rundowns->map(fn ($r) => [
                'nama' => $r->artis->NamaArtis ?? 'Artis',
                'genre' => $r->artis->Genre ?? '-',
                'foto' => \App\Models\Artis::photoUrlByName($r->artis->NamaArtis ?? ''),
                'panggung' => $r->NamaPanggung,
                'jam' => \Carbon\Carbon::parse($r->JamMulai)->format('d M Y, H:i') . ' - ' . \Carbon\Carbon::parse($r->JamSelesai)->format('H:i'),
            ])->values(),
        ];
    });
    $initialKat = $kategoriList->firstWhere('KategoriID', $selectedKategoriId ?: ($kategoriList->first()?->KategoriID ?? 0));
    $initialKonserId = $initialKat?->KonserID ?? ($konsers->first()?->KonserID ?? 0);
@endphp
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 h-fit">
        <h2 class="text-lg font-bold text-slate-900 mb-1">Pesan Tiket Konser</h2>
        <p class="text-xs text-slate-500 mb-4">Menjalankan <code>EXEC SP_TambahPemesanan</code></p>
        <form action="{{ route('penonton.pesan-tiket') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="UserID" value="{{ $selectedUserId }}">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Konser</label>
                <select id="konserSelect" onchange="onKonserChange(this.value)"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach($konsers as $k)
                        @php $isClosed = in_array(strtoupper((string)$k->StatusKonser), ['COMPLETED', 'CANCELLED'], true); @endphp
                        <option value="{{ $k->KonserID }}" {{ (int)$initialKonserId === (int)$k->KonserID ? 'selected' : '' }} {{ $isClosed ? 'disabled' : '' }}>
                            {{ $k->NamaKonser }} ({{ $k->TanggalKonser }}){{ $isClosed ? ' - ' . $k->StatusKonser . ' (Ditutup)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori Tiket</label>
                <select id="kategoriSelect" name="KategoriID" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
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
        <div class="relative h-48 bg-slate-900 overflow-hidden">
            <img src="{{ asset('images/concert-banner.jpg') }}" alt="Preview Konser" class="w-full h-full object-cover opacity-85">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/95 via-slate-900/40 to-transparent"></div>
            <span id="previewStatus" class="absolute top-4 right-4 px-3 py-1 rounded-full text-xs font-bold bg-indigo-600 text-white"></span>
            <div class="absolute bottom-4 left-5 right-5 text-white">
                <p class="text-[11px] uppercase tracking-wider text-indigo-300 font-semibold">Preview Konser Dipilih</p>
                <h2 id="previewNama" class="text-xl sm:text-2xl font-bold leading-tight mt-0.5"></h2>
                <p id="previewMeta" class="text-xs text-slate-200 mt-1"></p>
            </div>
        </div>
        <div class="p-6 space-y-6">
            <div>
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3">Lineup Artis yang Tampil</h3>
                <div id="previewArtisList" class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-44 overflow-y-auto pr-1"></div>
            </div>
            <div class="pt-5 border-t border-slate-100">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3">Rundown / Jadwal Konser</h3>
                <div id="previewRundownList" class="space-y-2 max-h-48 overflow-y-auto pr-1"></div>
            </div>
        </div>
    </div>
</div>

<script>
    const konserPreviewData = @json($konserPreviewMap);
    const initialSelectedKategoriId = {{ (int) ($selectedKategoriId ?: ($initialKat?->KategoriID ?? 0)) }};

    function populateKategoriOptions(konserId, preferredKategoriId = null) {
        const k = konserPreviewData[konserId];
        const select = document.getElementById('kategoriSelect');
        select.innerHTML = '';
        if (!k || !k.kategoris || k.kategoris.length === 0) {
            select.innerHTML = '<option value="">-- Belum ada kategori tiket --</option>';
            return;
        }
        k.kategoris.forEach(kat => {
            const opt = document.createElement('option');
            opt.value = kat.id;
            opt.textContent = `${kat.nama} (Rp ${kat.harga} | Sisa: ${kat.sisa})`;
            if (preferredKategoriId && Number(preferredKategoriId) === Number(kat.id)) {
                opt.selected = true;
            }
            select.appendChild(opt);
        });
    }

    function renderKonserPreview(konserId) {
        const k = konserPreviewData[konserId];
        if (!k) return;
        document.getElementById('previewNama').textContent = k.nama;
        document.getElementById('previewMeta').textContent = k.lokasi + ' • ' + k.tanggal;
        document.getElementById('previewStatus').textContent = k.status;

        const artisContainer = document.getElementById('previewArtisList');
        const rundownContainer = document.getElementById('previewRundownList');

        if (!k.artis || k.artis.length === 0) {
            artisContainer.innerHTML = '<p class="text-xs text-slate-400 col-span-2">Belum ada artis untuk konser ini.</p>';
            rundownContainer.innerHTML = '<p class="text-xs text-slate-400">Belum ada jadwal rundown untuk konser ini.</p>';
            return;
        }

        artisContainer.innerHTML = k.artis.map(a => `
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center gap-3">
                <img src="${a.foto}" alt="${a.nama}" class="w-11 h-11 rounded-full object-cover border border-slate-200 shrink-0 bg-white">
                <div class="min-w-0">
                    <p class="font-bold text-sm text-slate-900 truncate">${a.nama}</p>
                    <p class="text-[11px] text-indigo-600 font-semibold truncate">${a.genre}</p>
                </div>
            </div>
        `).join('');

        rundownContainer.innerHTML = k.artis.map(a => `
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                <div>
                    <span class="font-bold text-slate-900">${a.nama}</span>
                    <span class="text-slate-400 mx-1">•</span>
                    <span class="text-indigo-600 font-semibold">${a.panggung}</span>
                </div>
                <span class="font-medium text-slate-600 whitespace-nowrap">${a.jam}</span>
            </div>
        `).join('');
    }

    function onKonserChange(konserId) {
        populateKategoriOptions(konserId);
        renderKonserPreview(konserId);
    }

    document.addEventListener('DOMContentLoaded', () => {
        populateKategoriOptions({{ $initialKonserId }}, initialSelectedKategoriId);
        renderKonserPreview({{ $initialKonserId }});
    });
</script>
@endif

@if($activeTab === 'tiket_saya')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 space-y-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Tiket Saya ({{ $myTickets->count() }})</h2>
                <p class="text-xs text-slate-500">Tunjukkan QR <code>KodeTiket</code> di pintu masuk venue saat check-in</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <select id="filterTiketKonser" onchange="filterMyTickets()" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs bg-white">
                    <option value="">Semua Konser</option>
                    @foreach($myTickets->pluck('kategori.konser.NamaKonser')->filter()->unique() as $nk)
                        <option value="{{ strtolower($nk) }}">{{ $nk }}</option>
                    @endforeach
                </select>
                <select id="filterTiketBayar" onchange="filterMyTickets()" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs bg-white">
                    <option value="">Semua Pembayaran</option>
                    <option value="LUNAS">LUNAS</option>
                    <option value="PENDING">PENDING</option>
                    <option value="DITOLAK">DITOLAK</option>
                </select>
                <select id="filterTiketStatus" onchange="filterMyTickets()" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs bg-white">
                    <option value="">Semua Status Tiket</option>
                    <option value="BELUM_TERPAKAI">BELUM_TERPAKAI</option>
                    <option value="TERPAKAI">TERPAKAI</option>
                </select>
            </div>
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
                    $tiketQrPayload = [
                        'type' => 'E-TICKET KONSER',
                        'kode' => $t->KodeTiket,
                        'title' => $t->kategori->konser->NamaKonser ?? '-',
                        'subtitle' => $t->kategori->NamaKategori ?? '-',
                        'meta' => ($t->pemesanan->StatusPembayaran ?? '-') . ' • ' . $t->StatusTiket,
                    ];
                @endphp
                <div class="my-ticket-item p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50"
                     data-konser="{{ strtolower($t->kategori->konser->NamaKonser ?? '') }}"
                     data-bayar="{{ $t->pemesanan->StatusPembayaran ?? '' }}"
                     data-status="{{ $t->StatusTiket }}">
                    <div class="flex items-center gap-3.5">
                        <div class="qr-code-box p-1.5 bg-white border border-slate-200 rounded-lg shrink-0" data-kode="{{ $t->KodeTiket }}"></div>
                        <div>
                            <p class="text-xs text-indigo-600 font-semibold">{{ $t->kategori->konser->NamaKonser ?? '-' }}</p>
                            <p class="font-bold text-slate-900">{{ $t->kategori->NamaKategori ?? '-' }} <span class="text-xs font-normal text-slate-500">(Order #{{ $t->PemesananID }})</span></p>
                            <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                <span class="font-mono text-xs bg-slate-100 border border-slate-200 px-2.5 py-1 rounded text-slate-800">{{ $t->KodeTiket }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $payBadge }}">{{ $t->pemesanan->StatusPembayaran ?? '-' }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $tktBadge }}">{{ $t->StatusTiket }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                                onclick='openQrTicketModal(@json($tiketQrPayload))'
                                class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg whitespace-nowrap">
                            Lihat QR
                        </button>
                        <button type="button" onclick="copyText('{{ $t->KodeTiket }}')"
                                class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg whitespace-nowrap">
                            Salin
                        </button>
                    </div>
                </div>
    @empty
        <div class="p-8 text-center text-sm text-slate-500">Anda belum memiliki tiket.</div>
    @endforelse
        </div>
    </div>
<div id="qrTicketModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 max-w-sm w-full overflow-hidden text-center">
        <div class="bg-gradient-to-r from-[#0064D2] to-[#0B1437] text-white px-6 py-4 flex items-center justify-between">
            <span id="qrModalType" class="text-xs font-bold tracking-wider uppercase text-[#FEDC00]">E-TICKET</span>
            <button type="button" onclick="closeQrTicketModal()" class="text-white/80 hover:text-white font-bold">✕</button>
        </div>
        <div class="p-6">
            <h3 id="qrModalTitle" class="font-bold text-lg text-slate-900"></h3>
            <p id="qrModalSubtitle" class="text-xs text-slate-500 mt-0.5"></p>
            <div id="qrModalBigBox" class="my-5 flex justify-center p-4 bg-slate-50 rounded-2xl border border-dashed border-slate-300"></div>
            <p id="qrModalKode" class="font-mono text-sm font-bold text-indigo-700 bg-indigo-50 px-3 py-1.5 rounded-lg inline-block"></p>
            <p id="qrModalMeta" class="text-xs font-semibold text-slate-600 mt-3"></p>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.qr-code-box').forEach(el => {
            const kode = el.getAttribute('data-kode');
            if (kode) {
                new QRCode(el, { text: kode, width: 56, height: 56, correctLevel: QRCode.CorrectLevel.M });
            }
        });
    });

    function filterMyTickets() {
        const k = document.getElementById('filterTiketKonser').value;
        const b = document.getElementById('filterTiketBayar').value;
        const s = document.getElementById('filterTiketStatus').value;
        document.querySelectorAll('.my-ticket-item').forEach(el => {
            const matchK = !k || el.dataset.konser === k;
            const matchB = !b || el.dataset.bayar === b;
            const matchS = !s || el.dataset.status === s;
            el.style.display = (matchK && matchB && matchS) ? '' : 'none';
        });
    }

    function openQrTicketModal(data) {
        document.getElementById('qrModalType').textContent = data.type;
        document.getElementById('qrModalTitle').textContent = data.title;
        document.getElementById('qrModalSubtitle').textContent = data.subtitle;
        document.getElementById('qrModalKode').textContent = data.kode;
        document.getElementById('qrModalMeta').textContent = data.meta;
        const box = document.getElementById('qrModalBigBox');
        box.innerHTML = '';
        new QRCode(box, { text: data.kode, width: 200, height: 200, correctLevel: QRCode.CorrectLevel.H });
        const m = document.getElementById('qrTicketModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }

    function closeQrTicketModal() {
        const m = document.getElementById('qrTicketModal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Merchandise Saya ({{ $myMerchOrders->count() }})</h2>
            <p class="text-xs text-slate-500">Tunjukkan <code>KodePickup</code> di booth venue konser saat pengambilan</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($myMerchOrders as $ord)
                @php
                    $merchQrPayload = [
                        'type' => 'PICKUP MERCHANDISE',
                        'kode' => $ord->KodePickup,
                        'title' => $ord->merchandise->NamaItem ?? 'Merchandise',
                        'subtitle' => 'Jumlah: ' . $ord->Jumlah . ' • Rp ' . number_format((float)$ord->TotalHarga, 0, ',', '.'),
                        'meta' => $ord->StatusPickup,
                    ];
                @endphp
                <div class="my-ticket-item p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50"
                     data-konser="{{ strtolower($t->kategori->konser->NamaKonser ?? '') }}"
                     data-bayar="{{ $t->pemesanan->StatusPembayaran ?? '' }}"
                     data-status="{{ $t->StatusTiket }}">
                    <div class="flex items-center gap-3.5">
                        <div class="qr-code-box p-1.5 bg-white border border-slate-200 rounded-lg shrink-0" data-kode="{{ $ord->KodePickup }}"></div>
                        <div>
                            <p class="font-bold text-slate-900">{{ $ord->merchandise->NamaItem ?? 'Merch #' . $ord->MerchID }} <span class="text-xs font-normal text-slate-500">x{{ $ord->Jumlah }}</span></p>
                            <p class="text-xs text-slate-500">Total: <strong>Rp {{ number_format((float)$ord->TotalHarga, 0, ',', '.') }}</strong> • {{ $ord->MetodeBayar }}</p>
                            <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                <span class="font-mono text-xs bg-indigo-50 border border-indigo-200 px-2.5 py-1 rounded text-indigo-900">{{ $ord->KodePickup }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">{{ $ord->StatusPickup }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                                onclick='openQrTicketModal(@json($merchQrPayload))'
                                class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg whitespace-nowrap">
                            Lihat QR
                        </button>
                        <button type="button" onclick="copyText('{{ $ord->KodePickup }}')"
                                class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg whitespace-nowrap">
                            Salin
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Anda belum memiliki pesanan merchandise.</div>
            @endforelse
        </div>
    </div>
</div>
@endif
@if($activeTab === 'merch')
@php
    $merchByKonser = $konsers->keyBy('KonserID')->map(function ($k) use ($merchList) {
        $items = $merchList->where('KonserID', $k->KonserID)->values()->map(function ($m) use ($k) {
            $itemLower = strtolower((string) $m->NamaItem);
            $img = (str_contains($itemLower, 'totebag') || str_contains($itemLower, 'tas'))
                ? asset('images/merch-totebag.jpg')
                : asset('images/merch-tshirt.jpg');
            return [
                'id' => $m->MerchID,
                'nama' => $m->NamaItem,
                'konser' => $k->NamaKonser,
                'harga' => number_format((float) $m->Harga, 0, ',', '.'),
                'sisa' => $m->sisa_stok,
                'stok' => $m->Stok,
                'img' => $img,
            ];
        });
        return [
            'id' => $k->KonserID,
            'nama' => $k->NamaKonser,
            'items' => $items,
        ];
    });
    $initialMerchKonserId = $merchList->first()?->KonserID ?? ($konsers->first()?->KonserID ?? 0);
@endphp
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 h-fit">
        <h2 class="text-lg font-bold text-slate-900 mb-1">Pesan Merchandise</h2>
        <p class="text-xs text-slate-500 mb-4">Menjalankan <code>EXEC SP_PesanMerchandise</code></p>
        <form action="{{ route('penonton.pesan-merch') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="UserID" value="{{ $selectedUserId }}">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Konser</label>
                <select id="merchKonserSelect" onchange="onMerchKonserChange(this.value)"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach($konsers as $k)
                        <option value="{{ $k->KonserID }}" {{ (int)$initialMerchKonserId === (int)$k->KonserID ? 'selected' : '' }}>
                            {{ $k->NamaKonser }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Item Merchandise</label>
                <select id="merchItemSelect" name="MerchID" required onchange="renderMerchPreview()"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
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

    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        <div class="h-64 bg-slate-100 overflow-hidden relative">
            <img id="merchPreviewImg" src="{{ asset('images/merch-tshirt.jpg') }}" alt="Preview Merchandise" class="w-full h-full object-cover">
            <span id="merchPreviewKonser" class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold bg-slate-900/80 text-white backdrop-blur-xs"></span>
        </div>
        <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Preview Merchandise Dipilih</p>
                <h2 id="merchPreviewNama" class="text-2xl font-bold text-slate-900 mt-1">-</h2>
                <p class="text-sm text-slate-500 mt-1">Pre-order online dan ambil langsung di booth merchandise pada hari konser menggunakan <code>KodePickup</code>.</p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-500">Harga Satuan</p>
                    <p id="merchPreviewHarga" class="text-2xl font-extrabold text-indigo-600">Rp 0</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-500">Ketersediaan</p>
                    <p id="merchPreviewStok" class="text-sm font-bold text-slate-800">-</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const merchDataByKonser = @json($merchByKonser);

    function onMerchKonserChange(konserId) {
        const k = merchDataByKonser[konserId];
        const select = document.getElementById('merchItemSelect');
        select.innerHTML = '';
        if (!k || !k.items || k.items.length === 0) {
            select.innerHTML = '<option value="">-- Belum ada merchandise untuk konser ini --</option>';
            renderMerchPreview();
            return;
        }
        k.items.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = `${item.nama} (Rp ${item.harga} | Sisa: ${item.sisa})`;
            select.appendChild(opt);
        });
        renderMerchPreview();
    }

    function renderMerchPreview() {
        const konserId = document.getElementById('merchKonserSelect').value;
        const merchId = document.getElementById('merchItemSelect').value;
        const k = merchDataByKonser[konserId];
        const item = k && k.items ? k.items.find(i => Number(i.id) === Number(merchId)) : null;

        if (!item) {
            document.getElementById('merchPreviewNama').textContent = 'Belum ada merchandise';
            document.getElementById('merchPreviewKonser').textContent = k ? k.nama : '-';
            document.getElementById('merchPreviewHarga').textContent = '-';
            document.getElementById('merchPreviewStok').textContent = '0 tersedia';
            return;
        }

        document.getElementById('merchPreviewImg').src = item.img;
        document.getElementById('merchPreviewNama').textContent = item.nama;
        document.getElementById('merchPreviewKonser').textContent = item.konser;
        document.getElementById('merchPreviewHarga').textContent = 'Rp ' + item.harga;
        document.getElementById('merchPreviewStok').textContent = `Sisa ${item.sisa} dari ${item.stok} stok`;
    }

    document.addEventListener('DOMContentLoaded', () => {
        onMerchKonserChange({{ $initialMerchKonserId }});
    });
</script>
@endif
@if($activeTab === 'voting')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @forelse($votings as $v)
        @php
            $userVote = $v->suara->firstWhere('UserID', $selectedUserId);
            $isClosed = now()->gt(\Carbon\Carbon::parse($v->BatasWaktu));
            $totalVotes = $v->suara->count();
            $counts = $v->suara->groupBy('PilihanOpsi')->map->count();
        @endphp
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-semibold text-indigo-600">{{ $v->konser->NamaKonser ?? '-' }}</p>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isClosed ? 'bg-slate-200 text-slate-700' : 'bg-emerald-100 text-emerald-700' }}">
                    {{ $isClosed ? 'DITUTUP' : 'AKTIF' }}
                </span>
            </div>
            <h2 class="text-lg font-bold text-slate-900 mt-0.5">{{ $v->JudulPolling }}</h2>
            <p class="text-xs text-slate-500 mb-4">Batas Waktu: {{ \Carbon\Carbon::parse($v->BatasWaktu)->format('d M Y, H:i') }} • Total Suara: {{ $totalVotes }}</p>

            @if($isClosed)
                <div class="space-y-2.5 bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <p class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Hasil Akhir Fan Voting</p>
                    @foreach($v->parsed_options as $opt)
                        @php
                            $c = (int) ($counts[$opt] ?? 0);
                            $pct = $totalVotes > 0 ? round(($c / $totalVotes) * 100, 1) : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="font-semibold text-slate-800">{{ $opt }}</span>
                                <span class="text-slate-600">{{ $c }} suara ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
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
            @endif
        </div>
    @empty
        <div class="col-span-2 bg-white p-8 rounded-xl border border-slate-200 text-center text-slate-500">Belum ada sesi Fan Voting.</div>
    @endforelse
</div>
@endif
@endsection
