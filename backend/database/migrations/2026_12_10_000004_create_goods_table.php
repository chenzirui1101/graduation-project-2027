<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('image');
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedInteger('num')->default(0)->comment('库存数量');
            $table->unsignedInteger('sales')->default(0);
            $table->longText('content')->nullable();
            $table->boolean('is_on_sale')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();

            $table->index(['category_id', 'is_on_sale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goods');
    }
};
