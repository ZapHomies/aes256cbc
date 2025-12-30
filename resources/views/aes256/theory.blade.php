@extends('layouts.app')

@section('title', 'Teori AES-256 - Panduan Lengkap')

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="mb-4">
        <div class="badge badge-primary mb-2">
            <i data-lucide="book-open" style="width: 14px; height: 14px;"></i>
            Panduan Lengkap untuk Pemula
        </div>
        <h1>Memahami AES-256-CBC</h1>
        <p style="font-size: 1.1rem;">
            Penjelasan step-by-step tentang cara kerja enkripsi yang melindungi data kita sehari-hari 
            — dari WhatsApp sampai perbankan online.
        </p>
    </div>

    <!-- Quick Navigation -->
    <div class="card mb-4">
        <h3>Daftar Isi</h3>
        <div class="grid grid-3 gap-4 mt-4">
            <a href="#pengantar-kripto" class="btn btn-primary" style="text-decoration: none;">
                🌟 Pengantar Kriptografi
            </a>
            <a href="#apa-itu-aes" class="btn btn-secondary" style="text-decoration: none;">
                1. Apa Itu AES?
            </a>
            <a href="#kenapa-256" class="btn btn-secondary" style="text-decoration: none;">
                2. Kenapa 256-bit?
            </a>
            <a href="#mode-cbc" class="btn btn-secondary" style="text-decoration: none;">
                3. Mode CBC
            </a>
            <a href="#state-matrix" class="btn btn-secondary" style="text-decoration: none;">
                4. State Matrix
            </a>
            <a href="#14-rounds" class="btn btn-secondary" style="text-decoration: none;">
                5. 14 Rounds
            </a>
            <a href="#implementasi" class="btn btn-secondary" style="text-decoration: none;">
                6. Implementasi Laravel
            </a>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- PROMO: Pengantar Kriptografi untuk Pemula -->
    <!-- ============================================== -->
    <section id="pengantar-kripto" class="card mb-4" style="border: 2px solid rgba(245, 158, 11, 0.4); background: linear-gradient(135deg, rgba(245, 158, 11, 0.08) 0%, rgba(236, 72, 153, 0.08) 100%);">
        <div class="grid grid-2 gap-4" style="align-items: center;">
            <div>
                <span class="badge badge-warning mb-2">🌟 Khusus Pemula</span>
                <h2 style="margin-bottom: 1rem;">Baru Mengenal Kriptografi?</h2>
                <p style="font-size: 1.05rem; color: var(--text-secondary); line-height: 1.8; margin-bottom: 1.5rem;">
                    Jika kamu belum pernah belajar tentang keamanan data sebelumnya, 
                    kami menyiapkan <strong>halaman khusus untuk pemula</strong> yang menjelaskan 
                    konsep dasar kriptografi dengan bahasa sederhana dan demo interaktif!
                </p>
                <ul style="color: var(--text-secondary); padding-left: 1.5rem; margin-bottom: 1.5rem;">
                    <li>✅ Apa itu kriptografi dan enkripsi</li>
                    <li>✅ Sejarah dari Caesar Cipher sampai AES</li>
                    <li>✅ Demo interaktif Caesar Cipher</li>
                    <li>✅ Perbandingan algoritma enkripsi</li>
                </ul>
                <a href="{{ route('aes256.beginner') }}" class="btn btn-warning" style="font-size: 1rem; padding: 14px 28px;">
                    <i data-lucide="baby" style="width: 20px; height: 20px;"></i>
                    Mulai dari Dasar
                </a>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 6rem; margin-bottom: 1rem;">🔐</div>
                <div class="grid grid-3 gap-2">
                    <div style="background: rgba(16, 185, 129, 0.2); padding: 0.75rem; border-radius: var(--radius-md); text-align: center;">
                        <div style="font-size: 1.5rem;">📝</div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">HALO</div>
                    </div>
                    <div style="font-size: 2rem; display: flex; align-items: center; justify-content: center; color: var(--warning);">
                        →
                    </div>
                    <div style="background: rgba(245, 158, 11, 0.2); padding: 0.75rem; border-radius: var(--radius-md); text-align: center;">
                        <div style="font-size: 1.5rem;">🔒</div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">KDOR</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 1: Apa Itu AES -->
    <section id="apa-itu-aes" class="card mb-4">
        <div class="card-header">
            <div class="card-icon">
                <i data-lucide="shield" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h2 class="mb-0">1. Apa Itu AES?</h2>
                <p class="text-muted mb-0">Pengenalan untuk yang baru pertama kali mendengar</p>
            </div>
        </div>

        <p style="font-size: 1.05rem; line-height: 1.8;">
            Bayangin kamu punya pesan rahasia yang mau dikirim ke teman. Kalau dikirim begitu saja, 
            siapa pun bisa membacanya. Nah, <strong>enkripsi</strong> adalah cara mengubah pesan itu 
            jadi teks acak yang tidak bisa dibaca orang lain — kecuali temanmu yang punya "kunci" untuk membukanya.
        </p>

        <p style="font-size: 1.05rem; line-height: 1.8;">
            <strong>AES</strong> (Advanced Encryption Standard) adalah salah satu metode enkripsi yang paling banyak 
            dipakai di dunia. Kalau kamu pakai WhatsApp, internet banking, atau bahkan Wi-Fi dengan password, 
            kemungkinan besar di balik layar ada AES yang bekerja melindungi datamu.
        </p>

        <div class="grid grid-2 gap-4 mt-4">
            <div class="plain-text">
                <h4>Sebelum Enkripsi (Plaintext)</h4>
                <p style="font-size: 1.2rem; margin-bottom: 0;">Nomor Rekening: 1234567890</p>
                <p class="text-muted" style="font-size: 0.85rem;">Bisa dibaca siapa saja!</p>
            </div>
            <div class="cipher-text">
                <h4>Sesudah Enkripsi (Ciphertext)</h4>
                <p style="font-size: 1.2rem; margin-bottom: 0; word-break: break-all;">TmV3ZXJzb2w4WjNlYm9...</p>
                <p class="text-muted" style="font-size: 0.85rem;">Tampak seperti teks acak!</p>
            </div>
        </div>

        <div class="mt-4" style="background: rgba(0, 212, 255, 0.1); padding: 20px; border-radius: var(--radius-md); border-left: 4px solid var(--primary);">
            <strong>Poin Penting:</strong> AES adalah enkripsi <em>simetris</em>, artinya kunci yang dipakai untuk 
            mengenkripsi sama dengan kunci untuk mendekripsi. Jadi kamu dan temanmu harus punya kunci yang sama.
        </div>
    </section>

    <!-- Section 2: Kenapa 256-bit -->
    <section id="kenapa-256" class="card mb-4">
        <div class="card-header">
            <div class="card-icon" style="background: var(--gradient-secondary);">
                <i data-lucide="key" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h2 class="mb-0">2. Kenapa Harus 256-bit?</h2>
                <p class="text-muted mb-0">Semakin panjang kunci, semakin aman</p>
            </div>
        </div>

        <p style="font-size: 1.05rem; line-height: 1.8;">
            Angka 256 menunjukkan panjang "kunci" yang dipakai. Kunci ini seperti password super panjang 
            yang digunakan untuk mengacak dan mengembalikan data. Semakin panjang kunci, semakin banyak 
            kemungkinan kombinasinya, dan semakin sulit ditebak.
        </p>

        <div class="grid grid-2 gap-4">
            <div>
                <h4>Analoginya Begini:</h4>
                <p>
                    Kalau password kamu cuma 4 digit angka (seperti PIN ATM), ada 10.000 kemungkinan 
                    (dari 0000 sampai 9999). Komputer bisa menebaknya dalam hitungan detik.
                </p>
                <p>
                    Tapi dengan kunci 256-bit, jumlah kemungkinannya adalah <strong>2<sup>256</sup></strong> — 
                    angka yang lebih besar dari jumlah atom di seluruh alam semesta!
                </p>
            </div>
            <div class="code-block">
                <h4 class="text-primary">Jumlah Kombinasi 256-bit:</h4>
                <p style="font-size: 0.8rem; word-break: break-all;">
                    115,792,089,237,316,195,423,570,985,008,687,907,853,269,984,665,640,564,039,457,584,007,913,129,639,936
                </p>
                <p class="text-muted" style="font-size: 0.85rem;">
                    Superkomputer tercepat butuh waktu lebih lama dari usia alam semesta untuk mencoba semua kemungkinan ini!
                </p>
            </div>
        </div>

        <div class="table-container mt-4">
            <table>
                <thead>
                    <tr>
                        <th>Varian AES</th>
                        <th>Panjang Kunci</th>
                        <th>Jumlah Rounds</th>
                        <th>Tingkat Keamanan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>AES-128</td>
                        <td>128-bit</td>
                        <td>10 rounds</td>
                        <td style="color: var(--success);">Aman</td>
                    </tr>
                    <tr>
                        <td>AES-192</td>
                        <td>192-bit</td>
                        <td>12 rounds</td>
                        <td style="color: var(--success);">Sangat Aman</td>
                    </tr>
                    <tr style="background: rgba(16, 185, 129, 0.1);">
                        <td><strong>AES-256</strong></td>
                        <td><strong>256-bit</strong></td>
                        <td><strong>14 rounds</strong></td>
                        <td style="color: var(--success);"><strong>Tingkat Militer</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Section 3: Mode CBC -->
    <section id="mode-cbc" class="card mb-4">
        <div class="card-header">
            <div class="card-icon" style="background: var(--gradient-success);">
                <i data-lucide="link" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h2 class="mb-0">3. Mode CBC (Cipher Block Chaining)</h2>
                <p class="text-muted mb-0">Kenapa satu kali enkripsi saja tidak cukup</p>
            </div>
        </div>

        <p style="font-size: 1.05rem; line-height: 1.8;">
            AES bekerja dengan memproses data dalam potongan-potongan 16 byte (disebut "blok"). 
            Tapi ada masalah: kalau kita enkripsi setiap blok secara terpisah, pola bisa terlihat. 
            Misalnya, kalau ada dua blok dengan isi sama, hasilnya juga akan sama — ini bisa dieksploitasi penyerang.
        </p>

        <div class="grid grid-2 gap-4 mt-4">
            <div style="background: rgba(239, 68, 68, 0.1); padding: 20px; border-radius: var(--radius-md); border: 1px solid rgba(239, 68, 68, 0.3);">
                <h4 style="color: var(--danger);">Mode ECB (Cara yang Salah)</h4>
                <p>Setiap blok dienkripsi sendiri-sendiri.</p>
                <div class="code-block">
                    <strong>Input:</strong> "AAAA" "AAAA" "BBBB"<br>
                    <strong>Output:</strong> <span style="color: var(--danger);">"X1Y2"</span> <span style="color: var(--danger);">"X1Y2"</span> "Z3W4"<br>
                    <span class="text-muted">Pola terlihat! Blok sama = hasil sama</span>
                </div>
            </div>
            <div style="background: rgba(16, 185, 129, 0.1); padding: 20px; border-radius: var(--radius-md); border: 1px solid rgba(16, 185, 129, 0.3);">
                <h4 style="color: var(--success);">Mode CBC (Cara yang Benar)</h4>
                <p>Setiap blok di-XOR dengan hasil blok sebelumnya.</p>
                <div class="code-block">
                    <strong>Input:</strong> "AAAA" "AAAA" "BBBB"<br>
                    <strong>Output:</strong> <span style="color: var(--success);">"M8N9"</span> <span style="color: var(--success);">"P2Q3"</span> "R4S5"<br>
                    <span class="text-muted">Tidak ada pola! Setiap hasil berbeda</span>
                </div>
            </div>
        </div>

        <div class="mt-4" style="background: rgba(124, 58, 237, 0.1); padding: 20px; border-radius: var(--radius-md);">
            <h4>Apa Itu IV (Initialization Vector)?</h4>
            <p>
                Blok pertama tidak punya "blok sebelumnya" untuk di-XOR. Jadi kita buat nilai acak 16 byte 
                yang disebut <strong>IV</strong>. IV ini disimpan bersama hasil enkripsi (tidak perlu dirahasiakan) 
                agar nanti bisa dipakai saat dekripsi.
            </p>
            <p class="text-muted mb-0">
                Karena IV selalu acak, meskipun kamu enkripsi teks yang sama berkali-kali, hasilnya akan selalu berbeda!
            </p>
        </div>
    </section>

    <!-- Section 4: State Matrix -->
    <section id="state-matrix" class="card mb-4">
        <div class="card-header">
            <div class="card-icon">
                <i data-lucide="grid-3x3" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h2 class="mb-0">4. State Matrix: Dapur AES</h2>
                <p class="text-muted mb-0">Di mana semua "pengacakan" terjadi</p>
            </div>
        </div>

        <p style="font-size: 1.05rem; line-height: 1.8;">
            Di dalam AES, data diatur dalam bentuk matriks 4x4 yang disebut <strong>State</strong>. 
            Setiap kotak berisi 1 byte (8 bit), jadi total ada 16 byte = 128 bit. 
            Semua operasi enkripsi dilakukan pada matriks ini.
        </p>

        <div class="grid grid-2 gap-4 mt-4">
            <div>
                <h4>Representasi State Matrix:</h4>
                <div style="display: flex; justify-content: center; padding: 20px;">
                    <table style="border-collapse: separate; border-spacing: 6px;">
                        <tr>
                            <td style="background: linear-gradient(135deg, #00d4ff, #0099cc); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>0,0</sub></td>
                            <td style="background: linear-gradient(135deg, #00d4ff, #0099cc); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>0,1</sub></td>
                            <td style="background: linear-gradient(135deg, #00d4ff, #0099cc); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>0,2</sub></td>
                            <td style="background: linear-gradient(135deg, #00d4ff, #0099cc); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>0,3</sub></td>
                        </tr>
                        <tr>
                            <td style="background: linear-gradient(135deg, #7c3aed, #5b21b6); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>1,0</sub></td>
                            <td style="background: linear-gradient(135deg, #7c3aed, #5b21b6); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>1,1</sub></td>
                            <td style="background: linear-gradient(135deg, #7c3aed, #5b21b6); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>1,2</sub></td>
                            <td style="background: linear-gradient(135deg, #7c3aed, #5b21b6); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>1,3</sub></td>
                        </tr>
                        <tr>
                            <td style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>2,0</sub></td>
                            <td style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>2,1</sub></td>
                            <td style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>2,2</sub></td>
                            <td style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>2,3</sub></td>
                        </tr>
                        <tr>
                            <td style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>3,0</sub></td>
                            <td style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>3,1</sub></td>
                            <td style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>3,2</sub></td>
                            <td style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 18px 22px; border-radius: 8px; text-align: center;">S<sub>3,3</sub></td>
                        </tr>
                    </table>
                </div>
                <p class="text-center text-muted">4 baris × 4 kolom = 16 bytes = 128 bits</p>
            </div>
            <div>
                <h4>Contoh Konversi Teks ke Hex:</h4>
                <div class="code-block">
                    <p class="text-muted mb-2">// Teks: "Hello World!!!!!"</p>
                    <p class="mb-2">Setiap karakter diubah ke kode hex:</p>
                    <p><strong>H</strong>=48, <strong>e</strong>=65, <strong>l</strong>=6C, <strong>l</strong>=6C...</p>
                    <br>
                    <p class="text-muted mb-2">// State Matrix (dalam hex):</p>
                    <pre style="margin: 0;">| 48 | 6F | 72 | 21 |
