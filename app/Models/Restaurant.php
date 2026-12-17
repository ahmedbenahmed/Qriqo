<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Restaurant extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = [
        'discount_ends_at' => 'date',
        'is_suspended' => 'boolean',
        'created_at' => 'datetime',
        'discount_percent' => 'integer', 'discount_amount' => 'float',
    ];

    public function users(): HasMany { return $this->hasMany(User::class); }
    public function categories(): HasMany { return $this->hasMany(Category::class); }
    public function items(): HasMany { return $this->hasMany(MenuItem::class); }
    public function tables(): HasMany { return $this->hasMany(DiningTable::class); }
    public function orders(): HasMany { return $this->hasMany(Order::class); }
    public function announcements(): HasMany { return $this->hasMany(Announcement::class); }
}
