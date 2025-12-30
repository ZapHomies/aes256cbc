@extends('layouts.app')

@section('title', 'Dokumentasi Proyek - AES-256 Learning Platform')

@section('styles')
<style>
    .doc-section {
        margin-bottom: 3rem;
        padding-bottom: 3rem;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .doc-section:last-child {
        border-bottom: none;
    }
    .section-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: var(--gradient-primary);
        border-radius: 50%;
        font-weight: 700;
        font-size: 0.9rem;
        margin-right: 12px;
    }
    .toc-link {
        display: block;
        padding: 10px 15px;
        color: var(--text-secondary);
        text-decoration: none;
        border-radius: var(--radius-md);
        transition: all 0.3s ease;
    }
    .toc-link:hover {
        background: rgba(0, 212, 255, 0.1);
        color: var(--primary);
    }
</style>
@endsection

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="text-center mb-4" style="padding: 2rem 0;">
        <div class="badge badge-primary mb-4">
            <i data-lucide="file-text" style="width: 14px; height: 14px;"></i>
            Dokumentasi Lengkap
        </div>
        <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">
            Implementasi Algoritma Kriptografi AES-256-CBC<br>
            <span style="font-size: 1.5rem; color: var(--text-secondary);">
                untuk Pengamanan Data Sensitif pada Aplikasi Berbasis Laravel
            </span>
        </h1>
        <p style="font-size: 1rem; color: var(--text-muted); max-width: 600px; margin: 0 auto;">
            Dokumentasi proyek pembelajaran algoritma enkripsi<br>
            Disusun untuk keperluan akademik dan pembelajaran
        </p>
    </div>

    <div class="grid" style="grid-template-columns: 280px 1fr; gap: 2rem;">
        <!-- Table of Contents Sidebar -->
        <div class="card" style="position: sticky; top: 100px; height: fit-content;">
            <h4 class="mb-4">
                <i data-lucide="list" style="width: 18px; height: 18px; display: inline; vertical-align: middle;"></i>
                Daftar Isi
            </h4>
            <nav>
                <a href="#bab1" class="toc-link">1. Judul Proyek</a>
                <a href="#bab2" class="toc-link">2. Jenis Algoritma</a>
                <a href="#bab3" class="toc-link">3. Artikel Rujukan</a>
                <a href="#bab4" class="toc-link">4. Tujuan & Manfaat</a>
                <a href="#bab5" class="toc-link">5. Alat & Bahan</a>
                <a href="#bab6" class="toc-link">6. Flowchart</a>
                <a href="#bab7" class="toc-link">7. Struktur Proyek</a>
                <a href="#bab8" class="toc-link">8. Source Code</a>
                <a href="#bab9" class="toc-link">9. Kesimpulan</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div>
            <!-- BAB 1: Judul Proyek -->
            <section id="bab1" class="doc-section">
                <h2>
                    <span class="section-number">1</span>
                    Judul Proyek yang Diajukan
                </h2>
                
                <div class="card">
                    <div class="text-center" style="padding: 2rem;">
                        <h3 style="font-size: 1.8rem; color: var(--primary); margin-bottom: 1rem;">
                            Platform Pembelajaran Interaktif Algoritma AES-256-CBC
                        </h3>
                        <p style="font-size: 1.1rem; color: var(--text-secondary);">
                            Implementasi Enkripsi Data Sensitif Menggunakan<br>
                            Advanced Encryption Standard dengan Kunci 256-bit<br>
                            pada Framework Laravel
                        </p>
                        <div class="flex gap-2 justify-center mt-4">
                            <span class="badge badge-primary">Kriptografi</span>
                            <span class="badge badge-secondary">AES-256-CBC</span>
                            <span class="badge badge-success">Laravel</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h4>Latar Belakang:</h4>
                    <p>
                        Di era digital saat ini, keamanan data menjadi salah satu aspek terpenting dalam 
                        pengembangan aplikasi. Data sensitif seperti informasi pribadi pelanggan (PII - 
                        Personally Identifiable Information) harus dilindungi dengan metode enkripsi yang kuat.
                    </p>
                    <p>
                        Proyek ini dibuat untuk memberikan pemahaman mendalam tentang cara kerja algoritma 
                        AES-256-CBC melalui implementasi praktis dan visualisasi interaktif. Dengan pendekatan 
                        "learning by doing", pengguna dapat memahami konsep kriptografi yang kompleks dengan 
                        cara yang mudah dan menyenangkan.
                    </p>
                </div>
            </section>

            <!-- BAB 2: Jenis Algoritma -->
            <section id="bab2" class="doc-section">
                <h2>
                    <span class="section-number">2</span>
                    Penentuan Jenis Algoritma yang Menjadi Fokus Proyek
                </h2>

                <div class="card mb-4">
                    <h3 class="text-primary">AES-256-CBC (Advanced Encryption Standard)</h3>
                    <p>
                        Proyek ini memilih algoritma <strong>AES-256-CBC</strong> sebagai fokus utama karena 
                        merupakan standar enkripsi yang diakui secara global dan digunakan oleh pemerintah 
                        serta institusi keuangan di seluruh dunia.
                    </p>
                </div>

                <div class="grid grid-2 gap-4">
                    <div class="card">
                        <h4>
                            <i data-lucide="shield" style="width: 20px; height: 20px; display: inline; color: var(--primary);"></i>
                            AES (Advanced Encryption Standard)
                        </h4>
                        <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                            <li><strong>Jenis</strong>: Symmetric Block Cipher</li>
                            <li><strong>Block Size</strong>: 128-bit (16 bytes)</li>
                            <li><strong>Key Size</strong>: 256-bit (32 bytes)</li>
                            <li><strong>Rounds</strong>: 14 putaran transformasi</li>
                            <li><strong>Standar</strong>: FIPS 197 (NIST)</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4>
                            <i data-lucide="link" style="width: 20px; height: 20px; display: inline; color: var(--secondary);"></i>
                            CBC (Cipher Block Chaining)
                        </h4>
                        <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                            <li>Setiap blok bergantung pada blok sebelumnya</li>
                            <li>Menggunakan IV (Initialization Vector) acak</li>
                            <li>Mencegah pola yang dapat dieksploitasi</li>
                            <li>Lebih aman dari mode ECB</li>
                        </ul>
                    </div>
                </div>

                <div class="card mt-4">
                    <h4>Alasan Pemilihan AES-256-CBC:</h4>
                    <div class="step-list">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h5 class="mb-0">Standar Keamanan Kelas Dunia</h5>
                                <p class="mb-0">Digunakan oleh NSA untuk dokumen rahasia, bank, dan institusi kesehatan</p>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h5 class="mb-0">Kekuatan Kunci Maksimal</h5>
                                <p class="mb-0">256-bit = 2<sup>256</sup> kombinasi, tidak dapat di-brute force</p>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h5 class="mb-0">Didukung Laravel Secara Native</h5>
                                <p class="mb-0">Implementasi mudah dengan Model Casting dan Crypt facade</p>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number">4</div>
                            <div class="step-content">
                                <h5 class="mb-0">Performa Optimal</h5>
                                <p class="mb-0">Cepat dieksekusi dengan dukungan hardware acceleration</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- BAB 3: Artikel Rujukan -->
            <section id="bab3" class="doc-section">
                <h2>
                    <span class="section-number">3</span>
                    Artikel Rujukan dan URL
                </h2>

                <p>
                    Berikut adalah referensi otoritatif yang digunakan dalam penyusunan proyek ini:
                </p>

                <div class="card mb-4">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="card-icon">
                            <i data-lucide="landmark" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">National Institute of Standards and Technology (NIST)</h4>
                            <p class="text-muted mb-0">Standar Resmi AES</p>
                        </div>
                    </div>
                    <p><strong>Judul:</strong> Advanced Encryption Standard (AES) - FIPS 197</p>
                    <p><strong>URL:</strong> 
                        <a href="https://csrc.nist.gov/publications/detail/fips/197/final" 
                           target="_blank" class="text-primary">
                            https://csrc.nist.gov/publications/detail/fips/197/final
                        </a>
                    </p>
                    <p class="text-muted mb-0">
                        <strong>Konteks:</strong> Dokumen standar resmi yang mendefinisikan struktur matematis algoritma AES.
                    </p>
                </div>

                <div class="card mb-4">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="card-icon" style="background: linear-gradient(135deg, #ff2d20, #ff6b6b);">
                            <i data-lucide="code-2" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">Laravel Documentation</h4>
                            <p class="text-muted mb-0">Dokumentasi Resmi Framework</p>
                        </div>
                    </div>
                    <p><strong>Judul:</strong> Laravel Encryption Services</p>
                    <p><strong>URL:</strong> 
                        <a href="https://laravel.com/docs/12.x/encryption" 
                           target="_blank" class="text-primary">
                            https://laravel.com/docs/12.x/encryption
                        </a>
                    </p>
                    <p class="text-muted mb-0">
                        <strong>Konteks:</strong> Dokumentasi teknis mengenai implementasi AES-256-CBC dan penggunaan APP_KEY.
                    </p>
                </div>

                <div class="card mb-4">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="card-icon" style="background: var(--gradient-success);">
                            <i data-lucide="shield-alert" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">OWASP (Open Web Application Security Project)</h4>
                            <p class="text-muted mb-0">Panduan Keamanan Aplikasi Web</p>
                        </div>
                    </div>
                    <p><strong>Judul:</strong> Cryptographic Storage Cheat Sheet</p>
                    <p><strong>URL:</strong> 
                        <a href="https://cheatsheetseries.owasp.org/cheatsheets/Cryptographic_Storage_Cheat_Sheet.html" 
                           target="_blank" class="text-primary">
                            https://cheatsheetseries.owasp.org/cheatsheets/Cryptographic_Storage_Cheat_Sheet.html
                        </a>
                    </p>
                    <p class="text-muted mb-0">
                        <strong>Konteks:</strong> Pedoman keamanan siber global untuk praktik terbaik penyimpanan data kriptografis.
                    </p>
                </div>

                <div class="card">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="card-icon" style="background: var(--gradient-secondary);">
                            <i data-lucide="book-open" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">Wikipedia</h4>
                            <p class="text-muted mb-0">Referensi Umum</p>
                        </div>
                    </div>
                    <p><strong>Judul:</strong> Advanced Encryption Standard</p>
                    <p><strong>URL:</strong> 
                        <a href="https://en.wikipedia.org/wiki/Advanced_Encryption_Standard" 
                           target="_blank" class="text-primary">
                            https://en.wikipedia.org/wiki/Advanced_Encryption_Standard
                        </a>
                    </p>
                    <p class="text-muted mb-0">
                        <strong>Konteks:</strong> Referensi umum mengenai sejarah dan adopsi algoritma.
                    </p>
                </div>
            </section>

            <!-- BAB 4: Tujuan dan Manfaat -->
            <section id="bab4" class="doc-section">
                <h2>
                    <span class="section-number">4</span>
                    Tujuan dan Manfaat Proyek
                </h2>

                <div class="grid grid-2 gap-4">
                    <div class="card">
                        <h3 class="text-primary">
                            <i data-lucide="target" style="width: 24px; height: 24px; display: inline;"></i>
                            Tujuan Proyek
                        </h3>
                        <ol style="color: var(--text-secondary); padding-left: 1.5rem;">
                            <li class="mb-2">
                                <strong>Memberikan Pemahaman Praktis</strong><br>
                                Menjelaskan cara kerja algoritma AES-256-CBC melalui implementasi nyata
                            </li>
                            <li class="mb-2">
                                <strong>Visualisasi Proses Enkripsi</strong><br>
                                Membuat visualisasi interaktif setiap tahap transformasi data
                            </li>
                            <li class="mb-2">
                                <strong>Demonstrasi Implementasi Laravel</strong><br>
                                Menunjukkan cara menggunakan fitur enkripsi bawaan Laravel
                            </li>
                            <li class="mb-2">
                                <strong>Edukasi Keamanan Data</strong><br>
                                Meningkatkan kesadaran tentang pentingnya enkripsi data sensitif
                            </li>
                            <li>
                                <strong>Dokumentasi Lengkap</strong><br>
                                Menyediakan referensi lengkap untuk pembelajaran mandiri
                            </li>
                        </ol>
                    </div>

                    <div class="card">
                        <h3 class="text-success">
                            <i data-lucide="gift" style="width: 24px; height: 24px; display: inline;"></i>
                            Manfaat Proyek
                        </h3>
                        
                        <h5 class="mt-4">Untuk Programmer/Developer:</h5>
                        <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                            <li>Memahami implementasi enkripsi yang benar</li>
                            <li>Belajar best practices keamanan data</li>
                            <li>Referensi kode yang dapat digunakan ulang</li>
                        </ul>

                        <h5 class="mt-4">Untuk Mahasiswa/Pelajar:</h5>
                        <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                            <li>Memahami konsep kriptografi dengan visual</li>
                            <li>Belajar melalui praktik langsung</li>
                            <li>Materi pembelajaran yang terstruktur</li>
                        </ul>

                        <h5 class="mt-4">Untuk Bisnis:</h5>
                        <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                            <li>Kepatuhan terhadap regulasi (UU PDP)</li>
                            <li>Perlindungan data pelanggan</li>
                            <li>Meningkatkan kepercayaan pengguna</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- BAB 5: Alat dan Bahan -->
            <section id="bab5" class="doc-section">
                <h2>
                    <span class="section-number">5</span>
                    Alat, Bahan, dan Data yang Digunakan
                </h2>

                <div class="grid grid-3 gap-4 mb-4">
                    <div class="card">
                        <h4 class="text-primary">
                            <i data-lucide="monitor" style="width: 20px; height: 20px; display: inline;"></i>
                            Hardware
                        </h4>
                        <ul style="color: var(--text-secondary); padding-left: 1.5rem; font-size: 0.9rem;">
                            <li>Laptop/PC dengan RAM minimal 8GB</li>
                            <li>Storage SSD/HDD minimal 10GB</li>
                            <li>Processor dengan arsitektur x64</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="text-secondary">
                            <i data-lucide="code" style="width: 20px; height: 20px; display: inline;"></i>
                            Software
                        </h4>
                        <ul style="color: var(--text-secondary); padding-left: 1.5rem; font-size: 0.9rem;">
                            <li>PHP 8.2+</li>
                            <li>Composer 2.x</li>
                            <li>Laravel {{ app()->version() }}</li>
                            <li>SQLite / MySQL</li>
                            <li>OpenSSL Extension</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="text-success">
                            <i data-lucide="database" style="width: 20px; height: 20px; display: inline;"></i>
                            Data
                        </h4>
                        <ul style="color: var(--text-secondary); padding-left: 1.5rem; font-size: 0.9rem;">
                            <li>Data sintetis (dummy)</li>
                            <li>Faker Library untuk generate</li>
                            <li>Nama, email, telepon, alamat</li>
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <h4>Detail Spesifikasi:</h4>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Komponen</th>
                                    <th>Versi/Spesifikasi</th>
                                    <th>Fungsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Laravel Framework</td>
                                    <td><span class="badge badge-primary">v{{ app()->version() }}</span></td>
                                    <td>Backend framework dengan enkripsi bawaan</td>
                                </tr>
                                <tr>
                                    <td>PHP</td>
                                    <td><span class="badge badge-secondary">{{ phpversion() }}</span></td>
                                    <td>Runtime bahasa pemrograman</td>
                                </tr>
                                <tr>
                                    <td>OpenSSL</td>
                                    <td><span class="badge badge-success">{{ OPENSSL_VERSION_TEXT }}</span></td>
                                    <td>Library kriptografi untuk AES</td>
                                </tr>
                                <tr>
                                    <td>SQLite</td>
                                    <td><span class="badge badge-warning">v3.x</span></td>
                                    <td>Database untuk menyimpan ciphertext</td>
                                </tr>
                                <tr>
                                    <td>Cipher Algorithm</td>
                                    <td><span class="badge badge-success">{{ config('app.cipher') }}</span></td>
                                    <td>Algoritma enkripsi yang digunakan</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- BAB 6: Flowchart -->
            <section id="bab6" class="doc-section">
                <h2>
                    <span class="section-number">6</span>
                    Flowchart Rancangan
                </h2>

                <p>
                    Flowchart lengkap tersedia di halaman khusus dengan visualisasi interaktif:
                </p>

                <div class="card mb-4">
                    <div class="grid grid-2 gap-4">
                        <div>
                            <h4 class="text-primary">Alur Enkripsi:</h4>
                            <ol style="color: var(--text-secondary); padding-left: 1.5rem;">
                                <li>User input data (plaintext)</li>
                                <li>Validasi format data</li>
                                <li>Identifikasi field encrypted</li>
                                <li>Ambil APP_KEY dari .env</li>
                                <li>Generate IV acak (16 bytes)</li>
                                <li>Enkripsi dengan AES-256-CBC</li>
                                <li>Generate MAC (HMAC-SHA256)</li>
                                <li>Format payload JSON + Base64</li>
                                <li>Simpan ciphertext ke database</li>
                            </ol>
                        </div>
                        <div>
                            <h4 class="text-success">Alur Dekripsi:</h4>
                            <ol style="color: var(--text-secondary); padding-left: 1.5rem;">
                                <li>Aplikasi request data</li>
                                <li>Ambil ciphertext dari database</li>
                                <li>Cek apakah field encrypted</li>
                                <li>Decode Base64 + Parse JSON</li>
                                <li>Verifikasi MAC (integritas)</li>
                                <li>Dekripsi dengan AES-256-CBC</li>
                                <li>Return plaintext ke aplikasi</li>
                            </ol>
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        <a href="{{ route('aes256.3d') }}" class="btn btn-primary">
                            <i data-lucide="box" style="width: 20px; height: 20px;"></i>
                            Lihat Visualisasi 3D
                        </a>
                    </div>
                </div>
            </section>

            <!-- BAB 7: Struktur Proyek -->
            <section id="bab7" class="doc-section">
                <h2>
                    <span class="section-number">7</span>
                    Struktur Proyek & Lokasi File
                </h2>

                <p>
                    Berikut adalah struktur lengkap proyek dan lokasi setiap file source code yang telah dibangun:
                </p>

                <!-- Project Tree -->
                <div class="card mb-4">
                    <h4>
                        <i data-lucide="folder-tree" style="width: 20px; height: 20px; display: inline; color: var(--primary);"></i>
                        Struktur Direktori Proyek
                    </h4>
                    <div class="code-block mt-4" style="background: rgba(0,0,0,0.3); padding: 1.5rem; border-radius: var(--radius-md); overflow-x: auto;">
                        <pre style="margin: 0; color: var(--text-secondary); font-size: 0.85rem; font-family: 'JetBrains Mono', monospace;"><code>📁 <span style="color: var(--primary);">aes256-learning/</span>