| 65 | 20 | 6C | 21 |
| 6C | 57 | 64 | 21 |
| 6C | 6F | 21 | 21 |</pre>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 5: 14 Rounds -->
    <section id="14-rounds" class="card mb-4">
        <div class="card-header">
            <div class="card-icon" style="background: var(--gradient-secondary);">
                <i data-lucide="repeat" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h2 class="mb-0">5. 14 Rounds: Pengacakan Berulang</h2>
                <p class="text-muted mb-0">Proses yang membuat AES aman</p>
            </div>
        </div>

        <p style="font-size: 1.05rem; line-height: 1.8;">
            Dalam AES-256, data diproses melalui <strong>14 putaran (rounds)</strong>. 
            Setiap putaran menjalankan 4 operasi yang mengacak data semakin tidak bisa dikenali. 
            Kenapa 14 kali? Karena semakin panjang kunci, semakin banyak putaran yang dibutuhkan untuk keamanan optimal.
        </p>

        <h3 class="mt-4 mb-4">Empat Operasi dalam Setiap Round:</h3>

        <div class="grid grid-2 gap-4">
            <!-- SubBytes -->
            <div class="card" style="background: rgba(0, 212, 255, 0.05); border: 1px solid rgba(0, 212, 255, 0.2);">
                <h4 style="color: var(--primary);">
                    <i data-lucide="shuffle" style="width: 20px; height: 20px; display: inline;"></i>
                    1. SubBytes
                </h4>
                <p>
                    Setiap byte dalam state diganti dengan nilai lain menggunakan tabel substitusi (S-Box). 
                    Ini seperti "kamus penerjemah" — byte 0x53 menjadi 0xED, dan seterusnya.
                </p>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">
                    <strong>Tujuan:</strong> Menambahkan "non-linearitas" agar pola input tidak terlihat di output
                </p>
            </div>
            
            <!-- ShiftRows -->
            <div class="card" style="background: rgba(124, 58, 237, 0.05); border: 1px solid rgba(124, 58, 237, 0.2);">
                <h4 style="color: var(--secondary);">
                    <i data-lucide="move-horizontal" style="width: 20px; height: 20px; display: inline;"></i>
                    2. ShiftRows
                </h4>
                <p>
                    Baris-baris dalam state digeser ke kiri. Baris pertama tidak digeser, baris kedua geser 1, 
                    baris ketiga geser 2, baris keempat geser 3.
                </p>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">
                    <strong>Tujuan:</strong> Menyebarkan byte ke kolom yang berbeda
                </p>
            </div>

            <!-- MixColumns -->
            <div class="card" style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2);">
                <h4 style="color: var(--success);">
                    <i data-lucide="blend" style="width: 20px; height: 20px; display: inline;"></i>
                    3. MixColumns
                </h4>
                <p>
                    Setiap kolom dicampur menggunakan operasi matematika khusus (Galois Field). 
                    Setiap byte output bergantung pada semua byte di kolom yang sama.
                </p>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">
                    <strong>Tujuan:</strong> Menyebarkan pengaruh setiap byte ke seluruh kolom
                </p>
            </div>

            <!-- AddRoundKey -->
            <div class="card" style="background: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.2);">
                <h4 style="color: var(--warning);">
                    <i data-lucide="key" style="width: 20px; height: 20px; display: inline;"></i>
                    4. AddRoundKey
                </h4>
                <p>
                    State di-XOR dengan "round key" — potongan kunci yang berbeda untuk setiap putaran. 
                    Tanpa kunci yang benar, hasil XOR tidak bisa dikembalikan.
                </p>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">
                    <strong>Tujuan:</strong> Menggabungkan kunci rahasia ke dalam proses
                </p>
            </div>
        </div>

        <div class="mt-4" style="background: rgba(255, 255, 255, 0.02); padding: 20px; border-radius: var(--radius-md);">
            <h4>Catatan Penting:</h4>
            <ul style="padding-left: 1.5rem; color: var(--text-secondary);">
                <li>Round pertama (initial) hanya menjalankan AddRoundKey</li>
                <li>Round terakhir (ke-14) tidak menjalankan MixColumns</li>
                <li>Setiap round menggunakan "round key" yang berbeda, yang diturunkan dari APP_KEY</li>
            </ul>
        </div>
    </section>

    <!-- Section 6: Implementasi Laravel -->
    <section id="implementasi" class="card mb-4">
        <div class="card-header">
            <div class="card-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                <i data-lucide="code" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h2 class="mb-0">6. Implementasi di Laravel</h2>
                <p class="text-muted mb-0">Cara praktis menggunakan AES-256</p>
            </div>
        </div>

        <p style="font-size: 1.05rem; line-height: 1.8;">
            Kabar baiknya: kamu tidak perlu menulis semua kode AES dari nol! Laravel sudah menyediakan 
            fungsi enkripsi bawaan yang menggunakan AES-256-CBC. Yang perlu kamu lakukan hanyalah 
            mengonfigurasi model dengan benar.
        </p>

        <h4 class="mt-4">Langkah 1: APP_KEY</h4>
        <p>
            Laravel menggunakan APP_KEY di file <code>.env</code> sebagai kunci enkripsi. 
            KEY ini di-generate otomatis saat kamu jalankan <code>php artisan key:generate</code>.
        </p>
        <div class="code-block">
            <span class="text-muted"># File .env</span><br>
            APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx=
        </div>

        <h4 class="mt-4">Langkah 2: Model dengan Enkripsi Otomatis</h4>
        <div class="code-block">
            <pre style="margin: 0;"><span class="text-muted">// app/Models/SecureData.php</span>
