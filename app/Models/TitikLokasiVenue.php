<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TitikLokasiVenue extends Model
{
    protected $table = 'TitikLokasiVenue';
    protected $primaryKey = 'LokasiID';
    public $timestamps = false;

    protected $fillable = [
        'KonserID',
        'NamaTitik',
        'KategoriLokasi',
        'KoordinatPeta',
        'StatusKepadatan',
    ];

    public function konser()
    {
        return $this->belongsTo(Konser::class, 'KonserID', 'KonserID');
    }
}
