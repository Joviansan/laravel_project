<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('residents', function (Blueprint $table) {
            $table->id();
            $table->string('nis')->unique();                // Nomor Induk Siswa
            $table->string('nama', 255);                    // Nama lengkap
            $table->string('panggilan', 100)->nullable();   // Nama panggilan
            $table->enum('jenis_kelamin', ['L', 'P']);      // Jenis kelamin
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->integer('anak_ke')->nullable();         // Anak ke-
            $table->string('agama', 50)->nullable();
            $table->string('nama_ayah', 100)->nullable();
            $table->string('nama_ibu', 100)->nullable();
            $table->string('pekerjaan_ortu', 100)->nullable(); // Pekerjaan orang tua
            $table->text('alamat')->nullable();
            $table->string('nik_anak', 20)->nullable();
            $table->timestamps();                           // created_at & updated_at
        });
    }

    /**
     * Rollback migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
