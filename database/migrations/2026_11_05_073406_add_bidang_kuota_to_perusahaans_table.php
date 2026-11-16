<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perusahaans', function (Blueprint $table) {
            $table->string('bidang_usaha')->nullable()->after('nama_perusahaan');
            $table->unsignedInteger('kuota')->nullable()->after('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('perusahaans', function (Blueprint $table) {
            $table->dropColumn(['bidang_usaha', 'kuota']);
        });
    }
};