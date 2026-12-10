<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_no', 32)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('price', 10, 2)->default(0);
            $table->text('note')->nullable();
            $table->string('address_name', 50)->nullable();
            $table->string('address_tel', 20)->nullable();
            $table->string('address_area', 120)->nullable();
            $table->string('address_detail', 255)->nullable();
            $table->boolean('is_pay')->default(false);
            $table->boolean('is_cancel')->default(false);
            $table->timestamp('pay_time')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
