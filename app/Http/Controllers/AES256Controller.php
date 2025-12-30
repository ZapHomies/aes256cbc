<?php

namespace App\Http\Controllers;

use App\Models\SecureData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

/**
 * AES256 Controller
 * 
 * Controller utama untuk platform pembelajaran algoritma AES-256-CBC.
 * Struktur disederhanakan untuk fokus pada pembelajaran:
 * 
 * HALAMAN PEMBELAJARAN:
 * 1. Dashboard (index) - Overview dan daftar data
 * 2. Teori (theory) - Penjelasan lengkap algoritma
 * 3. Demo (demo) - Enkripsi interaktif
 * 4. Hasil (result) - Perbandingan plaintext vs ciphertext
 * 5. Visualisasi 3D (visualization3d) - Animasi interaktif
 * 6. Dokumentasi (documentation) - Dokumentasi proyek lengkap
 */
class AES256Controller extends Controller
{
    /**
     * Halaman Dashboard/Beranda
     */
    public function index()
    {
        $data = SecureData::latest()->get();
        
        return view('aes256.index', [
            'data' => $data,
            'appKey' => $this->getMaskedAppKey(),
            'cipher' => config('app.cipher'),
        ]);
    }

    /**
     * Halaman Teori AES-256
     * 
     * Menjelaskan konsep algoritma termasuk:
     * - Struktur AES (block cipher, key size)
     * - Mode CBC dan penggunaan IV
     * - 4 operasi: SubBytes, ShiftRows, MixColumns, AddRoundKey
     * - 14 rounds untuk AES-256
     * - Implementasi di Laravel
     */
    public function theory()
    {
        return view('aes256.theory');
    }

    /**
     * Halaman Pengantar Kriptografi untuk Pemula
     * 
     * Menjelaskan konsep dasar kriptografi dengan bahasa sederhana:
     * - Apa itu kriptografi dan enkripsi
     * - Sejarah singkat dari Caesar Cipher sampai AES
     * - Contoh-contoh algoritma sederhana
     * - Demo interaktif Caesar Cipher
     */
    public function beginner()
    {
        return view('aes256.beginner');
    }

    /**
     * Halaman Demo Enkripsi
     * 
     * Fitur:
     * - Form input data (nama, email, telepon)
     * - Live encryption preview
     * - Simpan ke database
     */
    public function demo()
    {
        return view('aes256.demo');
    }

