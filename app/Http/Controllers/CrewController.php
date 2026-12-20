<?php

namespace App\Http\Controllers;

use App\Models\OrderMerchandise;
use App\Models\Tiket;
use App\Models\TitikLokasiVenue;
use App\Services\StoredProcedureService;
use Illuminate\Http\Request;

class CrewController extends Controller
{
    public function __construct(private StoredProcedureService $sp)
    {
    }

    public function index()
    {
        $tikets = Tiket::with(['pemesanan.user', 'kategori.konser'])
            ->orderBy('TiketID')
            ->get();

        $lokasis = TitikLokasiVenue::with('konser')
            ->orderBy('KonserID')
            ->orderBy('LokasiID')
            ->get();

        $merchOrders = OrderMerchandise::with(['user', 'merchandise.konser'])
            ->orderBy('OrderMerchID')
            ->get();

        return view('crew.index', compact('tikets', 'lokasis', 'merchOrders'));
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
            ->route('crew.index')
            ->with($res['success'] ? 'checkin_success' : 'checkin_error', '[SP_CheckInTiket] ' . $res['message'])
            ->with('last_kode_tiket', trim($data['KodeTiket']));
    }

    public function updateKepadatan(Request $request, int $id)
    {
        $data = $request->validate([
            'StatusKepadatan' => 'required|in:LANCAR,SEDANG,RAMAI,PADAT,PENUH',
        ]);

        $lokasi = TitikLokasiVenue::findOrFail($id);
        $lokasi->update(['StatusKepadatan' => $data['StatusKepadatan']]);

        return redirect()
            ->route('crew.index')
            ->with('success', 'Status kepadatan "' . $lokasi->NamaTitik . '" diperbarui menjadi ' . $data['StatusKepadatan'] . '.');
    }

    public function pickupMerch(Request $request, int $id)
    {
        $order = OrderMerchandise::findOrFail($id);
        $order->update(['StatusPickup' => 'SUDAH_DIAMBIL']);

        return redirect()
            ->route('crew.index')
            ->with('success', 'Merchandise dengan Kode Pickup ' . $order->KodePickup . ' telah ditandai SUDAH_DIAMBIL.');
    }

    public function pickupMerchByCode(Request $request)
    {
        $data = $request->validate([
            'KodePickup' => 'required|string|max:50',
        ]);

        $kode = trim($data['KodePickup']);
        $order = OrderMerchandise::where('KodePickup', $kode)->first();

        if (!$order) {
            return redirect()->route('crew.index')->with('error', 'Kode Pickup "' . $kode . '" tidak ditemukan.');
        }

        if ($order->StatusPickup === 'SUDAH_DIAMBIL') {
            return redirect()->route('crew.index')->with('error', 'Merchandise "' . $kode . '" sudah pernah diambil (SUDAH_DIAMBIL).');
        }

        $order->update(['StatusPickup' => 'SUDAH_DIAMBIL']);

        return redirect()
            ->route('crew.index')
            ->with('success', 'Merchandise "' . $kode . '" (' . ($order->merchandise->NamaItem ?? 'Item') . ') berhasil diserahkan (SUDAH_DIAMBIL).');
    }
}
