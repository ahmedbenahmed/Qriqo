<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach (['restaurants', 'categories', 'menu_items'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                // false = discount kept but switched off (not applied to prices)
                $t->boolean('discount_enabled')->default(true)->after('discount_percent');
            });
        }
    }

    public function down(): void
    {
        foreach (['restaurants', 'categories', 'menu_items'] as $table) {
            Schema::table($table, fn(Blueprint $t) => $t->dropColumn('discount_enabled'));
        }
    }
};
