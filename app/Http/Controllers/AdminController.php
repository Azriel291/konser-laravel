<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Tiket;
use App\Models\UserAccount;
use App\Services\StoredProcedureService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct(private StoredProcedureService $sp)
    {
    }

    public function index()
    {
        $admins = UserAccount::whereIn('RoleUser', ['ADMIN', 'CREW'])->orderBy('UserID')->get();
        if ($admins->isEmpty()) {
            $admins = UserAccount::orderBy('UserID')->get();
        }

        $pemesanans = Pemesanan::with(['user', 'verifier', 'tikets.kategori.konser'])
            ->orderByDesc('PemesananID')
            ->get();

        $tikets = Tiket::with(['pemesanan.user', 'kategori.konser'])
            ->orderByDesc('TiketID')
            ->get();

        return view('admin.index', compact('admins', 'pemesanans', 'tikets'));
    }

    public function verifikasiPembayaran(Request $request)
    {
        $data = $request->validate([
            'PemesananID' => 'required|integer',
            'AdminID' => 'required|integer',
            'StatusBaru' => 'required|in:LUNAS,DITOLAK',
        ]);

        $res = $this->sp->execute(
            'EXEC dbo.SP_VerifikasiPembayaran @PemesananID = ?, @AdminID = ?, @StatusBaru = ?',
            [(int) $data['PemesananID'], (int) $data['AdminID'], $data['StatusBaru']]
        );

        return redirect()
            ->route('admin.index')
            ->with($res['success'] ? 'success' : 'error', '[SP_VerifikasiPembayaran] ' . $res['message']);
    }

    public function checkInTiket(Request $request)
    {
        $data = $request->validate([
            'KodeTiket' => 'required|string|max:50',
        ]);

        $res = $this->sp->execute(
            'EXEC dbo.SP_CheckInTiket @KodeTiket = ?',
            [trim($data['KodeTiket'])]
        );

        return redirect()
            ->route('admin.index', ['tab' => 'checkin'])
            ->with($res['success'] ? 'checkin_success' : 'checkin_error', '[SP_CheckInTiket] ' . $res['message'])
            ->with('last_kode_tiket', trim($data['KodeTiket']));
    }
}
