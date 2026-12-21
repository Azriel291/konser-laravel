<?php

namespace App\Http\Controllers;

use App\Models\Artis;
use App\Models\FanVoting;
use App\Models\KategoriTiket;
use App\Models\Konser;
use App\Models\Merchandise;
use App\Models\PengumumanVenue;
use App\Models\Rundown;
use App\Models\TitikLokasiVenue;
use App\Models\UserAccount;
use Illuminate\Http\Request;

class MasterCrudController extends Controller
{
    public function index(Request $request)
    {
        $activeEntity = $request->query('entity', 'users');

        $data = [
            'activeEntity' => $activeEntity,
            'users' => UserAccount::orderBy('UserID')->get(),
            'konsers' => Konser::orderBy('KonserID')->get(),
            'artiss' => Artis::orderBy('ArtisID')->get(),
            'rundowns' => Rundown::with(['konser', 'artis'])->orderBy('RundownID')->get(),
            'kategoris' => KategoriTiket::with('konser')->orderBy('KategoriID')->get(),
            'merchs' => Merchandise::with('konser')->orderBy('MerchID')->get(),
            'lokasis' => TitikLokasiVenue::with('konser')->orderBy('LokasiID')->get(),
            'pengumumans' => PengumumanVenue::with(['konser', 'creator'])->orderBy('PengumumanID')->get(),
            'votings' => FanVoting::with('konser')->orderBy('VotingID')->get(),
        ];

        return view('master.index', $data);
    }

