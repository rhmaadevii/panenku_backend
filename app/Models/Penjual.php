<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjual extends Model
{
    protected $table = 'penjual';

    protected $primaryKey = 'penjual_id';

protected $fillable = [
    'nama_lengkap',
    'nomor_telepon',
    'email',
    'password',
    'nama_toko',
    'alamat_toko',
    'deskripsi_toko',
    'jasa_pengiriman',
    'qris_code',
    'status'
];

    protected $hidden = [
        'password'
    ];
}