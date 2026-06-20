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
        Schema::create('merchant_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable()->index();
            $table->bigInteger('parcel_count')->default(0);
            $table->bigInteger('deliveryman_count')->default(0);
            $table->bigInteger('days_count')->default(0);
            $table->decimal('price', 22, 2)->default(0);
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1); // 1 = active, 0 = inactive
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_plans');
    }
};
