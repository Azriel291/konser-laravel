<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAccount extends Model
{
    protected $table = 'Users';
    protected $primaryKey = 'UserID';
    public $timestamps = false;

    protected $fillable = [
        'NamaLengkap',
        'Email',
        'Password',
        'NoHP',
        'RoleUser',
        'CreatedAt',
    ];

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'UserID', 'UserID');
    }

    public function orderMerchandise()
    {
        return $this->hasMany(OrderMerchandise::class, 'UserID', 'UserID');
    }

    public function suaraVoting()
    {
        return $this->hasMany(SuaraVoting::class, 'UserID', 'UserID');
    }
}
