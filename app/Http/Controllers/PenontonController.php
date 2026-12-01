<?php

namespace App\Http\Controllers;

use App\Models\FanVoting;
use App\Models\KategoriTiket;
use App\Models\Konser;
use App\Models\Merchandise;
use App\Models\OrderMerchandise;
use App\Models\Tiket;
use App\Models\UserAccount;
use App\Services\StoredProcedureService;
use Illuminate\Http\Request;

class PenontonController extends Controller
{
    public function __construct(private StoredProcedureService $sp)
    {
    }

    public function index(Request $request)
    {
        $users = UserAccount::orderBy('UserID')->get();
        $selectedUserId = (int) $request->query('user_id', $users->firstWhere('RoleUser', 'PENONTON')?->UserID ?? $users->first()?->UserID ?? 1);

        $konsers = Konser::with([
            'rundowns.artis',
            'kategoriTiket',
            'titikLokasi',
            'pengumuman.creator',
        ])->orderBy('TanggalKonser')->get();

        $kategoriList = KategoriTiket::with('konser')->orderBy('KonserID')->orderBy('Harga')->get();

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
            'users',
            'selectedUserId',
            'konsers',
            'kategoriList',
            'myTickets',
            'merchList',
            'myMerchOrders',
            'votings'
        ));
    }

    public function pesanTiket(Request $request)
    {
        $data = $request->validate([
            'UserID' => 'required|integer',
            'KategoriID' => 'required|integer',
            'Jumlah' => 'required|integer|min:1',
            'MetodeBayar' => 'required|string|max:50',
        ]);

        $res = $this->sp->execute(
            'EXEC dbo.SP_TambahPemesanan @UserID = ?, @KategoriID = ?, @Jumlah = ?, @MetodeBayar = ?',
            [(int) $data['UserID'], (int) $data['KategoriID'], (int) $data['Jumlah'], $data['MetodeBayar']]
        );

        return redirect()
            ->route('penonton.index', ['user_id' => $data['UserID'], 'tab' => 'tiket'])
            ->with($res['success'] ? 'success' : 'error', '[SP_TambahPemesanan] ' . $res['message']);
    }

    public function pesanMerch(Request $request)
    {
        $data = $request->validate([
            'UserID' => 'required|integer',
            'MerchID' => 'required|integer',
            'Jumlah' => 'required|integer|min:1',
            'MetodeBayar' => 'required|string|max:50',
        ]);

        $res = $this->sp->execute(
            'EXEC dbo.SP_PesanMerchandise @UserID = ?, @MerchID = ?, @Jumlah = ?, @MetodeBayar = ?',
            [(int) $data['UserID'], (int) $data['MerchID'], (int) $data['Jumlah'], $data['MetodeBayar']]
        );

        return redirect()
            ->route('penonton.index', ['user_id' => $data['UserID'], 'tab' => 'merch'])
            ->with($res['success'] ? 'success' : 'error', '[SP_PesanMerchandise] ' . $res['message']);
    }

    public function submitVoting(Request $request)
    {
        $data = $request->validate([
            'VotingID' => 'required|integer',
            'UserID' => 'required|integer',
            'PilihanOpsi' => 'required|string|max:150',
        ]);

        $res = $this->sp->execute(
            'EXEC dbo.SP_SubmitVoting @VotingID = ?, @UserID = ?, @PilihanOpsi = ?',
            [(int) $data['VotingID'], (int) $data['UserID'], $data['PilihanOpsi']]
        );

        return redirect()
            ->route('penonton.index', ['user_id' => $data['UserID'], 'tab' => 'voting'])
            ->with($res['success'] ? 'success' : 'error', '[SP_SubmitVoting] ' . $res['message']);
    }
}
