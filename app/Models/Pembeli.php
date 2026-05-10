<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembeli extends Model
{
    protected $table = 'pembeli';

    protected $primaryKey = 'pembeli_id';

    public $timestamps = true;

    protected $fillable = [
        'nama_lengkap',
        'nomor_telepon',
        'email',
        'password',
        'status'
    ];

    protected $hidden = [
        'password'
    ];
}