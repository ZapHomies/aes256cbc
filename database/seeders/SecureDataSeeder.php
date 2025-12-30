<?php

namespace Database\Seeders;

use App\Models\SecureData;
use Illuminate\Database\Seeder;

/**
 * SecureDataSeeder
 * 
 * Seeder ini membuat data contoh untuk demonstrasi enkripsi AES-256-CBC.
 * Data yang dibuat akan menunjukkan perbedaan antara plaintext dan ciphertext.
 */
class SecureDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sampleData = [
            [
                'title' => 'Data Pelanggan 001',
                'text' => 'John Doe',
                'email' => 'john.doe@example.com',
                'phone' => '08123456789',
            ],
            [
                'title' => 'Data Pelanggan 002',
                'text' => 'Jane Smith - Jl. Merdeka No. 45, Jakarta',
                'email' => 'jane.smith@company.co.id',
                'phone' => '08987654321',
            ],
            [
                'title' => 'Informasi Sensitif',
                'text' => 'Nomor KTP: 3201234567890123',
                'email' => 'sensitive@private.org',
                'phone' => '081234567890',
            ],
        ];

        foreach ($sampleData as $data) {
            SecureData::create([
                'title'           => $data['title'],
                'plain_text'      => $data['text'],
                'encrypted_text'  => $data['text'],
                'plain_email'     => $data['email'],
                'encrypted_email' => $data['email'],
                'plain_phone'     => $data['phone'],
                'encrypted_phone' => $data['phone'],
            ]);
        }

        $this->command->info('✅ SecureData seeder completed! ' . count($sampleData) . ' records created.');
    }
}
