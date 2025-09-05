<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Topup;
use App\Models\Withdrawal;
use App\Models\Transaction;

class ReportController extends Controller
{
    public function index()
    {
        $totalUsers       = User::count();
        $totalWallets     = Wallet::count();

        $totalTopups      = Topup::where('status', 'approved')->sum('amount');
        $totalWithdrawals = Withdrawal::where('status', 'approved')->sum('amount');

        $totalAvailable   = Wallet::sum('balance_available');
        $totalOnHold      = Wallet::sum('balance_on_hold');

        $totalTransactions = Transaction::count();

        return view('admin.reports.index', compact(
            'totalUsers',
            'totalWallets',
            'totalTopups',
            'totalWithdrawals',
            'totalAvailable',
            'totalOnHold',
            'totalTransactions'
        ));
    }
}
