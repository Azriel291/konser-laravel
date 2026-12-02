<?php

namespace App\Http\Controllers;

use App\Models\Konser;
use App\Models\Merchandise;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $konsers = Konser::with([
            'kategoriTiket',
            'titikLokasi',
            'pengumuman.creator',
        ])->orderBy('TanggalKonser')->get();

        $rundowns = DB::table('VW_JadwalRundownKonser')
            ->orderBy('TanggalKonser')
            ->orderBy('JamMulai')
            ->get();

        $merchList = Merchandise::with('konser')->orderBy('KonserID')->get();

        return view('home', compact('konsers', 'rundowns', 'merchList'));
    }

    public function konserLibrary()
    {
        $konsers = Konser::with(['kategoriTiket'])->orderBy('TanggalKonser')->get();
        return view('konser-library', compact('konsers'));
    }
}
