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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
            
            $table->string('customer_name'); // Pastikan baris ini ada
            $table->date('visit_date'); 
            $table->integer('quantity'); 
            $table->integer('total_price'); 
            $table->text('notes')->nullable(); 
            $table->string('status')->default('Menunggu Pembayaran'); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
