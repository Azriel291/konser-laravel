@extends('layouts.app')

@section('title', 'Dashboard Ringkasan')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Ringkasan</h1>
        <p class="text-sm text-slate-500">Statistik real-time langsung dari database <code>DB_KonserMusik</code></p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('penonton.index') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm">
            + Pesan Tiket / Merch
        </a>
        <a href="{{ route('admin.index') }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg shadow-sm">
            Verifikasi &amp; Gate
        </a>
    </div>
</div>

<!-- KPI Cards -->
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

<!-- Konser & FanVoting Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Ringkasan Konser -->
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Daftar Konser &amp; Okupansi Tiket</h2>
            <a href="{{ route('master.index', ['entity' => 'konser']) }}" class="text-xs text-indigo-600 hover:underline">Kelola Konser →</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($konserList as $konser)
                @php
                    $kKuota = $konser->kategoriTiket->sum('Kuota');
                    $kTerjual = $konser->kategoriTiket->sum('Terjual');
                    $pct = $kKuota > 0 ? min(100, round(($kTerjual / $kKuota) * 100, 1)) : 0;
                @endphp
                <div class="p-5">
                    <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                        <div>
                            <h3 class="font-bold text-slate-900">{{ $konser->NamaKonser }}</h3>
                            <p class="text-xs text-slate-500">{{ $konser->LokasiVenue }} • {{ $konser->TanggalKonser }}</p>
                        </div>
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100">
                            {{ $konser->StatusKonser }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-xs text-slate-600 mb-1">
                        <span>Terjual: <strong>{{ number_format($kTerjual) }}</strong> / Kuota Kategori: {{ number_format($kKuota) }} (Kapasitas Venue: {{ number_format($konser->KapasitasTotal) }})</span>
                        <span class="font-semibold">{{ $pct }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                        <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-sm text-slate-500">Belum ada data konser.</div>
            @endforelse
        </div>
    </div>

    <!-- Hasil FanVoting Real-Time -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Hasil Fan Voting</h2>
            <a href="{{ route('penonton.index', ['tab' => 'voting']) }}" class="text-xs text-indigo-600 hover:underline">Ikut Vote →</a>
        </div>
        <div class="p-5 space-y-5">
            @forelse($votings as $v)
                <div class="border border-slate-100 rounded-lg p-3.5 bg-slate-50">
                    <p class="text-xs text-indigo-600 font-semibold">{{ $v->konser->NamaKonser ?? '-' }}</p>
                    <h3 class="font-semibold text-sm text-slate-900 mt-0.5">{{ $v->JudulPolling }}</h3>
                    <p class="text-[11px] text-slate-500 mb-3">Total suara: {{ $v->total_votes }} • Batas: {{ $v->BatasWaktu }}</p>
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

<!-- Transaksi Terbaru -->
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
@endsection
