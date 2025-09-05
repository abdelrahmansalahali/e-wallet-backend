<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $wallet = $user->wallet()->first();

        return response()->json([
            'wallet' => $wallet,
        ]);
    }

    public function transactions(Request $request)
    {
        $user = $request->user();
        $txs = $user->wallet ? $user->wallet->transactions()->latest()->paginate(20) : collect();
        return response()->json($txs);
    }
}
