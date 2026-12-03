<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\OrderProducts;
use App\Models\Orders;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_products', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id')->index();
            $table->string('name');
            $table->string('category');
            $table->text('description');
            $table->text('attributes_description');
            $table->integer('quantity');
            $table->decimal('price', 15, 4);
            $table->decimal('discount_amount', 15, 4)->nullable();
            $table->decimal('discount_percentage', 5, 2)->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_products');
    }
};
