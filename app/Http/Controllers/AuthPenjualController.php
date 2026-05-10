<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjual;
use Illuminate\Support\Facades\Hash;

class AuthPenjualController extends Controller
{
    
public function register(Request $request)
{
    $penjual = Penjual::create([
        'nama_lengkap' => $request->nama_lengkap,
        'nomor_telepon' => $request->nomor_telepon,
        'email' => $request->email,
        'password' => Hash::make($request->password),

        'nama_toko' => $request->nama_toko,

        'alamat_toko' => $request->alamat_toko,
        'deskripsi_toko' => $request->deskripsi_toko,
        'jasa_pengiriman' => $request->jasa_pengiriman,

        'status' => 'aktif'
    ]);

    return response()->json([
        'message' => 'Register penjual berhasil',
        'data' => $penjual
    ]);
}

    public function login(Request $request)
    {
        $penjual = Penjual::where('email', $request->email)->first();

        if (!$penjual || !Hash::check($request->password, $penjual->password)) {
            return response()->json([
                'message' => 'Email atau password salah'
            ], 401);
        }

        return response()->json([
            'message' => 'Login penjual berhasil',
            'data' => $penjual
        ]);
    }
}