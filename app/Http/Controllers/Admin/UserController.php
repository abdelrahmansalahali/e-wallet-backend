<?php

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    /**
     * عرض كل المستخدمين
     */
    public function index()
    {
        $users = User::with('wallet')->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * عرض مستخدم واحد بالتفصيل
     */
    public function show($id)
    {
        $user = User::with(['wallet', 'referrals', 'transactions'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }
}
