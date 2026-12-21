@extends('layouts.dasher')

@section('title', 'CRUD Data Master')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Manajemen Data Master (9 Tabel)</h1>
    <p class="text-sm text-slate-500">Tambah, ubah, dan hapus data master langsung pada tabel existing di <code>DB_KonserMusik</code></p>
</div>
<div class="flex flex-wrap gap-1.5 mb-6">
    @foreach([
        'users' => 'Users',
        'konser' => 'Konser',
        'artis' => 'Artis',
        'rundown' => 'Rundown',
        'kategori' => 'KategoriTiket',
        'merchandise' => 'Merchandise',
        'lokasi' => 'TitikLokasiVenue',
        'pengumuman' => 'PengumumanVenue',
        'voting' => 'FanVoting',
    ] as $key => $label)
        <a href="{{ route('master.index', ['entity' => $key]) }}"
           class="px-3.5 py-2 rounded-lg text-xs font-semibold transition {{ $activeEntity === $key ? 'bg-indigo-600 text-white shadow' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">
            {{ $label }}
        </a>
    @endforeach
</div>
<div class="mb-4 flex flex-wrap justify-end gap-2">
    @if(in_array($activeEntity, ['rundown', 'kategori', 'merchandise', 'lokasi', 'pengumuman', 'voting'], true))
        <select id="filterMasterKonser" onchange="filterMasterTable()"
                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Konser</option>
            @foreach($konsers as $k)
                <option value="{{ strtolower($k->NamaKonser) }}">{{ $k->NamaKonser }}</option>
            @endforeach
        </select>
    @endif
    <input type="text" id="searchMasterInput" onkeyup="filterMasterTable()"
           placeholder="Cari data di tabel ini..."
           class="w-full sm:w-72 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs focus:ring-2 focus:ring-indigo-500">
