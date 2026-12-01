<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rundown extends Model
{
    protected $table = 'Rundown';
    protected $primaryKey = 'RundownID';
    public $timestamps = false;

    protected $fillable = [
        'KonserID',
        'ArtisID',
        'NamaPanggung',
        'JamMulai',
        'JamSelesai',
    ];

    public function konser()
    {
        return $this->belongsTo(Konser::class, 'KonserID', 'KonserID');
    }

    public function artis()
    {
        return $this->belongsTo(Artis::class, 'ArtisID', 'ArtisID');
    }
}
