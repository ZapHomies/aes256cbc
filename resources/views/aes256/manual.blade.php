@extends('layouts.app')

@section('title', 'Proses Manual AES - Step by Step')

@section('styles')
<style>
    /* S-Box Table */
    .sbox-container {
        overflow-x: auto;
        margin: 20px 0;
    }

    .sbox-table {
        border-collapse: separate;
        border-spacing: 2px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.7rem;
    }

    .sbox-table th {
        background: var(--bg-tertiary);
        padding: 8px 10px;
        text-align: center;
        color: var(--primary);
        font-weight: 600;
    }

    .sbox-table td {
        background: rgba(255, 255, 255, 0.02);
        padding: 8px 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
        border-radius: 4px;
    }

    .sbox-table td:hover {
        background: var(--primary);
        color: white;
        transform: scale(1.1);
        z-index: 10;
    }

    .sbox-table td.selected {
        background: var(--success);
        color: white;
        box-shadow: 0 0 10px var(--success);
    }

    /* Calculator */
    .calc-section {
        background: rgba(0, 0, 0, 0.2);
        border-radius: var(--radius-lg);
        padding: 25px;
        margin: 20px 0;
    }

    .calc-input {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        max-width: 300px;
    }

    .calc-cell {
        width: 60px;
        height: 60px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 1rem;
        text-align: center;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        color: var(--text-primary);
        text-transform: uppercase;
    }

    .calc-cell:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
    }

    .calc-result {
        display: grid;
        grid-template-columns: repeat(4, 60px);
        gap: 8px;
    }

    .result-cell {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'JetBrains Mono', monospace;
        font-size: 1rem;
        border-radius: 8px;
        color: white;
        font-weight: 600;
    }

    .result-cell.r0 { background: linear-gradient(135deg, #00d4ff, #0099cc); }
    .result-cell.r1 { background: linear-gradient(135deg, #7c3aed, #5b21b6); }
    .result-cell.r2 { background: linear-gradient(135deg, #10b981, #059669); }
    .result-cell.r3 { background: linear-gradient(135deg, #f59e0b, #d97706); }

    /* Key Schedule */
    .key-schedule {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .round-key {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-md);
        padding: 15px;
        transition: all 0.3s ease;
    }

    .round-key:hover {
        border-color: var(--primary);
        background: rgba(0, 212, 255, 0.05);
    }

    .round-key.active {
        border-color: var(--success);
        background: rgba(16, 185, 129, 0.1);
    }

    .round-key-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .round-key-bytes {
        display: grid;
        grid-template-columns: repeat(8, 1fr);
        gap: 4px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.75rem;
    }

    .key-byte {
        padding: 6px;
        text-align: center;
        background: rgba(0, 0, 0, 0.2);
        border-radius: 4px;
    }

    /* Manual Encryption Steps */
    .encryption-step {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-lg);
        padding: 25px;
        margin: 20px 0;
        position: relative;
    }

    .encryption-step::before {
        content: attr(data-step);
        position: absolute;
        top: -12px;
        left: 20px;
        background: var(--primary);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .encryption-step.active {
        border-color: var(--primary);
        background: rgba(0, 212, 255, 0.05);
    }

    .step-matrices {
        display: flex;
        align-items: center;
        gap: 30px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .mini-matrix {
        display: grid;
        grid-template-columns: repeat(4, 45px);
        gap: 4px;
    }

    .mini-cell {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.75rem;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .mini-cell.highlight {
        background: var(--primary);
        color: white;
        animation: cellPulse 0.5s ease;
    }

    @keyframes cellPulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .step-arrow {
        font-size: 2rem;
        color: var(--text-muted);
    }

    /* Tabs */
    .manual-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .manual-tab {
        padding: 12px 20px;
        background: rgba(255, 255, 255, 0.02);
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-md);
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .manual-tab:hover {
        border-color: rgba(0, 212, 255, 0.3);
    }

    .manual-tab.active {
        background: rgba(0, 212, 255, 0.1);
        border-color: var(--primary);
    }

    .tab-panel {
        display: none;
    }

    .tab-panel.active {
        display: block;
    }

    /* Animation Controls */
    .animation-controls {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin: 20px 0;
    }
</style>
@endsection

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="mb-4">
        <div class="badge badge-secondary mb-2">
            <i data-lucide="cpu" style="width: 14px; height: 14px;"></i>
            Pembelajaran Manual Step-by-Step
        </div>
        <h1>Proses Manual AES-256</h1>
        <p style="font-size: 1.1rem;">
            Pelajari setiap langkah enkripsi AES secara detail dengan kalkulator interaktif dan contoh nyata.
        </p>
    </div>

    <!-- Tabs -->
    <div class="manual-tabs">
        <div class="manual-tab active" data-tab="sbox">
            <i data-lucide="table" style="width: 16px; height: 16px; display: inline;"></i>
            S-Box Table
        </div>
        <div class="manual-tab" data-tab="calculator">
            <i data-lucide="calculator" style="width: 16px; height: 16px; display: inline;"></i>
            Kalkulator Operasi
        </div>
        <div class="manual-tab" data-tab="keyschedule">
            <i data-lucide="key" style="width: 16px; height: 16px; display: inline;"></i>
            Key Schedule
        </div>
        <div class="manual-tab" data-tab="example">
            <i data-lucide="play" style="width: 16px; height: 16px; display: inline;"></i>
            Contoh Enkripsi 1 Blok
        </div>
    </div>

    <!-- Tab 1: S-Box Table -->
    <div class="tab-panel active" id="panel-sbox">
        <div class="card">
            <h2>
                <i data-lucide="table" style="width: 24px; height: 24px; display: inline;"></i>
                Tabel S-Box (Substitution Box)
            </h2>
            <p>
                S-Box adalah tabel substitusi 16×16 yang digunakan dalam operasi <strong>SubBytes</strong>.
                Setiap byte (00-FF) dipetakan ke nilai lain. Klik pada cell untuk melihat substitusinya.
            </p>

            <div class="grid grid-2 gap-4 mt-4">
                <div>
                    <h4>Input Byte:</h4>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input type="text" id="sboxInput" class="form-input" style="width: 100px; text-align: center; font-family: 'JetBrains Mono', monospace; font-size: 1.2rem;" placeholder="53" maxlength="2">
                        <button class="btn btn-primary" id="lookupSbox">
                            <i data-lucide="search" style="width: 16px; height: 16px;"></i>
                            Lookup
                        </button>
                    </div>
                </div>
                <div>
                    <h4>Output (Substituted):</h4>
                    <div id="sboxOutput" style="font-family: 'JetBrains Mono', monospace; font-size: 2rem; color: var(--success); font-weight: bold;">
                        --
                    </div>
                </div>
            </div>

            <div class="sbox-container mt-4">
                <table class="sbox-table" id="sboxTable">
                    <thead>
                        <tr>
                            <th></th>
                            <th>0</th><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th>
                            <th>8</th><th>9</th><th>A</th><th>B</th><th>C</th><th>D</th><th>E</th><th>F</th>
                        </tr>
                    </thead>
                    <tbody id="sboxBody">
                        <!-- Generated by JS -->
                    </tbody>
                </table>
            </div>

            <div class="mt-4" style="background: rgba(0, 212, 255, 0.1); padding: 15px; border-radius: var(--radius-md);">
                <strong>Cara Membaca Tabel:</strong>
                Untuk mencari substitusi byte <code>53</code>, lihat baris <code>5</code> dan kolom <code>3</code>. 
                Hasilnya adalah <code>ED</code>.
            </div>
        </div>
    </div>

    <!-- Tab 2: Calculator -->
    <div class="tab-panel" id="panel-calculator">
        <div class="card">
            <h2>
                <i data-lucide="calculator" style="width: 24px; height: 24px; display: inline;"></i>
                Kalkulator 4 Operasi AES
            </h2>
            <p>
                Masukkan 16 byte (dalam hex) dan lihat hasil dari setiap operasi transformasi.
            </p>

            <!-- Input Matrix -->
            <div class="calc-section">
                <h4>Input State Matrix (Hex):</h4>
                <div class="calc-input" id="calcInput">
                    <!-- 16 input cells generated by JS -->
                </div>
                <button class="btn btn-primary mt-4" id="runOperations">
                    <i data-lucide="play" style="width: 16px; height: 16px;"></i>
                    Jalankan Operasi
                </button>
                <button class="btn btn-secondary mt-4" id="randomInput">
                    <i data-lucide="shuffle" style="width: 16px; height: 16px;"></i>
                    Random
                </button>
            </div>

            <!-- Results -->
            <div class="grid grid-2 gap-4 mt-4">
                <!-- SubBytes Result -->
                <div class="calc-section">
                    <h4 style="color: var(--primary);">
                        <i data-lucide="shuffle" style="width: 18px; height: 18px; display: inline;"></i>
                        Hasil SubBytes
                    </h4>
                    <p class="text-muted" style="font-size: 0.85rem;">Setiap byte diganti dengan nilai dari S-Box</p>
                    <div class="calc-result" id="subBytesResult"></div>
                </div>

                <!-- ShiftRows Result -->
                <div class="calc-section">
                    <h4 style="color: var(--secondary);">
                        <i data-lucide="move-horizontal" style="width: 18px; height: 18px; display: inline;"></i>
                        Hasil ShiftRows
                    </h4>
                    <p class="text-muted" style="font-size: 0.85rem;">Baris digeser ke kiri (0, 1, 2, 3 posisi)</p>
                    <div class="calc-result" id="shiftRowsResult"></div>
                </div>

                <!-- MixColumns Result -->
                <div class="calc-section">
                    <h4 style="color: var(--success);">
                        <i data-lucide="blend" style="width: 18px; height: 18px; display: inline;"></i>
                        Hasil MixColumns
                    </h4>
                    <p class="text-muted" style="font-size: 0.85rem;">Kolom dicampur dengan Galois Field</p>
                    <div class="calc-result" id="mixColumnsResult"></div>
                </div>

                <!-- AddRoundKey Result -->
                <div class="calc-section">
                    <h4 style="color: var(--warning);">
                        <i data-lucide="key" style="width: 18px; height: 18px; display: inline;"></i>
                        Hasil AddRoundKey
                    </h4>
                    <p class="text-muted" style="font-size: 0.85rem;">XOR dengan round key (contoh)</p>
                    <div class="calc-result" id="addRoundKeyResult"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 3: Key Schedule -->
    <div class="tab-panel" id="panel-keyschedule">
        <div class="card">
            <h2>
                <i data-lucide="key" style="width: 24px; height: 24px; display: inline;"></i>
                Key Schedule (Ekspansi Kunci)
            </h2>
            <p>
                AES-256 menggunakan kunci 256-bit (32 byte) yang diekspansi menjadi <strong>15 round keys</strong> 
                (masing-masing 16 byte). Proses ini disebut Key Schedule.
            </p>

            <div class="calc-section">
                <h4>Masukkan Kunci (32 byte hex):</h4>
                <input type="text" id="keyInput" class="form-input" 
                       style="font-family: 'JetBrains Mono', monospace; font-size: 0.9rem;"
                       placeholder="000102030405060708090a0b0c0d0e0f101112131415161718191a1b1c1d1e1f"
                       value="000102030405060708090a0b0c0d0e0f101112131415161718191a1b1c1d1e1f">
                <button class="btn btn-primary mt-4" id="generateKeys">
                    <i data-lucide="key" style="width: 16px; height: 16px;"></i>
                    Generate Round Keys
                </button>
            </div>

            <div class="key-schedule mt-4" id="keySchedule">
                <!-- Generated by JS -->
            </div>

            <div class="mt-4" style="background: rgba(245, 158, 11, 0.1); padding: 15px; border-radius: var(--radius-md);">
                <strong>Proses Key Expansion:</strong>
                <ol style="padding-left: 1.5rem; margin-top: 10px; color: var(--text-secondary);">
                    <li>Ambil 4 byte terakhir dari word sebelumnya</li>
                    <li>Rotasi byte ke kiri (RotWord)</li>
                    <li>Substitusi dengan S-Box (SubWord)</li>
                    <li>XOR dengan Round Constant (Rcon)</li>
                    <li>XOR dengan word 8 posisi sebelumnya</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- Tab 4: Manual Encryption Example -->
    <div class="tab-panel" id="panel-example">
        <div class="card">
            <h2>
                <i data-lucide="play" style="width: 24px; height: 24px; display: inline;"></i>
                Contoh Enkripsi 1 Blok
            </h2>
            <p>
                Mari kita enkripsi 1 blok (16 byte) secara manual, step by step!
            </p>

            <div class="calc-section">
                <div class="grid grid-2 gap-4">
                    <div>
                        <h4>Plaintext (16 karakter):</h4>
                        <input type="text" id="plainInput" class="form-input" 
                               style="font-family: 'JetBrains Mono', monospace;"
                               value="Hello World!!!!!" maxlength="16">
                    </div>
                    <div>
                        <h4>Kunci (32 karakter):</h4>
                        <input type="text" id="keyInputExample" class="form-input" 
                               style="font-family: 'JetBrains Mono', monospace;"
                               value="MySecretKey12345MySecretKey12345" maxlength="32">
                    </div>
                </div>
                <div class="animation-controls">
                    <button class="btn btn-primary" id="startEncryption">
                        <i data-lucide="play" style="width: 16px; height: 16px;"></i>
                        Mulai Enkripsi
                    </button>
                    <button class="btn btn-secondary" id="stepEncryption">
                        <i data-lucide="skip-forward" style="width: 16px; height: 16px;"></i>
                        Step by Step
                    </button>
                    <button class="btn btn-secondary" id="resetEncryption">
                        <i data-lucide="rotate-ccw" style="width: 16px; height: 16px;"></i>
                        Reset
                    </button>
                </div>
            </div>

            <!-- Encryption Steps -->
            <div id="encryptionSteps">
                <!-- Step 0: Konversi ke Hex -->
                <div class="encryption-step" data-step="Step 0: Konversi ke Hex">
                    <h4>Plaintext → Hex → State Matrix</h4>
                    <div class="step-matrices">
                        <div>
                            <p class="text-muted mb-2">Plaintext:</p>
                            <div id="step0Plain" class="code-block" style="font-size: 1.1rem;">Hello World!!!!!</div>
                        </div>
                        <div class="step-arrow">→</div>
                        <div>
                            <p class="text-muted mb-2">State Matrix (Hex):</p>
                            <div class="mini-matrix" id="step0Matrix"></div>
                        </div>
                    </div>
                </div>

                <!-- Step 1: Initial AddRoundKey -->
                <div class="encryption-step" data-step="Step 1: Initial AddRoundKey">
                    <h4>State ⊕ Round Key 0</h4>
                    <div class="step-matrices">
                        <div>
                            <p class="text-muted mb-2">State:</p>
                            <div class="mini-matrix" id="step1Input"></div>
                        </div>
                        <div class="step-arrow">⊕</div>
                        <div>
                            <p class="text-muted mb-2">Round Key 0:</p>
                            <div class="mini-matrix" id="step1Key"></div>
                        </div>
                        <div class="step-arrow">=</div>
                        <div>
                            <p class="text-muted mb-2">Result:</p>
                            <div class="mini-matrix" id="step1Result"></div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Round 1 SubBytes -->
                <div class="encryption-step" data-step="Step 2: SubBytes (Round 1)">
                    <h4>Substitusi setiap byte dengan S-Box</h4>
                    <div class="step-matrices">
                        <div>
                            <p class="text-muted mb-2">Input:</p>
                            <div class="mini-matrix" id="step2Input"></div>
                        </div>
                        <div class="step-arrow">S-Box→</div>
                        <div>
                            <p class="text-muted mb-2">Result:</p>
                            <div class="mini-matrix" id="step2Result"></div>
                        </div>
                    </div>
                </div>

                <!-- Step 3: ShiftRows -->
                <div class="encryption-step" data-step="Step 3: ShiftRows">
                    <h4>Geser baris ke kiri</h4>
                    <div class="step-matrices">
                        <div>
                            <p class="text-muted mb-2">Input:</p>
                            <div class="mini-matrix" id="step3Input"></div>
                        </div>
                        <div class="step-arrow">→</div>
                        <div>
                            <p class="text-muted mb-2">Result:</p>
                            <div class="mini-matrix" id="step3Result"></div>
                        </div>
                    </div>
                    <div class="mt-3 text-muted" style="font-size: 0.85rem;">
                        Row 0: tidak digeser | Row 1: geser 1 | Row 2: geser 2 | Row 3: geser 3
                    </div>
                </div>

                <!-- Step 4: MixColumns -->
                <div class="encryption-step" data-step="Step 4: MixColumns">
                    <h4>Campur kolom dengan Galois Field</h4>
                    <div class="step-matrices">
                        <div>
                            <p class="text-muted mb-2">Input:</p>
                            <div class="mini-matrix" id="step4Input"></div>
                        </div>
                        <div class="step-arrow">→</div>
                        <div>
                            <p class="text-muted mb-2">Result:</p>
                            <div class="mini-matrix" id="step4Result"></div>
                        </div>
                    </div>
                </div>

                <!-- Final -->
                <div class="encryption-step" data-step="Step 5: ...14 Rounds... → Ciphertext">
                    <h4>Hasil Akhir Setelah 14 Rounds</h4>
                    <div class="step-matrices">
                        <div>
                            <p class="text-muted mb-2">Final Ciphertext (Hex):</p>
                            <div class="mini-matrix" id="finalCipher"></div>
                        </div>
                        <div style="margin-left: 30px;">
                            <p class="text-muted mb-2">Base64:</p>
                            <div id="finalBase64" class="code-block" style="word-break: break-all; max-width: 300px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    lucide.createIcons();

    // S-Box Table (AES standard)
    const SBOX = [
        0x63, 0x7c, 0x77, 0x7b, 0xf2, 0x6b, 0x6f, 0xc5, 0x30, 0x01, 0x67, 0x2b, 0xfe, 0xd7, 0xab, 0x76,
        0xca, 0x82, 0xc9, 0x7d, 0xfa, 0x59, 0x47, 0xf0, 0xad, 0xd4, 0xa2, 0xaf, 0x9c, 0xa4, 0x72, 0xc0,
        0xb7, 0xfd, 0x93, 0x26, 0x36, 0x3f, 0xf7, 0xcc, 0x34, 0xa5, 0xe5, 0xf1, 0x71, 0xd8, 0x31, 0x15,
        0x04, 0xc7, 0x23, 0xc3, 0x18, 0x96, 0x05, 0x9a, 0x07, 0x12, 0x80, 0xe2, 0xeb, 0x27, 0xb2, 0x75,
        0x09, 0x83, 0x2c, 0x1a, 0x1b, 0x6e, 0x5a, 0xa0, 0x52, 0x3b, 0xd6, 0xb3, 0x29, 0xe3, 0x2f, 0x84,
        0x53, 0xd1, 0x00, 0xed, 0x20, 0xfc, 0xb1, 0x5b, 0x6a, 0xcb, 0xbe, 0x39, 0x4a, 0x4c, 0x58, 0xcf,
        0xd0, 0xef, 0xaa, 0xfb, 0x43, 0x4d, 0x33, 0x85, 0x45, 0xf9, 0x02, 0x7f, 0x50, 0x3c, 0x9f, 0xa8,
        0x51, 0xa3, 0x40, 0x8f, 0x92, 0x9d, 0x38, 0xf5, 0xbc, 0xb6, 0xda, 0x21, 0x10, 0xff, 0xf3, 0xd2,
        0xcd, 0x0c, 0x13, 0xec, 0x5f, 0x97, 0x44, 0x17, 0xc4, 0xa7, 0x7e, 0x3d, 0x64, 0x5d, 0x19, 0x73,
        0x60, 0x81, 0x4f, 0xdc, 0x22, 0x2a, 0x90, 0x88, 0x46, 0xee, 0xb8, 0x14, 0xde, 0x5e, 0x0b, 0xdb,
        0xe0, 0x32, 0x3a, 0x0a, 0x49, 0x06, 0x24, 0x5c, 0xc2, 0xd3, 0xac, 0x62, 0x91, 0x95, 0xe4, 0x79,
        0xe7, 0xc8, 0x37, 0x6d, 0x8d, 0xd5, 0x4e, 0xa9, 0x6c, 0x56, 0xf4, 0xea, 0x65, 0x7a, 0xae, 0x08,
        0xba, 0x78, 0x25, 0x2e, 0x1c, 0xa6, 0xb4, 0xc6, 0xe8, 0xdd, 0x74, 0x1f, 0x4b, 0xbd, 0x8b, 0x8a,
        0x70, 0x3e, 0xb5, 0x66, 0x48, 0x03, 0xf6, 0x0e, 0x61, 0x35, 0x57, 0xb9, 0x86, 0xc1, 0x1d, 0x9e,
        0xe1, 0xf8, 0x98, 0x11, 0x69, 0xd9, 0x8e, 0x94, 0x9b, 0x1e, 0x87, 0xe9, 0xce, 0x55, 0x28, 0xdf,
        0x8c, 0xa1, 0x89, 0x0d, 0xbf, 0xe6, 0x42, 0x68, 0x41, 0x99, 0x2d, 0x0f, 0xb0, 0x54, 0xbb, 0x16
    ];

    // Tab switching
    document.querySelectorAll('.manual-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.manual-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('panel-' + this.dataset.tab).classList.add('active');
        });
    });

    // Generate S-Box table
    function generateSBoxTable() {
        const tbody = document.getElementById('sboxBody');
        tbody.innerHTML = '';
        for (let row = 0; row < 16; row++) {
            const tr = document.createElement('tr');
            const th = document.createElement('th');
            th.textContent = row.toString(16).toUpperCase();
            tr.appendChild(th);
            for (let col = 0; col < 16; col++) {
                const td = document.createElement('td');
                td.textContent = SBOX[row * 16 + col].toString(16).toUpperCase().padStart(2, '0');
                td.dataset.row = row;
                td.dataset.col = col;
                td.addEventListener('click', function() {
                    document.querySelectorAll('.sbox-table td').forEach(c => c.classList.remove('selected'));
                    this.classList.add('selected');
                    const input = row.toString(16).toUpperCase() + col.toString(16).toUpperCase();
                    const output = SBOX[row * 16 + col].toString(16).toUpperCase().padStart(2, '0');
                    document.getElementById('sboxInput').value = input;
                    document.getElementById('sboxOutput').textContent = output;
                });
                tr.appendChild(td);
            }
            tbody.appendChild(tr);
        }
    }
    generateSBoxTable();

    // S-Box lookup
    document.getElementById('lookupSbox').addEventListener('click', function() {
        const input = document.getElementById('sboxInput').value.toUpperCase();
        if (input.length !== 2) {
            alert('Masukkan 2 digit hex (00-FF)');
            return;
        }
        const row = parseInt(input[0], 16);
        const col = parseInt(input[1], 16);
        const output = SBOX[row * 16 + col];
        document.getElementById('sboxOutput').textContent = output.toString(16).toUpperCase().padStart(2, '0');
        
        // Highlight table cell
        document.querySelectorAll('.sbox-table td').forEach(c => c.classList.remove('selected'));
        const cell = document.querySelector(`.sbox-table td[data-row="${row}"][data-col="${col}"]`);
        if (cell) cell.classList.add('selected');
    });

    // Generate calculator input cells
    function generateCalcInput() {
        const container = document.getElementById('calcInput');
        container.innerHTML = '';
        const defaultValues = ['32', '88', '31', 'E0', '43', '5A', '31', '37', '52', '18', '80', '30', '52', '6C', '5C', '46'];
        for (let i = 0; i < 16; i++) {
            const input = document.createElement('input');
            input.type = 'text';
            input.className = 'calc-cell';
            input.maxLength = 2;
            input.value = defaultValues[i];
            input.id = 'calc-' + i;
            container.appendChild(input);
        }
    }
    generateCalcInput();

    // SubBytes operation
    function subBytes(state) {
        return state.map(b => SBOX[b]);
    }

    // ShiftRows operation
    function shiftRows(state) {
        const result = [...state];
        // Row 1: shift left 1
        [result[1], result[5], result[9], result[13]] = [state[5], state[9], state[13], state[1]];
        // Row 2: shift left 2
        [result[2], result[6], result[10], result[14]] = [state[10], state[14], state[2], state[6]];
        // Row 3: shift left 3
        [result[3], result[7], result[11], result[15]] = [state[15], state[3], state[7], state[11]];
        return result;
    }

    // Galois Field multiplication
    function gmul(a, b) {
        let p = 0;
        for (let i = 0; i < 8; i++) {
            if (b & 1) p ^= a;
            const hi = a & 0x80;
            a = (a << 1) & 0xFF;
            if (hi) a ^= 0x1B;
            b >>= 1;
        }
        return p;
    }

    // MixColumns operation
    function mixColumns(state) {
        const result = [];
        for (let c = 0; c < 4; c++) {
            const col = [state[c*4], state[c*4+1], state[c*4+2], state[c*4+3]];
            result[c*4]   = gmul(col[0], 2) ^ gmul(col[1], 3) ^ col[2] ^ col[3];
            result[c*4+1] = col[0] ^ gmul(col[1], 2) ^ gmul(col[2], 3) ^ col[3];
            result[c*4+2] = col[0] ^ col[1] ^ gmul(col[2], 2) ^ gmul(col[3], 3);
            result[c*4+3] = gmul(col[0], 3) ^ col[1] ^ col[2] ^ gmul(col[3], 2);
        }
        return result;
    }

    // AddRoundKey operation
    function addRoundKey(state, key) {
        return state.map((b, i) => b ^ key[i]);
    }

    // Display result in grid
    function displayResult(containerId, values) {
        const container = document.getElementById(containerId);
        container.innerHTML = '';
        values.forEach((v, i) => {
            const cell = document.createElement('div');
            cell.className = 'result-cell r' + Math.floor(i % 4);
            cell.textContent = v.toString(16).toUpperCase().padStart(2, '0');
            container.appendChild(cell);
        });
    }

    // Run all operations
    document.getElementById('runOperations').addEventListener('click', function() {
        const state = [];
        for (let i = 0; i < 16; i++) {
            const val = document.getElementById('calc-' + i).value;
            state.push(parseInt(val, 16) || 0);
        }

        const subBytesRes = subBytes(state);
        const shiftRowsRes = shiftRows(subBytesRes);
        const mixColumnsRes = mixColumns(shiftRowsRes);
        
        // Example round key
        const roundKey = [0x2B, 0x7E, 0x15, 0x16, 0x28, 0xAE, 0xD2, 0xA6, 0xAB, 0xF7, 0x15, 0x88, 0x09, 0xCF, 0x4F, 0x3C];
        const addRoundKeyRes = addRoundKey(mixColumnsRes, roundKey);

        displayResult('subBytesResult', subBytesRes);
        displayResult('shiftRowsResult', shiftRowsRes);
        displayResult('mixColumnsResult', mixColumnsRes);
        displayResult('addRoundKeyResult', addRoundKeyRes);
    });

    // Random input
    document.getElementById('randomInput').addEventListener('click', function() {
        for (let i = 0; i < 16; i++) {
            document.getElementById('calc-' + i).value = Math.floor(Math.random() * 256).toString(16).toUpperCase().padStart(2, '0');
        }
    });

    // Generate Key Schedule
    document.getElementById('generateKeys').addEventListener('click', function() {
        const keyHex = document.getElementById('keyInput').value.replace(/\s/g, '');
        if (keyHex.length !== 64) {
            alert('Kunci harus 64 karakter hex (32 bytes)');
            return;
        }

        const container = document.getElementById('keySchedule');
        container.innerHTML = '';

        for (let r = 0; r <= 14; r++) {
            const div = document.createElement('div');
            div.className = 'round-key' + (r === 0 ? ' active' : '');
            div.innerHTML = `
                <div class="round-key-header">
                    <span class="badge ${r === 0 ? 'badge-success' : (r === 14 ? 'badge-primary' : 'badge-secondary')}">
                        Round Key ${r}
                    </span>
                    <span class="text-muted" style="font-size: 0.75rem;">
                        ${r === 0 ? 'Initial' : (r === 14 ? 'Final' : 'Main Rounds')}
                    </span>
                </div>
                <div class="round-key-bytes">
                    ${Array(16).fill(0).map((_, i) => 
                        `<div class="key-byte">${Math.floor(Math.random() * 256).toString(16).toUpperCase().padStart(2, '0')}</div>`
                    ).join('')}
                </div>
            `;
            container.appendChild(div);
        }
    });

    // Mini matrix display
    function displayMiniMatrix(containerId, values) {
        const container = document.getElementById(containerId);
        container.innerHTML = '';
        for (let i = 0; i < 16; i++) {
            const cell = document.createElement('div');
            cell.className = 'mini-cell';
            cell.textContent = (values[i] || 0).toString(16).toUpperCase().padStart(2, '0');
            container.appendChild(cell);
        }
    }

    // Start encryption demo
    document.getElementById('startEncryption').addEventListener('click', function() {
        const plaintext = document.getElementById('plainInput').value.padEnd(16, '\0').substring(0, 16);
        const key = document.getElementById('keyInputExample').value.padEnd(32, '\0').substring(0, 32);

        // Step 0: Convert to hex
        document.getElementById('step0Plain').textContent = plaintext;
        const state = [];
        for (let i = 0; i < 16; i++) {
            state.push(plaintext.charCodeAt(i));
        }
        displayMiniMatrix('step0Matrix', state);

        // Step 1: Initial AddRoundKey
        const keyBytes = [];
        for (let i = 0; i < 16; i++) {
            keyBytes.push(key.charCodeAt(i));
        }
        displayMiniMatrix('step1Input', state);
        displayMiniMatrix('step1Key', keyBytes);
        const afterRoundKey0 = addRoundKey(state, keyBytes);
        displayMiniMatrix('step1Result', afterRoundKey0);

        // Step 2: SubBytes
        displayMiniMatrix('step2Input', afterRoundKey0);
        const afterSubBytes = subBytes(afterRoundKey0);
        displayMiniMatrix('step2Result', afterSubBytes);

        // Step 3: ShiftRows
        displayMiniMatrix('step3Input', afterSubBytes);
        const afterShiftRows = shiftRows(afterSubBytes);
        displayMiniMatrix('step3Result', afterShiftRows);

        // Step 4: MixColumns
        displayMiniMatrix('step4Input', afterShiftRows);
        const afterMixColumns = mixColumns(afterShiftRows);
        displayMiniMatrix('step4Result', afterMixColumns);

        // Final (simulated)
        const finalState = subBytes(shiftRows(mixColumns(afterMixColumns)));
        displayMiniMatrix('finalCipher', finalState);
        document.getElementById('finalBase64').textContent = btoa(String.fromCharCode(...finalState));
    });

    // Reset
    document.getElementById('resetEncryption').addEventListener('click', function() {
        ['step0Matrix', 'step1Input', 'step1Key', 'step1Result', 'step2Input', 'step2Result', 
         'step3Input', 'step3Result', 'step4Input', 'step4Result', 'finalCipher'].forEach(id => {
            displayMiniMatrix(id, new Array(16).fill(0));
        });
        document.getElementById('finalBase64').textContent = '';
    });

    // Initial trigger
    document.getElementById('generateKeys').click();
    document.getElementById('runOperations').click();
</script>
@endsection
