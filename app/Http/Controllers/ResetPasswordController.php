<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        DB::table('pembelis')
            ->where('email', $request->email)
            ->update([
                'password' => Hash::make($request->password)
            ]);

        return response()->json([
            'message' => 'Password berhasil direset'
        ]);
    }
}