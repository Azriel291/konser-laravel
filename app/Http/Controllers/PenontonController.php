<?php

namespace App\Http\Controllers;

use App\Models\FanVoting;
use App\Models\KategoriTiket;
use App\Models\Konser;
use App\Models\Merchandise;
use App\Models\OrderMerchandise;
use App\Models\Tiket;
use App\Services\StoredProcedureService;
use Illuminate\Http\Request;

class PenontonController extends Controller
{
    public function __construct(private StoredProcedureService $sp)
    {
    }

    public function index()
    {
        $authUser = session('auth_user');
        $selectedUserId = (int) $authUser['UserID'];

        $konsers = Konser::with([
            'rundowns.artis',
            'kategoriTiket',
            'titikLokasi',
            'pengumuman.creator',
        ])->whereNotIn('StatusKonser', ['DRAFT', 'PLANNED'])->orderBy('TanggalKonser')->get();

        $kategoriList = KategoriTiket::with('konser')->orderBy('KonserID')->orderBy('Harga')->get();
        $selectedKonserId = (int) request()->query('konser_id', 0);
        $selectedKategoriId = (int) request()->query('kategori_id', 0);
        if ($selectedKategoriId === 0 && $selectedKonserId > 0) {
            $selectedKategoriId = (int) ($kategoriList->firstWhere('KonserID', $selectedKonserId)?->KategoriID ?? 0);
        }

        $myTickets = Tiket::with(['pemesanan.user', 'kategori.konser'])
            ->whereHas('pemesanan', fn ($q) => $q->where('UserID', $selectedUserId))
            ->orderByDesc('TiketID')
            ->get();

        $merchList = Merchandise::with('konser')->orderBy('KonserID')->get();

        $myMerchOrders = OrderMerchandise::with(['merchandise.konser', 'user'])
            ->where('UserID', $selectedUserId)
            ->orderByDesc('OrderMerchID')
            ->get();

        $votings = FanVoting::with(['konser', 'suara.user'])
            ->orderByDesc('VotingID')
            ->get();

        return view('penonton.index', compact(
            'authUser',
            'selectedUserId',
            'konsers',
            'kategoriList',
            'selectedKategoriId',
            'myTickets',
            'merchList',
            'myMerchOrders',
            'votings'
        ));
    }

    public function pesanTiket(Request $request)
    {
        $userId = (int) session('auth_user')['UserID'];
        $data = $request->validate([
            'KategoriID' => 'required|integer',
            'Jumlah' => 'required|integer|min:1',
            'MetodeBayar' => 'required|string|max:50',
        ]);

        $res = $this->sp->execute(
            'EXEC dbo.SP_TambahPemesanan @UserID = ?, @KategoriID = ?, @Jumlah = ?, @MetodeBayar = ?',
            [$userId, (int) $data['KategoriID'], (int) $data['Jumlah'], $data['MetodeBayar']]
        );

        return redirect()
            ->route('penonton.index', ['tab' => 'tiket_saya'])
            ->with($res['success'] ? 'success' : 'error', '[SP_TambahPemesanan] ' . $res['message']);
    }

    public function pesanMerch(Request $request)
    {
        $userId = (int) session('auth_user')['UserID'];
        $data = $request->validate([
            'MerchID' => 'required|integer',
            'Jumlah' => 'required|integer|min:1',
            'MetodeBayar' => 'required|string|max:50',
        ]);

        $res = $this->sp->execute(
            'EXEC dbo.SP_PesanMerchandise @UserID = ?, @MerchID = ?, @Jumlah = ?, @MetodeBayar = ?',
            [$userId, (int) $data['MerchID'], (int) $data['Jumlah'], $data['MetodeBayar']]
        );

        return redirect()
            ->route('penonton.index', ['tab' => 'tiket_saya'])
            ->with($res['success'] ? 'success' : 'error', '[SP_PesanMerchandise] ' . $res['message']);
    }

    public function submitVoting(Request $request)
    {
        $userId = (int) session('auth_user')['UserID'];
        $data = $request->validate([
            'VotingID' => 'required|integer',
            'PilihanOpsi' => 'required|string|max:150',
        ]);

        $res = $this->sp->execute(
            'EXEC dbo.SP_SubmitVoting @VotingID = ?, @UserID = ?, @PilihanOpsi = ?',
            [(int) $data['VotingID'], $userId, $data['PilihanOpsi']]
        );

        return redirect()
            ->route('penonton.index', ['tab' => 'voting'])
            ->with($res['success'] ? 'success' : 'error', '[SP_SubmitVoting] ' . $res['message']);
    }
}
