<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembeli;
use Illuminate\Support\Facades\Hash;

class AuthPembeliController extends Controller
{
    public function register(Request $request)
    {
        $pembeli = Pembeli::create([
            'nama_lengkap' => $request->nama_lengkap,
            'nomor_telepon' => $request->nomor_telepon,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => 'aktif'
        ]);

        return response()->json([
            'message' => 'Register berhasil',
            'data' => $pembeli
        ]);
    }

    public function login(Request $request)
    {
        $pembeli = Pembeli::where('email', $request->email)->first();

        if (!$pembeli || !Hash::check($request->password, $pembeli->password)) {
            return response()->json([
                'message' => 'Email atau password salah'
            ], 401);
        }

        return response()->json([
            'message' => 'Login berhasil',
            'data' => $pembeli
        ]);
    }

    public function resetPassword(Request $request)
    {
        $pembeli = Pembeli::where('email', $request->email)->first();

        if (!$pembeli) {
            return response()->json([
                'message' => 'Email tidak ditemukan'
            ], 404);
        }

        $pembeli->password = Hash::make($request->password_baru);
        $pembeli->save();

        return response()->json([
            'message' => 'Password berhasil direset'
        ]);
    }
}