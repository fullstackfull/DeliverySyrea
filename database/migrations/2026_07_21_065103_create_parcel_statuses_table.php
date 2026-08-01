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
        Schema::create('parcel_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique(); // رقم الـ Order من WooCommerce
            $table->string('platform');
            $table->tinyInteger('parcel_created')->default(0); // 1 = تانشأ، 0 = ما تانشأ
            $table->string('status')->default('processing'); // processing / cancelled / completed
            $table->decimal('required_amount', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parcel_statuses');
    }
};
