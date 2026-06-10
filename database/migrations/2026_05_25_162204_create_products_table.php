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
        Schema::create('products', function (Blueprint $table) {
            $table->uuid();
            $table->string('hsn')->unique();
            $table->integer('product_code')->unique();
            $table->integer('price');
            $table->string('unit');
            $table->integer('gst');
            // $table->integer('c_gst')->nullable();
            // $table->integer('s_gst')->nullable();
            $table->integer('cess')->nullable();
            $table->boolean('is_forward_gst');
            $table->boolean('is_stock_available');
            $table->integer('available_stock');
            $table->integer('swiggy_price');
            $table->integer('zomato_price');
            $table->boolean('is_active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
