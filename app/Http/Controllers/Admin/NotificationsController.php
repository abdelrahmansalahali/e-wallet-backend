<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Http\Controllers\Admin\Notifications;
class NotificationsController extends Controller
{
    public function index()
    {
        $admin = auth('admin')->user();
        $notifications = $admin->notifications()->latest()->get();
        return view('admin.notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $admin = auth('admin')->user();
        $notification = $admin->notifications()->where('id', $id)->first();
        if ($notification) {
            $notification->markAsRead();
        }
        return back();
    }
}
