<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wallet;

class WalletController extends Controller
{
    /**
     * عرض كل المحافظ
     */
    public function index()
    {
        $wallets = Wallet::with('user')->latest()->paginate(10);
        return view('admin.wallets.index', compact('wallets'));
    }

    /**
     * عرض محفظة معينة بالتفصيل
     */
    public function show($id)
    {
        $wallet = Wallet::with(['user', 'transactions'])->findOrFail($id);
        return view('admin.wallets.show', compact('wallet'));
    }
}
