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
        if (!Schema::hasColumn('peminjaman', 'jumlah')) {
            Schema::table('peminjaman', function (Blueprint $table) {
                $table->integer('jumlah')->after('id_alat')->default(1);
            });
        }

        if (!Schema::hasColumn('pengembalian', 'jumlah')) {
            Schema::table('pengembalian', function (Blueprint $table) {
                $table->integer('jumlah')->after('tanggal_pengembalian')->default(0);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('peminjaman', 'jumlah')) {
            Schema::table('peminjaman', function (Blueprint $table) {
                $table->dropColumn('jumlah');
            });
        }

        if (Schema::hasColumn('pengembalian', 'jumlah')) {
            Schema::table('pengembalian', function (Blueprint $table) {
                $table->dropColumn('jumlah');
            });
        }
    }
};
