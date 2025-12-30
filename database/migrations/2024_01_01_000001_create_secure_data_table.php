<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create Secure Data Table
 * 
 * Tabel ini dirancang khusus untuk demonstrasi enkripsi AES-256-CBC.
 * 
 * DESAIN TABEL:
 * - Kolom 'plain_*' menyimpan data asli (untuk perbandingan)
 * - Kolom 'encrypted_*' menyimpan data terenkripsi
 * 
 * CATATAN PENTING:
 * Kolom yang menyimpan data terenkripsi harus bertipe TEXT atau LONGTEXT
 * karena ciphertext biasanya lebih panjang dari plaintext aslinya.
 * Ciphertext mengandung: IV (base64) + encrypted data (base64) + MAC (hex)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Membuat tabel 'secure_data' untuk menyimpan contoh data terenkripsi
     */
    public function up(): void
    {
        Schema::create('secure_data', function (Blueprint $table) {
            $table->id();
            
            // Judul/Label untuk identifikasi data
            $table->string('title')->comment('Label untuk data ini');
            
            // Data teks - perbandingan plain vs encrypted
            $table->string('plain_text')->nullable()->comment('Teks asli (tidak terenkripsi)');
            $table->text('encrypted_text')->nullable()->comment('Teks terenkripsi (AES-256-CBC)');
            
            // Data email - perbandingan plain vs encrypted
            $table->string('plain_email')->nullable()->comment('Email asli (tidak terenkripsi)');
            $table->text('encrypted_email')->nullable()->comment('Email terenkripsi (AES-256-CBC)');
            
            // Data telepon - perbandingan plain vs encrypted
            $table->string('plain_phone')->nullable()->comment('Telepon asli (tidak terenkripsi)');
            $table->text('encrypted_phone')->nullable()->comment('Telepon terenkripsi (AES-256-CBC)');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('secure_data');
    }
};
