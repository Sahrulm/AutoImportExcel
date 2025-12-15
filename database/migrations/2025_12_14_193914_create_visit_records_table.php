<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visit_records', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email');
            $table->string('nomor_hp');
            $table->string('kategori_instansi');
            $table->string('nama_instansi');
            $table->integer('jumlah_peserta');
            $table->date('tanggal_kunjungan')->default(now()->format('Y-m-d'));
            $table->time('waktu_kunjungan')->default('09:00:00');
            $table->string('bertemu_dengan');
            $table->text('keterangan')->nullable();
            $table->enum('status', ['terjadwal', 'selesai', 'dibatalkan'])->default('terjadwal');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('import_logs', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->integer('total_rows');
            $table->integer('success_rows');
            $table->integer('failed_rows');
            $table->text('errors')->nullable();
            $table->string('imported_by');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_logs');
        Schema::dropIfExists('visit_records');
    }
};