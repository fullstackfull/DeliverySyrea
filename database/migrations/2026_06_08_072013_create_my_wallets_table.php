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
        Schema::create('my_wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('type', ['recharge', 'return', 'cod_float', 'profits', 'costs']);
            $table->string('currency', 3)->default('USD');
            $table->decimal('balance', 15, 2)->default(0.00);
            $table->enum('status', ['active', 'frozen'])->default('active');
            $table->timestamps();
            $table->unique(['user_id', 'type', 'currency'], 'user_type_currency_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('my_wallets');
    }
};
