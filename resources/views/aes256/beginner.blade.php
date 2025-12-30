@extends('layouts.app')

@section('title', 'Pengantar Kriptografi untuk Pemula - AES-256 Learning Platform')

@section('styles')
<style>
    .intro-card {
        background: linear-gradient(135deg, rgba(0, 212, 255, 0.05) 0%, rgba(124, 58, 237, 0.05) 100%);
        border: 2px solid rgba(0, 212, 255, 0.2);
    }
    
    .example-box {
        background: rgba(0,0,0,0.3);
        padding: 1.5rem;
        border-radius: var(--radius-md);
        font-family: 'JetBrains Mono', monospace;
    }
    
    .timeline-item {
        position: relative;
        padding-left: 40px;
        padding-bottom: 2rem;
        border-left: 2px solid rgba(0, 212, 255, 0.3);
    }
    
    .timeline-item:last-child {
        border-left: none;
        padding-bottom: 0;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -8px;
        top: 0;
        width: 14px;
        height: 14px;
        background: var(--primary);
        border-radius: 50%;
        box-shadow: 0 0 15px rgba(0, 212, 255, 0.5);
    }
    
    .algo-card {
        transition: all 0.25s ease;
    }
    
    .algo-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .cipher-demo {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(236, 72, 153, 0.15) 100%);
        border: 1px solid rgba(245, 158, 11, 0.3);
        border-radius: var(--radius-lg);
        padding: 2rem;
    }
    
    .alphabet-container {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        justify-content: center;
        padding: 1rem;
        background: rgba(0,0,0,0.3);
        border-radius: var(--radius-md);
    }
    
    .letter-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 8px 6px;
        min-width: 38px;
        background: linear-gradient(180deg, rgba(0,212,255,0.2) 0%, rgba(124,58,237,0.2) 100%);
        border-radius: 8px;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .letter-box:hover {
        transform: scale(1.03) translateY(-1px);
        box-shadow: 0 3px 10px rgba(0,212,255,0.2);
        z-index: 10;
    }
    
    .letter-box.active {
        background: linear-gradient(180deg, rgba(245,158,11,0.4) 0%, rgba(236,72,153,0.4) 100%);
        border: 2px solid rgba(245, 158, 11, 0.6);
        animation: pulse 0.5s ease;
    }
    
    .letter-original {
        font-size: 1rem;
        font-weight: 700;
        color: var(--success);
        text-shadow: 0 0 10px rgba(16, 185, 129, 0.5);
    }
    
    .letter-arrow {
        font-size: 0.7rem;
        color: var(--text-muted);
        margin: 2px 0;
    }
    
    .letter-shifted {
        font-size: 1rem;
        font-weight: 700;
        color: var(--warning);
        text-shadow: 0 0 10px rgba(245, 158, 11, 0.5);
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }
    
    .security-meter {
        height: 12px;
        background: rgba(0,0,0,0.3);
        border-radius: 6px;
        overflow: hidden;
        margin-top: 0.5rem;
    }
    
    .security-meter-fill {
        height: 100%;
        border-radius: 6px;
        transition: width 0.5s ease;
    }
