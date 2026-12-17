<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const NEW = 0, PREPARING = 1, READY = 2, DONE = 3, CANCELLED = 4;

    /** Orders are only accepted or cancelled now; the older in-between statuses (1-3) all count as accepted. */
    public const ACCEPTED = self::PREPARING;
    /** Orders older than this many minutes are deleted automatically. */
    public const KEEP_MINUTES = 120;

    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['created_at' => 'datetime', 'status' => 'integer', 'total' => 'decimal:2'];

    public function isAccepted(): bool { return in_array($this->status, [self::PREPARING, self::READY, self::DONE], true); }

    /** Deletes every order older than KEEP_MINUTES (its lines go with it). Cheap; called on dashboard requests. */
    public static function prune(): int
    {
        return static::where('created_at', '<', now()->subMinutes(self::KEEP_MINUTES))->delete();
    }

    public function lines(): HasMany { return $this->hasMany(OrderLine::class); }
}
