<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->comment('图片名称');
            $table->string('path', 255)->comment('图片访问路径');
            $table->unsignedInteger('size')->default(0)->comment('文件大小（字节）');
            $table->string('mime', 80)->nullable()->comment('文件类型');
            $table->unsignedBigInteger('admin_id')->nullable()->comment('上传管理员');
            $table->timestamps();

            $table->index('admin_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