├── 📁 <span style="color: var(--warning);">app/</span>                          <span style="color: var(--success);"># Logika aplikasi utama</span>
│   ├── 📁 Http/
│   │   └── 📁 Controllers/
│   │       └── 📄 <span style="color: #00d4ff;">AES256Controller.php</span>    <span style="color: var(--text-muted);"># Controller utama</span>
│   └── 📁 Models/
│       └── 📄 <span style="color: #00d4ff;">SecureData.php</span>            <span style="color: var(--text-muted);"># Model dengan enkripsi</span>
│
├── 📁 <span style="color: var(--warning);">bootstrap/</span>
│   └── 📄 <span style="color: #00d4ff;">app.php</span>                      <span style="color: var(--text-muted);"># Konfigurasi TrustProxies</span>
│
├── 📁 <span style="color: var(--warning);">config/</span>                         <span style="color: var(--success);"># File konfigurasi</span>
│   ├── 📄 app.php                       <span style="color: var(--text-muted);"># Konfigurasi app & cipher</span>
│   └── 📄 session.php                   <span style="color: var(--text-muted);"># Konfigurasi session</span>
│
├── 📁 <span style="color: var(--warning);">database/</span>
│   └── 📁 migrations/
│       └── 📄 <span style="color: #00d4ff;">create_secure_data_table.php</span>  <span style="color: var(--text-muted);"># Migrasi tabel</span>
│
├── 📁 <span style="color: var(--warning);">docs/</span>                           <span style="color: var(--success);"># Dokumentasi proyek</span>
│   └── 📄 DOKUMENTASI_PROYEK.md
│
├── 📁 <span style="color: var(--warning);">resources/</span>
│   └── 📁 views/
│       ├── 📁 layouts/
│       │   └── 📄 <span style="color: #00d4ff;">app.blade.php</span>         <span style="color: var(--text-muted);"># Layout utama + CSS/JS</span>
│       └── 📁 aes256/
│           ├── 📄 <span style="color: #00d4ff;">index.blade.php</span>       <span style="color: var(--text-muted);"># Halaman Beranda</span>
│           ├── 📄 <span style="color: #00d4ff;">theory.blade.php</span>      <span style="color: var(--text-muted);"># Halaman Teori</span>
│           ├── 📄 <span style="color: #00d4ff;">manual.blade.php</span>      <span style="color: var(--text-muted);"># Halaman Manual/S-Box</span>
│           ├── 📄 <span style="color: #00d4ff;">flowchart.blade.php</span>   <span style="color: var(--text-muted);"># Halaman Flowchart</span>
│           ├── 📄 <span style="color: #00d4ff;">visualization3d.blade.php</span> <span style="color: var(--text-muted);"># Visualisasi 3D</span>
│           ├── 📄 <span style="color: #00d4ff;">demo.blade.php</span>        <span style="color: var(--text-muted);"># Demo Enkripsi</span>
│           ├── 📄 <span style="color: #00d4ff;">documentation.blade.php</span> <span style="color: var(--text-muted);"># Dokumentasi ini</span>
│           └── 📄 <span style="color: #00d4ff;">result.blade.php</span>      <span style="color: var(--text-muted);"># Hasil Enkripsi</span>
│
├── 📁 <span style="color: var(--warning);">routes/</span>
│   └── 📄 <span style="color: #00d4ff;">web.php</span>                      <span style="color: var(--text-muted);"># Definisi route</span>
│
├── 📄 .env                              <span style="color: var(--text-muted);"># Konfigurasi environment</span>
├── 📄 composer.json                     <span style="color: var(--text-muted);"># Dependencies PHP</span>
└── 📄 README.md                         <span style="color: var(--text-muted);"># Dokumentasi proyek</span></code></pre>
                    </div>
                </div>

                <!-- File Details -->
                <div class="grid grid-2 gap-4 mb-4">
                    <div class="card">
                        <h4 class="text-primary">
                            <i data-lucide="server" style="width: 20px; height: 20px; display: inline;"></i>
                            Backend (PHP/Laravel)
                        </h4>
                        <div class="table-container">
                            <table style="font-size: 0.85rem;">
                                <thead>
                                    <tr>
                                        <th>File</th>
                                        <th>Fungsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>AES256Controller.php</code></td>
                                        <td>Menangani semua request: encrypt, decrypt, demo, dll.</td>
                                    </tr>
                                    <tr>
                                        <td><code>SecureData.php</code></td>
                                        <td>Model dengan auto-encryption via $casts</td>
                                    </tr>
                                    <tr>
                                        <td><code>web.php</code></td>
                                        <td>Definisi semua route aplikasi</td>
                                    </tr>
                                    <tr>
                                        <td><code>app.php</code></td>
                                        <td>Konfigurasi cipher & middleware</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card">
                        <h4 class="text-secondary">
                            <i data-lucide="layout" style="width: 20px; height: 20px; display: inline;"></i>
                            Frontend (Blade/JS/CSS)
                        </h4>
                        <div class="table-container">
                            <table style="font-size: 0.85rem;">
                                <thead>
                                    <tr>
                                        <th>File</th>
                                        <th>Fungsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>app.blade.php</code></td>
                                        <td>Layout utama, navbar, footer, CSS global</td>
                                    </tr>
                                    <tr>
                                        <td><code>visualization3d.blade.php</code></td>
                                        <td>Animasi 3D interaktif dengan Three.js</td>
                                    </tr>
                                    <tr>
                                        <td><code>demo.blade.php</code></td>
                                        <td>Form enkripsi, API call, floating modal</td>
                                    </tr>
                                    <tr>
                                        <td><code>manual.blade.php</code></td>
                                        <td>S-Box, kalkulator, key schedule</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Total Statistics -->
                <div class="card">
                    <h4>
                        <i data-lucide="bar-chart-2" style="width: 20px; height: 20px; display: inline; color: var(--success);"></i>
                        Statistik Proyek
                    </h4>
                    <div class="grid grid-3 gap-4 mt-4">
                        <div style="text-align: center; padding: 1.5rem; background: rgba(0,212,255,0.1); border-radius: var(--radius-md);">
                            <div style="font-size: 2.5rem; font-weight: 700; color: var(--primary);">8</div>
                            <div style="color: var(--text-muted);">Halaman View</div>
                        </div>
                        <div style="text-align: center; padding: 1.5rem; background: rgba(124,58,237,0.1); border-radius: var(--radius-md);">
                            <div style="font-size: 2.5rem; font-weight: 700; color: var(--secondary);">1</div>
                            <div style="color: var(--text-muted);">Controller</div>
                        </div>
                        <div style="text-align: center; padding: 1.5rem; background: rgba(16,185,129,0.1); border-radius: var(--radius-md);">
                            <div style="font-size: 2.5rem; font-weight: 700; color: var(--success);">1</div>
                            <div style="color: var(--text-muted);">Model Encrypted</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- BAB 8: Source Code -->
            <section id="bab8" class="doc-section">
                <h2>
                    <span class="section-number">8</span>
                    Source Code yang Telah Dibangun
                </h2>

                <p>
                    Berikut adalah potongan source code utama yang telah diimplementasikan:
                </p>

                <!-- Model -->
                <div class="card mb-4">
                    <h4>
                        <i data-lucide="file-code" style="width: 20px; height: 20px; display: inline; color: var(--primary);"></i>
                        Model: SecureData.php
                        <span class="badge badge-primary" style="margin-left: 10px;">app/Models/</span>
                    </h4>
                    <div class="code-block mt-4">
                        <pre style="margin: 0; color: var(--text-secondary); font-size: 0.85rem;"><code><span style="color: #7c3aed;">&lt;?php</span>

