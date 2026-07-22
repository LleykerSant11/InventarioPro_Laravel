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
            $table->string('code')->unique();           // Código/SKU
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('category_id')->constrained()->onDelete('restrict');
            $table->foreignId('supplier_id')->nullable()->constrained()->onDelete('set null');
            $table->string('unit')->default('unidad');  // unidad, kg, litro, caja, etc.
            $table->decimal('purchase_price', 10, 2)->default(0); // Precio compra
            $table->decimal('sale_price', 10, 2)->default(0);     // Precio venta
            $table->integer('stock')->default(0);
            $table->integer('stock_min')->default(5);  // Alerta stock mínimo
            $table->string('image')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
