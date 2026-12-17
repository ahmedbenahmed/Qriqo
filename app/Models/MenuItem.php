<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = [
        'discount_ends_at' => 'date',
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
        'discount_percent' => 'integer', 'discount_amount' => 'float',
        'price' => 'decimal:2',
    ];

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
}
