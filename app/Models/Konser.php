<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konser extends Model
{
    protected $table = 'Konser';
    protected $primaryKey = 'KonserID';
    public $timestamps = false;

    protected $fillable = [
        'NamaKonser',
        'LokasiVenue',
        'TanggalKonser',
        'KapasitasTotal',
        'StatusKonser',
    ];

    public function rundowns()
    {
        return $this->hasMany(Rundown::class, 'KonserID', 'KonserID');
    }

    public function kategoriTiket()
    {
        return $this->hasMany(KategoriTiket::class, 'KonserID', 'KonserID');
    }

    public function titikLokasi()
    {
        return $this->hasMany(TitikLokasiVenue::class, 'KonserID', 'KonserID');
    }

    public function pengumuman()
    {
        return $this->hasMany(PengumumanVenue::class, 'KonserID', 'KonserID');
    }

    public function merchandise()
    {
        return $this->hasMany(Merchandise::class, 'KonserID', 'KonserID');
    }

    public function fanVoting()
    {
        return $this->hasMany(FanVoting::class, 'KonserID', 'KonserID');
    }
}
