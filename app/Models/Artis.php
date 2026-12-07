<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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

    public static function photoSlug(?string $namaArtis): string
    {
        return Str::slug((string) $namaArtis);
    }

    public static function photoUrlByName(?string $namaArtis): string
    {
        $slug = self::photoSlug($namaArtis);

        if ($slug !== '') {
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                $relative = "images/artis/{$slug}.{$ext}";
                if (file_exists(public_path($relative))) {
                    return asset($relative);
                }
            }
        }

        return asset('images/artis/default-artis.svg');
    }

    public function getPhotoSlugAttribute(): string
    {
        return self::photoSlug($this->NamaArtis);
    }

    public function getPhotoUrlAttribute(): string
    {
        return self::photoUrlByName($this->NamaArtis);
    }
}
