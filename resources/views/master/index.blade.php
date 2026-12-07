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
            <input name="TanggalKonser" type="date" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input name="KapasitasTotal" type="number" min="1" required placeholder="Kapasitas Total" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select name="StatusKonser" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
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
            <input name="NamaPanggung" required placeholder="Nama Panggung" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <div class="grid grid-cols-2 gap-2">
                <input name="JamMulai" type="time" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <input name="JamSelesai" type="time" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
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
            <select name="CreatedBy" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach($users as $u)<option value="{{ $u->UserID }}">{{ $u->NamaLengkap }} ({{ $u->RoleUser }})</option>@endforeach
            </select>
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
            <input name="BatasWaktu" type="datetime-local" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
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
@endsection