<span style="color: #7c3aed;">namespace</span> App\Models;

<span style="color: #7c3aed;">use</span> Illuminate\Database\Eloquent\Model;

<span style="color: #7c3aed;">class</span> <span style="color: var(--primary);">SecureData</span> <span style="color: #7c3aed;">extends</span> Model
{
    <span style="color: var(--success);">// Field yang dienkripsi otomatis dengan AES-256-CBC</span>
    <span style="color: #7c3aed;">protected</span> $casts = [
        <span style="color: var(--warning);">'encrypted_text'</span>  => <span style="color: var(--warning);">'encrypted'</span>,
        <span style="color: var(--warning);">'encrypted_email'</span> => <span style="color: var(--warning);">'encrypted'</span>,
        <span style="color: var(--warning);">'encrypted_phone'</span> => <span style="color: var(--warning);">'encrypted'</span>,
    ];
    
    <span style="color: var(--success);">// APP_KEY dari .env digunakan otomatis oleh Laravel</span>
}</code></pre>
                    </div>
                    <p class="text-muted mt-2 mb-0">
                        <strong>Lokasi:</strong> <code>app/Models/SecureData.php</code><br>
                        <strong>Penjelasan:</strong> Dengan menambahkan <code>'encrypted'</code> pada $casts, 
                        Laravel secara otomatis mengenkripsi saat save dan mendekripsi saat read.
                    </p>
                </div>

                <!-- Controller -->
                <div class="card mb-4">
                    <h4>
                        <i data-lucide="cpu" style="width: 20px; height: 20px; display: inline; color: var(--secondary);"></i>
                        Controller: AES256Controller.php
                        <span class="badge badge-secondary" style="margin-left: 10px;">app/Http/Controllers/</span>
                    </h4>
                    <div class="code-block mt-4">
                        <pre style="margin: 0; color: var(--text-secondary); font-size: 0.85rem;"><code><span style="color: var(--success);">// Method liveEncrypt() - Live Enkripsi via API</span>
