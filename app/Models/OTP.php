<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OTP extends Model
{

    protected $table = 'otps';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'email',
        'token',
        'expires_at'
    ];
}
