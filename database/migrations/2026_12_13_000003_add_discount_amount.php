<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach (['restaurants', 'categories', 'menu_items'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                // Fixed discount in riyals. A discount is either a percent or a fixed amount, never both.
                $t->decimal('discount_amount', 8, 2)->default(0)->after('discount_percent');
            });
        }
    }

    public function down(): void
    {
        foreach (['restaurants', 'categories', 'menu_items'] as $table) {
            Schema::table($table, fn(Blueprint $t) => $t->dropColumn('discount_amount'));
        }
    }
};
