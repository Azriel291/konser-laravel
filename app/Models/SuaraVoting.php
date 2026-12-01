<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuaraVoting extends Model
{
    protected $table = 'SuaraVoting';
    protected $primaryKey = 'SuaraID';
    public $timestamps = false;

    protected $fillable = [
        'VotingID',
        'UserID',
        'PilihanOpsi',
        'WaktuVote',
    ];

    public function voting()
    {
        return $this->belongsTo(FanVoting::class, 'VotingID', 'VotingID');
    }

    public function user()
    {
        return $this->belongsTo(UserAccount::class, 'UserID', 'UserID');
    }
}
