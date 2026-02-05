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
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id('id_peminjaman');
            $table->string('id_pengguna');
            $table->string('id_alat');
            $table->string('tanggal_pinjam');
            $table->string('tanggal_kembali');
            $table->string('kondisi'); 
            $table->string('status')->default(0);  
            $table->string('keterangan');
            $table->timestamp('created_at')->useCurrent();
            // $table->string('created_id');
            $table->timestamp('updated_at')->useCurrent();
            // $table->string('updated_id');
            $table->timestamp('deleted_at')->nullable();
            // $table->string('deleted_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamen');
    }
};
