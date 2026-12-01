<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'Pemesanan';
    protected $primaryKey = 'PemesananID';
    public $timestamps = false;

    protected $fillable = [
        'UserID',
        'TanggalPesan',
        'TotalBayar',
        'MetodeBayar',
        'TanggalBayar',
        'StatusPembayaran',
        'VerifiedBy',
    ];

    public function user()
    {
        return $this->belongsTo(UserAccount::class, 'UserID', 'UserID');
    }

    public function verifier()
    {
        return $this->belongsTo(UserAccount::class, 'VerifiedBy', 'UserID');
    }

    public function tikets()
    {
        return $this->hasMany(Tiket::class, 'PemesananID', 'PemesananID');
    }
}
