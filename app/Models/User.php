<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Restaurant owner account. */
class User extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $hidden = ['password'];

    public function restaurant(): BelongsTo { return $this->belongsTo(Restaurant::class); }
}
