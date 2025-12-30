@extends('layouts.app')

@section('title', 'Flowchart AES-256-CBC')

@section('styles')
<style>
    /* Flowchart Styles */
    .flowchart-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
        padding: 30px;
    }

    .flow-node {
        padding: 20px 30px;
        border-radius: 12px;
        text-align: center;
        min-width: 250px;
        max-width: 400px;
        position: relative;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .flow-node:hover {
        transform: scale(1.03);
    }

    .flow-node.start,
    .flow-node.end {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        border-radius: 30px;
    }

    .flow-node.process {
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(255, 255, 255, 0.2);
        color: var(--text-primary);
    }

    .flow-node.decision {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
        transform: rotate(0deg);
        clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);
        padding: 40px 50px;
    }

    .flow-node.io {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        color: white;
        clip-path: polygon(15% 0%, 100% 0%, 85% 100%, 0% 100%);
        padding: 20px 40px;
    }

    .flow-node.subprocess {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border: 3px double white;
    }

    .flow-node.key {
        background: linear-gradient(135deg, #ec4899, #be185d);
        color: white;
    }

    .flow-arrow {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        color: var(--text-muted);
    }

    .flow-arrow .line {
        width: 3px;
        height: 40px;
        background: linear-gradient(to bottom, var(--primary), var(--secondary));
        border-radius: 2px;
    }

    .flow-arrow .arrow-head {
        width: 0;
        height: 0;
        border-left: 10px solid transparent;
        border-right: 10px solid transparent;
        border-top: 12px solid var(--secondary);
    }

    .flow-arrow .label {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    /* Branch */
    .flow-branch {
        display: flex;
        gap: 60px;
        align-items: flex-start;
    }

    .branch-path {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }

    .branch-label {
        background: rgba(255, 255, 255, 0.1);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .branch-label.yes { color: var(--success); border: 1px solid var(--success); }
    .branch-label.no { color: var(--danger); border: 1px solid var(--danger); }

    /* Encryption Box */
    .encryption-box {
        background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(124, 58, 237, 0.1));
        border: 2px solid var(--primary);
        border-radius: 16px;
        padding: 25px;
        min-width: 320px;
    }

    .encryption-box h4 {
        color: var(--primary);
        margin-bottom: 15px;
        text-align: center;
    }

    .ops-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .op-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 15px;
        background: rgba(0, 0, 0, 0.2);
        border-radius: 8px;
        font-size: 0.9rem;
    }

    .op-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        color: white;
        font-weight: bold;
    }

    .op-icon.sub { background: var(--primary); }
    .op-icon.shift { background: var(--secondary); }
    .op-icon.mix { background: var(--success); }
    .op-icon.add { background: var(--warning); }

    /* Detail Panel */
    .detail-panel {
        position: fixed;
        right: -400px;
        top: 0;
        width: 400px;
        height: 100vh;
        background: var(--bg-secondary);
        border-left: 1px solid rgba(255, 255, 255, 0.1);
        padding: 30px;
        transition: right 0.3s ease;
        overflow-y: auto;
        z-index: 1000;
    }

    .detail-panel.active {
        right: 0;
    }

    .detail-panel .close-btn {
        position: absolute;
        top: 20px;
        right: 20px;
        background: none;
        border: none;
        color: var(--text-muted);
        font-size: 1.5rem;
        cursor: pointer;
    }

    /* Tabs */
    .flow-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .flow-tab {
        padding: 12px 24px;
        background: rgba(255, 255, 255, 0.02);
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-md);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .flow-tab:hover {
        border-color: var(--primary);
    }

    .flow-tab.active {
        background: rgba(0, 212, 255, 0.1);
        border-color: var(--primary);
    }

    .flow-panel {
        display: none;
    }

    .flow-panel.active {
        display: block;
    }
