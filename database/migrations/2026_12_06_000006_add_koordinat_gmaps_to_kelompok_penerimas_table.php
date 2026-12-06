<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelompok_penerimas', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('estimasi_waktu_tempuh_menit');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->string('gmaps_url')->nullable()->after('longitude');
        });
    }

    public function down(): void
    {
        Schema::table('kelompok_penerimas', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'gmaps_url']);
        });
    }
};