<span style="color: #7c3aed;">public function</span> <span style="color: var(--primary);">liveEncrypt</span>(Request $request)
{
    $validated = $request-><span style="color: var(--primary);">validate</span>([
        <span style="color: var(--warning);">'text'</span> => <span style="color: var(--warning);">'required|string|max:10000'</span>,
    ]);
    
    <span style="color: var(--success);">// Enkripsi menggunakan Crypt facade</span>
    $encrypted = <span style="color: var(--primary);">Crypt</span>::<span style="color: var(--primary);">encryptString</span>($validated[<span style="color: var(--warning);">'text'</span>]);
    
    <span style="color: var(--success);">// Decode untuk mendapatkan komponen IV, value, mac</span>
    $payload = json_decode(base64_decode($encrypted), true);
    
    <span style="color: #7c3aed;">return</span> response()-><span style="color: var(--primary);">json</span>([
        <span style="color: var(--warning);">'plaintext'</span>  => $validated[<span style="color: var(--warning);">'text'</span>],
        <span style="color: var(--warning);">'ciphertext'</span> => $encrypted,
        <span style="color: var(--warning);">'iv'</span>         => $payload[<span style="color: var(--warning);">'iv'</span>],
        <span style="color: var(--warning);">'value'</span>      => $payload[<span style="color: var(--warning);">'value'</span>],
        <span style="color: var(--warning);">'mac'</span>        => $payload[<span style="color: var(--warning);">'mac'</span>],
    ]);
}</code></pre>
                    </div>
                    <p class="text-muted mt-2 mb-0">
                        <strong>Lokasi:</strong> <code>app/Http/Controllers/AES256Controller.php</code><br>
                        <strong>Penjelasan:</strong> Controller menangani request enkripsi/dekripsi via API dan form.
                    </p>
                </div>

                <!-- Routes -->
                <div class="card mb-4">
                    <h4>
                        <i data-lucide="git-branch" style="width: 20px; height: 20px; display: inline; color: var(--success);"></i>
                        Routes: web.php
                        <span class="badge badge-success" style="margin-left: 10px;">routes/</span>
                    </h4>
                    <div class="code-block mt-4">
                        <pre style="margin: 0; color: var(--text-secondary); font-size: 0.85rem;"><code><span style="color: var(--success);">// Halaman Utama</span>