    public function store(Request $request, string $entity)
    {
        try {
            match ($entity) {
                'users' => UserAccount::create($request->validate([
                    'NamaLengkap' => 'required|string|max:100',
                    'Email' => 'required|email|max:100',
                    'NoHP' => 'nullable|string|max:20',
                    'RoleUser' => 'required|in:ADMIN,PENONTON,CREW',
                ])),
                'konser' => Konser::create($request->validate([
                    'NamaKonser' => 'required|string|max:150',
                    'LokasiVenue' => 'required|string|max:150',
                    'TanggalKonser' => 'required|date',
                    'KapasitasTotal' => 'required|integer|min:1',
                    'StatusKonser' => 'required|string|max:30',
                ])),
                'artis' => Artis::create($request->validate([
                    'NamaArtis' => 'required|string|max:100',
                    'Genre' => 'nullable|string|max:50',
                    'NegaraAsal' => 'nullable|string|max:50',
                ])),
                'rundown' => (function () use ($request) {
                    $v = $request->validate([
                        'KonserID' => 'required|integer',
                        'ArtisID' => 'required|integer',
                        'NamaPanggung' => 'required|string|max:100',
                        'JamMulai' => ['required', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
                        'JamSelesai' => ['required', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
                    ]);
                    if ($v['JamSelesai'] <= $v['JamMulai']) {
                        throw new \RuntimeException('Jam Selesai harus lebih besar dari Jam Mulai.');
                    }
                    $konser = Konser::findOrFail($v['KonserID']);
                    $tgl = substr((string) $konser->TanggalKonser, 0, 10);
                    $mulai = $tgl . ' ' . $v['JamMulai'] . ':00';
                    $selesai = $tgl . ' ' . $v['JamSelesai'] . ':00';

                    $bentrok = Rundown::where('KonserID', $v['KonserID'])
                        ->where(function ($q) use ($v, $mulai, $selesai) {
                            $q->where('ArtisID', $v['ArtisID'])
                              ->orWhere(function ($q2) use ($v, $mulai, $selesai) {
                                  $q2->where('NamaPanggung', $v['NamaPanggung'])
                                     ->where('JamMulai', '<', $selesai)
                                     ->where('JamSelesai', '>', $mulai);
                              });
                        })->exists();
                    if ($bentrok) {
                        throw new \RuntimeException('Artis sudah terjadwal di konser ini atau jadwal panggung bentrok.');
                    }

                    return Rundown::create([
                        'KonserID' => $v['KonserID'],
                        'ArtisID' => $v['ArtisID'],
                        'NamaPanggung' => $v['NamaPanggung'],
                        'JamMulai' => $mulai,
                        'JamSelesai' => $selesai,
                    ]);
                })(),
                'kategori' => KategoriTiket::create(array_merge($request->validate([
                    'KonserID' => 'required|integer',
                    'NamaKategori' => 'required|string|max:100',
                    'Harga' => 'required|numeric|min:0',
                    'Kuota' => 'required|integer|min:1',
                    'TanggalMulaiJual' => 'nullable|date',
                    'TanggalAkhirJual' => 'nullable|date',
                ]), ['Terjual' => 0])),
                'merchandise' => Merchandise::create(array_merge($request->validate([
                    'KonserID' => 'required|integer',
                    'NamaItem' => 'required|string|max:150',
                    'Harga' => 'required|numeric|min:0',
                    'Stok' => 'required|integer|min:0',
                ]), ['Terpesan' => 0])),
                'lokasi' => TitikLokasiVenue::create($request->validate([
                    'KonserID' => 'required|integer',
                    'NamaTitik' => 'required|string|max:100',
                    'KategoriLokasi' => 'required|string|max:50',
                    'KoordinatPeta' => 'nullable|string|max:100',
                    'StatusKepadatan' => 'required|string|max:30',
                ])),
                'pengumuman' => PengumumanVenue::create(array_merge($request->validate([
                    'KonserID' => 'required|integer',
                    'Judul' => 'required|string|max:150',
                    'IsiPengumuman' => 'required|string',
                ]), ['CreatedBy' => (int) (session('auth_user')['UserID'] ?? 1)])),
                'voting' => FanVoting::create($request->validate([
                    'KonserID' => 'required|integer',
                    'JudulPolling' => 'required|string|max:150',
                    'OpsiPilihan' => 'required|string',
                    'BatasWaktu' => 'required|date',
                ])),
                default => abort(404),
            };

            return redirect()->route('master.index', ['entity' => $entity])
                ->with('success', 'Data ' . strtoupper($entity) . ' berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->route('master.index', ['entity' => $entity])
                ->with('error', 'Gagal menambah data: ' . $e->getMessage());
        }
    }

    public function update(Request $request, string $entity, int $id)
    {
        try {
            match ($entity) {
                'users' => UserAccount::findOrFail($id)->update($request->validate([
                    'NamaLengkap' => 'required|string|max:100',
                    'Email' => 'required|email|max:100',
                    'NoHP' => 'nullable|string|max:20',
                    'RoleUser' => 'required|in:ADMIN,PENONTON,CREW',
                ])),
                'konser' => Konser::findOrFail($id)->update($request->validate([
                    'NamaKonser' => 'required|string|max:150',
                    'LokasiVenue' => 'required|string|max:150',
                    'TanggalKonser' => 'required|date',
                    'KapasitasTotal' => 'required|integer|min:1',
                    'StatusKonser' => 'required|string|max:30',
                ])),
                'artis' => Artis::findOrFail($id)->update($request->validate([
                    'NamaArtis' => 'required|string|max:100',
                    'Genre' => 'nullable|string|max:50',
                    'NegaraAsal' => 'nullable|string|max:50',
                ])),
                'rundown' => Rundown::findOrFail($id)->update($request->validate([
                    'KonserID' => 'required|integer',
                    'ArtisID' => 'required|integer',
                    'NamaPanggung' => 'required|string|max:100',
                    'JamMulai' => 'required',
                    'JamSelesai' => 'required',
                ])),
                'kategori' => KategoriTiket::findOrFail($id)->update($request->validate([
                    'KonserID' => 'required|integer',
                    'NamaKategori' => 'required|string|max:100',
                    'Harga' => 'required|numeric|min:0',
                    'Kuota' => 'required|integer|min:1',
                ])),
                'merchandise' => Merchandise::findOrFail($id)->update($request->validate([
                    'KonserID' => 'required|integer',
                    'NamaItem' => 'required|string|max:150',
                    'Harga' => 'required|numeric|min:0',
                    'Stok' => 'required|integer|min:0',
                ])),
                'lokasi' => TitikLokasiVenue::findOrFail($id)->update($request->validate([
                    'KonserID' => 'required|integer',
                    'NamaTitik' => 'required|string|max:100',
                    'KategoriLokasi' => 'required|string|max:50',
                    'KoordinatPeta' => 'nullable|string|max:100',
                    'StatusKepadatan' => 'required|string|max:30',
                ])),
                'pengumuman' => PengumumanVenue::findOrFail($id)->update($request->validate([
                    'KonserID' => 'required|integer',
                    'Judul' => 'required|string|max:150',
                    'IsiPengumuman' => 'required|string',
                    'CreatedBy' => 'required|integer',
                ])),
                'voting' => FanVoting::findOrFail($id)->update($request->validate([
                    'KonserID' => 'required|integer',
                    'JudulPolling' => 'required|string|max:150',
                    'OpsiPilihan' => 'required|string',
                    'BatasWaktu' => 'required|date',
                ])),
                default => abort(404),
            };

            return redirect()->route('master.index', ['entity' => $entity])
                ->with('success', 'Data ' . strtoupper($entity) . ' #' . $id . ' berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->route('master.index', ['entity' => $entity])
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(string $entity, int $id)
    {
        try {
            match ($entity) {
                'users' => UserAccount::findOrFail($id)->delete(),
                'konser' => Konser::findOrFail($id)->delete(),
                'artis' => Artis::findOrFail($id)->delete(),
                'rundown' => Rundown::findOrFail($id)->delete(),
                'kategori' => KategoriTiket::findOrFail($id)->delete(),
                'merchandise' => Merchandise::findOrFail($id)->delete(),
                'lokasi' => TitikLokasiVenue::findOrFail($id)->delete(),
                'pengumuman' => PengumumanVenue::findOrFail($id)->delete(),
                'voting' => FanVoting::findOrFail($id)->delete(),
                default => abort(404),
            };

            return redirect()->route('master.index', ['entity' => $entity])
                ->with('success', 'Data ' . strtoupper($entity) . ' #' . $id . ' berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->route('master.index', ['entity' => $entity])
                ->with('error', 'Gagal menghapus data (kemungkinan masih direferensikan oleh tabel lain): ' . $e->getMessage());
        }
    }
}
