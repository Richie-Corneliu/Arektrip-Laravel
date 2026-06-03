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
            
            // Tambahkan baris ini sebagai penghubung ke tabel users
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->foreignId('destination_id')->constrained()->onDelete('cascade');
            $table->string('customer_name');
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
