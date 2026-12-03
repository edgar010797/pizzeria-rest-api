<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Orders;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->index();
            $table->integer('payment_type_id')->index();
            $table->integer('order_status_id')->index();
            $table->integer('delivery_type_id')->index();
            $table->string('home');
            $table->string('apartment');
            $table->string('entrance');
            $table->string('floor');
            $table->string('street');
            $table->string('city');
            $table->string('name');
            $table->string('phone');
            $table->string('comment');
            $table->dateTime('prepare_in_time')->nullable()->default(null);
            $table->softDeletes();
            $table->timestamps();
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
