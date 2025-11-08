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
        Schema::create('q_l_dat_tours', function (Blueprint $table) {
            $table->id();
            $table->integer('id_tour');
            $table->integer('id_khach_hang');
            $table->integer('id_huong_dan_vien');
            $table->integer('so_nguoi_lon');
            $table->integer('so_tre_em');
            $table->integer('tong_tien');
            $table->integer('don_gia');
            $table->integer('khoi_hanh');
            $table->date('ngay_dat');
            $table->date('ngay_bat_dau');
            $table->date('ngay_ket_thuc');
            $table->integer('tinh_trang')->default(0);;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('q_l_dat_tours');
    }
};
