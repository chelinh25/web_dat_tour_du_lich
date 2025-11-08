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
        Schema::create('dai_lies', function (Blueprint $table) {
            $table->id();
            $table->string('ten_doanh_nghiep');
            $table->string('email');
            $table->string('so_dien_thoai');
            $table->string('dia_chi');
            $table->string('ma_so_thue');
            $table->integer('tinh_trang');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dai_lies');
    }
};
