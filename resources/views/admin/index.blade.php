@extends('layouts.dasher')

@section('title', 'Panel Admin & Crew Gate')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Panel Verifikasi Pembayaran</h1>
    <p class="text-sm text-slate-500">Verifikasi pembayaran pemesanan tiket (<code>SP_VerifikasiPembayaran</code>)</p>
</div>
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Verifikasi Pembayaran Pemesanan</h2>
            <p class="text-xs text-slate-500">Verifikator aktif: <strong>{{ session('auth_user')['NamaLengkap'] ?? 'Admin' }}</strong> • Menjalankan <code>EXEC SP_VerifikasiPembayaran</code></p>
        </div>
        <div class="flex flex-wrap lg:flex-nowrap items-center justify-end gap-2 shrink-0">
            <input type="text" id="searchVerif" onkeyup="filterAndSortVerif()" placeholder="Cari nama, konser, kategori, kode..."
                   class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs w-48 focus:ring-2 focus:ring-indigo-500">
            <select id="filterStatusVerif" onchange="filterAndSortVerif()" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                <option value="">Semua Status</option>
                <option value="PENDING">PENDING</option>
                <option value="LUNAS">LUNAS</option>
                <option value="DITOLAK">DITOLAK</option>
            </select>
            <select id="sortVerif" onchange="filterAndSortVerif()" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                <option value="newest">Urut: Terbaru</option>
                <option value="oldest">Urut: Terlama</option>
                <option value="total_desc">Urut: Bayar Tertinggi</option>
                <option value="total_asc">Urut: Bayar Terendah</option>
                <option value="nama">Urut: Nama Penonton (A-Z)</option>
                <option value="konser">Urut: Nama Konser (A-Z)</option>
                <option value="kategori">Urut: Kategori Tiket (A-Z)</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Penonton</th>
                    <th class="px-4 py-3">Detail Tiket</th>
                    <th class="px-4 py-3">Total &amp; Metode</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Verifikator</th>
                    <th class="px-4 py-3 text-right">Aksi SP</th>
                </tr>
            </thead>
            <tbody id="verifTableBody" class="divide-y divide-slate-100">
                @forelse($pemesanans as $p)
                    @php
                        $firstTiket = $p->tikets->first();
                        $namaKonser = $firstTiket?->kategori?->konser?->NamaKonser ?? '-';
                        $lokasiKonser = $firstTiket?->kategori?->konser?->LokasiVenue ?? '-';
                        $statusKonser = $firstTiket?->kategori?->konser?->StatusKonser ?? '-';
                        $namaKategori = $firstTiket?->kategori?->NamaKategori ?? '-';
                        $kodeList = $p->tikets->map(fn($t) => ['kode' => $t->KodeTiket, 'status' => $t->StatusTiket])->values();
                        $rincianPayload = [
                            'id' => $p->PemesananID,
                            'penonton' => $p->user->NamaLengkap ?? 'User #' . $p->UserID,
                            'email' => $p->user->Email ?? '-',
                            'tanggal' => \Carbon\Carbon::parse($p->TanggalPesan)->format('d M Y, H:i'),
                            'metode' => $p->MetodeBayar,
                            'total' => number_format((float)$p->TotalBayar, 0, ',', '.'),
                            'status' => $p->StatusPembayaran,
                            'konser' => $namaKonser,
                            'lokasi' => $lokasiKonser,
                            'status_konser' => $statusKonser,
                            'kategori' => $namaKategori,
                            'tikets' => $kodeList,
                        ];
                        $searchBlob = strtolower(($p->user->NamaLengkap ?? '') . ' ' . $namaKonser . ' ' . $namaKategori . ' ' . $p->tikets->pluck('KodeTiket')->implode(' '));
                    @endphp
                    <tr class="verif-row hover:bg-slate-50"
                        data-id="{{ $p->PemesananID }}"
                        data-total="{{ (float)$p->TotalBayar }}"
                        data-status="{{ $p->StatusPembayaran }}"
                        data-nama="{{ strtolower($p->user->NamaLengkap ?? '') }}"
                        data-konser="{{ strtolower($namaKonser) }}"
                        data-kategori="{{ strtolower($namaKategori) }}"
                        data-search="{{ $searchBlob }}">
                        <td class="px-4 py-3 font-mono text-xs">#{{ $p->PemesananID }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-900">{{ $p->user->NamaLengkap ?? 'User #' . $p->UserID }}</p>
                            <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($p->TanggalPesan)->format('d M Y, H:i') }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            <span class="font-semibold text-slate-800">{{ $p->tikets->count() }} tiket</span>
                            @if($p->tikets->first())
                                <div class="text-slate-700 font-medium">{{ $p->tikets->first()->kategori->NamaKategori ?? '' }}</div>
                                <div class="text-[11px] text-indigo-600 font-semibold">{{ $p->tikets->first()->kategori->konser->NamaKonser ?? '' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $p->tikets->first()->kategori->konser->LokasiVenue ?? '' }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-900">Rp {{ number_format((float)$p->TotalBayar, 0, ',', '.') }}</p>
                            <p class="text-xs text-slate-500">{{ $p->MetodeBayar }}</p>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $badge = match($p->StatusPembayaran) {
                                    'LUNAS' => 'bg-emerald-100 text-emerald-800',
                                    'DITOLAK' => 'bg-rose-100 text-rose-800',
                                    default => 'bg-amber-100 text-amber-800',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">{{ $p->StatusPembayaran }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $p->verifier->NamaLengkap ?? ($p->VerifiedBy ? 'ID #' . $p->VerifiedBy : '-') }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-1.5">
                                <button type="button"
                                        onclick='openRincianModal(@json($rincianPayload))'
                                        class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg">
                                    Rincian
                                </button>
                                @if($p->StatusPembayaran === 'PENDING')
                                    <form action="{{ route('admin.verifikasi') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="PemesananID" value="{{ $p->PemesananID }}">
                                        <input type="hidden" name="StatusBaru" value="LUNAS">
                                        <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg">
                                            Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.verifikasi') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="PemesananID" value="{{ $p->PemesananID }}">
                                        <input type="hidden" name="StatusBaru" value="DITOLAK">
                                        <button type="submit" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg">
                                            Tolak
                                        </button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-1.5 text-[11px] font-semibold text-slate-400">Selesai</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">Belum ada data pemesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="rincianModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-lg w-full p-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 class="font-bold text-lg text-slate-900">Rincian Pesanan <span id="rincianId" class="font-mono text-indigo-600"></span></h3>
                <p id="rincianTanggal" class="text-xs text-slate-500"></p>
            </div>
            <button type="button" onclick="closeRincianModal()" class="text-slate-400 hover:text-slate-700 font-bold text-lg">✕</button>
        </div>

        <div class="space-y-3 text-xs">
            <div class="grid grid-cols-2 gap-3 bg-slate-50 p-3 rounded-xl border border-slate-100">
                <div><span class="text-slate-400 block">Penonton</span><strong id="rincianPenonton" class="text-slate-900 text-sm"></strong><div id="rincianEmail" class="text-slate-500"></div></div>
                <div><span class="text-slate-400 block">Pembayaran</span><strong id="rincianTotal" class="text-emerald-600 text-sm"></strong><div id="rincianMetode" class="text-slate-500"></div></div>
            </div>
            <div class="bg-indigo-50/60 p-3 rounded-xl border border-indigo-100">
                <span class="text-indigo-500 font-semibold block">Konser &amp; Kategori</span>
                <strong id="rincianKonser" class="text-slate-900 text-sm"></strong>
                <div id="rincianLokasi" class="text-slate-600"></div>
                <div class="mt-1"><span id="rincianKategori" class="font-semibold text-indigo-700"></span> • Status Konser: <span id="rincianStatusKonser" class="font-semibold"></span></div>
            </div>
            <div>
                <span class="text-slate-500 font-semibold block mb-1.5">Daftar Kode Tiket:</span>
                <div id="rincianTiketList" class="space-y-1.5 max-h-40 overflow-y-auto pr-1"></div>
            </div>
        </div>

        <div class="mt-5 flex justify-end">
            <button type="button" onclick="closeRincianModal()" class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function openRincianModal(data) {
        document.getElementById('rincianId').textContent = '#' + data.id;
        document.getElementById('rincianTanggal').textContent = data.tanggal + ' • Status: ' + data.status;
        document.getElementById('rincianPenonton').textContent = data.penonton;
        document.getElementById('rincianEmail').textContent = data.email;
        document.getElementById('rincianTotal').textContent = 'Rp ' + data.total;
        document.getElementById('rincianMetode').textContent = data.metode;
        document.getElementById('rincianKonser').textContent = data.konser;
        document.getElementById('rincianLokasi').textContent = data.lokasi;
        document.getElementById('rincianKategori').textContent = data.kategori;
        document.getElementById('rincianStatusKonser').textContent = data.status_konser;

        const list = document.getElementById('rincianTiketList');
        list.innerHTML = (data.tikets || []).map(t => `
            <div class="flex items-center justify-between px-3 py-2 rounded-lg bg-slate-50 border border-slate-200">
                <span class="font-mono font-semibold text-slate-800">${t.kode}</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${t.status === 'TERPAKAI' ? 'bg-slate-200 text-slate-700' : 'bg-indigo-100 text-indigo-800'}">${t.status}</span>
            </div>
        `).join('') || '<p class="text-slate-400">Tidak ada tiket.</p>';

        const modal = document.getElementById('rincianModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeRincianModal() {
        const modal = document.getElementById('rincianModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function filterAndSortVerif() {
        const q = document.getElementById('searchVerif').value.toLowerCase().trim();
        const statusFilter = document.getElementById('filterStatusVerif').value;
        const sortBy = document.getElementById('sortVerif').value;
        const tbody = document.getElementById('verifTableBody');
        const rows = Array.from(tbody.querySelectorAll('.verif-row'));

        rows.forEach(row => {
            const matchSearch = (row.getAttribute('data-search') || '').includes(q);
            const matchStatus = !statusFilter || row.getAttribute('data-status') === statusFilter;
            row.style.display = (matchSearch && matchStatus) ? '' : 'none';
        });

        rows.sort((a, b) => {
            if (sortBy === 'newest') return Number(b.dataset.id) - Number(a.dataset.id);
            if (sortBy === 'oldest') return Number(a.dataset.id) - Number(b.dataset.id);
            if (sortBy === 'total_desc') return Number(b.dataset.total) - Number(a.dataset.total);
            if (sortBy === 'total_asc') return Number(a.dataset.total) - Number(b.dataset.total);
            return (a.dataset[sortBy] || '').localeCompare(b.dataset[sortBy] || '');
        });

        rows.forEach(row => tbody.appendChild(row));
    }
</script>
@endsection
