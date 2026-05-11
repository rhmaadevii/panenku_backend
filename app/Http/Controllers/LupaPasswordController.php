<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class LupaPasswordController extends Controller
{
    public function sendResetLink(Request $request)
    {
$link = 'http://127.0.0.1:5501/reset_password_pelanggan.html?email=' . $request->email;

Mail::raw(
    'Klik link ini untuk reset password:

' . $link,

    function ($message) use ($request) {

        $message->to($request->email)
                ->subject('Reset Password PanenKu');

    }
);

        return response()->json([
            'message' => 'Link reset berhasil dikirim'
        ]);
    }
}