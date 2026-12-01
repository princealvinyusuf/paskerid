<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('klinik_pemberi_kerja_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 180);
            $table->string('company_sector_code', 2);
            $table->string('company_sector_name', 255);
            $table->string('company_location', 255);
            $table->string('company_pic', 150);
            $table->string('pic_whatsapp', 30);
            $table->text('company_challenges');
            $table->timestamps();

            $table->index('company_sector_code');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('klinik_pemberi_kerja_submissions');
    }
};
