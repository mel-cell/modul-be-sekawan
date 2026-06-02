<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("products", function (Blueprint $table) {
            $table->uuid("product_id")->primary();
            $table->string("product_name", 100)->nullable(false);
            $table->integer("product_stock")->nullable(false);
            $table->integer("product_price")->nullable(false);
            $table->uuid("category_id")->nullable();
            $table->timestamps();
            
            //relasi
            $table->foreign("category_id")->references("category_id")->on("categories")->onDelete("set null");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("products");
    }
};
