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
        ])
            ->whereNotIn('StatusKonser', ['DRAFT', 'PLANNED'])
            ->orderByRaw("CASE StatusKonser WHEN 'UPCOMING' THEN 1 WHEN 'ONGOING' THEN 2 WHEN 'PLANNED' THEN 3 WHEN 'COMPLETED' THEN 4 ELSE 5 END")
            ->orderBy('TanggalKonser')
            ->take(3)
            ->get();

        $rundowns = DB::table('VW_JadwalRundownKonser')
            ->orderBy('TanggalKonser')
            ->orderBy('JamMulai')
            ->get();

        $merchList = Merchandise::with('konser')->orderBy('KonserID')->get();

        return view('home', compact('konsers', 'rundowns', 'merchList'));
    }

    public function konserLibrary()
    {
        $konsers = Konser::with(['kategoriTiket'])
            ->whereNotIn('StatusKonser', ['DRAFT', 'PLANNED'])
            ->orderByRaw("CASE StatusKonser WHEN 'UPCOMING' THEN 1 WHEN 'ONGOING' THEN 2 WHEN 'PLANNED' THEN 3 WHEN 'COMPLETED' THEN 4 ELSE 5 END")
            ->orderBy('TanggalKonser')
            ->get();
        return view('konser-library', compact('konsers'));
    }
}
