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
        Schema::create('orders', function (Blueprint $table) {
            $table->id('id_order'); 
            $table->string('invoice_number', 50);
            $table->unsignedBigInteger('id_client'); 
            $table->enum('status', ['Ordered', 'In Process', 'In Route', 'Delivered'])->default('Ordered');
            $table->dateTime('order_date');
            $table->text('delivery_address');
            $table->text('notes')->nullable();
            $table->boolean('is_deleted')->default(false);    
            $table->timestamps(); 
            $table->foreign('id_client')->references('id_client')->on('clients')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};