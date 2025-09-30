<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_otps extends Model
{
    //
     protected $primaryKey = 'idOTP';
    protected $table = 'user_otps';
    public $incrementing = true;
    protected $keyType = 'int';


    protected $fillable = [
        'user_id',
        'otp_code',
        'token',
        'expires_at',       
    ];

     protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}