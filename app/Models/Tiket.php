<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $table = 'Tiket';
    protected $primaryKey = 'TiketID';
    public $timestamps = false;

    protected $fillable = [
        'PemesananID',
        'KategoriID',
        'KodeTiket',
        'StatusTiket',
        'WaktuCheckIn',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'PemesananID', 'PemesananID');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriTiket::class, 'KategoriID', 'KategoriID');
    }
}
