<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FanVoting extends Model
{
    protected $table = 'FanVoting';
    protected $primaryKey = 'VotingID';
    public $timestamps = false;

    protected $fillable = [
        'KonserID',
        'JudulPolling',
        'OpsiPilihan',
        'BatasWaktu',
    ];

    public function konser()
    {
        return $this->belongsTo(Konser::class, 'KonserID', 'KonserID');
    }

    public function suara()
    {
        return $this->hasMany(SuaraVoting::class, 'VotingID', 'VotingID');
    }

    /**
     * Parse OpsiPilihan whether stored as JSON array or comma/semicolon/pipe separated string.
     */
    public function getParsedOptionsAttribute(): array
    {
        $raw = trim((string) $this->OpsiPilihan);
        if ($raw === '') {
            return [];
        }

        if (str_starts_with($raw, '[')) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return array_values(array_filter(array_map('trim', $decoded), fn ($v) => $v !== ''));
            }
        }

        $parts = preg_split('/[,;|]/', $raw) ?: [];
        return array_values(array_filter(array_map('trim', $parts), fn ($v) => $v !== ''));
    }
}