</style>
@endsection

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="mb-4">
        <a href="{{ route('aes256.theory') }}" class="btn btn-secondary mb-4" style="display: inline-flex;">
            <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i>
            Kembali ke Teori AES-256
        </a>
        
        <div class="badge badge-warning mb-2">
            <i data-lucide="baby" style="width: 14px; height: 14px;"></i>
            Untuk Pemula Absolut
        </div>
        <h1>🔐 Pengantar Kriptografi</h1>
        <p style="font-size: 1.1rem;">
            Mempelajari keamanan data dari nol<br>
            
        </p>
    </div>

    <!-- ======================================== -->
    <!-- BAGIAN 1: Apa Itu Kriptografi? -->
    <!-- ======================================== -->
    <section class="card intro-card mb-4">
        <div class="card-header">
            <div class="card-icon" style="background: linear-gradient(135deg, #f59e0b, #ec4899);">
                <i data-lucide="help-circle" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h2 class="mb-0">Apa Itu Kriptografi?</h2>
                <p class="text-muted mb-0">Definisi sederhana yang bisa dipahami siapa saja</p>
            </div>
        </div>

        <div style="padding: 1.5rem; background: rgba(255,255,255,0.02); border-radius: var(--radius-md); margin-bottom: 2rem;">
            <p style="font-size: 1.15rem; line-height: 2; margin: 0;">
                <strong style="color: var(--primary);">Kriptografi</strong> adalah ilmu untuk mengubah informasi 
                menjadi <strong>kode rahasia</strong> sehingga hanya orang yang berhak yang bisa membacanya.
            </p>
        </div>

        <h3 style="color: var(--primary);">🎁 Analogi Sederhana: Kotak Hadiah Berkunci</h3>
        <p>Bayangkan kamu ingin mengirim hadiah ke teman tanpa ada yang bisa mengintip isinya:</p>
        
        <div class="grid grid-3 gap-4 mb-4">
            <div class="card no-tilt algo-card" style="text-align: center; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3);">
                <div style="font-size: 4rem; margin-bottom: 1rem;">📝</div>
                <h4 style="color: var(--success);">1. Pesan Asli</h4>
                <p style="font-size: 0.9rem; color: var(--text-secondary);">
                    <strong>"HALO"</strong><br>
                    Ini adalah informasi yang ingin kamu kirim. Siapapun bisa membacanya jika terlihat.
                </p>
            </div>
            <div class="card no-tilt algo-card" style="text-align: center; background: rgba(124, 58, 237, 0.1); border: 1px solid rgba(124, 58, 237, 0.3);">
                <div style="font-size: 4rem; margin-bottom: 1rem;">🔒</div>
                <h4 style="color: var(--secondary);">2. Dikunci (Enkripsi)</h4>
                <p style="font-size: 0.9rem; color: var(--text-secondary);">
                    <strong>"KDOR"</strong><br>
                    Pesan dimasukkan ke kotak dan dikunci dengan kunci rahasia. Isinya tidak bisa dibaca!
                </p>
            </div>
            <div class="card no-tilt algo-card" style="text-align: center; background: rgba(0, 212, 255, 0.1); border: 1px solid rgba(0, 212, 255, 0.3);">
                <div style="font-size: 4rem; margin-bottom: 1rem;">🔓</div>
                <h4 style="color: var(--primary);">3. Dibuka (Dekripsi)</h4>
                <p style="font-size: 0.9rem; color: var(--text-secondary);">
                    <strong>"HALO"</strong><br>
                    Penerima yang punya kunci bisa membuka kotak dan membaca pesan aslinya.
                </p>
            </div>
        </div>

        <div style="background: rgba(0, 212, 255, 0.1); padding: 20px; border-radius: var(--radius-md); border-left: 4px solid var(--primary);">
            <strong>💡 Istilah Penting:</strong>
            <ul style="margin: 0.5rem 0 0 1.5rem; color: var(--text-secondary);">
                <li><strong>Plaintext</strong> — Pesan asli yang bisa dibaca (contoh: "HALO")</li>
                <li><strong>Ciphertext</strong> — Pesan yang sudah dienkripsi/diacak (contoh: "KDOR")</li>
                <li><strong>Key (Kunci)</strong> — Rahasia yang dipakai untuk mengunci dan membuka</li>
                <li><strong>Enkripsi</strong> — Proses mengubah plaintext → ciphertext</li>
                <li><strong>Dekripsi</strong> — Proses mengubah ciphertext → plaintext</li>
            </ul>
        </div>
    </section>

    <!-- ======================================== -->
    <!-- BAGIAN 2: Kenapa Kriptografi Penting? -->
    <!-- ======================================== -->
    <section class="card mb-4">
        <div class="card-header">
            <div class="card-icon" style="background: linear-gradient(135deg, #ef4444, #f97316);">
                <i data-lucide="shield-alert" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h2 class="mb-0">Kenapa Kriptografi Penting?</h2>
                <p class="text-muted mb-0">Mengapa kita perlu menyembunyikan data</p>
            </div>
        </div>

        <p style="font-size: 1.05rem; line-height: 1.8;">
            Setiap hari kita mengirim dan menerima <strong>data sensitif</strong> tanpa sadar. 
            Tanpa enkripsi, data ini bisa dicuri dan disalahgunakan!
        </p>

        <div class="grid grid-2 gap-4 mb-4">
            <div class="card no-tilt" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3);">
                <h4 style="color: var(--danger);">❌ Tanpa Enkripsi</h4>
                <ul style="padding-left: 1.5rem; color: var(--text-secondary);">
                    <li>Password kamu bisa dicuri saat login</li>
                    <li>Nomor kartu kredit terlihat saat belanja online</li>
                    <li>Chat pribadi bisa dibaca orang lain</li>
                    <li>Data kesehatan bisa bocor ke publik</li>
                </ul>
            </div>
            <div class="card no-tilt" style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3);">
                <h4 style="color: var(--success);">✅ Dengan Enkripsi</h4>
                <ul style="padding-left: 1.5rem; color: var(--text-secondary);">
                    <li>Password aman meski wifi diretas</li>
                    <li>Transaksi online terlindungi</li>
                    <li>Pesan hanya bisa dibaca pengirim & penerima</li>
                    <li>Privasi data terjaga</li>
                </ul>
            </div>
        </div>

        <h3 style="color: var(--warning);">📱 Contoh Penggunaan Sehari-hari</h3>
        <div class="grid grid-4 gap-4">
            <div class="card no-tilt" style="text-align: center; padding: 1.5rem;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">💬</div>
                <h5>WhatsApp</h5>
                <p class="text-muted" style="font-size: 0.85rem; margin: 0;">End-to-end encryption</p>
            </div>
            <div class="card no-tilt" style="text-align: center; padding: 1.5rem;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🏦</div>
                <h5>Internet Banking</h5>
                <p class="text-muted" style="font-size: 0.85rem; margin: 0;">HTTPS + TLS</p>
            </div>
            <div class="card no-tilt" style="text-align: center; padding: 1.5rem;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📶</div>
                <h5>WiFi Password</h5>
                <p class="text-muted" style="font-size: 0.85rem; margin: 0;">WPA2/WPA3</p>
            </div>
            <div class="card no-tilt" style="text-align: center; padding: 1.5rem;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">💳</div>
                <h5>Kartu ATM</h5>
                <p class="text-muted" style="font-size: 0.85rem; margin: 0;">Chip encryption</p>
            </div>
        </div>
    </section>

    <!-- ======================================== -->
    <!-- BAGIAN 3: Sejarah Singkat Kriptografi -->
    <!-- ======================================== -->
    <section class="card mb-4">
        <div class="card-header">
            <div class="card-icon" style="background: linear-gradient(135deg, #8b5cf6, #d946ef);">
                <i data-lucide="history" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h2 class="mb-0">Sejarah Singkat Kriptografi</h2>
                <p class="text-muted mb-0">Dari zaman Romawi hingga era digital</p>
            </div>
        </div>

        <div class="timeline-item">
            <h4 style="color: var(--warning);">~50 SM — Caesar Cipher</h4>
            <p>Julius Caesar menggunakan pergeseran huruf untuk mengirim pesan militer rahasia.</p>
        </div>
        
        <div class="timeline-item">
            <h4 style="color: var(--secondary);">500 SM — Spartan Scytale</h4>
            <p>Tentara Sparta menggunakan tongkat khusus untuk membaca pesan yang dililitkan di atasnya.</p>
        </div>
        
        <div class="timeline-item">
            <h4 style="color: #ec4899;">1940-an — Mesin Enigma</h4>
            <p>Nazi Jerman menggunakan mesin elektromekanis yang akhirnya berhasil dipecahkan oleh Alan Turing.</p>
        </div>
        
        <div class="timeline-item">
            <h4 style="color: var(--primary);">1977 — DES (Data Encryption Standard)</h4>
            <p>Standar enkripsi pertama yang diadopsi pemerintah AS. Sekarang sudah tidak aman.</p>
        </div>
        
        <div class="timeline-item">
            <h4 style="color: var(--success);">2001 — AES (Advanced Encryption Standard)</h4>
            <p>Standar emas enkripsi modern. Digunakan oleh bank, pemerintah, dan aplikasi seperti WhatsApp.</p>
        </div>
    </section>

    <!-- ======================================== -->
    <!-- BAGIAN 4: Jenis-jenis Algoritma Enkripsi -->
    <!-- ======================================== -->
    <section class="card mb-4">
        <div class="card-header">
            <div class="card-icon" style="background: linear-gradient(135deg, #06b6d4, #3b82f6);">
                <i data-lucide="layers" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h2 class="mb-0">Jenis-jenis Algoritma Enkripsi</h2>
                <p class="text-muted mb-0">Dari yang paling sederhana hingga tingkat militer</p>
            </div>
        </div>

        <!-- Caesar Cipher -->
        <div class="card no-tilt mb-4" style="border: 2px solid rgba(245, 158, 11, 0.4);">
            <div class="grid grid-2 gap-4">
                <div>
                    <h3 style="color: var(--warning);">
                        <i data-lucide="crown" style="width: 24px; height: 24px; display: inline;"></i>
                        Caesar Cipher
                    </h3>
                    <p style="font-size: 0.95rem; line-height: 1.8;">
                        Diciptakan oleh <strong>Julius Caesar</strong> sekitar 2000 tahun lalu! 
                        Cara kerjanya sangat sederhana: <strong>geser setiap huruf</strong> 
                        beberapa langkah dalam alfabet.
                    </p>
                    <div class="example-box">
                        <strong>Contoh dengan Pergeseran 3:</strong><br><br>
                        A → D, B → E, C → F, D → G<br>
                        H → K, L → O, ...<br><br>
                        <span style="color: var(--success);">Plaintext:</span> <strong>HALO</strong><br>
                        <span style="color: var(--warning);">Ciphertext:</span> <strong>KDOR</strong>
                    </div>
                    
                    <div style="margin-top: 1rem;">
                        <strong>Tingkat Keamanan:</strong>
                        <div class="security-meter">
                            <div class="security-meter-fill" style="width: 8%; background: var(--danger);"></div>
                        </div>
                        <span class="text-muted" style="font-size: 0.85rem;">Sangat Lemah (hanya 26 kemungkinan)</span>
                    </div>
                </div>
                <div>
                    <h4>Kelemahan:</h4>
                    <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                        <li>Hanya ada <strong>26 kemungkinan kunci</strong></li>
                        <li>Bisa dipecahkan dengan mencoba satu-satu (brute force)</li>
                        <li>Pola huruf tetap terlihat (E tetap jadi huruf paling sering)</li>
                    </ul>
                    
                    <div class="mt-4" style="background: rgba(245, 158, 11, 0.1); padding: 1rem; border-radius: var(--radius-md);">
                        <strong>🎯 Fun Fact:</strong><br>
                        ROT13 adalah Caesar Cipher dengan pergeseran 13. Uniknya, enkripsi dan dekripsi-nya sama!
                    </div>
                </div>
            </div>
        </div>

        <!-- Substitution Cipher -->
        <div class="card no-tilt mb-4" style="border: 2px solid rgba(236, 72, 153, 0.4);">
            <div class="grid grid-2 gap-4">
                <div>
                    <h3 style="color: #ec4899;">
                        <i data-lucide="shuffle" style="width: 24px; height: 24px; display: inline;"></i>
                        Substitution Cipher
                    </h3>
                    <p style="font-size: 0.95rem; line-height: 1.8;">
                        Setiap huruf diganti dengan huruf lain secara <strong>acak</strong>. 
                        Tidak perlu mengikuti pola tertentu seperti Caesar.
                    </p>
                    <div class="example-box">
                        <strong>Contoh Pemetaan Acak:</strong><br><br>
                        A → Q, B → W, C → E, D → R<br>
                        H → Z, L → X, O → C, ...<br><br>
                        <span style="color: var(--success);">Plaintext:</span> <strong>HALO</strong><br>
                        <span style="color: #ec4899;">Ciphertext:</span> <strong>ZQXC</strong>
                    </div>
                    
                    <div style="margin-top: 1rem;">
                        <strong>Tingkat Keamanan:</strong>
                        <div class="security-meter">
                            <div class="security-meter-fill" style="width: 25%; background: var(--warning);"></div>
                        </div>
                        <span class="text-muted" style="font-size: 0.85rem;">Lemah (bisa dipecah dengan analisis frekuensi)</span>
                    </div>
                </div>
                <div>
                    <h4>Kelebihan vs Caesar:</h4>
                    <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                        <li>26! = <strong>403 septillion</strong> kemungkinan kunci</li>
                        <li>Tidak bisa di-brute force</li>
                    </ul>
                    
                    <h4 class="mt-3">Kelemahannya:</h4>
                    <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                        <li>Huruf 'E' paling sering di bahasa Inggris</li>
                        <li>Cari huruf paling sering di ciphertext → kemungkinan itu 'E'</li>
                        <li>Teknik ini disebut <strong>Frequency Analysis</strong></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Vigenère Cipher -->
        <div class="card no-tilt mb-4" style="border: 2px solid rgba(124, 58, 237, 0.4);">
            <div class="grid grid-2 gap-4">
                <div>
                    <h3 style="color: var(--secondary);">
                        <i data-lucide="key-round" style="width: 24px; height: 24px; display: inline;"></i>
                        Vigenère Cipher
                    </h3>
                    <p style="font-size: 0.95rem; line-height: 1.8;">
                        Menggunakan <strong>kata kunci</strong> untuk menentukan pergeseran yang berbeda 
                        untuk setiap huruf. Lebih aman dari Caesar!
                    </p>
                    <div class="example-box">
                        <strong>Contoh dengan Kunci "KEY":</strong><br><br>
                        Plaintext:  H A L O<br>
                        Kunci:      K E Y K (diulang)<br>
                        Geser:     10 4 24 10<br><br>
                        <span style="color: var(--success);">Plaintext:</span> <strong>HALO</strong><br>
                        <span style="color: var(--secondary);">Ciphertext:</span> <strong>REJY</strong>
                    </div>
                    
                    <div style="margin-top: 1rem;">
                        <strong>Tingkat Keamanan:</strong>
                        <div class="security-meter">
                            <div class="security-meter-fill" style="width: 40%; background: var(--warning);"></div>
                        </div>
                        <span class="text-muted" style="font-size: 0.85rem;">Sedang (bisa dipecah dengan teknik Kasiski)</span>
                    </div>
                </div>
                <div>
                    <h4>Kelebihan:</h4>
                    <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                        <li>Huruf yang sama bisa jadi hasil berbeda</li>
                        <li>Lebih tahan terhadap frequency analysis</li>
                    </ul>
                    
                    <h4 class="mt-3">Kelemahannya:</h4>
                    <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                        <li>Kunci pendek → pola berulang</li>
                        <li>Teknik <strong>Kasiski Examination</strong> bisa mencari panjang kunci</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Modern: AES -->
        <div class="card no-tilt" style="border: 2px solid rgba(16, 185, 129, 0.4); background: rgba(16, 185, 129, 0.05);">
            <div class="grid grid-2 gap-4">
                <div>
                    <h3 style="color: var(--success);">
                        <i data-lucide="shield-check" style="width: 24px; height: 24px; display: inline;"></i>
                        AES-256 (Modern)
                    </h3>
                    <p style="font-size: 0.95rem; line-height: 1.8;">
                        <strong>Advanced Encryption Standard</strong> — standar emas enkripsi modern. 
                        Digunakan oleh bank, pemerintah, dan hampir semua aplikasi yang membutuhkan keamanan tinggi.
                    </p>
                    <div class="example-box">
                        <strong>Cara Kerja (Sederhana):</strong><br><br>
                        1. Data dibagi jadi blok 16 byte<br>
                        2. Setiap blok diacak 14 kali (rounds)<br>
                        3. Menggunakan operasi matematika kompleks<br>
                        4. Kunci 256-bit = lebih dari atom di alam semesta!
                    </div>
                    
                    <div style="margin-top: 1rem;">
                        <strong>Tingkat Keamanan:</strong>
                        <div class="security-meter">
                            <div class="security-meter-fill" style="width: 100%; background: var(--success);"></div>
                        </div>
                        <span class="text-muted" style="font-size: 0.85rem;">Tingkat Militer (tidak bisa dipecahkan)</span>
                    </div>
                </div>
                <div>
                    <h4>Kenapa Sangat Aman?</h4>
                    <ul style="color: var(--text-secondary); padding-left: 1.5rem;">
                        <li><strong>2<sup>256</sup></strong> kemungkinan kunci</li>
                        <li>Superkomputer tercepat butuh > usia alam semesta</li>
                        <li>Diaudit oleh ahli kriptografi seluruh dunia</li>
                        <li>Standar resmi NIST (pemerintah AS)</li>
                    </ul>
                    
                    <div class="mt-4">
                        <a href="{{ route('aes256.theory') }}" class="btn btn-primary">
                            <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
                            Pelajari AES-256 Lebih Dalam
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================== -->
    <!-- BAGIAN 5: Demo Interaktif Caesar Cipher -->
    <!-- ======================================== -->
    <section class="card mb-4">
        <div class="card-header">
            <div class="card-icon" style="background: linear-gradient(135deg, #f59e0b, #ef4444);">
                <i data-lucide="gamepad-2" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h2 class="mb-0">🎮 Demo Interaktif: Caesar Cipher</h2>
                <p class="text-muted mb-0">Coba sendiri bagaimana enkripsi sederhana bekerja!</p>
            </div>
        </div>

        <div class="cipher-demo">
            <div class="grid grid-2 gap-4">
                <!-- Input Section -->
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-primary); font-weight: 600;">
                        ✏️ Ketik Pesan Rahasia:
                    </label>
                    <input type="text" id="caesarInput" value="HALO DUNIA" 
                           style="width: 100%; padding: 14px 18px; background: rgba(0,0,0,0.4); border: 2px solid rgba(245, 158, 11, 0.4); border-radius: var(--radius-md); color: var(--text-primary); font-size: 1.2rem; font-family: 'JetBrains Mono', monospace; text-transform: uppercase;"
                           maxlength="20"
                           oninput="updateCaesarDemo()">
                    
                    <label style="display: block; margin-top: 1.5rem; margin-bottom: 0.5rem; color: var(--text-primary); font-weight: 600;">
                        🔑 Jumlah Pergeseran (Kunci): <span id="shiftValue" style="color: var(--warning); font-size: 1.5rem;">3</span>
                    </label>
                    <input type="range" id="caesarShift" min="1" max="25" value="3" 
                           style="width: 100%; height: 8px; accent-color: var(--warning);"
                           oninput="updateCaesarDemo()">
                    
                    <div style="display: flex; justify-content: space-between; font-size: 0.85rem; color: var(--text-muted); margin-top: 0.5rem;">
                        <span>1</span>
                        <span>13 (ROT13)</span>
                        <span>25</span>
                    </div>
                </div>

                <!-- Output Section -->
                <div>
                    <div style="background: rgba(0,0,0,0.5); padding: 2rem; border-radius: var(--radius-md); height: 100%;">
                        <div style="margin-bottom: 1.5rem;">
                            <span style="color: var(--text-muted); font-size: 0.9rem;">📝 PLAINTEXT (Asli):</span>
                            <div id="caesarPlain" style="font-size: 1.8rem; font-family: 'JetBrains Mono', monospace; color: var(--success); letter-spacing: 4px; margin-top: 0.5rem;">
                                HALO DUNIA
                            </div>
                        </div>
                        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem;">
                            <span style="color: var(--text-muted); font-size: 0.9rem;">🔐 CIPHERTEXT (Terenkripsi):</span>
                            <div id="caesarCipher" style="font-size: 1.8rem; font-family: 'JetBrains Mono', monospace; color: var(--warning); letter-spacing: 4px; margin-top: 0.5rem;">
                                KDOR GXQLD
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alphabet Visualization -->
            <div style="margin-top: 2rem;">
                <h4 style="text-align: center; margin-bottom: 1rem; color: var(--text-primary);">
                    🎡 Visualisasi Pergeseran Alfabet
                </h4>
                <div id="alphabetContainer" class="alphabet-container">
                    <!-- Generated by JavaScript -->
                </div>
                <div style="display: flex; justify-content: center; gap: 2rem; margin-top: 1rem;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 16px; height: 16px; background: var(--success); border-radius: 4px;"></div>
                        <span style="font-size: 0.85rem; color: var(--text-muted);">Huruf Asli</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 16px; height: 16px; background: var(--warning); border-radius: 4px;"></div>
                        <span style="font-size: 0.85rem; color: var(--text-muted);">Huruf Hasil Enkripsi</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 16px; height: 16px; background: linear-gradient(135deg, #f59e0b, #ec4899); border-radius: 4px;"></div>
                        <span style="font-size: 0.85rem; color: var(--text-muted);">Huruf yang Dipakai</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================== -->
    <!-- BAGIAN 6: Perbandingan Algoritma -->
    <!-- ======================================== -->
    <section class="card mb-4">
        <div class="card-header">
            <div class="card-icon" style="background: linear-gradient(135deg, #10b981, #06b6d4);">
                <i data-lucide="bar-chart-3" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h2 class="mb-0">📊 Perbandingan Kekuatan Algoritma</h2>
                <p class="text-muted mb-0">Mana yang paling aman?</p>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Algoritma</th>
                        <th>Era</th>
                        <th>Kemungkinan Kunci</th>
                        <th>Waktu Pecahkan</th>
                        <th>Status Keamanan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Caesar Cipher</strong></td>
                        <td>~50 SM</td>
                        <td>26</td>
                        <td>< 1 detik</td>
                        <td><span class="badge" style="background: var(--danger);">❌ Tidak Aman</span></td>
                    </tr>
                    <tr>
                        <td><strong>ROT13</strong></td>
                        <td>1980-an</td>
                        <td>1 (fixed)</td>
                        <td>Instan</td>
                        <td><span class="badge" style="background: var(--danger);">❌ Bukan Enkripsi</span></td>
                    </tr>
                    <tr>
                        <td><strong>Substitution</strong></td>
                        <td>Kuno</td>
                        <td>26! ≈ 4×10<sup>26</sup></td>
                        <td>Menit - Jam</td>
                        <td><span class="badge" style="background: var(--danger);">❌ Lemah</span></td>
                    </tr>
                    <tr>
                        <td><strong>Vigenère</strong></td>
                        <td>1553</td>
                        <td>Tergantung kunci</td>
                        <td>Jam - Hari</td>
                        <td><span class="badge" style="background: var(--warning);">⚠️ Usang</span></td>
                    </tr>
                    <tr>
                        <td><strong>DES</strong></td>
                        <td>1977</td>
                        <td>2<sup>56</sup></td>
                        <td>Beberapa jam</td>
                        <td><span class="badge" style="background: var(--warning);">⚠️ Deprecated</span></td>
                    </tr>
                    <tr>
                        <td><strong>3DES</strong></td>
                        <td>1998</td>
                        <td>2<sup>112</sup></td>
                        <td>Bertahun-tahun</td>
                        <td><span class="badge" style="background: var(--warning);">⚠️ Legacy</span></td>
                    </tr>
                    <tr style="background: rgba(16, 185, 129, 0.1);">
                        <td><strong>AES-128</strong></td>
                        <td>2001</td>
                        <td>2<sup>128</sup></td>
                        <td>> Triliunan tahun</td>
                        <td><span class="badge badge-success">✅ Aman</span></td>
                    </tr>
                    <tr style="background: rgba(16, 185, 129, 0.15);">
                        <td><strong>AES-256</strong></td>
                        <td>2001</td>
                        <td>2<sup>256</sup></td>
                        <td>> Usia Alam Semesta</td>
                        <td><span class="badge badge-success">✅ Standar Emas</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- ======================================== -->
    <!-- BAGIAN 7: Fun Facts -->
    <!-- ======================================== -->
    <section class="card mb-4">
        <div class="card-header">
            <div class="card-icon" style="background: linear-gradient(135deg, #ec4899, #8b5cf6);">
                <i data-lucide="lightbulb" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h2 class="mb-0">💡 Fakta Menarik tentang Kriptografi</h2>
                <p class="text-muted mb-0">Hal-hal yang mungkin tidak kamu ketahui</p>
            </div>
        </div>

        <div class="grid grid-2 gap-4">
            <div class="card no-tilt" style="background: rgba(139, 92, 246, 0.1);">
                <div style="font-size: 2rem; margin-bottom: 0.5rem;">🏛️</div>
                <h4>Spartan Scytale</h4>
                <p class="text-muted" style="font-size: 0.9rem; margin: 0;">
                    Tentara Sparta kuno menggunakan tongkat kayu khusus. Pesan ditulis di pita yang dililitkan 
                    pada tongkat, dan hanya bisa dibaca dengan tongkat berdiameter sama.
                </p>
            </div>
            <div class="card no-tilt" style="background: rgba(236, 72, 153, 0.1);">
                <div style="font-size: 2rem; margin-bottom: 0.5rem;">🔑</div>
                <h4>Mesin Enigma</h4>
                <p class="text-muted" style="font-size: 0.9rem; margin: 0;">
                    Kode Nazi di Perang Dunia II dipecahkan oleh Alan Turing dengan membuat komputer pertama di dunia 
                    bernama "Bombe". Ini memperpendek perang hingga 2-4 tahun!
                </p>
            </div>
            <div class="card no-tilt" style="background: rgba(6, 182, 212, 0.1);">
                <div style="font-size: 2rem; margin-bottom: 0.5rem;">📱</div>
                <h4>WhatsApp & Signal</h4>
                <p class="text-muted" style="font-size: 0.9rem; margin: 0;">
                    Menggunakan protokol Signal dengan enkripsi end-to-end. Bahkan pemilik WhatsApp 
                    (Meta) tidak bisa membaca pesanmu!
                </p>
            </div>
            <div class="card no-tilt" style="background: rgba(245, 158, 11, 0.1);">
                <div style="font-size: 2rem; margin-bottom: 0.5rem;">💰</div>
                <h4>Bitcoin & Blockchain</h4>
                <p class="text-muted" style="font-size: 0.9rem; margin: 0;">
                    Menggunakan SHA-256 (fungsi hash) dan ECDSA (tanda tangan digital) untuk mengamankan 
                    transaksi senilai ratusan miliar dollar setiap hari.
                </p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <div class="card" style="text-align: center; background: linear-gradient(135deg, rgba(0, 212, 255, 0.1) 0%, rgba(124, 58, 237, 0.1) 100%);">
        <h2>🎓 Siap Belajar Lebih Lanjut?</h2>
        <p style="font-size: 1.1rem; color: var(--text-secondary); margin-bottom: 2rem;">
            Sekarang kamu sudah memahami dasar-dasar kriptografi!<br>
            Lanjutkan perjalananmu dengan mempelajari algoritma profesional.
        </p>
        <div class="flex gap-4 justify-center" style="flex-wrap: wrap;">
            <a href="{{ route('aes256.theory') }}" class="btn btn-primary" style="font-size: 1rem; padding: 14px 28px;">
                <i data-lucide="book-open" style="width: 20px; height: 20px;"></i>
                Pelajari AES-256
            </a>
            <a href="{{ route('aes256.demo') }}" class="btn btn-secondary" style="font-size: 1rem; padding: 14px 28px;">
                <i data-lucide="flask-conical" style="width: 20px; height: 20px;"></i>
                Coba Demo Enkripsi
            </a>
            <a href="{{ route('aes256.3d') }}" class="btn btn-success" style="font-size: 1rem; padding: 14px 28px;">
                <i data-lucide="box" style="width: 20px; height: 20px;"></i>
                Visualisasi 3D
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    lucide.createIcons();

    // ========================================
    // CAESAR CIPHER INTERACTIVE DEMO
    // ========================================
    
    const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    
    // Initialize the demo
    function initCaesarDemo() {
        createAlphabetVisualization();
        updateCaesarDemo();
    }
    
    // Create Alphabet Visualization
    function createAlphabetVisualization() {
        const container = document.getElementById('alphabetContainer');
        if (!container) return;
        
        container.innerHTML = '';
        
        alphabet.split('').forEach((letter, index) => {
            const letterBox = document.createElement('div');
            letterBox.id = `letter-${letter}`;
            letterBox.className = 'letter-box';
            letterBox.innerHTML = `
                <div class="letter-original">${letter}</div>
                <div class="letter-arrow">↓</div>
                <div class="letter-shifted" id="shifted-${letter}">?</div>
            `;
            container.appendChild(letterBox);
        });
    }
    
    // Caesar Cipher encryption function
    function caesarEncrypt(text, shift) {
        return text.toUpperCase().split('').map(char => {
            if (alphabet.includes(char)) {
                const index = alphabet.indexOf(char);
                const newIndex = (index + shift) % 26;
                return alphabet[newIndex];
            }
            return char;
        }).join('');
    }
    
    // Update the demo visualization
    function updateCaesarDemo() {
        const input = document.getElementById('caesarInput');
        const shiftSlider = document.getElementById('caesarShift');
        const shiftValueDisplay = document.getElementById('shiftValue');
        const plainDisplay = document.getElementById('caesarPlain');
        const cipherDisplay = document.getElementById('caesarCipher');
        
        if (!input || !shiftSlider) return;
        
        const text = input.value.toUpperCase();
        const shift = parseInt(shiftSlider.value);
        
        // Update displays
        shiftValueDisplay.textContent = shift;
        plainDisplay.textContent = text || 'KETIK SESUATU...';
        
        // Calculate and display ciphertext
        const encrypted = caesarEncrypt(text, shift);
        cipherDisplay.textContent = encrypted;
        
        // Update alphabet visualization
        updateAlphabetVisualization(shift, text);
    }
    
    // Update the alphabet with shift and highlighting
    function updateAlphabetVisualization(shift, inputText) {
        alphabet.split('').forEach((letter, index) => {
            const shiftedElement = document.getElementById(`shifted-${letter}`);
            const letterBox = document.getElementById(`letter-${letter}`);
            
            if (shiftedElement && letterBox) {
                const newIndex = (index + shift) % 26;
                const shiftedLetter = alphabet[newIndex];
                shiftedElement.textContent = shiftedLetter;
                
                // Highlight letters in input
                if (inputText.includes(letter)) {
                    letterBox.classList.add('active');
                } else {
                    letterBox.classList.remove('active');
                }
            }
        });
    }
    
    // Initialize
    document.addEventListener('DOMContentLoaded', initCaesarDemo);
    
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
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
</script>
@endsection
