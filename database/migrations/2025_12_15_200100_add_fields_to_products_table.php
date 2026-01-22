<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('name');
            $table->text('description');
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedInteger('stock')->default(0);
            $table->string('sku')->nullable()->index();
            $table->string('category')->nullable()->index(); // e.g., 'celular', 'pc', 'iphone', 'accesorio'
            $table->string('brand')->nullable();
            $table->string('device_type')->nullable()->index(); // 'pc' | 'celular' | 'iphone'
            $table->boolean('is_featured')->default(false);
            $table->json('tags')->nullable();
            $table->string('image_path')->nullable(); // storage path (public disk)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'name', 'description', 'price', 'stock', 'sku', 'category', 'brand', 'device_type', 'is_featured', 'tags', 'image_path'
            ]);
        });
    }
};