    /**
     * Proses Enkripsi Data
     */
    public function encrypt(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'text'  => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
        ]);

        // Menyimpan data - field dengan casting 'encrypted' akan otomatis terenkripsi
        $secureData = SecureData::create([
            'title'           => $validated['title'],
            'plain_text'      => $validated['text'],
            'encrypted_text'  => $validated['text'],
            'plain_email'     => $validated['email'],
            'encrypted_email' => $validated['email'],
            'plain_phone'     => $validated['phone'],
            'encrypted_phone' => $validated['phone'],
        ]);

        return redirect()->route('aes256.result', $secureData->id)
            ->with('success', 'Data berhasil dienkripsi menggunakan AES-256-CBC!');
    }

    /**
     * Halaman Hasil Enkripsi
     * 
     * Menampilkan perbandingan:
     * - Plaintext vs Ciphertext
     * - Struktur payload (IV, Value, MAC)
     * - Panjang data sebelum dan sesudah
     */
    public function result(SecureData $secureData)
    {
        $comparison = $secureData->getComparisonData();
        
        return view('aes256.result', [
            'data' => $secureData,
            'comparison' => $comparison,
        ]);
    }

    /**
     * Halaman Visualisasi 3D
     * 
     * Animasi interaktif:
     * - State Matrix 3D
     * - Block Flow Animation
     * - 14 Rounds Visualization
     * - CBC Chain Animation
     * - SubBytes & ShiftRows Animation
     */
    public function visualization3d()
    {
        return view('aes256.visualization3d');
    }

    /**
     * Halaman Dokumentasi Proyek
     * 
     * Dokumentasi lengkap sesuai struktur:
     * 1. Judul Proyek
     * 2. Jenis Algoritma
     * 3. Artikel Rujukan
     * 4. Tujuan dan Manfaat
     * 5. Alat/Bahan
     * 6. Flowchart
     * 7. Hasil Skrip
     * 8. Kesimpulan
     */
    public function documentation()
    {
        return view('aes256.documentation');
    }

    /**
     * Halaman Flowchart
     * 
     * Visualisasi alur proses enkripsi dan dekripsi
     */
    public function flowchart()
    {
        return view('aes256.flowchart');
    }

    /**
     * Halaman Proses Manual
     * 
     * Pembelajaran step-by-step:
     * - S-Box Table
     * - Kalkulator 4 Operasi
     * - Key Schedule
     * - Contoh Enkripsi Manual
     */
    public function manual()
    {
        return view('aes256.manual');
    }

    /**
     * Hapus data enkripsi
     */
    public function destroy(SecureData $secureData)
    {
        $secureData->delete();
        return redirect()->route('aes256.index')
            ->with('success', 'Data berhasil dihapus!');
    }

    // =====================================================
    // API ENDPOINTS
    // =====================================================

    /**
     * API: Live Enkripsi (tanpa simpan ke DB)
     * 
     * Mengembalikan detail lengkap proses enkripsi untuk tujuan edukatif
     */
    public function liveEncrypt(Request $request)
    {
        $plaintext = $request->input('text', '');
        
        if (empty($plaintext)) {
            return response()->json(['error' => 'Teks tidak boleh kosong']);
        }

        // Informasi APP_KEY
        $appKey = config('app.key');
        $cipher = config('app.cipher');
        
        // Proses enkripsi
        $encrypted = Crypt::encryptString($plaintext);
        $decoded = json_decode(base64_decode($encrypted), true);
        
        // Hitung padding yang ditambahkan
        $blockSize = 16; // AES block size
        $plaintextBytes = strlen($plaintext);
        $paddingNeeded = $blockSize - ($plaintextBytes % $blockSize);
        $paddedLength = $plaintextBytes + $paddingNeeded;
        
        return response()->json([
            'plaintext' => $plaintext,
            'ciphertext' => $encrypted,
            'structure' => [
                'iv' => $decoded['iv'] ?? 'N/A',
                'value' => $decoded['value'] ?? 'N/A',
                'mac' => $decoded['mac'] ?? 'N/A',
            ],
            'length' => [
                'plaintext' => strlen($plaintext),
                'ciphertext' => strlen($encrypted),
            ],
            // Informasi edukatif tentang proses enkripsi
            'encryption_info' => [
                'app_key_preview' => substr($appKey, 0, 15) . '...' . substr($appKey, -8),
                'app_key_length' => strlen(base64_decode(str_replace('base64:', '', $appKey))) . ' bytes (256 bits)',
                'cipher' => $cipher,
                'block_size' => '128 bits (16 bytes)',
                'rounds' => '14 rounds',
                'padding' => [
                    'type' => 'PKCS7',
                    'original_bytes' => $plaintextBytes,
                    'padding_added' => $paddingNeeded,
                    'padded_total' => $paddedLength,
                ],
                'iv_length' => '16 bytes (random)',
                'mac_algorithm' => 'HMAC-SHA256',
            ],
        ]);
    }

    /**
     * API: Live Dekripsi
     */
    public function liveDecrypt(Request $request)
    {
        $ciphertext = $request->input('ciphertext', '');
        
        if (empty($ciphertext)) {
            return response()->json(['error' => 'Ciphertext tidak boleh kosong']);
        }

        try {
            $decrypted = Crypt::decryptString($ciphertext);
            return response()->json([
                'ciphertext' => $ciphertext,
                'plaintext' => $decrypted,
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal mendekripsi: ' . $e->getMessage(),
                'success' => false,
            ]);
        }
    }

    /**
     * API: Get Raw Data
     */
    public function getRawData(SecureData $secureData)
    {
        return response()->json([
            'id' => $secureData->id,
            'title' => $secureData->title,
            'comparison' => $secureData->getComparisonData(),
        ]);
    }

    // =====================================================
    // HELPER METHODS
    // =====================================================

    /**
     * Mendapatkan APP_KEY yang disamarkan
     */
    private function getMaskedAppKey(): string
    {
        $key = config('app.key');
        if (strlen($key) > 20) {
            return substr($key, 0, 15) . '...' . substr($key, -5);
        }
        return '***HIDDEN***';
    }
}
