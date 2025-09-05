<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = ['slug','name','description'];

    public function admins()
    {
        return $this->belongsToMany(Admin::class, 'admin_permission');
    }
}