Route::<span style="color: var(--primary);">get</span>(<span style="color: var(--warning);">'/'</span>, [AES256Controller::class, <span style="color: var(--warning);">'index'</span>])-><span style="color: var(--primary);">name</span>(<span style="color: var(--warning);">'aes256.index'</span>);
Route::<span style="color: var(--primary);">get</span>(<span style="color: var(--warning);">'/theory'</span>, [AES256Controller::class, <span style="color: var(--warning);">'theory'</span>])-><span style="color: var(--primary);">name</span>(<span style="color: var(--warning);">'aes256.theory'</span>);
Route::<span style="color: var(--primary);">get</span>(<span style="color: var(--warning);">'/demo'</span>, [AES256Controller::class, <span style="color: var(--warning);">'demo'</span>])-><span style="color: var(--primary);">name</span>(<span style="color: var(--warning);">'aes256.demo'</span>);
Route::<span style="color: var(--primary);">get</span>(<span style="color: var(--warning);">'/3d'</span>, [AES256Controller::class, <span style="color: var(--warning);">'visualization3d'</span>])-><span style="color: var(--primary);">name</span>(<span style="color: var(--warning);">'aes256.3d'</span>);
Route::<span style="color: var(--primary);">get</span>(<span style="color: var(--warning);">'/manual'</span>, [AES256Controller::class, <span style="color: var(--warning);">'manual'</span>])-><span style="color: var(--primary);">name</span>(<span style="color: var(--warning);">'aes256.manual'</span>);
Route::<span style="color: var(--primary);">get</span>(<span style="color: var(--warning);">'/flowchart'</span>, [AES256Controller::class, <span style="color: var(--warning);">'flowchart'</span>])-><span style="color: var(--primary);">name</span>(<span style="color: var(--warning);">'aes256.flowchart'</span>);
Route::<span style="color: var(--primary);">get</span>(<span style="color: var(--warning);">'/documentation'</span>, [AES256Controller::class, <span style="color: var(--warning);">'documentation'</span>])-><span style="color: var(--primary);">name</span>(<span style="color: var(--warning);">'aes256.documentation'</span>);

