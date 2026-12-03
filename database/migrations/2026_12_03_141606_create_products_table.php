
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Basic product information
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->unique()->nullable();
            $table->string('emoji')->nullable();
            $table->text('description')->nullable();

            // Category
            $table->string('category')->nullable();

            // Pricing
            $table->decimal('price', 10, 2);
            $table->decimal('discount', 5, 2)->default(0);

            // Inventory
            $table->unsignedInteger('stock')->default(0);

            // Product image
            $table->string('image')->nullable();

            // Product status
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);

            // Timestamps
            $table->timestamps();
            $table->softDeletes();

            // Useful database indexes
            $table->index('category');
            $table->index('is_active');
            $table->index('is_featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
