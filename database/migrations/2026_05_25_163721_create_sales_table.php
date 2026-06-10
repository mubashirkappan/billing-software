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
        Schema::create('sales', function (Blueprint $table) {
            $table->uuid();
            $table->unsignedInteger('sale_id')->unique();
            $table->float('total_amount');
            $table->integer('total_items');
            $table->float('gst');
            $table->float('c_gst');
            $table->float('c_gst');
            $table->string('customer_name')->nullable();
            $table->string('customer_number')->nullable();
            $table->string('customer_gst')->nullable();
            $table->enum('payment_type', ['cash', 'card', 'upi']);
            $table->integer('employee_id');
            $table->timestamps();
        });
             }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
