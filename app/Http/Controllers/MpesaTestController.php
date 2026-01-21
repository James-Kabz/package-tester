<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mpesa;

class MpesaTestController extends Controller
{
    public function b2c(Request $request)
    {
        $data = $request->validate([
            'phone'   => 'required|string',
            'amount'  => 'required|numeric|min:1',
            'remarks' => 'nullable|string',
        ]);


        $response = Mpesa::b2c()->send($data);
        
        return response()->json([
            'success' => true,
            'data'    => $response,
        ]);
    }
}
