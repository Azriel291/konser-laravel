<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Merchandise extends Model
{
    protected $table = 'Merchandise';
    protected $primaryKey = 'MerchID';
    public $timestamps = false;

    protected $fillable = [
        'KonserID',
        'NamaItem',
        'Harga',
        'Stok',
        'Terpesan',
    ];

    public function konser()
    {
        return $this->belongsTo(Konser::class, 'KonserID', 'KonserID');
    }

    public function orders()
    {
        return $this->hasMany(OrderMerchandise::class, 'MerchID', 'MerchID');
    }

    public function getSisaStokAttribute(): int
    {
        return max(0, (int) $this->Stok - (int) $this->Terpesan);
    }
}
