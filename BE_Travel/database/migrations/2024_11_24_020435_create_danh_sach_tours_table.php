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
        Schema::create('danh_sach_tours', function (Blueprint $table) {
            $table->id();
            $table->string('ten_tour');
            $table->string('slug_tour');
            $table->string('hinh_anh');
            $table->text('mo_ta');
            $table->text('lich_trinh');
            $table->string('khoi_hanh');
            $table->decimal('gia_tour',15,2);
            $table->integer('tinh_trang');
            $table->integer('is_bth')->default(1);
            $table->integer('is_pro')->default(0);
            $table->integer('is_sieu_chat')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('danh_sach_tours');
    }
};
