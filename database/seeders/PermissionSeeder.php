<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Admin;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $perms = [
            ['slug'=>'can_accept_withdrawals','name'=>'Accept Withdrawals'],
            ['slug'=>'can_reject_withdrawals','name'=>'Reject Withdrawals'],
            ['slug'=>'can_accept_topup','name'=>'Accept Topups'],
            ['slug'=>'can_reject_topup','name'=>'Reject Topups'],
        ];

        foreach ($perms as $p) {
            Permission::firstOrCreate(['slug'=>$p['slug']], $p);
        }

        // assign all perms to first admin (optional)
        $admin = Admin::first();
        if ($admin) {
            $admin->permissions()->sync(Permission::all()->pluck('id')->toArray());
        }
    }
}
