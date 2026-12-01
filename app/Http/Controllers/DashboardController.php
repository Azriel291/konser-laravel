<?php

namespace App\Http\Controllers;

use App\Models\FanVoting;
use App\Models\KategoriTiket;
use App\Models\Konser;
use App\Models\Merchandise;
use App\Models\Pemesanan;
use App\Models\Tiket;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKonser = Konser::count();
        $totalKuota = (int) KategoriTiket::sum('Kuota');
        $totalTerjual = (int) KategoriTiket::sum('Terjual');
        $sisaKuota = max(0, $totalKuota - $totalTerjual);

        $pendapatanLunas = (float) Pemesanan::where('StatusPembayaran', 'LUNAS')->sum('TotalBayar');
        $transaksiPending = Pemesanan::where('StatusPembayaran', 'PENDING')->count();
        $transaksiLunas = Pemesanan::where('StatusPembayaran', 'LUNAS')->count();
        $tiketTerpakai = Tiket::where('StatusTiket', 'TERPAKAI')->count();
        $totalTiket = Tiket::count();

        $totalStokMerch = (int) Merchandise::sum('Stok');
        $totalTerpesanMerch = (int) Merchandise::sum('Terpesan');
        $sisaStokMerch = max(0, $totalStokMerch - $totalTerpesanMerch);

        $konserList = Konser::with(['kategoriTiket', 'merchandise'])->orderBy('TanggalKonser')->get();

        $votings = FanVoting::with(['konser', 'suara'])->orderByDesc('VotingID')->get()->map(function ($voting) {
            $counts = $voting->suara->groupBy('PilihanOpsi')->map->count();
            $totalVotes = $voting->suara->count();
            $options = $voting->parsed_options;
            foreach ($counts->keys() as $opt) {
                if (!in_array($opt, $options, true)) {
                    $options[] = $opt;
                }
            }
            $results = [];
            foreach ($options as $opt) {
                $c = (int) ($counts[$opt] ?? 0);
                $results[] = [
                    'opsi' => $opt,
                    'jumlah' => $c,
                    'persen' => $totalVotes > 0 ? round(($c / $totalVotes) * 100, 1) : 0,
                ];
            }
            $voting->results = $results;
            $voting->total_votes = $totalVotes;
            return $voting;
        });

        $recentOrders = Pemesanan::with(['user', 'tikets.kategori.konser'])
            ->orderByDesc('PemesananID')
            ->limit(6)
            ->get();

        return view('dashboard', compact(
            'totalKonser',
            'totalKuota',
            'totalTerjual',
            'sisaKuota',
            'pendapatanLunas',
            'transaksiPending',
            'transaksiLunas',
            'tiketTerpakai',
            'totalTiket',
            'totalStokMerch',
            'totalTerpesanMerch',
            'sisaStokMerch',
            'konserList',
            'votings',
            'recentOrders'
        ));
    }
}
