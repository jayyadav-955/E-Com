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
        $table->id(); // Primary key
        $table->string('name'); // Product name
        $table->string('sku')->unique(); // SKU, unique identifier
        $table->decimal('price', 10, 2); // Price with 2 decimal places
        $table->timestamps(); // created_at and updated_at
    });
}

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
