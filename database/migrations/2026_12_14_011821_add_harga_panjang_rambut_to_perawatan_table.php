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
        Schema::table('perawatan', function (Blueprint $table) {
            $table->unsignedInteger('harga_sedang')->nullable()->after('harga');
            $table->unsignedInteger('harga_panjang')->nullable()->after('harga_sedang');
        });

        Schema::table('reservasi_perawatan', function (Blueprint $table) {
            $table->string('panjang_rambut', 20)->nullable()->after('harga');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservasi_perawatan', function (Blueprint $table) {
            $table->dropColumn('panjang_rambut');
        });

        Schema::table('perawatan', function (Blueprint $table) {
            $table->dropColumn(['harga_sedang', 'harga_panjang']);
        });
    }
};
