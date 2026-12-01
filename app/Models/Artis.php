<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artis extends Model
{
    protected $table = 'Artis';
    protected $primaryKey = 'ArtisID';
    public $timestamps = false;

    protected $fillable = [
        'NamaArtis',
        'Genre',
        'NegaraAsal',
    ];

    public function rundowns()
    {
        return $this->hasMany(Rundown::class, 'ArtisID', 'ArtisID');
    }
}
