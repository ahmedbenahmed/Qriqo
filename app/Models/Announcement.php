<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['ends_at' => 'date', 'is_active' => 'boolean', 'created_at' => 'datetime'];

    public function isLive(): bool
    {
        return $this->is_active && ($this->ends_at === null || $this->ends_at->startOfDay()->gte(today()));
    }
}
