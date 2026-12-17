<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('slug', 40)->unique();
            $t->string('description', 500)->nullable();
            $t->string('logo_path')->nullable();
            $t->string('primary_color', 9)->default('#e85d04');
            $t->string('phone', 30)->nullable();
            $t->unsignedTinyInteger('discount_percent')->default(0);
            $t->date('discount_ends_at')->nullable();
            $t->boolean('is_suspended')->default(false);
            $t->string('plan', 20)->default('Free');
            $t->string('instagram', 300)->nullable();
            $t->string('snapchat', 300)->nullable();
            $t->string('tiktok', 300)->nullable();
            $t->string('x_twitter', 300)->nullable();
            $t->string('whatsapp', 300)->nullable();
            $t->string('website', 300)->nullable();
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('email', 200)->unique();
            $t->string('password');
            $t->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
        });

        Schema::create('admin_users', function (Blueprint $t) {
            $t->id();
            $t->string('email', 200)->unique();
            $t->string('password');
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $t->string('name', 100);
            $t->integer('sort_order')->default(0);
            $t->unsignedTinyInteger('discount_percent')->default(0);
            $t->date('discount_ends_at')->nullable();
        });

        Schema::create('menu_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name', 150);
            $t->string('description', 600)->nullable();
            $t->decimal('price', 18, 2)->default(0);
            $t->string('image_path')->nullable();
            $t->boolean('is_available')->default(true);
            $t->boolean('is_featured')->default(false);
            $t->unsignedTinyInteger('discount_percent')->default(0);
            $t->date('discount_ends_at')->nullable();
        });

        Schema::create('dining_tables', function (Blueprint $t) {
            $t->id();
            $t->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $t->string('name', 60);
            $t->string('token', 40)->unique();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $t->foreignId('table_id')->nullable()->constrained('dining_tables')->nullOnDelete();
            $t->string('table_name', 60)->default('');
            $t->string('notes', 500)->nullable();
            // 0 New, 1 Preparing, 2 Ready, 3 Done, 4 Cancelled
            $t->unsignedTinyInteger('status')->default(0);
            $t->decimal('total', 18, 2)->default(0);
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('order_lines', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->string('name', 150);
            $t->decimal('price', 18, 2);
            $t->integer('quantity');
        });

        Schema::create('announcements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $t->string('text', 200);
            $t->date('ends_at')->nullable();
            $t->boolean('is_active')->default(true);
            $t->integer('sort_order')->default(0);
            $t->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        foreach (['announcements', 'order_lines', 'orders', 'dining_tables', 'menu_items', 'categories', 'admin_users', 'users', 'restaurants'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
