<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('diem_dens', function (Blueprint $table) {
            $table->id();
            $table->string('ten_diem_den');
            $table->string('ten_thanh_pho');
            $table->string('dia_chi_cu_the');
            $table->string('hinh_anh');
            $table->text('mo_ta');
            $table->integer('tinh_trang');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('diem_dens');
    }
};
