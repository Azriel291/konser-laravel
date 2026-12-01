@extends('layouts.app')

@section('title', 'Panel Admin & Crew Gate')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Panel Admin &amp; Crew Gate</h1>
    <p class="text-sm text-slate-500">Verifikasi pembayaran (<code>SP_VerifikasiPembayaran</code>) &amp; Gate Check-In Scanner (<code>SP_CheckInTiket</code>)</p>
</div>

<!-- Gate Check-In Scanner -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 mb-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Gate Check-In Scanner</h2>
            <p class="text-xs text-slate-500">Masukkan atau pilih cepat <code>KodeTiket</code> untuk menjalankan <code>EXEC SP_CheckInTiket</code></p>
        </div>
        <span class="text-xs font-mono bg-slate-100 text-slate-600 px-3 py-1 rounded-full">Crew Gate Mode</span>
    </div>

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

    <form action="{{ route('admin.checkin') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Input Manual Kode Tiket</label>
            <input type="text" id="kodeTiketInput" name="KodeTiket" required
                   value="{{ session('last_kode_tiket') }}"
                   placeholder="Contoh: TKT-0001-001-FE2B1E"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Atau Quick-Select Tiket Existing</label>
            <select onchange="if(this.value) document.getElementById('kodeTiketInput').value = this.value"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">-- Pilih Kode Tiket --</option>
                @foreach($tikets as $t)
                    <option value="{{ $t->KodeTiket }}">
                        {{ $t->KodeTiket }} ({{ $t->StatusTiket }} | {{ $t->pemesanan->StatusPembayaran ?? '-' }} | {{ $t->pemesanan->user->NamaLengkap ?? '-' }})
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm shadow">
                Scan / Check-In Tiket
            </button>
        </div>
    </form>
</div>

<!-- Verifikasi Pembayaran -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Verifikasi Pembayaran Pemesanan</h2>
            <p class="text-xs text-slate-500">Menjalankan <code>EXEC SP_VerifikasiPembayaran</code> (jika DITOLAK, kuota otomatis dikembalikan)</p>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-xs font-semibold text-slate-600">Admin Verifikator:</label>
            <select id="globalAdminId" onchange="document.querySelectorAll('.admin-id-field').forEach(el => el.value = this.value)"
                    class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                @foreach($admins as $adm)
                    <option value="{{ $adm->UserID }}">[ID:{{ $adm->UserID }}] {{ $adm->NamaLengkap }} ({{ $adm->RoleUser }})</option>
                @endforeach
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
            <tbody class="divide-y divide-slate-100">
                @forelse($pemesanans as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-xs">#{{ $p->PemesananID }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-900">{{ $p->user->NamaLengkap ?? 'User #' . $p->UserID }}</p>
                            <p class="text-xs text-slate-500">{{ $p->TanggalPesan }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $p->tikets->count() }} tiket
                            @if($p->tikets->first())
                                <div class="text-slate-500">{{ $p->tikets->first()->kategori->NamaKategori ?? '' }}</div>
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
                                <form action="{{ route('admin.verifikasi') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="PemesananID" value="{{ $p->PemesananID }}">
                                    <input type="hidden" name="AdminID" class="admin-id-field" value="{{ $admins->first()?->UserID ?? 1 }}">
                                    <input type="hidden" name="StatusBaru" value="LUNAS">
                                    <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg">
                                        Setujui (LUNAS)
                                    </button>
                                </form>
                                <form action="{{ route('admin.verifikasi') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="PemesananID" value="{{ $p->PemesananID }}">
                                    <input type="hidden" name="AdminID" class="admin-id-field" value="{{ $admins->first()?->UserID ?? 1 }}">
                                    <input type="hidden" name="StatusBaru" value="DITOLAK">
                                    <button type="submit" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg">
                                        Tolak
                                    </button>
                                </form>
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
@endsection
