<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model SecureData
 * 
 * Model ini mendemonstrasikan implementasi enkripsi AES-256-CBC menggunakan
 * fitur Casting bawaan Laravel. Setiap field yang ditandai dengan 'encrypted'
 * akan secara otomatis dienkripsi saat disimpan dan didekripsi saat dibaca.
 * 
 * KONSEP PENTING:
 * - Laravel menggunakan APP_KEY dari file .env sebagai kunci enkripsi
 * - Algoritma yang digunakan adalah AES-256-CBC
 * - Mode CBC (Cipher Block Chaining) memastikan output terenkripsi selalu berbeda
 *   meskipun input-nya sama, berkat penggunaan IV (Initialization Vector)
 */
class SecureData extends Model
{
    use HasFactory;

    /**
     * Field yang diizinkan untuk mass assignment
     * 
     * Ini adalah "daftar putih" field yang bisa diisi secara massal
     * melalui method create() atau fill()
     */
    protected $fillable = [
        'title',           // Judul data (tidak terenkripsi)
        'plain_text',      // Teks asli untuk perbandingan (tidak terenkripsi)
        'encrypted_text',  // Teks yang akan dienkripsi
        'plain_email',     // Email asli untuk perbandingan
        'encrypted_email', // Email yang akan dienkripsi
        'plain_phone',     // Telepon asli untuk perbandingan
        'encrypted_phone', // Telepon yang akan dienkripsi
    ];

    /**
     * Casting attributes
     * 
     * Di sinilah "keajaiban" enkripsi terjadi!
     * 
     * Dengan menambahkan 'encrypted' pada cast, Laravel secara otomatis:
     * 1. Mengenkripsi nilai saat menyimpan ke database (setter)
     * 2. Mendekripsi nilai saat membaca dari database (getter)
     * 
     * Proses ini transparan - developer tidak perlu menulis kode enkripsi manual
     */
    protected $casts = [
        'encrypted_text'  => 'encrypted',
        'encrypted_email' => 'encrypted',
        'encrypted_phone' => 'encrypted',
    ];

    /**
     * Mengembalikan nilai RAW dari database tanpa dekripsi
     * 
     * Method ini berguna untuk demonstrasi:
     * - Menampilkan bahwa data di database benar-benar terenkripsi
     * - Membandingkan format ciphertext dengan plaintext
     * 
     * @param string $field Nama field yang ingin dilihat raw value-nya
     * @return string|null Nilai terenkripsi dari database
     */
    public function getRawFromDatabase(string $field): ?string
    {
        return \DB::table('secure_data')
            ->where('id', $this->id)
            ->value($field);
    }

    /**
     * Mendapatkan semua perbandingan data plain vs encrypted
     * 
     * @return array Data perbandingan untuk ditampilkan
     */
    public function getComparisonData(): array
    {
        return [
            'text' => [
                'plain' => $this->plain_text,
                'decrypted' => $this->encrypted_text,
                'raw_in_db' => $this->getRawFromDatabase('encrypted_text'),
            ],
            'email' => [
                'plain' => $this->plain_email,
                'decrypted' => $this->encrypted_email,
                'raw_in_db' => $this->getRawFromDatabase('encrypted_email'),
            ],
            'phone' => [
                'plain' => $this->plain_phone,
                'decrypted' => $this->encrypted_phone,
                'raw_in_db' => $this->getRawFromDatabase('encrypted_phone'),
            ],
        ];
    }
}