</style>
@endsection

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="mb-4">
        <div class="badge badge-primary mb-2">
            <i data-lucide="git-branch" style="width: 14px; height: 14px;"></i>
            Diagram Alur Proses
        </div>
        <h1>Flowchart AES-256-CBC</h1>
        <p style="font-size: 1.1rem;">
            Visualisasi alur proses enkripsi dan dekripsi dalam format flowchart interaktif.
            Klik pada setiap node untuk melihat detail.
        </p>
    </div>

    <!-- Tabs -->
    <div class="flow-tabs">
        <div class="flow-tab active" data-tab="encrypt">
            <i data-lucide="lock" style="width: 16px; height: 16px; display: inline;"></i>
            Flowchart Enkripsi
        </div>
        <div class="flow-tab" data-tab="decrypt">
            <i data-lucide="unlock" style="width: 16px; height: 16px; display: inline;"></i>
            Flowchart Dekripsi
        </div>
        <div class="flow-tab" data-tab="round">
            <i data-lucide="repeat" style="width: 16px; height: 16px; display: inline;"></i>
            Flowchart 1 Round
        </div>
    </div>

    <!-- Encryption Flowchart -->
    <div class="flow-panel active" id="panel-encrypt">
        <div class="card">
            <h2>Alur Enkripsi Data</h2>
            <p class="text-muted">Proses dari plaintext menjadi ciphertext yang tersimpan di database</p>

            <div class="flowchart-container">
                <!-- Start -->
                <div class="flow-node start" data-info="start">
                    <i data-lucide="play" style="width: 20px; height: 20px; display: inline;"></i>
                    START
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- Input -->
                <div class="flow-node io" data-info="input">
                    <i data-lucide="keyboard" style="width: 18px; height: 18px; display: inline;"></i>
                    User memasukkan data (Plaintext)
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- Validation -->
                <div class="flow-node decision" data-info="validation">
                    Valid?
                </div>

                <!-- Branch -->
                <div class="flow-branch">
                    <div class="branch-path">
                        <span class="branch-label no">NO</span>
                        <div class="flow-node process" style="background: rgba(239, 68, 68, 0.1); border-color: var(--danger);">
                            Return Error
                        </div>
                    </div>
                    <div class="branch-path">
                        <span class="branch-label yes">YES</span>
                        <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>
                    </div>
                </div>

                <!-- Get APP_KEY -->
                <div class="flow-node key" data-info="appkey">
                    <i data-lucide="key" style="width: 18px; height: 18px; display: inline;"></i>
                    Ambil APP_KEY dari .env
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- Generate IV -->
                <div class="flow-node process" data-info="iv">
                    <i data-lucide="dice-5" style="width: 18px; height: 18px; display: inline;"></i>
                    Generate IV (16 byte acak)
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- Padding -->
                <div class="flow-node process" data-info="padding">
                    <i data-lucide="align-justify" style="width: 18px; height: 18px; display: inline;"></i>
                    PKCS7 Padding
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- AES Encryption -->
                <div class="encryption-box" data-info="aes">
                    <h4>
                        <i data-lucide="repeat" style="width: 20px; height: 20px; display: inline;"></i>
                        AES-256-CBC (14 Rounds)
                    </h4>
                    <div class="ops-list">
                        <div class="op-item">
                            <div class="op-icon sub">S</div>
                            <span>SubBytes - Substitusi S-Box</span>
                        </div>
                        <div class="op-item">
                            <div class="op-icon shift">↔</div>
                            <span>ShiftRows - Geser baris</span>
                        </div>
                        <div class="op-item">
                            <div class="op-icon mix">M</div>
                            <span>MixColumns - Campur kolom</span>
                        </div>
                        <div class="op-item">
                            <div class="op-icon add">⊕</div>
                            <span>AddRoundKey - XOR dengan kunci</span>
                        </div>
                    </div>
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- MAC -->
                <div class="flow-node process" data-info="mac">
                    <i data-lucide="shield-check" style="width: 18px; height: 18px; display: inline;"></i>
                    Generate MAC (HMAC-SHA256)
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- Format -->
                <div class="flow-node process" data-info="format">
                    <i data-lucide="package" style="width: 18px; height: 18px; display: inline;"></i>
                    Format: JSON {iv, value, mac} → Base64
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- Save -->
                <div class="flow-node io" data-info="save">
                    <i data-lucide="database" style="width: 18px; height: 18px; display: inline;"></i>
                    Simpan Ciphertext ke Database
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- End -->
                <div class="flow-node end">
                    <i data-lucide="check" style="width: 20px; height: 20px; display: inline;"></i>
                    END
                </div>
            </div>
        </div>
    </div>

    <!-- Decrypt Flowchart -->
    <div class="flow-panel" id="panel-decrypt">
        <div class="card">
            <h2>Alur Dekripsi Data</h2>
            <p class="text-muted">Proses membaca data dari database dan mengembalikan ke plaintext</p>

            <div class="flowchart-container">
                <!-- Start -->
                <div class="flow-node start">
                    <i data-lucide="play" style="width: 20px; height: 20px; display: inline;"></i>
                    START
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- Request -->
                <div class="flow-node io">
                    <i data-lucide="search" style="width: 18px; height: 18px; display: inline;"></i>
                    Aplikasi request data via Model
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- Fetch -->
                <div class="flow-node process">
                    <i data-lucide="database" style="width: 18px; height: 18px; display: inline;"></i>
                    Ambil Ciphertext dari Database
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- Decode -->
                <div class="flow-node process">
                    <i data-lucide="file-json" style="width: 18px; height: 18px; display: inline;"></i>
                    Decode Base64 + Parse JSON
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- Get Key -->
                <div class="flow-node key">
                    <i data-lucide="key" style="width: 18px; height: 18px; display: inline;"></i>
                    Ambil APP_KEY dari .env
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- Verify MAC -->
                <div class="flow-node decision">
                    MAC Valid?
                </div>

                <!-- Branch -->
                <div class="flow-branch">
                    <div class="branch-path">
                        <span class="branch-label no">NO</span>
                        <div class="flow-node process" style="background: rgba(239, 68, 68, 0.1); border-color: var(--danger);">
                            Throw DecryptException
                        </div>
                    </div>
                    <div class="branch-path">
                        <span class="branch-label yes">YES</span>
                        <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>
                    </div>
                </div>

                <!-- Decrypt -->
                <div class="encryption-box" style="border-color: var(--success);">
                    <h4 style="color: var(--success);">
                        <i data-lucide="unlock" style="width: 20px; height: 20px; display: inline;"></i>
                        Dekripsi AES-256-CBC
                    </h4>
                    <p class="text-muted text-center" style="font-size: 0.85rem;">
                        Operasi kebalikan dari enkripsi<br>
                        (InvShiftRows, InvSubBytes, InvMixColumns, AddRoundKey)
                    </p>
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- Remove Padding -->
                <div class="flow-node process">
                    <i data-lucide="scissors" style="width: 18px; height: 18px; display: inline;"></i>
                    Remove PKCS7 Padding
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- Output -->
                <div class="flow-node io" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <i data-lucide="file-text" style="width: 18px; height: 18px; display: inline;"></i>
                    Return Plaintext ke Aplikasi
                </div>

                <div class="flow-arrow"><div class="line"></div><div class="arrow-head"></div></div>

                <!-- End -->
                <div class="flow-node end">
                    <i data-lucide="check" style="width: 20px; height: 20px; display: inline;"></i>
                    END
                </div>
            </div>
        </div>
    </div>

    <!-- Single Round Flowchart -->
    <div class="flow-panel" id="panel-round">
        <div class="card">
            <h2>Alur 1 Round AES</h2>
            <p class="text-muted">Detail proses yang terjadi di setiap putaran enkripsi</p>

            <div class="flowchart-container">
                <!-- Start Round -->
                <div class="flow-node start">
                    Round i Input
                </div>

                <div class="flow-arrow">
                    <div class="line"></div>
                    <span class="label">State Matrix 4×4</span>
                    <div class="arrow-head"></div>
                </div>

                <!-- SubBytes -->
                <div class="flow-node subprocess" style="background: linear-gradient(135deg, #00d4ff, #0099cc);">
                    <strong>SubBytes</strong><br>
                    <span style="font-size: 0.85rem;">Substitusi setiap byte dengan S-Box</span>
                </div>

                <div class="flow-arrow">
                    <div class="line"></div>
                    <span class="label">16 byte → 16 byte</span>
                    <div class="arrow-head"></div>
                </div>

                <!-- ShiftRows -->
                <div class="flow-node subprocess" style="background: linear-gradient(135deg, #7c3aed, #5b21b6);">
                    <strong>ShiftRows</strong><br>
                    <span style="font-size: 0.85rem;">Geser cyclic setiap baris (0,1,2,3)</span>
                </div>

                <div class="flow-arrow">
                    <div class="line"></div>
                    <span class="label">Rows shifted</span>
                    <div class="arrow-head"></div>
                </div>

                <!-- Decision: Last Round -->
                <div class="flow-node decision">
                    Round 14?
                </div>

                <div class="flow-branch">
                    <div class="branch-path">
                        <span class="branch-label yes">YES (Skip)</span>
                        <div class="flow-arrow" style="height: 100px;">
                            <div class="line" style="height: 80px;"></div>
                            <div class="arrow-head"></div>
                        </div>
                    </div>
                    <div class="branch-path">
                        <span class="branch-label no">NO</span>
                        <!-- MixColumns -->
                        <div class="flow-node subprocess" style="background: linear-gradient(135deg, #10b981, #059669);">
                            <strong>MixColumns</strong><br>
                            <span style="font-size: 0.85rem;">Galois Field multiplication</span>
                        </div>
                    </div>
                </div>

                <div class="flow-arrow">
                    <div class="line"></div>
                    <div class="arrow-head"></div>
                </div>

                <!-- AddRoundKey -->
                <div class="flow-node subprocess" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <strong>AddRoundKey</strong><br>
                    <span style="font-size: 0.85rem;">XOR state dengan Round Key[i]</span>
                </div>

                <div class="flow-arrow">
                    <div class="line"></div>
                    <div class="arrow-head"></div>
                </div>

                <!-- End Round -->
                <div class="flow-node end">
                    Round i Output<br>
                    <span style="font-size: 0.8rem;">(Input untuk Round i+1)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Legend -->
    <div class="card mt-4">
        <h3>Legenda Simbol Flowchart</h3>
        <div class="grid grid-4 gap-4 mt-4">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="width: 50px; height: 30px; background: linear-gradient(135deg, #3b82f6, #1d4ed8); border-radius: 15px;"></div>
                <span>Start/End</span>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="width: 50px; height: 30px; background: rgba(255, 255, 255, 0.05); border: 2px solid rgba(255, 255, 255, 0.2); border-radius: 8px;"></div>
                <span>Proses</span>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #f59e0b, #d97706); clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);"></div>
                <span>Keputusan</span>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="width: 50px; height: 30px; background: linear-gradient(135deg, #8b5cf6, #6d28d9); clip-path: polygon(15% 0%, 100% 0%, 85% 100%, 0% 100%);"></div>
                <span>Input/Output</span>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    lucide.createIcons();

    // Tab switching
    document.querySelectorAll('.flow-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.flow-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.flow-panel').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('panel-' + this.dataset.tab).classList.add('active');
        });
    });

    // Node click for details (can be expanded)
    document.querySelectorAll('.flow-node').forEach(node => {
        node.addEventListener('click', function() {
            const info = this.dataset.info;
            if (info) {
                // Could show detail panel here
                this.style.boxShadow = '0 0 20px var(--primary)';
                setTimeout(() => {
                    this.style.boxShadow = '';
                }, 500);
            }
        });
    });
</script>
@endsection
