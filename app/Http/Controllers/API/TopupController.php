<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Topup;
use Illuminate\Support\Facades\Validator;
use App\Notifications\NewRequestNotification;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewTopupNotification;

class TopupController extends Controller
{
    public function index(Request $request)
    {
        $topups = $request->user()->topups()->latest()->get();
        return response()->json($topups);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'meta' => 'nullable|array'
        ]);

        $topup = Topup::create([
            'user_id' => $request->user()->id,
            'amount' => $data['amount'],
            'status' => 'pending',
            'meta' => $data['meta'] ?? null,
        ]);
            Notification::send(Admin::all(), new NewRequestNotification($topup, 'topup'));
        // TODO: dispatch notification to admins (use Laravel Notifications)
        // Notification::send(Admin::all(), new NewRequestNotification($topup));

        return response()->json([
            'message' => 'Top-up request created and pending admin approval.',
            'topup' => $topup,
        ], 201);

         $admins = Admin::all();
        Notification::send($admins, new NewTopupNotification($topup));

        return response()->json([
            'message' => 'Top-up request created',
            'data' => $topup
        ], 201);
    }
}
