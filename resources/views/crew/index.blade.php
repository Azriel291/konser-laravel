@extends('layouts.dasher')

@section('title', 'Panel Crew Gate')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Panel Operasional Crew</h1>
    <p class="text-sm text-slate-500">Gerbang Check-In Tiket (<code>SP_CheckInTiket</code>), Pos Pengambilan Merchandise, &amp; Pantau Kepadatan Venue</p>
</div>

<div class="space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-lg font-bold text-slate-900 mb-1">1. Gerbang Check-In Tiket</h2>
        <p class="text-xs text-slate-500 mb-4">Validasi masuk satu kali via <code>EXEC SP_CheckInTiket</code> (Quick-Select hanya menampilkan tiket yang belum terpakai)</p>

        @if(session('checkin_success'))
            <div class="mb-4 p-4 rounded-xl bg-emerald-600 text-white shadow flex items-center gap-3">
                <span class="text-2xl font-bold">✓</span>
                <div>
                    <p class="font-bold text-base">CHECK-IN DITERIMA — {{ session('last_kode_tiket') }}</p>
                    <p class="text-sm text-emerald-100">{{ session('checkin_success') }}</p>
                </div>
            </div>
        @endif

        @if(session('checkin_error'))
            <div class="mb-4 p-4 rounded-xl bg-rose-600 text-white shadow flex items-center gap-3">
                <span class="text-2xl font-bold">✕</span>
                <div>
                    <p class="font-bold text-base">CHECK-IN DITOLAK — {{ session('last_kode_tiket') }}</p>
                    <p class="text-sm text-rose-100">{{ session('checkin_error') }}</p>
                </div>
            </div>
        @endif

        <form id="crewCheckInForm" action="{{ route('crew.checkin') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Input Manual Kode Tiket</label>
                <input type="text" id="crewKodeTiket" name="KodeTiket" required value="{{ session('last_kode_tiket') }}"
                       placeholder="Contoh: TKT-0001-001-FE2B1E"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Quick-Select Tiket (Belum Terpakai)</label>
                <select onchange="if(this.value) document.getElementById('crewKodeTiket').value = this.value"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">-- Pilih Kode Tiket --</option>
                    @foreach($tikets->where('StatusTiket', '<>', 'TERPAKAI') as $t)
                        <option value="{{ $t->KodeTiket }}">
                            {{ $t->KodeTiket }} ({{ $t->pemesanan->StatusPembayaran ?? '-' }} | {{ $t->pemesanan->user->NamaLengkap ?? '-' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm shadow">
                    Check-In
                </button>
                <button type="button" onclick="toggleQrScanner('tiket')" class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-lg text-sm shadow whitespace-nowrap">
                    <i class="bi bi-qr-code-scan mr-1"></i>Scan QR
                </button>
            </div>
        </form>

        <div id="qrScannerBoxTiket" class="hidden mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-700">Arahkan Kamera ke QR Code Tiket</span>
                <button type="button" onclick="toggleQrScanner('tiket')" class="text-xs text-rose-600 font-semibold hover:underline">Tutup Kamera</button>
            </div>
            <div id="qrReaderTiket" class="max-w-sm mx-auto rounded-lg overflow-hidden"></div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-lg font-bold text-slate-900 mb-1">2. Pos Pengambilan Merchandise</h2>
        <p class="text-xs text-slate-500 mb-4">Validasi <code>KodePickup</code> secara manual, quick-select, atau Scan QR untuk menandai <code>SUDAH_DIAMBIL</code></p>

        <form id="crewMerchForm" action="{{ route('crew.merch.pickup-code') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Input Manual Kode Pickup</label>
                <input type="text" id="crewKodePickup" name="KodePickup" required
                       placeholder="Contoh: PKP-001-0001-XXXXXX"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Quick-Select Pickup (Belum Diambil)</label>
                <select onchange="if(this.value) document.getElementById('crewKodePickup').value = this.value"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">-- Pilih Kode Pickup --</option>
                    @foreach($merchOrders->where('StatusPickup', '<>', 'SUDAH_DIAMBIL') as $ord)
                        <option value="{{ $ord->KodePickup }}">
                            {{ $ord->KodePickup }} ({{ $ord->merchandise->NamaItem ?? '-' }} x{{ $ord->Jumlah }} | {{ $ord->user->NamaLengkap ?? '-' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm shadow">
                    Serahkan
                </button>
                <button type="button" onclick="toggleQrScanner('merch')" class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-lg text-sm shadow whitespace-nowrap">
                    <i class="bi bi-qr-code-scan mr-1"></i>Scan QR
                </button>
            </div>
        </form>

        <div id="qrScannerBoxMerch" class="hidden mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-700">Arahkan Kamera ke QR Code Merchandise</span>
                <button type="button" onclick="toggleQrScanner('merch')" class="text-xs text-rose-600 font-semibold hover:underline">Tutup Kamera</button>
            </div>
            <div id="qrReaderMerch" class="max-w-sm mx-auto rounded-lg overflow-hidden"></div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900">3. Pantau Kepadatan Venue</h2>
            <p class="text-xs text-slate-500">Perbarui <code>StatusKepadatan</code> pada titik fasilitas</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($lokasis as $loc)
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="font-semibold text-sm text-slate-900">{{ $loc->NamaTitik }}</p>
                        <p class="text-xs text-slate-500">{{ $loc->konser->NamaKonser ?? '-' }} • {{ $loc->KategoriLokasi }}</p>
                    </div>
                    <form action="{{ route('crew.lokasi.kepadatan', $loc->LokasiID) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        <select name="StatusKepadatan" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                            @foreach(['LANCAR', 'SEDANG', 'RAMAI', 'PADAT', 'PENUH'] as $st)
                                <option value="{{ $st }}" {{ strtoupper((string)$loc->StatusKepadatan) === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                        <button class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg">Update</button>
                    </form>
                </div>
            @empty
                <div class="p-6 text-center text-sm text-slate-500">Belum ada titik lokasi venue.</div>
            @endforelse
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    let activeQrScanner = null;
    function toggleQrScanner(mode) {
        const isTiket = mode === 'tiket';
        const box = document.getElementById(isTiket ? 'qrScannerBoxTiket' : 'qrScannerBoxMerch');
        const readerId = isTiket ? 'qrReaderTiket' : 'qrReaderMerch';
        const inputEl = document.getElementById(isTiket ? 'crewKodeTiket' : 'crewKodePickup');
        const formEl = document.getElementById(isTiket ? 'crewCheckInForm' : 'crewMerchForm');

        if (box.classList.contains('hidden')) {
            box.classList.remove('hidden');
            activeQrScanner = new Html5Qrcode(readerId);
            activeQrScanner.start(
                { facingMode: "environment" },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                (decodedText) => {
                    inputEl.value = decodedText.trim();
                    activeQrScanner.stop().then(() => {
                        box.classList.add('hidden');
                        formEl.submit();
                    });
                },
                () => {}
            ).catch(err => alert('Kamera tidak dapat diakses: ' + err));
        } else {
            box.classList.add('hidden');
            if (activeQrScanner) activeQrScanner.stop().catch(() => {});
        }
    }
</script>
@endsection
