<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('permissions')->cascadeOnDelete();
            $table->string('name', 50)->comment('权限名称');
            $table->string('code', 80)->unique()->comment('权限标识');
            $table->string('type', 20)->default('menu')->comment('menu=菜单 action=操作');
            $table->string('path', 120)->nullable()->comment('菜单页面路径');
            $table->string('icon', 30)->nullable()->comment('菜单图标');
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();

            $table->index(['parent_id', 'sort']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
