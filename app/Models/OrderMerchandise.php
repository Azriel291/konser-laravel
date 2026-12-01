<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderMerchandise extends Model
{
    protected $table = 'OrderMerchandise';
    protected $primaryKey = 'OrderMerchID';
    public $timestamps = false;

    protected $fillable = [
        'UserID',
        'MerchID',
        'Jumlah',
        'TotalHarga',
        'MetodeBayar',
        'KodePickup',
        'StatusPickup',
        'TanggalOrder',
    ];

    public function user()
    {
        return $this->belongsTo(UserAccount::class, 'UserID', 'UserID');
    }

    public function merchandise()
    {
        return $this->belongsTo(Merchandise::class, 'MerchID', 'MerchID');
    }
}
