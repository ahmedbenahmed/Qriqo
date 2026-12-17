<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminUser extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $hidden = ['password'];
}
