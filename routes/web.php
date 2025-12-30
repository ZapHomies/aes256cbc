<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AES256Controller;

/*
|--------------------------------------------------------------------------
| Web Routes - AES-256 Learning Platform
|--------------------------------------------------------------------------
|
| Platform pembelajaran algoritma AES-256-CBC dengan struktur yang disederhanakan.
| Halaman utama: Dashboard, Teori, Demo, Visualisasi 3D, dan Dokumentasi.
|
*/

// =====================================================
// HALAMAN UTAMA
// =====================================================

// Dashboard - Overview platform
Route::get('/', [AES256Controller::class, 'index'])->name('aes256.index');

// Teori - Penjelasan lengkap algoritma AES-256 (termasuk proses manual)
Route::get('/theory', [AES256Controller::class, 'theory'])->name('aes256.theory');

// Pengantar Kriptografi - Halaman untuk pemula absolut
Route::get('/beginner', [AES256Controller::class, 'beginner'])->name('aes256.beginner');

// Demo - Form untuk mencoba enkripsi + real-time encryption
Route::get('/demo', [AES256Controller::class, 'demo'])->name('aes256.demo');

// Hasil Enkripsi - Perbandingan plaintext vs ciphertext
Route::get('/result/{secureData}', [AES256Controller::class, 'result'])->name('aes256.result');

// Visualisasi 3D - Animasi dan visualisasi interaktif
Route::get('/3d', [AES256Controller::class, 'visualization3d'])->name('aes256.3d');

// Dokumentasi - Dokumentasi proyek lengkap (termasuk flowchart)
Route::get('/documentation', [AES256Controller::class, 'documentation'])->name('aes256.documentation');

// Flowchart - Diagram alur proses enkripsi dan dekripsi
Route::get('/flowchart', [AES256Controller::class, 'flowchart'])->name('aes256.flowchart');

// Proses Manual - S-Box, Kalkulator, Key Schedule, Contoh Manual
Route::get('/manual', [AES256Controller::class, 'manual'])->name('aes256.manual');

// =====================================================
// PROSES DATA
// =====================================================

// Proses Enkripsi - Menyimpan data terenkripsi ke database
Route::post('/encrypt', [AES256Controller::class, 'encrypt'])->name('aes256.encrypt');

// Hapus Data
Route::delete('/data/{secureData}', [AES256Controller::class, 'destroy'])->name('aes256.destroy');

// =====================================================
// API ENDPOINTS
// =====================================================

Route::prefix('api')->group(function () {
    // Live Enkripsi (tanpa simpan ke DB)
    Route::post('/encrypt', [AES256Controller::class, 'liveEncrypt'])->name('api.encrypt');
    
    // Live Dekripsi
    Route::post('/decrypt', [AES256Controller::class, 'liveDecrypt'])->name('api.decrypt');
    
    // Get Raw Data dari DB
    Route::get('/raw/{secureData}', [AES256Controller::class, 'getRawData'])->name('api.raw');
});
