<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengumumanVenue extends Model
{
    protected $table = 'PengumumanVenue';
    protected $primaryKey = 'PengumumanID';
    public $timestamps = false;

    protected $fillable = [
        'KonserID',
        'Judul',
        'IsiPengumuman',
        'WaktuPublikasi',
        'CreatedBy',
    ];

    public function konser()
    {
        return $this->belongsTo(Konser::class, 'KonserID', 'KonserID');
    }

    public function creator()
    {
        return $this->belongsTo(UserAccount::class, 'CreatedBy', 'UserID');
    }
}
