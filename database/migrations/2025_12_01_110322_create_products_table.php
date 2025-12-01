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
            $table->id(); // Kolom ID otomatis
            
            // Kolom SKU: Tipe String & Harus Unik (WID-001)
            $table->string('sku')->unique();
            
            // Kolom Name: Tipe String (Wireless Mouse)
            $table->string('name');
            
            // Kolom Stock: Tipe Integer/Angka (150)
            $table->integer('stock');
            
            // Kolom Description: Tipe Text & Boleh Kosong (Optional)
            $table->text('description')->nullable();
            
            $table->timestamps(); // Kolom created_at & updated_at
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