class SecureData extends Model
{
    protected $casts = [
        'encrypted_text'  => 'encrypted',  <span class="text-muted">// Otomatis dienkripsi!</span>
        'encrypted_email' => 'encrypted',
        'encrypted_phone' => 'encrypted',
    ];
}</pre>
        </div>

        <h4 class="mt-4">Langkah 3: Simpan & Baca Data</h4>
        <div class="code-block">
            <pre style="margin: 0;"><span class="text-muted">// Menyimpan data</span>
SecureData::create([
    'encrypted_text' => 'John Doe',  <span class="text-muted">// Disimpan sebagai ciphertext</span>
]);

<span class="text-muted">// Membaca data</span>
$data = SecureData::find(1);
echo $data->encrypted_text;  <span class="text-muted">// Output: "John Doe" (sudah didekripsi)</span></pre>
        </div>

        <div class="mt-4 flex gap-4">
            <a href="{{ route('aes256.demo') }}" class="btn btn-primary">
                <i data-lucide="sparkles" style="width: 20px; height: 20px;"></i>
                Coba Demo Enkripsi
            </a>
            <a href="{{ route('aes256.3d') }}" class="btn btn-secondary">
                <i data-lucide="box" style="width: 20px; height: 20px;"></i>
                Lihat Visualisasi 3D
            </a>
        </div>
    </section>

    <!-- FAQ -->
    <section class="card">
        <h2>Pertanyaan yang Sering Muncul</h2>

        <div class="mt-4">
            <h4 style="color: var(--primary);">Q: Apa bedanya enkripsi dan hashing?</h4>
            <p>
                <strong>Enkripsi</strong> bisa dikembalikan ke bentuk asli (dengan kunci). 
                <strong>Hashing</strong> tidak bisa dikembalikan — cocok untuk password.
                Contoh: password di-hash, data pelanggan di-enkripsi.
            </p>
        </div>

        <div class="mt-4">
            <h4 style="color: var(--primary);">Q: Kalau APP_KEY hilang, apa yang terjadi?</h4>
            <p>
                Semua data yang sudah dienkripsi tidak bisa dibaca lagi. Makanya, selalu 
                <strong>backup APP_KEY</strong> di tempat yang aman dan jangan pernah commit ke repository!
            </p>
        </div>

        <div class="mt-4">
            <h4 style="color: var(--primary);">Q: AES-256 bisa dipecahkan tidak?</h4>
            <p>
                Secara teoretis bisa, tapi praktisnya tidak. Dengan teknologi saat ini, 
                superkomputer tercepat butuh waktu lebih lama dari usia alam semesta 
                untuk mencoba semua kombinasi kunci.
            </p>
        </div>

        <div class="mt-4">
            <h4 style="color: var(--primary);">Q: Kenapa ciphertext lebih panjang dari plaintext?</h4>
            <p>
                Karena ada tambahan: IV (16 byte), MAC (32 byte), dan padding. 
                Plus semua di-encode Base64 yang menambah panjang sekitar 33%.
            </p>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    lucide.createIcons();
    
    // Smooth scroll for anchor links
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