</div>
@if($activeEntity === 'users')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="font-bold text-slate-900 mb-3">Tambah User</h2>
        <form action="{{ route('master.store', 'users') }}" method="POST" class="space-y-3">
            @csrf
            <input name="NamaLengkap" required placeholder="Nama Lengkap" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="Email" type="email" required placeholder="Email" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="NoHP" placeholder="No HP" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select name="RoleUser" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="PENONTON">PENONTON</option>
                <option value="ADMIN">ADMIN</option>
                <option value="CREW">CREW</option>
            </select>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg text-sm font-semibold">Simpan User</button>
        </form>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                <tr><th class="px-4 py-3">ID</th><th class="px-4 py-3">Nama &amp; Email</th><th class="px-4 py-3">Role</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($users as $u)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">#{{ $u->UserID }}</td>
                    <td class="px-4 py-3"><div class="font-semibold">{{ $u->NamaLengkap }}</div><div class="text-xs text-slate-500">{{ $u->Email }} • {{ $u->NoHP }}</div></td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100">{{ $u->RoleUser }}</span></td>
                    <td class="px-4 py-3 text-right">
                        <form action="{{ route('master.destroy', ['users', $u->UserID]) }}" method="POST" onsubmit="return openDeleteModal(event, this, 'Hapus user ini?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-rose-600 hover:underline font-semibold">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@if($activeEntity === 'konser')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="font-bold text-slate-900 mb-3">Tambah Konser</h2>
        <form action="{{ route('master.store', 'konser') }}" method="POST" class="space-y-3">
            @csrf
            <input name="NamaKonser" required placeholder="Nama Konser" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="LokasiVenue" required placeholder="Lokasi Venue" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <div><label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Pelaksanaan Konser</label><input name="TanggalKonser" type="date" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <input name="KapasitasTotal" type="number" min="1" required placeholder="Kapasitas Total" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select name="StatusKonser" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="DRAFT">DRAFT (Hanya Admin)</option>
                <option value="UPCOMING">UPCOMING</option>
                <option value="ONGOING">ONGOING</option>
                <option value="COMPLETED">COMPLETED</option>
                <option value="CANCELLED">CANCELLED</option>
            </select>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg text-sm font-semibold">Simpan Konser</button>
        </form>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                <tr><th class="px-4 py-3">ID</th><th class="px-4 py-3">Konser</th><th class="px-4 py-3">Kapasitas</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($konsers as $k)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">#{{ $k->KonserID }}</td>
                    <td class="px-4 py-3"><div class="font-semibold">{{ $k->NamaKonser }}</div><div class="text-xs text-slate-500">{{ $k->LokasiVenue }} • {{ $k->TanggalKonser }}</div></td>
                    <td class="px-4 py-3">{{ number_format($k->KapasitasTotal) }}</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs bg-indigo-50 text-indigo-700 font-semibold">{{ $k->StatusKonser }}</span></td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-3">
                            <button type="button" onclick='openEditKonserModal(@json($k))' class="text-xs text-indigo-600 hover:underline font-semibold">Edit</button>
                            <form action="{{ route('master.destroy', ['konser', $k->KonserID]) }}" method="POST" onsubmit="return openDeleteModal(event, this, 'Hapus konser ini?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-rose-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@if($activeEntity === 'artis')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="font-bold text-slate-900 mb-3">Tambah Artis</h2>
        <form action="{{ route('master.store', 'artis') }}" method="POST" class="space-y-3">
            @csrf
            <input name="NamaArtis" required placeholder="Nama Artis / Band" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="Genre" placeholder="Genre (Pop, Rock, Synthwave...)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="NegaraAsal" placeholder="Negara Asal" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg text-sm font-semibold">Simpan Artis</button>
        </form>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                <tr><th class="px-4 py-3">ID</th><th class="px-4 py-3">Nama Artis</th><th class="px-4 py-3">Genre</th><th class="px-4 py-3">Negara</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($artiss as $a)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">#{{ $a->ArtisID }}</td>
                    <td class="px-4 py-3 font-semibold">
                        <div class="flex items-center gap-3">
                            <img src="{{ $a->photo_url }}" alt="{{ $a->NamaArtis }}" class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0 bg-slate-100">
                            <div>
                                <div>{{ $a->NamaArtis }}</div>
                                <div class="text-[11px] font-mono font-normal text-slate-400">public/images/artis/{{ $a->photo_slug }}.jpg</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $a->Genre }}</td>
                    <td class="px-4 py-3">{{ $a->NegaraAsal }}</td>
                    <td class="px-4 py-3 text-right">
                        <form action="{{ route('master.destroy', ['artis', $a->ArtisID]) }}" method="POST" onsubmit="return openDeleteModal(event, this, 'Hapus artis ini?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-rose-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@if($activeEntity === 'rundown')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="font-bold text-slate-900 mb-3">Tambah Rundown</h2>
        <form action="{{ route('master.store', 'rundown') }}" method="POST" class="space-y-3">
            @csrf
            <select name="KonserID" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach($konsers as $k)<option value="{{ $k->KonserID }}">{{ $k->NamaKonser }}</option>@endforeach
            </select>
            <select name="ArtisID" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach($artiss as $a)<option value="{{ $a->ArtisID }}">{{ $a->NamaArtis }}</option>@endforeach
            </select>
            <input name="NamaPanggung" list="panggungList" required placeholder="Pilih atau ketik Nama Panggung" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <datalist id="panggungList">
                @foreach($rundowns->pluck('NamaPanggung')->unique() as $np)
                    <option value="{{ $np }}">
                @endforeach
            </datalist>
            <div class="grid grid-cols-2 gap-2">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1">Jam Mulai (24 Jam)</label><input name="JamMulai" type="text" pattern="^([01]\d|2[0-3]):[0-5]\d$" placeholder="19:00" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono"></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1">Jam Selesai (24 Jam)</label><input name="JamSelesai" type="text" pattern="^([01]\d|2[0-3]):[0-5]\d$" placeholder="20:30" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono"></div>
            </div>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg text-sm font-semibold">Simpan Rundown</button>
        </form>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                <tr><th class="px-4 py-3">Konser</th><th class="px-4 py-3">Artis</th><th class="px-4 py-3">Panggung &amp; Jam</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($rundowns as $r)
                <tr>
                    <td class="px-4 py-3 text-xs">{{ $r->konser->NamaKonser ?? '-' }}</td>
                    <td class="px-4 py-3 font-semibold">
                        <div class="flex items-center gap-2.5">
                            <img src="{{ \App\Models\Artis::photoUrlByName($r->artis->NamaArtis ?? '') }}" alt="{{ $r->artis->NamaArtis ?? 'Artis' }}" class="w-8 h-8 rounded-full object-cover border border-slate-200 shrink-0 bg-slate-100">
                            <span>{{ $r->artis->NamaArtis ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-xs">{{ $r->NamaPanggung }} ({{ \Carbon\Carbon::parse($r->JamMulai)->format('d M Y, H:i') }} - {{ \Carbon\Carbon::parse($r->JamSelesai)->format('H:i') }})</td>
                    <td class="px-4 py-3 text-right">
                        <form action="{{ route('master.destroy', ['rundown', $r->RundownID]) }}" method="POST" onsubmit="return openDeleteModal(event, this, 'Hapus rundown?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-rose-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@if($activeEntity === 'kategori')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="font-bold text-slate-900 mb-3">Tambah Kategori Tiket</h2>
        <form action="{{ route('master.store', 'kategori') }}" method="POST" class="space-y-3">
            @csrf
            <select name="KonserID" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach($konsers as $k)<option value="{{ $k->KonserID }}">{{ $k->NamaKonser }}</option>@endforeach
            </select>
            <input name="NamaKategori" required placeholder="Nama Kategori (VIP, Festival...)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="Harga" type="number" min="0" required placeholder="Harga (Rp)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="Kuota" type="number" min="1" required placeholder="Kuota" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <div><label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Mulai Jual (Opsional)</label><input name="TanggalMulaiJual" type="datetime-local" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Terakhir Beli (Opsional)</label><input name="TanggalAkhirJual" type="datetime-local" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg text-sm font-semibold">Simpan Kategori</button>
        </form>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                <tr><th class="px-4 py-3">Konser</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Harga</th><th class="px-4 py-3">Terjual / Kuota</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($kategoris as $kat)
                <tr>
                    <td class="px-4 py-3 text-xs">{{ $kat->konser->NamaKonser ?? '-' }}</td>
                    <td class="px-4 py-3 font-semibold">{{ $kat->NamaKategori }}</td>
                    <td class="px-4 py-3">Rp {{ number_format((float)$kat->Harga, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">{{ $kat->Terjual }} / {{ $kat->Kuota }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-3">
                            <button type="button" onclick='openEditKategoriModal(@json($kat))' class="text-xs text-indigo-600 hover:underline font-semibold">Edit</button>
                            <form action="{{ route('master.destroy', ['kategori', $kat->KategoriID]) }}" method="POST" onsubmit="return openDeleteModal(event, this, 'Hapus kategori?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-rose-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@if($activeEntity === 'merchandise')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="font-bold text-slate-900 mb-3">Tambah Merchandise</h2>
        <form action="{{ route('master.store', 'merchandise') }}" method="POST" class="space-y-3">
            @csrf
            <select name="KonserID" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach($konsers as $k)<option value="{{ $k->KonserID }}">{{ $k->NamaKonser }}</option>@endforeach
            </select>
            <input name="NamaItem" required placeholder="Nama Item Merchandise" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="Harga" type="number" min="0" required placeholder="Harga (Rp)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="Stok" type="number" min="0" required placeholder="Stok Awal" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg text-sm font-semibold">Simpan Merchandise</button>
        </form>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                <tr><th class="px-4 py-3">Konser</th><th class="px-4 py-3">Nama Item</th><th class="px-4 py-3">Harga</th><th class="px-4 py-3">Terpesan / Stok</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($merchs as $m)
                <tr>
                    <td class="px-4 py-3 text-xs">{{ $m->konser->NamaKonser ?? '-' }}</td>
                    <td class="px-4 py-3 font-semibold">{{ $m->NamaItem }}</td>
                    <td class="px-4 py-3">Rp {{ number_format((float)$m->Harga, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">{{ $m->Terpesan }} / {{ $m->Stok }}</td>
                    <td class="px-4 py-3 text-right">
                        <form action="{{ route('master.destroy', ['merchandise', $m->MerchID]) }}" method="POST" onsubmit="return openDeleteModal(event, this, 'Hapus merchandise?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-rose-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@if($activeEntity === 'lokasi')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="font-bold text-slate-900 mb-3">Tambah Titik Lokasi</h2>
        <form action="{{ route('master.store', 'lokasi') }}" method="POST" class="space-y-3">
            @csrf
            <select name="KonserID" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach($konsers as $k)<option value="{{ $k->KonserID }}">{{ $k->NamaKonser }}</option>@endforeach
            </select>
            <input name="NamaTitik" required placeholder="Nama Titik (Gate A, Booth Merch...)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="KategoriLokasi" required placeholder="Kategori (GATE, STAGE, BOOTH, TOILET)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="KoordinatPeta" placeholder="Koordinat Peta (opsional)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select name="StatusKepadatan" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="LANCAR">LANCAR</option>
                <option value="SEDANG">SEDANG</option>
                <option value="PADAT">PADAT</option>
            </select>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg text-sm font-semibold">Simpan Lokasi</button>
        </form>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                <tr><th class="px-4 py-3">Konser</th><th class="px-4 py-3">Nama Titik</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Kepadatan</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($lokasis as $l)
                <tr>
                    <td class="px-4 py-3 text-xs">{{ $l->konser->NamaKonser ?? '-' }}</td>
                    <td class="px-4 py-3 font-semibold">{{ $l->NamaTitik }}</td>
                    <td class="px-4 py-3 text-xs">{{ $l->KategoriLokasi }}</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100">{{ $l->StatusKepadatan }}</span></td>
                    <td class="px-4 py-3 text-right">
                        <form action="{{ route('master.destroy', ['lokasi', $l->LokasiID]) }}" method="POST" onsubmit="return openDeleteModal(event, this, 'Hapus lokasi?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-rose-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@if($activeEntity === 'pengumuman')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="font-bold text-slate-900 mb-3">Tambah Pengumuman</h2>
        <form action="{{ route('master.store', 'pengumuman') }}" method="POST" class="space-y-3">
            @csrf
            <select name="KonserID" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach($konsers as $k)<option value="{{ $k->KonserID }}">{{ $k->NamaKonser }}</option>@endforeach
            </select>
            <input name="Judul" required placeholder="Judul Pengumuman" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <textarea name="IsiPengumuman" rows="3" required placeholder="Isi pengumuman..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg text-sm font-semibold">Publikasikan</button>
        </form>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                <tr><th class="px-4 py-3">Konser</th><th class="px-4 py-3">Judul &amp; Isi</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($pengumumans as $p)
                <tr>
                    <td class="px-4 py-3 text-xs">{{ $p->konser->NamaKonser ?? '-' }}</td>
                    <td class="px-4 py-3"><div class="font-semibold">{{ $p->Judul }}</div><div class="text-xs text-slate-500">{{ $p->IsiPengumuman }}</div></td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-3">
                            <button type="button" onclick='openEditPengumumanModal(@json($p))' class="text-xs text-indigo-600 hover:underline font-semibold">Edit</button>
                            <form action="{{ route('master.destroy', ['pengumuman', $p->PengumumanID]) }}" method="POST" onsubmit="return openDeleteModal(event, this, 'Hapus pengumuman?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-rose-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@if($activeEntity === 'voting')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="font-bold text-slate-900 mb-3">Buat Sesi Fan Voting</h2>
        <form action="{{ route('master.store', 'voting') }}" method="POST" class="space-y-3">
            @csrf
            <select name="KonserID" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach($konsers as $k)<option value="{{ $k->KonserID }}">{{ $k->NamaKonser }}</option>@endforeach
            </select>
            <input name="JudulPolling" required placeholder="Judul Polling" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="OpsiPilihan" required placeholder="Opsi pisahkan koma (Lagu A, Lagu B, Lagu C)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <div><label class="block text-xs font-semibold text-slate-600 mb-1">Batas Waktu Voting</label><input name="BatasWaktu" type="datetime-local" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg text-sm font-semibold">Simpan Voting</button>
        </form>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                <tr><th class="px-4 py-3">Konser</th><th class="px-4 py-3">Polling &amp; Opsi</th><th class="px-4 py-3">Batas Waktu</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($votings as $v)
                <tr>
                    <td class="px-4 py-3 text-xs">{{ $v->konser->NamaKonser ?? '-' }}</td>
                    <td class="px-4 py-3"><div class="font-semibold">{{ $v->JudulPolling }}</div><div class="text-xs text-slate-500">{{ $v->OpsiPilihan }}</div></td>
                    <td class="px-4 py-3 text-xs">{{ \Carbon\Carbon::parse($v->BatasWaktu)->format('d M Y, H:i') }}</td>
                    <td class="px-4 py-3 text-right">
                        <form action="{{ route('master.destroy', ['voting', $v->VotingID]) }}" method="POST" onsubmit="return openDeleteModal(event, this, 'Hapus voting?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-rose-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div id="editKonserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-slate-900">Edit Konser</h3>
            <button type="button" onclick="closeEditModal('editKonserModal')" class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
        </div>
        <form id="editKonserForm" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <input id="ekNama" name="NamaKonser" required placeholder="Nama Konser" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input id="ekLokasi" name="LokasiVenue" required placeholder="Lokasi Venue" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Pelaksanaan Konser</label>
                <input id="ekTanggal" name="TanggalKonser" type="date" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <input id="ekKapasitas" name="KapasitasTotal" type="number" min="1" required placeholder="Kapasitas Total" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select id="ekStatus" name="StatusKonser" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="DRAFT">DRAFT (Hanya Admin)</option>
                <option value="UPCOMING">UPCOMING</option>
                <option value="ONGOING">ONGOING</option>
                <option value="COMPLETED">COMPLETED</option>
                <option value="CANCELLED">CANCELLED</option>
            </select>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditModal('editKonserModal')" class="px-4 py-2 rounded-lg border text-xs font-semibold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<div id="editKategoriModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-slate-900">Edit Kategori Tiket</h3>
            <button type="button" onclick="closeEditModal('editKategoriModal')" class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
        </div>
        <form id="editKategoriForm" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <select id="ekatKonser" name="KonserID" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach($konsers as $k)<option value="{{ $k->KonserID }}">{{ $k->NamaKonser }}</option>@endforeach
            </select>
            <input id="ekatNama" name="NamaKategori" required placeholder="Nama Kategori" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input id="ekatHarga" name="Harga" type="number" min="0" required placeholder="Harga (Rp)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input id="ekatKuota" name="Kuota" type="number" min="1" required placeholder="Kuota" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditModal('editKategoriModal')" class="px-4 py-2 rounded-lg border text-xs font-semibold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function filterMasterTable() {
        const q = document.getElementById('searchMasterInput').value.toLowerCase().trim();
        const kEl = document.getElementById('filterMasterKonser');
        const k = kEl ? kEl.value.toLowerCase().trim() : '';
        document.querySelectorAll('table tbody tr').forEach(tr => {
            const txt = tr.textContent.toLowerCase();
            tr.style.display = (txt.includes(q) && (!k || txt.includes(k))) ? '' : 'none';
        });
    }

    function openEditKonserModal(k) {
        document.getElementById('editKonserForm').action = '/master/konser/' + k.KonserID;
        document.getElementById('ekNama').value = k.NamaKonser || '';
        document.getElementById('ekLokasi').value = k.LokasiVenue || '';
        document.getElementById('ekTanggal').value = (k.TanggalKonser || '').substring(0, 10);
        document.getElementById('ekKapasitas').value = k.KapasitasTotal || '';
        document.getElementById('ekStatus').value = k.StatusKonser || 'UPCOMING';
        const m = document.getElementById('editKonserModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }

    function openEditKategoriModal(kat) {
        document.getElementById('editKategoriForm').action = '/master/kategori/' + kat.KategoriID;
        document.getElementById('ekatKonser').value = kat.KonserID;
        document.getElementById('ekatNama').value = kat.NamaKategori || '';
        document.getElementById('ekatHarga').value = Math.round(kat.Harga || 0);
        document.getElementById('ekatKuota').value = kat.Kuota || 1;
        const m = document.getElementById('editKategoriModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }

    function closeEditModal(id) {
        const m = document.getElementById(id);
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>

<div id="editPengumumanModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-slate-900">Edit Pengumuman Venue</h3>
            <button type="button" onclick="closeEditModal('editPengumumanModal')" class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
        </div>
        <form id="editPengumumanForm" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <select id="epKonser" name="KonserID" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach($konsers as $k)<option value="{{ $k->KonserID }}">{{ $k->NamaKonser }}</option>@endforeach
            </select>
            <input id="epJudul" name="Judul" required placeholder="Judul Pengumuman" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <textarea id="epIsi" name="IsiPengumuman" rows="3" required placeholder="Isi pengumuman..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            <input type="hidden" id="epCreatedBy" name="CreatedBy">
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditModal('editPengumumanModal')" class="px-4 py-2 rounded-lg border text-xs font-semibold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<script>
    function openEditPengumumanModal(p) {
        document.getElementById('editPengumumanForm').action = '/master/pengumuman/' + p.PengumumanID;
        document.getElementById('epKonser').value = p.KonserID;
        document.getElementById('epJudul').value = p.Judul || '';
        document.getElementById('epIsi').value = p.IsiPengumuman || '';
        document.getElementById('epCreatedBy').value = p.CreatedBy || {{ session('auth_user')['UserID'] ?? 1 }};
        const m = document.getElementById('editPengumumanModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
</script>
@endsection