<span style="color: var(--success);">// API Endpoints</span>
Route::<span style="color: var(--primary);">prefix</span>(<span style="color: var(--warning);">'api'</span>)-><span style="color: var(--primary);">group</span>(<span style="color: #7c3aed;">function</span> () {
    Route::<span style="color: var(--primary);">post</span>(<span style="color: var(--warning);">'/encrypt'</span>, [AES256Controller::class, <span style="color: var(--warning);">'liveEncrypt'</span>]);
    Route::<span style="color: var(--primary);">post</span>(<span style="color: var(--warning);">'/decrypt'</span>, [AES256Controller::class, <span style="color: var(--warning);">'liveDecrypt'</span>]);
});</code></pre>
                    </div>
                    <p class="text-muted mt-2 mb-0">
                        <strong>Lokasi:</strong> <code>routes/web.php</code><br>
                        <strong>Penjelasan:</strong> Mendefinisikan semua endpoint halaman dan API.
                    </p>
                </div>

                <!-- Migration -->
                <div class="card mb-4">
                    <h4>
                        <i data-lucide="database" style="width: 20px; height: 20px; display: inline; color: var(--warning);"></i>
                        Migration: create_secure_data_table.php
                        <span class="badge badge-warning" style="margin-left: 10px;">database/migrations/</span>
                    </h4>
                    <div class="code-block mt-4">
                        <pre style="margin: 0; color: var(--text-secondary); font-size: 0.85rem;"><code>Schema::<span style="color: var(--primary);">create</span>(<span style="color: var(--warning);">'secure_data'</span>, <span style="color: #7c3aed;">function</span> (Blueprint $table) {
    $table-><span style="color: var(--primary);">id</span>();
    $table-><span style="color: var(--primary);">string</span>(<span style="color: var(--warning);">'title'</span>);
    $table-><span style="color: var(--primary);">string</span>(<span style="color: var(--warning);">'plain_text'</span>)-><span style="color: var(--primary);">nullable</span>();
    $table-><span style="color: var(--primary);">text</span>(<span style="color: var(--warning);">'encrypted_text'</span>)-><span style="color: var(--primary);">nullable</span>();   <span style="color: var(--success);">// TEXT untuk ciphertext</span>
    $table-><span style="color: var(--primary);">text</span>(<span style="color: var(--warning);">'encrypted_email'</span>)-><span style="color: var(--primary);">nullable</span>();
    $table-><span style="color: var(--primary);">text</span>(<span style="color: var(--warning);">'encrypted_phone'</span>)-><span style="color: var(--primary);">nullable</span>();
    $table-><span style="color: var(--primary);">timestamps</span>();
});</code></pre>
                    </div>
                    <p class="text-muted mt-2 mb-0">
                        <strong>Lokasi:</strong> <code>database/migrations/2024_01_01_000001_create_secure_data_table.php</code><br>
                        <strong>Catatan:</strong> Kolom untuk ciphertext harus bertipe TEXT karena ciphertext lebih panjang dari plaintext.
                    </p>
                </div>

                <!-- Layout -->
                <div class="card mb-4">
                    <h4>
                        <i data-lucide="layout-template" style="width: 20px; height: 20px; display: inline; color: #ec4899;"></i>
                        Layout: app.blade.php
                        <span class="badge" style="background: linear-gradient(135deg, #ec4899, #f43f5e); margin-left: 10px;">resources/views/layouts/</span>
                    </h4>
                    <p>File layout utama yang berisi:</p>
                    <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                        <li><strong>CSS Global</strong> - Semua styling untuk tema dark, animasi, responsive design</li>
                        <li><strong>Navbar</strong> - Navigation bar dengan hamburger menu untuk mobile</li>
                        <li><strong>Footer</strong> - Informasi creator (Zap Homies), email, Instagram</li>
                        <li><strong>JavaScript Global</strong> - Particles, scroll effects, tilt effects, cursor trail</li>
                        <li><strong>Mobile Responsive</strong> - Media queries untuk tablet dan mobile</li>
                    </ul>
                    <p class="text-muted mb-0">
                        <strong>Ukuran File:</strong> ~60KB | <strong>Lokasi:</strong> <code>resources/views/layouts/app.blade.php</code>
                    </p>
                </div>

                <!-- Cara Menjalankan -->
                <div class="card">
                    <h4>
                        <i data-lucide="terminal" style="width: 20px; height: 20px; display: inline; color: var(--warning);"></i>
                        Cara Menjalankan Proyek
                    </h4>
                    <div class="code-block mt-4">
                        <pre style="margin: 0; color: var(--text-secondary);"><code><span style="color: var(--success);"># 1. Clone atau masuk ke direktori proyek</span>
