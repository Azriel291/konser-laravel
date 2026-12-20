<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriTiket extends Model
{
    protected $table = 'KategoriTiket';
    protected $primaryKey = 'KategoriID';
    public $timestamps = false;

    protected $fillable = [
        'KonserID',
        'NamaKategori',
        'Harga',
        'Kuota',
        'Terjual',
        'TanggalMulaiJual',
        'TanggalAkhirJual',
    ];

    public function konser()
    {
        return $this->belongsTo(Konser::class, 'KonserID', 'KonserID');
    }

    public function tikets()
    {
        return $this->hasMany(Tiket::class, 'KategoriID', 'KategoriID');
    }

    public function getSisaKuotaAttribute(): int
    {
        return max(0, (int) $this->Kuota - (int) $this->Terjual);
    }
}
