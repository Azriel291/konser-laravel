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
            ->orderByDesc('TiketID')
            ->get();

        $lokasis = TitikLokasiVenue::with('konser')
            ->orderBy('KonserID')
            ->orderBy('LokasiID')
            ->get();

        $merchOrders = OrderMerchandise::with(['user', 'merchandise.konser'])
            ->orderByDesc('OrderMerchID')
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
}
