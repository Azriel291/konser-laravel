@extends('layouts.dasher')

@section('title', 'Dashboard Ringkasan')

@section('content')
@php $auth = session('auth_user'); @endphp
<div class="dasher-gradient-banner rounded-2xl p-6 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Halo, {{ $auth['NamaLengkap'] ?? 'Admin' }}!</h1>
        <p class="text-sm text-slate-600 mt-1">Pantau penjualan tiket, okupansi venue, dan statistik real-time dari <code>DB_KonserMusik</code>.</p>
    </div>
    <div class="flex flex-nowrap items-center gap-2 shrink-0 sm:ml-auto">
        <a href="{{ route('penonton.index') }}" class="px-4 py-2.5 bg-[#0064D2] hover:bg-[#004B9F] text-white text-xs sm:text-sm font-bold rounded-xl shadow-sm transition whitespace-nowrap">
            <i class="bi bi-plus-lg mr-1"></i>Pesan Tiket / Merch
        </a>
        <a href="{{ route('admin.index') }}" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-bold rounded-xl shadow-sm transition whitespace-nowrap">
            <i class="bi bi-patch-check mr-1"></i>Verifikasi &amp; Gate
        </a>
    </div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Konser</p>
        <p class="text-3xl font-bold text-slate-900 mt-1">{{ $totalKonser }}</p>
        <p class="text-xs text-slate-500 mt-2">Event terdaftar di database</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tiket Terjual / Sisa Kuota</p>
        <p class="text-3xl font-bold text-indigo-600 mt-1">{{ number_format($totalTerjual) }} <span class="text-base font-normal text-slate-400">/ {{ number_format($sisaKuota) }}</span></p>
        <p class="text-xs text-slate-500 mt-2">Total kuota: {{ number_format($totalKuota) }} • Check-in: {{ $tiketTerpakai }}/{{ $totalTiket }}</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pendapatan LUNAS</p>
        <p class="text-2xl font-bold text-emerald-600 mt-1">Rp {{ number_format($pendapatanLunas, 0, ',', '.') }}</p>
        <p class="text-xs text-slate-500 mt-2">{{ $transaksiLunas }} Lunas • <span class="text-amber-600 font-semibold">{{ $transaksiPending }} Pending</span></p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Stok Merchandise</p>
        <p class="text-3xl font-bold text-slate-900 mt-1">{{ number_format($sisaStokMerch) }} <span class="text-sm font-normal text-slate-400">tersedia</span></p>
        <p class="text-xs text-slate-500 mt-2">Terpesan: {{ number_format($totalTerpesanMerch) }} dari {{ number_format($totalStokMerch) }} stok</p>
    </div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-slate-900">Daftar Konser &amp; Okupansi Tiket</h2>
            <div class="flex flex-wrap items-center gap-2">
                <input type="text" id="searchDashKonser" onkeyup="filterDashKonser()" placeholder="Cari konser..."
                       class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs w-36 focus:ring-2 focus:ring-indigo-500">
                <select id="sortDashKonser" onchange="filterDashKonser()" class="rounded-lg border border-slate-200 px-2 py-1 text-xs bg-white">
                    <option value="default">Urut: Tanggal</option>
                    <option value="nama">Nama (A-Z)</option>
                    <option value="okupansi">Okupansi Tertinggi</option>
                </select>
                <a href="{{ route('master.index', ['entity' => 'konser']) }}" class="text-xs text-indigo-600 hover:underline">Kelola →</a>
            </div>
        </div>
        <div id="dashKonserList" class="divide-y divide-slate-100 max-h-[420px] overflow-y-auto">
            @forelse($konserList as $konser)
                @php
                    $kKuota = $konser->kategoriTiket->sum('Kuota');
                    $kTerjual = $konser->kategoriTiket->sum('Terjual');
                    $kSisa = max(0, $kKuota - $kTerjual);
                    $kPendapatan = $konser->kategoriTiket->sum(fn($kt) => (float)$kt->Terjual * (float)$kt->Harga);
                    $pct = $kKuota > 0 ? min(100, round(($kTerjual / $kKuota) * 100, 1)) : 0;

                    $mStok = $konser->merchandise->sum('Stok');
                    $mTerpesan = $konser->merchandise->sum('Terpesan');
                    $mSisa = max(0, $mStok - $mTerpesan);
                    $mPendapatan = $konser->merchandise->sum(fn($m) => (float)$m->Terpesan * (float)$m->Harga);
                    $mPct = $mStok > 0 ? min(100, round(($mTerpesan / $mStok) * 100, 1)) : 0;

                    $rincianKonser = [
                        'nama' => $konser->NamaKonser,
                        'lokasi' => $konser->LokasiVenue . ' • ' . $konser->TanggalKonser,
                        'status' => $konser->StatusKonser,
                        'total_terjual' => number_format($kTerjual),
                        'total_sisa' => number_format($kSisa),
                        'total_pendapatan' => number_format($kPendapatan, 0, ',', '.'),
                        'kategoris' => $konser->kategoriTiket->map(fn($kt) => [
                            'nama' => $kt->NamaKategori,
                            'terjual' => (int)$kt->Terjual,
                            'kuota' => (int)$kt->Kuota,
                            'sisa' => max(0, (int)$kt->Kuota - (int)$kt->Terjual),
                            'pendapatan' => number_format((float)$kt->Terjual * (float)$kt->Harga, 0, ',', '.'),
                        ])->values(),
                        'merch_terpesan' => number_format($mTerpesan),
                        'merch_sisa' => number_format($mSisa),
                        'merch_pendapatan' => number_format($mPendapatan, 0, ',', '.'),
                        'merchs' => $konser->merchandise->map(fn($m) => [
                            'nama' => $m->NamaItem,
                            'terjual' => (int)$m->Terpesan,
                            'kuota' => (int)$m->Stok,
                            'sisa' => max(0, (int)$m->Stok - (int)$m->Terpesan),
                            'pendapatan' => number_format((float)$m->Terpesan * (float)$m->Harga, 0, ',', '.'),
                        ])->values(),
                    ];
                @endphp
                <div class="dash-konser-item p-5"
                     data-nama="{{ strtolower($konser->NamaKonser) }}"
                     data-okupansi="{{ $pct }}"
                     data-search="{{ strtolower($konser->NamaKonser . ' ' . $konser->LokasiVenue . ' ' . $konser->StatusKonser) }}">
                    <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                        <div>
                            <h3 class="font-bold text-slate-900">{{ $konser->NamaKonser }}</h3>
                            <p class="text-xs text-slate-500">{{ $konser->LokasiVenue }} • {{ $konser->TanggalKonser }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick='openKonserRincianModal(@json($rincianKonser))'
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700">
                                Rincian
                            </button>
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100">
                                {{ $konser->StatusKonser }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-xs text-slate-600 mb-1">
                        <span>Terjual: <strong>{{ number_format($kTerjual) }}</strong> / Kuota Kategori: {{ number_format($kKuota) }} (Kapasitas Venue: {{ number_format($konser->KapasitasTotal) }})</span>
                        <span class="font-semibold">{{ $pct }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                        <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                    @if($konser->merchandise->isNotEmpty())
                        <div class="flex items-center justify-between text-xs text-slate-600 mt-3 mb-1">
                            <span>Merchandise Terpesan: <strong>{{ number_format($mTerpesan) }}</strong> / Stok: {{ number_format($mStok) }} (Sisa: {{ number_format($mSisa) }})</span>
                            <span class="font-semibold">{{ $mPct }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $mPct }}%"></div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-6 text-center text-sm text-slate-500">Belum ada data konser.</div>
            @endforelse
        </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Hasil Fan Voting</h2>
            <button type="button" onclick="openAllVotingModal()" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat Semua →</button>
        </div>
        <div class="p-5 space-y-5 max-h-[420px] overflow-y-auto">
            @forelse($votings as $v)
                <div class="border border-slate-100 rounded-lg p-3.5 bg-slate-50">
                    <p class="text-xs text-indigo-600 font-semibold">{{ $v->konser->NamaKonser ?? '-' }}</p>
                    <h3 class="font-semibold text-sm text-slate-900 mt-0.5">{{ $v->JudulPolling }}</h3>
                    <p class="text-[11px] text-slate-500 mb-3">Total suara: {{ $v->total_votes }} • Batas: {{ \Carbon\Carbon::parse($v->BatasWaktu)->format('d M Y, H:i') }}</p>
                    <div class="space-y-2">
                        @foreach($v->results as $r)
                            <div>
                                <div class="flex justify-between text-xs mb-0.5">
                                    <span class="text-slate-700 font-medium">{{ $r['opsi'] }}</span>
                                    <span class="text-slate-500">{{ $r['jumlah'] }} ({{ $r['persen'] }}%)</span>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-1.5">
                                    <div class="bg-emerald-500 h-1.5 rounded-full" style="width: {{ $r['persen'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 text-center">Belum ada sesi voting.</p>
            @endforelse
        </div>
    </div>
</div>
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="font-semibold text-slate-900">Transaksi Pemesanan Terbaru</h2>
        <a href="{{ route('admin.index') }}" class="text-xs text-indigo-600 hover:underline">Verifikasi Pembayaran →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Penonton</th>
                    <th class="px-4 py-3">Metode</th>
                    <th class="px-4 py-3">Total Bayar</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Jumlah Tiket</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentOrders as $order)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-xs">#{{ $order->PemesananID }}</td>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $order->user->NamaLengkap ?? 'User #' . $order->UserID }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $order->MetodeBayar }}</td>
                        <td class="px-4 py-3 font-semibold">Rp {{ number_format((float)$order->TotalBayar, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            @php
                                $badge = match($order->StatusPembayaran) {
                                    'LUNAS' => 'bg-emerald-100 text-emerald-800',
                                    'DITOLAK' => 'bg-rose-100 text-rose-800',
                                    default => 'bg-amber-100 text-amber-800',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                                {{ $order->StatusPembayaran }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $order->tikets->count() }} tiket</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada transaksi pemesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="konserRincianModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-lg w-full p-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 id="krNama" class="font-bold text-lg text-slate-900"></h3>
                <p id="krLokasi" class="text-xs text-slate-500"></p>
            </div>
            <button type="button" onclick="closeKonserRincianModal()" class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
        </div>
        <div class="grid grid-cols-3 gap-3 mb-4 text-center">
            <div class="bg-indigo-50 p-3 rounded-xl"><span class="text-[11px] text-indigo-600 block">Terjual</span><strong id="krTerjual" class="text-base text-indigo-900"></strong></div>
            <div class="bg-slate-50 p-3 rounded-xl"><span class="text-[11px] text-slate-500 block">Tidak Terjual</span><strong id="krSisa" class="text-base text-slate-800"></strong></div>
            <div class="bg-emerald-50 p-3 rounded-xl"><span class="text-[11px] text-emerald-600 block">Total Didapat</span><strong id="krPendapatan" class="text-sm text-emerald-800"></strong></div>
        </div>
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Rincian Tiket</p>
        <div id="krKategoriList" class="space-y-2 max-h-36 overflow-y-auto pr-1 text-xs mb-4"></div>
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Rincian Merchandise</p>
        <div class="grid grid-cols-3 gap-3 mb-3 text-center">
            <div class="bg-indigo-50 p-2.5 rounded-xl"><span class="text-[11px] text-indigo-600 block">Terpesan</span><strong id="krMerchTerpesan" class="text-base text-indigo-900"></strong></div>
            <div class="bg-slate-50 p-2.5 rounded-xl"><span class="text-[11px] text-slate-500 block">Tidak Terpesan</span><strong id="krMerchSisa" class="text-base text-slate-800"></strong></div>
            <div class="bg-emerald-50 p-2.5 rounded-xl"><span class="text-[11px] text-emerald-600 block">Total Didapat</span><strong id="krMerchPendapatan" class="text-sm text-emerald-800"></strong></div>
        </div>
        <div id="krMerchList" class="space-y-2 max-h-36 overflow-y-auto pr-1 text-xs"></div>
        <div class="mt-5 flex justify-end">
            <button type="button" onclick="closeKonserRincianModal()" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold">Tutup</button>
        </div>
    </div>
</div>

<div id="allVotingModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-4xl w-full p-6 max-h-[85vh] flex flex-col">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 class="font-bold text-lg text-slate-900">Semua Hasil Fan Voting</h3>
                <p class="text-xs text-slate-500">Pantau perolehan suara seluruh polling secara lengkap</p>
            </div>
            <button type="button" onclick="closeAllVotingModal()" class="text-slate-400 hover:text-slate-700 font-bold text-lg">✕</button>
        </div>
        <div class="flex flex-wrap items-center gap-2 mb-4">
            <input type="text" id="searchAllVoting" onkeyup="filterAllVoting()" placeholder="Cari judul polling atau konser..."
                   class="flex-1 min-w-[200px] rounded-lg border border-slate-200 px-3 py-1.5 text-xs focus:ring-2 focus:ring-indigo-500">
            <select id="filterAllVotingStatus" onchange="filterAllVoting()" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs bg-white">
                <option value="">Semua Status</option>
                <option value="AKTIF">AKTIF</option>
                <option value="DITUTUP">DITUTUP</option>
            </select>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 overflow-y-auto pr-1">
            @forelse($votings as $v)
                @php $isClosed = now()->gt(\Carbon\Carbon::parse($v->BatasWaktu)); @endphp
                <div class="all-voting-item border border-slate-200 rounded-xl p-4 bg-slate-50"
                     data-status="{{ $isClosed ? 'DITUTUP' : 'AKTIF' }}"
                     data-search="{{ strtolower(($v->konser->NamaKonser ?? '') . ' ' . $v->JudulPolling) }}">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="text-xs font-semibold text-indigo-600">{{ $v->konser->NamaKonser ?? '-' }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isClosed ? 'bg-slate-200 text-slate-700' : 'bg-emerald-100 text-emerald-700' }}">
                            {{ $isClosed ? 'DITUTUP' : 'AKTIF' }}
                        </span>
                    </div>
                    <h4 class="font-bold text-sm text-slate-900">{{ $v->JudulPolling }}</h4>
                    <p class="text-xs text-slate-500 mb-3">Total suara: {{ $v->total_votes }} • Batas: {{ \Carbon\Carbon::parse($v->BatasWaktu)->format('d M Y, H:i') }}</p>
                    <div class="space-y-2.5">
                        @foreach($v->results as $r)
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="font-semibold text-slate-800">{{ $r['opsi'] }}</span>
                                    <span class="text-slate-600">{{ $r['jumlah'] }} suara ({{ $r['persen'] }}%)</span>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-2">
                                    <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $r['persen'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 col-span-2 text-center py-6">Belum ada sesi voting.</p>
            @endforelse
        </div>
    </div>
</div>

<script>
    function openAllVotingModal() {
        const m = document.getElementById('allVotingModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeAllVotingModal() {
        const m = document.getElementById('allVotingModal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
    function filterAllVoting() {
        const q = document.getElementById('searchAllVoting').value.toLowerCase().trim();
        const st = document.getElementById('filterAllVotingStatus').value;
        document.querySelectorAll('.all-voting-item').forEach(el => {
            const matchQ = (el.getAttribute('data-search') || '').includes(q);
            const matchSt = !st || el.getAttribute('data-status') === st;
            el.style.display = (matchQ && matchSt) ? '' : 'none';
        });
    }
    function filterDashMerch() {
        const q = document.getElementById('searchDashMerch').value.toLowerCase().trim();
        document.querySelectorAll('.dash-merch-item').forEach(el => {
            el.style.display = (el.getAttribute('data-search') || '').includes(q) ? '' : 'none';
        });
    }
    function openKonserRincianModal(d) {
        document.getElementById('krNama').textContent = d.nama;
        document.getElementById('krLokasi').textContent = d.lokasi + ' • ' + d.status;
        document.getElementById('krTerjual').textContent = d.total_terjual;
        document.getElementById('krSisa').textContent = d.total_sisa;
        document.getElementById('krPendapatan').textContent = 'Rp ' + d.total_pendapatan;
        const list = document.getElementById('krKategoriList');
        list.innerHTML = (d.kategoris || []).map(k => `
            <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                <div><strong class="text-slate-900">${k.nama}</strong><div class="text-slate-500">Terjual: ${k.terjual} / ${k.kuota} • Sisa: ${k.sisa}</div></div>
                <span class="font-bold text-emerald-600">Rp ${k.pendapatan}</span>
            </div>
        `).join('') || '<p class="text-slate-400 text-center py-3">Belum ada kategori tiket.</p>';
        document.getElementById('krMerchTerpesan').textContent = d.merch_terpesan || '0';
        document.getElementById('krMerchSisa').textContent = d.merch_sisa || '0';
        document.getElementById('krMerchPendapatan').textContent = 'Rp ' + (d.merch_pendapatan || '0');
        const mList = document.getElementById('krMerchList');
        mList.innerHTML = (d.merchs || []).map(m => `
            <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                <div><strong class="text-slate-900">${m.nama}</strong><div class="text-slate-500">Terpesan: ${m.terjual} / ${m.kuota} • Sisa: ${m.sisa}</div></div>
                <span class="font-bold text-emerald-600">Rp ${m.pendapatan}</span>
            </div>
        `).join('') || '<p class="text-slate-400 text-center py-2">Belum ada merchandise.</p>';
        const m = document.getElementById('konserRincianModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeKonserRincianModal() {
        const m = document.getElementById('konserRincianModal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
    function filterDashKonser() {
        const q = document.getElementById('searchDashKonser').value.toLowerCase().trim();
        const sortBy = document.getElementById('sortDashKonser').value;
        const list = document.getElementById('dashKonserList');
        const items = Array.from(list.querySelectorAll('.dash-konser-item'));
        items.forEach(el => {
            el.style.display = (el.getAttribute('data-search') || '').includes(q) ? '' : 'none';
        });
        if (sortBy === 'nama') items.sort((a, b) => a.dataset.nama.localeCompare(b.dataset.nama));
        if (sortBy === 'okupansi') items.sort((a, b) => Number(b.dataset.okupansi) - Number(a.dataset.okupansi));
        items.forEach(el => list.appendChild(el));
    }
</script>
@endsection
