<?php


namespace JamesKabz\MpesaPkg\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;


class MpesaController extends Controller
{
    public function b2cResult(Request $request)
    {
        DB::table('mpesa_b2c_callbacks')->insert([
            'result_type' => $request->input('Result.ResultType'),
            'result_code' => $request->input('Result.ResultCode'),
            'result_desc' => $request->input('Result.ResultDesc'),
            'originator_conversation_id' => $request->input('Result.OriginatorConversationID'),
            'conversation_id' => $request->input('Result.ConversationID'),
            'transaction_id' => $request->input('Result.TransactionID'),
            'payload' => json_encode($request->all()),
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }


    public function b2cTimeout(Request $request)
    {
        DB::table('mpesa_b2c_callbacks')->insert([
            'result_desc' => 'Timeout',
            'payload' => json_encode($request->all()),
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}
