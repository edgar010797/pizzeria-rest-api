<?php

use App\Models\Products;
use App\Models\Discounts;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->decimal('discount_amount', 15, 4)->nullable();
            $table->decimal('discount_percentage', 5, 2)->nullable();
            $table->dateTime('date_start');
            $table->dateTime('date_end');
            $table->boolean('published');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