<span style="color: var(--primary);">cd</span> c:\laragon\www\PKL\aes256-learning

<span style="color: var(--success);"># 2. Install dependencies (jika belum)</span>
<span style="color: var(--primary);">composer install</span>

<span style="color: var(--success);"># 3. Salin .env.example ke .env (jika belum)</span>
<span style="color: var(--primary);">cp .env.example .env</span>

<span style="color: var(--success);"># 4. Generate APP_KEY</span>
<span style="color: var(--primary);">php artisan key:generate</span>

<span style="color: var(--success);"># 5. Jalankan migrasi database</span>
<span style="color: var(--primary);">php artisan migrate</span>

<span style="color: var(--success);"># 6. Jalankan server development</span>
<span style="color: var(--primary);">php artisan serve --port=8080</span>

<span style="color: var(--success);"># 7. Buka browser dan akses</span>
<span style="color: var(--warning);">http://localhost:8080</span></code></pre>
                    </div>
                </div>
            </section>

            <!-- BAB 9: Kesimpulan -->
            <section id="bab9" class="doc-section">
                <h2>
                    <span class="section-number">9</span>
                    Kesimpulan
                </h2>

                <div class="card mb-4">
                    <h3 class="text-primary">Hasil Pembelajaran:</h3>
                    <div class="step-list">
                        <div class="step-item">
                            <div class="step-number" style="background: var(--success);">✓</div>
                            <div class="step-content">
                                <h5 class="mb-0">Pemahaman Algoritma AES-256</h5>
                                <p class="mb-0">
                                    Berhasil memahami konsep dasar algoritma AES termasuk struktur state matrix, 
                                    proses SubBytes, ShiftRows, MixColumns, dan AddRoundKey dalam 14 putaran.
                                </p>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number" style="background: var(--success);">✓</div>
                            <div class="step-content">
                                <h5 class="mb-0">Implementasi Praktis di Laravel</h5>
                                <p class="mb-0">
                                    Berhasil mengimplementasikan enkripsi menggunakan Model Casting dan 
                                    Crypt Facade dengan cara yang mudah dan efisien.
                                </p>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number" style="background: var(--success);">✓</div>
                            <div class="step-content">
                                <h5 class="mb-0">Visualisasi Interaktif</h5>
                                <p class="mb-0">
                                    Berhasil membuat platform pembelajaran dengan tampilan menarik dan 
                                    demo interaktif untuk memudahkan pemahaman.
                                </p>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number" style="background: var(--success);">✓</div>
                            <div class="step-content">
                                <h5 class="mb-0">Dokumentasi Lengkap</h5>
                                <p class="mb-0">
                                    Berhasil menyusun dokumentasi terstruktur yang dapat digunakan 
                                    sebagai referensi pembelajaran mandiri.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-2 gap-4 mb-4">
                    <div class="card">
                        <h4 class="text-success">
                            <i data-lucide="thumbs-up" style="width: 20px; height: 20px; display: inline;"></i>
                            Pengalaman Positif:
                        </h4>
                        <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                            <li>Memahami konsep kriptografi yang sebelumnya terasa rumit</li>
                            <li>Belajar implementasi keamanan yang proper</li>
                            <li>Meningkatkan skill pengembangan web dengan Laravel</li>
                            <li>Membuat UI/UX yang menarik dan interaktif</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="text-warning">
                            <i data-lucide="alert-triangle" style="width: 20px; height: 20px; display: inline;"></i>
                            Kendala yang Dihadapi:
                        </h4>
                        <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                            <li>Kompleksitas matematis Galois Field membutuhkan waktu untuk dipahami</li>
                            <li>Memvisualisasikan proses internal AES yang abstrak</li>
                            <li>Memastikan penjelasan dapat dipahami oleh pemula</li>
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <h4 class="text-primary">Kata Penutup:</h4>
                    <p style="font-size: 1.1rem; line-height: 1.8;">
                        Proyek ini memberikan pengalaman belajar yang berharga tentang keamanan data 
                        dan kriptografi. Melalui implementasi praktis, konsep yang awalnya terasa 
                        abstrak menjadi lebih mudah dipahami. Platform ini diharapkan dapat membantu 
                        siapa saja yang ingin memahami cara kerja algoritma AES-256-CBC, salah satu 
                        algoritma enkripsi terkuat di dunia.
                    </p>
                    <p class="text-muted mb-0">
                        <em>"Keamanan data bukan pilihan, tapi keharusan. Memahami cara kerja enkripsi 
                        adalah langkah pertama menuju aplikasi yang aman."</em>
                    </p>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    lucide.createIcons();
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Highlight active section in TOC
    const sections = document.querySelectorAll('.doc-section');
    const tocLinks = document.querySelectorAll('.toc-link');

    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 150;
            if (scrollY >= sectionTop) {
                current = section.getAttribute('id');
            }
        });

        tocLinks.forEach(link => {
            link.style.background = '';
            link.style.color = '';
            if (link.getAttribute('href') === '#' + current) {
                link.style.background = 'rgba(0, 212, 255, 0.1)';
                link.style.color = 'var(--primary)';
            }
        });
    });
</script>
@endsection
