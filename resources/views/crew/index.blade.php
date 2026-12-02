@extends('layouts.dasher')

@section('title', 'Panel Crew Gate')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Panel Operasional Crew</h1>
    <p class="text-sm text-slate-500">Gerbang Check-In Tiket (<code>SP_CheckInTiket</code>), Pantau Kepadatan Venue, &amp; Serah Terima Merchandise</p>
</div>
<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-6">
    <h2 class="text-lg font-bold text-slate-900 mb-1">Gerbang Check-In Tiket</h2>
    <p class="text-xs text-slate-500 mb-4">Validasi masuk satu kali via <code>EXEC SP_CheckInTiket</code></p>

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

    <form action="{{ route('crew.checkin') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Input Kode Tiket</label>
            <input type="text" id="crewKodeTiket" name="KodeTiket" required value="{{ session('last_kode_tiket') }}"
                   placeholder="Contoh: TKT-0001-001-FE2B1E"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Quick-Select Tiket</label>
            <select onchange="if(this.value) document.getElementById('crewKodeTiket').value = this.value"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">-- Pilih Kode Tiket --</option>
                @foreach($tikets as $t)
                    <option value="{{ $t->KodeTiket }}">
                        {{ $t->KodeTiket }} ({{ $t->StatusTiket }} | {{ $t->pemesanan->StatusPembayaran ?? '-' }})
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm shadow">
            Scan / Check-In
        </button>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-900">Pantau Kepadatan Venue</h2>
            <p class="text-xs text-slate-500">Perbarui <code>StatusKepadatan</code> pada titik fasilitas</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($lokasis as $loc)
                <div class="p-4 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-semibold text-sm text-slate-900">{{ $loc->NamaTitik }}</p>
                        <p class="text-xs text-slate-500">{{ $loc->konser->NamaKonser ?? '-' }} • {{ $loc->KategoriLokasi }}</p>
                    </div>
                    <form action="{{ route('crew.lokasi.kepadatan', $loc->LokasiID) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        <select name="StatusKepadatan" class="rounded-lg border border-slate-300 px-2 py-1 text-xs bg-white">
                            @foreach(['LANCAR', 'SEDANG', 'RAMAI', 'PADAT', 'PENUH'] as $st)
                                <option value="{{ $st }}" {{ strtoupper((string)$loc->StatusKepadatan) === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                        <button class="px-2.5 py-1 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg">Update</button>
                    </form>
                </div>
            @empty
                <div class="p-6 text-center text-sm text-slate-500">Belum ada titik lokasi venue.</div>
            @endforelse
        </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-900">Pos Pengambilan Merchandise</h2>
            <p class="text-xs text-slate-500">Validasi <code>KodePickup</code> dan tandai <code>SUDAH_DIAMBIL</code></p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($merchOrders as $ord)
                <div class="p-4 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-mono text-xs font-bold text-indigo-700">{{ $ord->KodePickup }}</p>
                        <p class="font-semibold text-sm text-slate-900">{{ $ord->merchandise->NamaItem ?? '-' }} (x{{ $ord->Jumlah }})</p>
                        <p class="text-xs text-slate-500">Pembeli: {{ $ord->user->NamaLengkap ?? '-' }}</p>
                    </div>
                    @if($ord->StatusPickup === 'SUDAH_DIAMBIL')
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">SUDAH_DIAMBIL</span>
                    @else
                        <form action="{{ route('crew.merch.pickup', $ord->OrderMerchID) }}" method="POST">
                            @csrf
                            <button class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg">
                                Serahkan (Pickup)
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="p-6 text-center text-sm text-slate-500">Belum ada order merchandise.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
