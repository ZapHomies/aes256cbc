@extends('layouts.app')

@section('title', 'Demo Enkripsi & Dekripsi - AES-256 Learning Platform')

@section('styles')
<style>
    /* Tabs */
    .demo-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .demo-tab {
        flex: 1;
        padding: 15px 20px;
        background: rgba(255, 255, 255, 0.02);
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-md);
        cursor: pointer;
        text-align: center;
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .demo-tab:hover {
        background: rgba(0, 212, 255, 0.05);
        border-color: rgba(0, 212, 255, 0.3);
    }

    .demo-tab.active {
        background: rgba(0, 212, 255, 0.1);
        border-color: var(--primary);
    }

    .demo-tab.decrypt {
        border-color: rgba(16, 185, 129, 0.3);
    }

    .demo-tab.decrypt.active {
        background: rgba(16, 185, 129, 0.1);
        border-color: var(--success);
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    /* 3D Visualization Container */
    .visualization-panel {
        background: linear-gradient(135deg, rgba(10, 10, 15, 0.95), rgba(26, 26, 46, 0.95));
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-lg);
        padding: 30px;
        margin-top: 2rem;
        position: relative;
        overflow: hidden;
    }

    .visualization-panel::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
    }

    .visualization-panel.decrypt::before {
        background: var(--gradient-success);
    }

    /* Encryption Pipeline */
    .encryption-pipeline {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 30px 0;
        overflow-x: auto;
    }

    .pipeline-stage {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        min-width: 110px;
        position: relative;
        opacity: 0.3;
        transform: scale(0.9);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .pipeline-stage.active {
        opacity: 1;
        transform: scale(1);
    }

    .pipeline-stage.completed {
        opacity: 0.7;
        transform: scale(0.95);
    }

    .stage-box {
        width: 90px;
        height: 90px;
        border-radius: 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.75rem;
        position: relative;
        transition: all 0.5s ease;
        cursor: pointer;
        color: white;
    }

    .stage-box:hover {
        transform: translateY(-5px) rotateY(10deg);
    }

    .stage-input .stage-box { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .stage-key .stage-box { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .stage-padding .stage-box { background: linear-gradient(135deg, #8b5cf6, #6d28d9); }
    .stage-iv .stage-box { background: linear-gradient(135deg, #ec4899, #be185d); }
    .stage-rounds .stage-box { background: linear-gradient(135deg, #06b6d4, #0891b2); }
    .stage-mac .stage-box { background: linear-gradient(135deg, #10b981, #059669); }
    .stage-output .stage-box { background: linear-gradient(135deg, #22c55e, #16a34a); }

    .stage-box.processing {
        animation: stageProcess 0.5s ease-in-out;
    }

    @keyframes stageProcess {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.15) rotateY(180deg); box-shadow: 0 0 50px currentColor; }
    }

    .pipeline-arrow {
        font-size: 20px;
        color: var(--text-muted);
        animation: arrowPulse 1.5s ease-in-out infinite;
        flex-shrink: 0;
    }

    @keyframes arrowPulse {
        0%, 100% { opacity: 0.3; transform: translateX(0); }
        50% { opacity: 1; transform: translateX(5px); }
    }

    /* APP_KEY Visualization */
    .key-display {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.1));
        border: 2px solid rgba(245, 158, 11, 0.3);
        border-radius: var(--radius-lg);
        padding: 20px;
        margin: 20px 0;
        text-align: center;
    }

    .key-display h4 {
        color: var(--warning);
        margin-bottom: 15px;
    }

    .key-value {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.85rem;
        background: rgba(0, 0, 0, 0.3);
        padding: 15px;
        border-radius: 8px;
        word-break: break-all;
        color: var(--warning);
    }

    .key-info {
        display: flex;
        gap: 20px;
        justify-content: center;
        margin-top: 15px;
        flex-wrap: wrap;
    }

    /* 3D State Matrix */
    .matrix-3d-wrapper {
        perspective: 1000px;
        display: flex;
        justify-content: center;
        padding: 20px;
    }

    .matrix-3d {
        display: grid;
        grid-template-columns: repeat(4, 50px);
        gap: 5px;
        transform-style: preserve-3d;
        transition: transform 0.8s ease;
    }

    .matrix-3d.rotate {
        animation: matrixRotate 1s ease-in-out;
    }

    @keyframes matrixRotate {
        0% { transform: rotateX(0) rotateY(0); }
        50% { transform: rotateX(20deg) rotateY(180deg); }
        100% { transform: rotateX(0) rotateY(360deg); }
    }

    .matrix-cell {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 8px;
        color: white;
        transition: all 0.4s ease;
        cursor: pointer;
    }

    .matrix-cell.r0 { background: linear-gradient(135deg, #00d4ff, #0099cc); }
    .matrix-cell.r1 { background: linear-gradient(135deg, #7c3aed, #5b21b6); }
    .matrix-cell.r2 { background: linear-gradient(135deg, #10b981, #059669); }
    .matrix-cell.r3 { background: linear-gradient(135deg, #f59e0b, #d97706); }

    .matrix-cell.transforming {
        animation: cellTransform 0.3s ease-in-out;
    }

    @keyframes cellTransform {
        0% { transform: scale(1) rotateZ(0); }
        50% { transform: scale(1.3) rotateZ(180deg); background: var(--primary); }
        100% { transform: scale(1) rotateZ(360deg); }
    }

    /* Round Counter */
    .round-counter {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        justify-content: center;
        margin: 15px 0;
    }

    .round-dot {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 700;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .round-dot.active {
        background: var(--gradient-primary);
        border-color: var(--primary);
        box-shadow: 0 0 15px rgba(0, 212, 255, 0.5);
        transform: scale(1.15);
    }

    .round-dot.completed {
        background: var(--success);
        border-color: var(--success);
    }

    /* Progress Bar */
    .encryption-progress {
        height: 8px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 4px;
        overflow: hidden;
        margin: 15px 0;
    }

    .encryption-progress-fill {
        height: 100%;
        background: var(--gradient-primary);
        border-radius: 4px;
        transition: width 0.3s ease;
    }

    /* Step Indicator */
    .step-indicator {
        text-align: center;
        padding: 15px;
        background: rgba(0, 212, 255, 0.1);
        border: 1px solid rgba(0, 212, 255, 0.3);
        border-radius: var(--radius-md);
        margin: 15px 0;
    }

    .step-indicator.decrypt {
        background: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.3);
    }

    .step-indicator h4 {
        color: var(--primary);
        margin-bottom: 5px;
    }

    .step-indicator.decrypt h4 {
        color: var(--success);
    }

    /* Data Flow */
    .data-flow {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 25px;
        padding: 25px;
        background: rgba(0, 0, 0, 0.2);
        border-radius: var(--radius-lg);
        margin: 15px 0;
    }

    .data-box {
        padding: 18px 25px;
        border-radius: 12px;
        text-align: center;
        min-width: 180px;
        transition: all 0.5s ease;
    }

    .data-box.input {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(29, 78, 216, 0.2));
        border: 2px solid #3b82f6;
    }

    .data-box.output {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(5, 150, 105, 0.2));
        border: 2px solid #10b981;
    }

    .data-box.hidden {
        opacity: 0.3;
        transform: scale(0.9);
    }

    .data-box .label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-muted);
        margin-bottom: 6px;
    }

    .data-box .value {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.9rem;
        word-break: break-all;
    }

    .flow-arrow {
        font-size: 2rem;
        color: var(--text-muted);
    }

    .flow-arrow.active {
        color: var(--primary);
        animation: flowArrow 0.5s ease-in-out infinite;
    }

    @keyframes flowArrow {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(8px); }
    }

    /* Result Panel */
    .result-panel {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.05), rgba(0, 212, 255, 0.05));
        border: 1px solid rgba(16, 185, 129, 0.3);
        border-radius: var(--radius-lg);
        padding: 25px;
        margin-top: 20px;
    }

    .result-panel.hidden {
        display: none;
    }

    /* Floating Modal Overlay */
    .floating-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 2000;
        background: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(10px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        animation: fadeIn 0.3s ease;
    }

    .floating-modal-overlay.show {
        display: flex;
    }

    .floating-modal {
        background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-tertiary) 100%);
        border: 2px solid rgba(0, 212, 255, 0.3);
        border-radius: var(--radius-xl);
        max-width: 900px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        position: relative;
        animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 25px 80px rgba(0, 0, 0, 0.5), 0 0 100px rgba(0, 212, 255, 0.1);
    }

    .floating-modal.decrypt {
        border-color: rgba(16, 185, 129, 0.3);
        box-shadow: 0 25px 80px rgba(0, 0, 0, 0.5), 0 0 100px rgba(16, 185, 129, 0.1);
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(50px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .floating-modal-header {
        padding: 25px 30px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        background: var(--bg-secondary);
        z-index: 10;
    }

    .floating-modal-header h3 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .floating-modal-close {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.05);
        color: var(--text-muted);
        cursor: pointer;
        font-size: 1.5rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .floating-modal-close:hover {
        background: rgba(239, 68, 68, 0.2);
        color: var(--danger);
    }

    .floating-modal-body {
        padding: 30px;
    }

    .floating-modal-footer {
        padding: 20px 30px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        justify-content: center;
        gap: 15px;
        background: var(--bg-secondary);
    }

    /* Operation Cards */
    .operation-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin: 15px 0;
    }

    .operation-card {
        padding: 12px;
        border-radius: var(--radius-md);
        text-align: center;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        transition: all 0.4s ease;
        opacity: 0.5;
        font-size: 0.8rem;
    }

    .operation-card.active {
        opacity: 1;
        transform: translateY(-3px);
    }

    .operation-card.subbytes.active { background: rgba(0, 212, 255, 0.1); border-color: var(--primary); }
    .operation-card.shiftrows.active { background: rgba(124, 58, 237, 0.1); border-color: var(--secondary); }
    .operation-card.mixcolumns.active { background: rgba(16, 185, 129, 0.1); border-color: var(--success); }
    .operation-card.addroundkey.active { background: rgba(245, 158, 11, 0.1); border-color: var(--warning); }

    /* Hex Display */
    .hex-display {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.75rem;
        padding: 12px;
        background: rgba(0, 0, 0, 0.3);
        border-radius: 8px;
        word-break: break-all;
        line-height: 1.6;
    }

    /* Decrypt specific */
    .decrypt-input {
        min-height: 100px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.75rem;
    }

    /* Copy button */
    .copy-btn {
        padding: 8px 16px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-md);
        color: var(--text-secondary);
        cursor: pointer;
        font-size: 0.8rem;
        transition: all 0.3s ease;
    }

    .copy-btn:hover {
        background: rgba(0, 212, 255, 0.1);
        border-color: var(--primary);
        color: var(--primary);
    }

    .copy-btn.copied {
        background: rgba(16, 185, 129, 0.2);
        border-color: var(--success);
        color: var(--success);
    }
</style>
@endsection

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="mb-4">
        <div class="badge badge-secondary mb-2">
            <i data-lucide="flask-conical" style="width: 14px; height: 14px;"></i>
            Demo Interaktif dengan Visualisasi 3D
        </div>
        <h1>Demo Enkripsi & Dekripsi AES-256-CBC</h1>
        <p style="font-size: 1.1rem;">
            Lihat proses enkripsi dan dekripsi secara detail dengan visualisasi step-by-step!
        </p>
    </div>

    <!-- Mode Tabs -->
    <div class="demo-tabs">
        <div class="demo-tab active" data-mode="encrypt">
            <i data-lucide="lock" style="width: 20px; height: 20px; display: inline; vertical-align: middle;"></i>
            Enkripsi
        </div>
        <div class="demo-tab decrypt" data-mode="decrypt">
            <i data-lucide="unlock" style="width: 20px; height: 20px; display: inline; vertical-align: middle;"></i>
            Dekripsi
        </div>
    </div>

    <!-- ENCRYPT TAB -->
    <div class="tab-content active" id="tab-encrypt">
        <div class="grid grid-2 gap-4">
            <!-- Form Enkripsi -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon">
                        <i data-lucide="lock" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div>
                        <h3 class="mb-0">Form Enkripsi</h3>
                        <p class="text-muted mb-0">Masukkan data untuk dienkripsi</p>
                    </div>
                </div>

                <form action="{{ route('aes256.encrypt') }}" method="POST" id="encryptForm">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i data-lucide="tag" style="width: 16px; height: 16px; display: inline;"></i>
                            Judul Data
                        </label>
                        <input type="text" name="title" class="form-input" 
                               placeholder="Contoh: Data Pelanggan 001" 
                               value="{{ old('title', 'Demo Enkripsi') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i data-lucide="text" style="width: 16px; height: 16px; display: inline;"></i>
                            Teks (Nama/Alamat)
                        </label>
                        <textarea name="text" class="form-input" rows="2" id="inputText"
                                  placeholder="Contoh: John Doe" required>{{ old('text', 'Hello World!') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i data-lucide="mail" style="width: 16px; height: 16px; display: inline;"></i>
                            Email
                        </label>
                        <input type="email" name="email" class="form-input" 
                               placeholder="contoh@email.com" 
                               value="{{ old('email', 'demo@aes256.com') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i data-lucide="phone" style="width: 16px; height: 16px; display: inline;"></i>
                            Nomor Telepon
                        </label>
                        <input type="text" name="phone" class="form-input" 
                               placeholder="08123456789" 
                               value="{{ old('phone', '08123456789') }}" required>
                    </div>

                    <button type="button" id="visualEncryptBtn" class="btn btn-primary" style="width: 100%;">
                        <i data-lucide="sparkles" style="width: 20px; height: 20px;"></i>
                        Enkripsi dengan Visualisasi 3D
                    </button>
                </form>
            </div>

            <!-- Quick Demo -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon" style="background: var(--gradient-success);">
                        <i data-lucide="zap" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div>
                        <h3 class="mb-0">Quick Encrypt</h3>
                        <p class="text-muted mb-0">Enkripsi cepat tanpa visualisasi</p>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Masukkan Teks:</label>
                    <input type="text" id="liveInput" class="form-input" 
                           placeholder="Ketik sesuatu..." value="Hello AES-256!">
                </div>

                <button type="button" id="quickEncryptBtn" class="btn btn-secondary" style="width: 100%;">
                    <i data-lucide="lock" style="width: 20px; height: 20px;"></i>
                    Enkripsi Cepat
                </button>

                <!-- Quick Result -->
                <div id="quickResult" class="result-panel hidden mt-4">
                    <h4 class="text-success mb-3">
                        <i data-lucide="check-circle" style="width: 18px; height: 18px; display: inline;"></i>
                        Hasil Enkripsi:
                    </h4>
                    <div class="mb-3">
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">PLAINTEXT:</p>
                        <div id="qPlaintext" class="plain-text"></div>
                    </div>
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">CIPHERTEXT:</p>
                        <div id="qCiphertext" class="cipher-text" style="font-size: 0.7rem;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3D Visualization Panel - Encrypt -->
        <div class="visualization-panel" id="visualPanel" style="display: none;">
            <h3 class="text-center mb-4">
                <i data-lucide="cpu" style="width: 24px; height: 24px; display: inline; vertical-align: middle;"></i>
                Visualisasi Proses Enkripsi AES-256-CBC
            </h3>

            <!-- Step Indicator -->
            <div class="step-indicator" id="stepIndicator">
                <h4 id="currentStep">Menunggu...</h4>
                <p id="stepDescription" class="text-muted mb-0">Tekan tombol enkripsi untuk memulai</p>
            </div>

            <!-- Progress Bar -->
            <div class="encryption-progress">
                <div class="encryption-progress-fill" id="progressBar" style="width: 0%;"></div>
            </div>

            <!-- APP_KEY Display -->
            <div class="key-display" id="keyDisplay" style="display: none;">
                <h4>
                    <i data-lucide="key" style="width: 20px; height: 20px; display: inline;"></i>
                    APP_KEY (Secret Key)
                </h4>
                <p class="text-muted mb-3" style="font-size: 0.85rem;">
                    Laravel mengambil kunci enkripsi dari file <code>.env</code>
                </p>
                <div class="key-value" id="appKeyValue">Loading...</div>
                <div class="key-info">
                    <span class="badge badge-warning" id="keyLength">256 bits</span>
                    <span class="badge badge-secondary" id="cipherAlgo">AES-256-CBC</span>
                    <span class="badge badge-primary" id="keySource">dari .env</span>
                </div>
            </div>

            <!-- Encryption Pipeline -->
            <div class="encryption-pipeline">
                <div class="pipeline-stage stage-input" data-stage="input">
                    <div class="stage-box">
                        <i data-lucide="file-text" style="width: 24px; height: 24px;"></i>
                        <span style="margin-top: 5px;">Input</span>
                    </div>
                    <span style="font-size: 0.7rem;" class="text-muted">Plaintext</span>
                </div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-stage stage-key" data-stage="key">
                    <div class="stage-box">
                        <i data-lucide="key" style="width: 24px; height: 24px;"></i>
                        <span style="margin-top: 5px;">APP_KEY</span>
                    </div>
                    <span style="font-size: 0.7rem;" class="text-muted">dari .env</span>
                </div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-stage stage-padding" data-stage="padding">
                    <div class="stage-box">
                        <i data-lucide="align-justify" style="width: 24px; height: 24px;"></i>
                        <span style="margin-top: 5px;">Padding</span>
                    </div>
                    <span style="font-size: 0.7rem;" class="text-muted">PKCS7</span>
                </div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-stage stage-iv" data-stage="iv">
                    <div class="stage-box">
                        <i data-lucide="dice-5" style="width: 24px; height: 24px;"></i>
                        <span style="margin-top: 5px;">IV</span>
                    </div>
                    <span style="font-size: 0.7rem;" class="text-muted">Random 16B</span>
                </div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-stage stage-rounds" data-stage="rounds">
                    <div class="stage-box">
                        <i data-lucide="repeat" style="width: 24px; height: 24px;"></i>
                        <span style="margin-top: 5px;">14 Rounds</span>
                    </div>
                    <span style="font-size: 0.7rem;" class="text-muted">AES Core</span>
                </div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-stage stage-mac" data-stage="mac">
                    <div class="stage-box">
                        <i data-lucide="shield-check" style="width: 24px; height: 24px;"></i>
                        <span style="margin-top: 5px;">MAC</span>
                    </div>
                    <span style="font-size: 0.7rem;" class="text-muted">HMAC</span>
                </div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-stage stage-output" data-stage="output">
                    <div class="stage-box">
                        <i data-lucide="lock" style="width: 24px; height: 24px;"></i>
                        <span style="margin-top: 5px;">Output</span>
                    </div>
                    <span style="font-size: 0.7rem;" class="text-muted">Ciphertext</span>
                </div>
            </div>

            <!-- 4 Operations Display -->
            <div class="operation-cards" id="operationCards">
                <div class="operation-card subbytes">
                    <div style="font-size: 1.2rem;">🔄</div>
                    <strong>SubBytes</strong>
                    <p class="text-muted mb-0" style="font-size: 0.65rem;">S-Box Substitution</p>
                </div>
                <div class="operation-card shiftrows">
                    <div style="font-size: 1.2rem;">↔️</div>
                    <strong>ShiftRows</strong>
                    <p class="text-muted mb-0" style="font-size: 0.65rem;">Cyclic Shift</p>
                </div>
                <div class="operation-card mixcolumns">
                    <div style="font-size: 1.2rem;">🔀</div>
                    <strong>MixColumns</strong>
                    <p class="text-muted mb-0" style="font-size: 0.65rem;">Column Mixing</p>
                </div>
                <div class="operation-card addroundkey">
                    <div style="font-size: 1.2rem;">🔑</div>
                    <strong>AddRoundKey</strong>
                    <p class="text-muted mb-0" style="font-size: 0.65rem;">XOR with Key</p>
                </div>
            </div>

            <!-- 3D State Matrix -->
            <div class="matrix-3d-wrapper">
                <div class="matrix-3d" id="stateMatrix"></div>
            </div>

            <!-- Round Counter -->
            <p class="text-center text-muted mb-2" style="font-size: 0.8rem;">Putaran Enkripsi:</p>
            <div class="round-counter" id="roundCounter"></div>

            <!-- Data Flow -->
            <div class="data-flow">
                <div class="data-box input">
                    <div class="label">Plaintext</div>
                    <div class="value text-primary" id="flowPlaintext">-</div>
                </div>
                <div class="flow-arrow" id="flowArrow">→</div>
                <div class="data-box output hidden" id="outputBox">
                    <div class="label">Ciphertext</div>
                    <div class="value text-success" id="flowCiphertext" style="font-size: 0.65rem;">-</div>
                </div>
            </div>

            <!-- Encryption Info -->
            <div id="encryptionInfo" style="display: none;">
                <h4 class="text-center mb-3">Detail Proses Enkripsi</h4>
                <div class="grid grid-3 gap-4">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">IV (Initialization Vector):</p>
                        <div id="hexIV" class="hex-display"></div>
                    </div>
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">Encrypted Value:</p>
                        <div id="hexValue" class="hex-display"></div>
                    </div>
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">MAC (HMAC-SHA256):</p>
                        <div id="hexMAC" class="hex-display"></div>
                    </div>
                </div>
            </div>

            <!-- Finish Actions -->
            <div id="finishActions" class="text-center mt-4" style="display: none;">
                <button type="submit" form="encryptForm" class="btn btn-primary">
                    <i data-lucide="database" style="width: 20px; height: 20px;"></i>
                    Simpan ke Database
                </button>
                <button type="button" id="resetBtn" class="btn btn-secondary" style="margin-left: 10px;">
                    <i data-lucide="rotate-ccw" style="width: 20px; height: 20px;"></i>
                    Reset
                </button>
            </div>
        </div>
    </div>

    <!-- DECRYPT TAB -->
    <div class="tab-content" id="tab-decrypt">
        <div class="grid grid-2 gap-4">
            <!-- Form Dekripsi -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon" style="background: var(--gradient-success);">
                        <i data-lucide="unlock" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div>
                        <h3 class="mb-0">Form Dekripsi</h3>
                        <p class="text-muted mb-0">Masukkan ciphertext untuk didekripsi</p>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i data-lucide="lock" style="width: 16px; height: 16px; display: inline;"></i>
                        Ciphertext (Base64)
                    </label>
                    <textarea id="decryptInput" class="form-input decrypt-input" rows="4"
                              placeholder="Paste ciphertext hasil enkripsi di sini..."></textarea>
                    <p class="text-muted mt-2" style="font-size: 0.75rem;">
                        <i data-lucide="info" style="width: 14px; height: 14px; display: inline;"></i>
                        Gunakan hasil enkripsi dari demo di atas atau dari database
                    </p>
                </div>

                <button type="button" id="visualDecryptBtn" class="btn btn-success" style="width: 100%;">
                    <i data-lucide="sparkles" style="width: 20px; height: 20px;"></i>
                    Dekripsi dengan Visualisasi
                </button>
            </div>

            <!-- Decrypt Info -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon" style="background: var(--gradient-secondary);">
                        <i data-lucide="info" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div>
                        <h3 class="mb-0">Proses Dekripsi</h3>
                        <p class="text-muted mb-0">Kebalikan dari enkripsi</p>
                    </div>
                </div>

                <div class="step-list">
                    <div class="step-item" style="padding: 12px;">
                        <div class="step-number" style="background: var(--success);">1</div>
                        <div class="step-content">
                            <h5 class="mb-0">Decode Base64 & Parse JSON</h5>
                            <p class="mb-0 text-muted" style="font-size: 0.8rem;">Ekstrak IV, Value, MAC</p>
                        </div>
                    </div>
                    <div class="step-item" style="padding: 12px;">
                        <div class="step-number" style="background: var(--warning);">2</div>
                        <div class="step-content">
                            <h5 class="mb-0">Verifikasi MAC</h5>
                            <p class="mb-0 text-muted" style="font-size: 0.8rem;">Pastikan data tidak dimodifikasi</p>
                        </div>
                    </div>
                    <div class="step-item" style="padding: 12px;">
                        <div class="step-number" style="background: var(--primary);">3</div>
                        <div class="step-content">
                            <h5 class="mb-0">Dekripsi AES-256-CBC</h5>
                            <p class="mb-0 text-muted" style="font-size: 0.8rem;">14 rounds (inverse operations)</p>
                        </div>
                    </div>
                    <div class="step-item" style="padding: 12px;">
                        <div class="step-number" style="background: var(--secondary);">4</div>
                        <div class="step-content">
                            <h5 class="mb-0">Remove Padding</h5>
                            <p class="mb-0 text-muted" style="font-size: 0.8rem;">Hapus PKCS7 padding</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Decrypt Visualization Panel -->
        <div class="visualization-panel decrypt" id="decryptPanel" style="display: none;">
            <h3 class="text-center mb-4">
                <i data-lucide="unlock" style="width: 24px; height: 24px; display: inline; vertical-align: middle;"></i>
                Visualisasi Proses Dekripsi
            </h3>

            <!-- Step Indicator -->
            <div class="step-indicator decrypt" id="decryptStepIndicator">
                <h4 id="decryptCurrentStep">Menunggu...</h4>
                <p id="decryptStepDescription" class="text-muted mb-0">Tekan tombol dekripsi untuk memulai</p>
            </div>

            <!-- Progress Bar -->
            <div class="encryption-progress">
                <div class="encryption-progress-fill" id="decryptProgressBar" style="width: 0%; background: var(--gradient-success);"></div>
            </div>

            <!-- Decrypt Pipeline -->
            <div class="encryption-pipeline">
                <div class="pipeline-stage stage-output" data-stage="input" style="opacity: 0.3;">
                    <div class="stage-box" style="background: linear-gradient(135deg, #22c55e, #16a34a);">
                        <i data-lucide="lock" style="width: 24px; height: 24px;"></i>
                        <span style="margin-top: 5px;">Ciphertext</span>
                    </div>
                </div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-stage" data-stage="parse" style="opacity: 0.3;">
                    <div class="stage-box" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9);">
                        <i data-lucide="file-json" style="width: 24px; height: 24px;"></i>
                        <span style="margin-top: 5px;">Parse</span>
                    </div>
                    <span style="font-size: 0.7rem;" class="text-muted">JSON</span>
                </div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-stage stage-key" data-stage="key" style="opacity: 0.3;">
                    <div class="stage-box">
                        <i data-lucide="key" style="width: 24px; height: 24px;"></i>
                        <span style="margin-top: 5px;">APP_KEY</span>
                    </div>
                </div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-stage" data-stage="verify" style="opacity: 0.3;">
                    <div class="stage-box" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                        <i data-lucide="shield-check" style="width: 24px; height: 24px;"></i>
                        <span style="margin-top: 5px;">Verify MAC</span>
                    </div>
                </div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-stage stage-rounds" data-stage="decrypt" style="opacity: 0.3;">
                    <div class="stage-box" style="background: linear-gradient(135deg, #06b6d4, #0891b2);">
                        <i data-lucide="repeat" style="width: 24px; height: 24px;"></i>
                        <span style="margin-top: 5px;">Decrypt</span>
                    </div>
                    <span style="font-size: 0.7rem;" class="text-muted">14 Rounds</span>
                </div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-stage stage-input" data-stage="output" style="opacity: 0.3;">
                    <div class="stage-box">
                        <i data-lucide="file-text" style="width: 24px; height: 24px;"></i>
                        <span style="margin-top: 5px;">Plaintext</span>
                    </div>
                </div>
            </div>

            <!-- Data Flow -->
            <div class="data-flow">
                <div class="data-box output">
                    <div class="label">Ciphertext</div>
                    <div class="value text-success" id="decryptFlowCipher" style="font-size: 0.65rem;">-</div>
                </div>
                <div class="flow-arrow">→</div>
                <div class="data-box input hidden" id="decryptOutputBox">
                    <div class="label">Plaintext</div>
                    <div class="value text-primary" id="decryptFlowPlain">-</div>
                </div>
            </div>

            <!-- Decrypt Result -->
            <div id="decryptResult" class="result-panel hidden">
                <h4 class="text-success mb-3">
                    <i data-lucide="check-circle" style="width: 20px; height: 20px; display: inline;"></i>
                    Dekripsi Berhasil!
                </h4>
                <div class="plain-text" id="decryptedText" style="font-size: 1.1rem;"></div>
            </div>

            <div id="decryptError" class="result-panel hidden" style="border-color: var(--danger); background: rgba(239, 68, 68, 0.05);">
                <h4 class="text-danger mb-3">
                    <i data-lucide="x-circle" style="width: 20px; height: 20px; display: inline;"></i>
                    Dekripsi Gagal!
                </h4>
                <p id="decryptErrorMsg" class="text-muted mb-0"></p>
            </div>
        </div>
    </div>

    <!-- Educational Note -->
    <div class="card mt-4">
        <div class="card-header">
            <div class="card-icon" style="background: var(--gradient-secondary);">
                <i data-lucide="graduation-cap" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h3 class="mb-0">Memahami Proses AES-256-CBC</h3>
                <p class="text-muted mb-0">Ringkasan untuk pembelajaran</p>
            </div>
        </div>

        <div class="grid grid-2 gap-4">
            <div>
                <h4 class="text-primary">🔑 Peran APP_KEY</h4>
                <ul style="color: var(--text-secondary); padding-left: 1.5rem; font-size: 0.9rem;">
                    <li>APP_KEY adalah <strong>kunci rahasia 256-bit</strong> yang disimpan di file <code>.env</code></li>
                    <li>Laravel membacanya saat <code>Crypt::encryptString()</code> dipanggil</li>
                    <li>Tanpa APP_KEY yang sama, data <strong>tidak dapat didekripsi</strong></li>
                    <li>Jangan pernah share atau commit APP_KEY ke repository!</li>
                </ul>
            </div>
            <div>
                <h4 class="text-success">📦 Struktur Ciphertext</h4>
                <ul style="color: var(--text-secondary); padding-left: 1.5rem; font-size: 0.9rem;">
                    <li><strong>IV</strong>: 16 bytes acak untuk setiap enkripsi</li>
                    <li><strong>Value</strong>: Data terenkripsi dengan AES-256-CBC</li>
                    <li><strong>MAC</strong>: HMAC-SHA256 untuk verifikasi integritas</li>
                    <li>Semua digabung sebagai JSON lalu di-encode Base64</li>
                </ul>
            </div>
        </div>

        <div class="mt-4 flex gap-4">
            <a href="{{ route('aes256.theory') }}" class="btn btn-secondary">
                <i data-lucide="book-open" style="width: 18px; height: 18px;"></i>
                Pelajari Teori Lengkap
            </a>
            <a href="{{ route('aes256.3d') }}" class="btn btn-primary">
                <i data-lucide="box" style="width: 18px; height: 18px;"></i>
                Lihat Visualisasi 3D
            </a>
        </div>
    </div>
</div>

<!-- Floating Modal for Encryption Result -->
<div class="floating-modal-overlay" id="encryptModal">
    <div class="floating-modal">
        <div class="floating-modal-header">
            <h3>
                <i data-lucide="lock" style="width: 28px; height: 28px; color: var(--primary);"></i>
                <span style="background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Hasil Enkripsi AES-256-CBC</span>
            </h3>
            <button class="floating-modal-close" onclick="closeEncryptModal()">&times;</button>
        </div>
        <div class="floating-modal-body">
            <!-- Status -->
            <div style="text-align: center; margin-bottom: 25px;">
                <div style="width: 80px; height: 80px; background: var(--gradient-success); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; box-shadow: 0 0 30px rgba(16, 185, 129, 0.4);">
                    <i data-lucide="check" style="width: 40px; height: 40px; color: white;"></i>
                </div>
                <h2 class="text-success" style="margin-bottom: 5px;">Enkripsi Berhasil!</h2>
                <p class="text-muted">Data telah dienkripsi dengan AES-256-CBC</p>
            </div>
            
            <!-- Plaintext -->
            <div style="margin-bottom: 20px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                    <span style="font-weight: 600; color: var(--primary);">
                        <i data-lucide="file-text" style="width: 16px; height: 16px; display: inline;"></i>
                        Plaintext (Input)
                    </span>
                    <span class="badge badge-primary" id="modalPlainLength">0 chars</span>
                </div>
                <div class="plain-text" id="modalPlaintext" style="font-size: 1rem;">-</div>
            </div>
            
            <!-- Ciphertext -->
            <div style="margin-bottom: 20px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                    <span style="font-weight: 600; color: var(--success);">
                        <i data-lucide="lock" style="width: 16px; height: 16px; display: inline;"></i>
                        Ciphertext (Output)
                    </span>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <span class="badge badge-success" id="modalCipherLength">0 chars</span>
                        <button class="copy-btn" onclick="copyCiphertext()">
                            <i data-lucide="copy" style="width: 14px; height: 14px; display: inline;"></i>
                            Copy
                        </button>
                    </div>
                </div>
                <div class="cipher-text" id="modalCiphertext" style="font-size: 0.75rem; max-height: 150px; overflow-y: auto;">-</div>
            </div>
            
            <!-- Structure Details -->
            <div style="background: rgba(0,0,0,0.2); border-radius: var(--radius-lg); padding: 20px; margin-bottom: 20px;">
                <h4 style="margin-bottom: 15px; color: var(--text-primary);">📦 Struktur Ciphertext (JSON)</h4>
                <div class="grid grid-3 gap-4">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">IV (Initialization Vector):</p>
                        <div id="modalIV" class="hex-display" style="font-size: 0.7rem;">-</div>
                    </div>
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">Encrypted Value:</p>
                        <div id="modalValue" class="hex-display" style="font-size: 0.7rem; max-height: 60px; overflow: hidden;">-</div>
                    </div>
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">MAC (HMAC-SHA256):</p>
                        <div id="modalMAC" class="hex-display" style="font-size: 0.7rem;">-</div>
                    </div>
                </div>
            </div>
            
            <!-- APP_KEY Info -->
            <div class="key-display" style="margin: 0;">
                <h4>
                    <i data-lucide="key" style="width: 18px; height: 18px; display: inline;"></i>
                    APP_KEY yang Digunakan
                </h4>
                <div class="key-value" id="modalAppKey" style="font-size: 0.7rem;">-</div>
                <div class="key-info">
                    <span class="badge badge-warning">256-bit</span>
                    <span class="badge badge-secondary">dari .env</span>
                </div>
            </div>
        </div>
        <div class="floating-modal-footer">
            <button type="submit" form="encryptForm" class="btn btn-primary">
                <i data-lucide="database" style="width: 18px; height: 18px;"></i>
                Simpan ke Database
            </button>
            <button class="btn btn-secondary" onclick="closeEncryptModal()">
                <i data-lucide="x" style="width: 18px; height: 18px;"></i>
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Floating Modal for Decryption Result -->
<div class="floating-modal-overlay" id="decryptModal">
    <div class="floating-modal decrypt">
        <div class="floating-modal-header">
            <h3>
                <i data-lucide="unlock" style="width: 28px; height: 28px; color: var(--success);"></i>
                <span style="background: var(--gradient-success); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Hasil Dekripsi AES-256-CBC</span>
            </h3>
            <button class="floating-modal-close" onclick="closeDecryptModal()">&times;</button>
        </div>
        <div class="floating-modal-body" id="decryptModalBody">
            <!-- Will be populated by JavaScript -->
        </div>
        <div class="floating-modal-footer">
            <button class="btn btn-secondary" onclick="closeDecryptModal()">
                <i data-lucide="x" style="width: 18px; height: 18px;"></i>
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Floating Modal for Quick Encrypt Result -->
<div class="floating-modal-overlay" id="quickEncryptModal">
    <div class="floating-modal">
        <div class="floating-modal-header">
            <h3>
                <i data-lucide="zap" style="width: 28px; height: 28px; color: var(--success);"></i>
                <span>Quick Encrypt Result</span>
            </h3>
            <button class="floating-modal-close" onclick="closeQuickEncryptModal()">&times;</button>
        </div>
        <div class="floating-modal-body">
            <div style="text-align: center; margin-bottom: 25px;">
                <div style="width: 60px; height: 60px; background: var(--gradient-success); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i data-lucide="check" style="width: 30px; height: 30px; color: white;"></i>
                </div>
                <h3 class="text-success">Enkripsi Berhasil!</h3>
            </div>
            
            <div style="margin-bottom: 20px;">
                <span style="font-weight: 600; color: var(--primary);">Plaintext:</span>
                <div class="plain-text mt-2" id="quickModalPlain">-</div>
            </div>
            
            <div style="margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span style="font-weight: 600; color: var(--success);">Ciphertext:</span>
                    <button class="copy-btn" onclick="copyQuickCiphertext()">
                        <i data-lucide="copy" style="width: 14px; height: 14px; display: inline;"></i>
                        Copy
                    </button>
                </div>
                <div class="cipher-text" id="quickModalCipher" style="font-size: 0.7rem; max-height: 200px; overflow-y: auto;">-</div>
            </div>
        </div>
        <div class="floating-modal-footer">
            <button class="btn btn-primary" onclick="useForDecrypt()">
                <i data-lucide="unlock" style="width: 18px; height: 18px;"></i>
                Gunakan untuk Dekripsi
            </button>
            <button class="btn btn-secondary" onclick="closeQuickEncryptModal()">
                <i data-lucide="x" style="width: 18px; height: 18px;"></i>
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    lucide.createIcons();

    // Tab switching
    document.querySelectorAll('.demo-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.demo-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('tab-' + this.dataset.mode).classList.add('active');
        });
    });

    const stages = ['input', 'key', 'padding', 'iv', 'rounds', 'mac', 'output'];
    const operations = ['subbytes', 'shiftrows', 'mixcolumns', 'addroundkey'];

    // Generate State Matrix
    function generateMatrix() {
        const matrix = document.getElementById('stateMatrix');
        matrix.innerHTML = '';
        for (let i = 0; i < 16; i++) {
            const cell = document.createElement('div');
            cell.className = `matrix-cell r${Math.floor(i / 4)}`;
            cell.textContent = '00';
            matrix.appendChild(cell);
        }
    }

    // Generate Round Counter
    function generateRoundCounter() {
        const counter = document.getElementById('roundCounter');
        counter.innerHTML = '';
        for (let i = 0; i <= 14; i++) {
            const dot = document.createElement('div');
            dot.className = 'round-dot';
            dot.textContent = i;
            counter.appendChild(dot);
        }
    }

    generateMatrix();
    generateRoundCounter();

    function updateStep(title, description) {
        document.getElementById('currentStep').textContent = title;
        document.getElementById('stepDescription').textContent = description;
    }

    function activateStage(stageName) {
        document.querySelectorAll('.pipeline-stage').forEach(s => {
            s.classList.remove('active');
            if (stages.indexOf(s.dataset.stage) < stages.indexOf(stageName)) {
                s.classList.add('completed');
            }
        });
        const current = document.querySelector(`.pipeline-stage[data-stage="${stageName}"]`);
        if (current) {
            current.classList.add('active');
            current.querySelector('.stage-box').classList.add('processing');
            setTimeout(() => current.querySelector('.stage-box').classList.remove('processing'), 500);
        }
    }

    function animateMatrix(round) {
        const cells = document.querySelectorAll('#stateMatrix .matrix-cell');
        cells.forEach((cell, i) => {
            setTimeout(() => {
                cell.classList.add('transforming');
                cell.textContent = Math.floor(Math.random() * 256).toString(16).toUpperCase().padStart(2, '0');
                setTimeout(() => cell.classList.remove('transforming'), 300);
            }, i * 25);
        });
    }

    function updateRound(round) {
        document.querySelectorAll('.round-dot').forEach((dot, i) => {
            dot.classList.remove('active', 'completed');
            if (i < round) dot.classList.add('completed');
            if (i === round) dot.classList.add('active');
        });
    }

    function activateOperation(op) {
        document.querySelectorAll('.operation-card').forEach(c => c.classList.remove('active'));
        document.querySelector(`.operation-card.${op}`).classList.add('active');
    }

    function delay(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    // Main Encryption Visualization
    async function runEncryptionVisualization(plaintext) {
        const panel = document.getElementById('visualPanel');
        panel.style.display = 'block';
        panel.scrollIntoView({ behavior: 'smooth' });

        // Reset
        document.querySelectorAll('.pipeline-stage').forEach(s => s.classList.remove('active', 'completed'));
        document.querySelectorAll('.round-dot').forEach(d => d.classList.remove('active', 'completed'));
        document.getElementById('progressBar').style.width = '0%';
        document.getElementById('outputBox').classList.add('hidden');
        document.getElementById('finishActions').style.display = 'none';
        document.getElementById('encryptionInfo').style.display = 'none';
        document.getElementById('keyDisplay').style.display = 'none';
        document.getElementById('flowPlaintext').textContent = plaintext;

        // Stage 1: Input
        await delay(400);
        updateStep('1. Menerima Input', 'Mengkonversi teks menjadi bytes...');
        activateStage('input');
        document.getElementById('progressBar').style.width = '8%';
        
        const cells = document.querySelectorAll('#stateMatrix .matrix-cell');
        for (let i = 0; i < plaintext.length && i < 16; i++) {
            await delay(40);
            cells[i].textContent = plaintext.charCodeAt(i).toString(16).toUpperCase().padStart(2, '0');
            cells[i].classList.add('transforming');
            setTimeout(() => cells[i].classList.remove('transforming'), 300);
        }

        // Stage 2: Get APP_KEY
        await delay(600);
        updateStep('2. Mengambil APP_KEY', 'Membaca kunci enkripsi dari file .env...');
        activateStage('key');
        document.getElementById('progressBar').style.width = '18%';
        document.getElementById('keyDisplay').style.display = 'block';

        // Stage 3: Padding
        await delay(800);
        updateStep('3. PKCS7 Padding', 'Menambahkan padding agar data kelipatan 16 bytes...');
        activateStage('padding');
        document.getElementById('progressBar').style.width = '28%';

        // Stage 4: Generate IV
        await delay(600);
        updateStep('4. Generate IV', 'Membuat Initialization Vector acak 16 bytes...');
        activateStage('iv');
        document.getElementById('progressBar').style.width = '35%';
        animateMatrix(0);
        document.getElementById('stateMatrix').classList.add('rotate');
        await delay(800);
        document.getElementById('stateMatrix').classList.remove('rotate');

        // Stage 5: 14 Rounds
        await delay(400);
        activateStage('rounds');
        
        for (let round = 0; round <= 14; round++) {
            updateStep(`5. Round ${round}/14`, `Menjalankan transformasi AES...`);
            updateRound(round);
            document.getElementById('progressBar').style.width = (35 + (round / 14) * 45) + '%';

            for (const op of operations) {
                if (round === 14 && op === 'mixcolumns') continue;
                activateOperation(op);
                animateMatrix(round);
                await delay(80);
            }
            await delay(60);
        }

        // Stage 6: MAC
        await delay(400);
        updateStep('6. Generate MAC', 'Membuat HMAC-SHA256 untuk verifikasi integritas...');
        activateStage('mac');
        document.getElementById('progressBar').style.width = '90%';

        // Stage 7: Output
        await delay(600);
        updateStep('7. Selesai!', 'Enkripsi berhasil! Data siap disimpan.');
        activateStage('output');
        document.getElementById('progressBar').style.width = '100%';

        // API call
        try {
            const response = await fetch('{{ route("api.encrypt") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ text: plaintext })
            });
            const data = await response.json();

            // Update APP_KEY info
            if (data.encryption_info) {
                document.getElementById('appKeyValue').textContent = data.encryption_info.app_key_preview;
                document.getElementById('keyLength').textContent = data.encryption_info.app_key_length;
                document.getElementById('cipherAlgo').textContent = data.encryption_info.cipher;
            }

            document.getElementById('flowCiphertext').textContent = data.ciphertext.substring(0, 40) + '...';
            document.getElementById('outputBox').classList.remove('hidden');
            document.getElementById('flowArrow').classList.add('active');

            document.getElementById('hexIV').textContent = data.structure.iv;
            document.getElementById('hexValue').textContent = data.structure.value.substring(0, 60) + '...';
            document.getElementById('hexMAC').textContent = data.structure.mac.substring(0, 40) + '...';
            document.getElementById('encryptionInfo').style.display = 'block';

            // Store ciphertext for decrypt demo
            document.getElementById('decryptInput').value = data.ciphertext;

            document.getElementById('finishActions').style.display = 'block';

            // Show floating modal with results
            await delay(500);
            showEncryptModal(data);
        } catch (error) {
            console.error('Error:', error);
        }

        lucide.createIcons();
    }

    // Decrypt Visualization
    async function runDecryptVisualization(ciphertext) {
        const panel = document.getElementById('decryptPanel');
        panel.style.display = 'block';
        panel.scrollIntoView({ behavior: 'smooth' });

        const stages = panel.querySelectorAll('.pipeline-stage');
        stages.forEach(s => s.style.opacity = '0.3');

        document.getElementById('decryptProgressBar').style.width = '0%';
        document.getElementById('decryptOutputBox').classList.add('hidden');
        document.getElementById('decryptResult').classList.add('hidden');
        document.getElementById('decryptError').classList.add('hidden');
        document.getElementById('decryptFlowCipher').textContent = ciphertext.substring(0, 30) + '...';

        function activateDecryptStage(index) {
            stages.forEach((s, i) => {
                s.style.opacity = i <= index ? '1' : '0.3';
                s.style.transform = i === index ? 'scale(1.05)' : 'scale(1)';
            });
        }

        function updateDecryptStep(title, desc) {
            document.getElementById('decryptCurrentStep').textContent = title;
            document.getElementById('decryptStepDescription').textContent = desc;
        }

        // Step 1: Parse
        updateDecryptStep('1. Parse Ciphertext', 'Decode Base64 dan parse JSON...');
        activateDecryptStage(0);
        document.getElementById('decryptProgressBar').style.width = '15%';
        await delay(800);

        activateDecryptStage(1);
        document.getElementById('decryptProgressBar').style.width = '30%';
        await delay(600);

        // Step 2: Get Key
        updateDecryptStep('2. Mengambil APP_KEY', 'Membaca kunci dari .env...');
        activateDecryptStage(2);
        document.getElementById('decryptProgressBar').style.width = '45%';
        await delay(600);

        // Step 3: Verify MAC
        updateDecryptStep('3. Verifikasi MAC', 'Memastikan data tidak dimodifikasi...');
        activateDecryptStage(3);
        document.getElementById('decryptProgressBar').style.width = '60%';
        await delay(800);

        // Step 4: Decrypt
        updateDecryptStep('4. Dekripsi AES-256-CBC', 'Menjalankan 14 rounds invers...');
        activateDecryptStage(4);
        document.getElementById('decryptProgressBar').style.width = '85%';
        await delay(1000);

        // Step 5: Output
        activateDecryptStage(5);
        document.getElementById('decryptProgressBar').style.width = '100%';

        // API call
        try {
            const response = await fetch('{{ route("api.decrypt") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ ciphertext: ciphertext })
            });
            const data = await response.json();

            if (data.success) {
                updateDecryptStep('Dekripsi Berhasil!', 'Data berhasil didekripsi.');
                document.getElementById('decryptFlowPlain').textContent = data.plaintext;
                document.getElementById('decryptOutputBox').classList.remove('hidden');
                document.getElementById('decryptedText').textContent = data.plaintext;
                document.getElementById('decryptResult').classList.remove('hidden');
                
                // Show floating modal
                await delay(500);
                showDecryptModal(true, data.plaintext);
            } else {
                updateDecryptStep('Dekripsi Gagal', data.error || 'Terjadi kesalahan');
                document.getElementById('decryptErrorMsg').textContent = data.error;
                document.getElementById('decryptError').classList.remove('hidden');
                
                // Show error modal
                await delay(500);
                showDecryptModal(false, '', data.error);
            }
        } catch (error) {
            updateDecryptStep('Error', 'Gagal menghubungi server');
            document.getElementById('decryptErrorMsg').textContent = error.message;
            document.getElementById('decryptError').classList.remove('hidden');
            
            // Show error modal
            await delay(500);
            showDecryptModal(false, '', error.message);
        }

        lucide.createIcons();
    }

    // Event Listeners
    document.getElementById('visualEncryptBtn').addEventListener('click', function() {
        const text = document.getElementById('inputText').value;
        if (!text.trim()) {
            alert('Masukkan teks terlebih dahulu!');
            return;
        }
        runEncryptionVisualization(text);
    });

    document.getElementById('visualDecryptBtn').addEventListener('click', function() {
        const ciphertext = document.getElementById('decryptInput').value;
        if (!ciphertext.trim()) {
            alert('Masukkan ciphertext terlebih dahulu!');
            return;
        }
        runDecryptVisualization(ciphertext);
    });

    document.getElementById('resetBtn').addEventListener('click', function() {
        document.getElementById('visualPanel').style.display = 'none';
        generateMatrix();
        generateRoundCounter();
    });

    // Quick Encrypt
    document.getElementById('quickEncryptBtn').addEventListener('click', async function() {
        const input = document.getElementById('liveInput').value;
        if (!input.trim()) {
            alert('Masukkan teks terlebih dahulu!');
            return;
        }

        this.disabled = true;
        this.innerHTML = '<i data-lucide="loader-2" class="animate-spin"></i> Mengenkripsi...';

        try {
            const response = await fetch('{{ route("api.encrypt") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ text: input })
            });
            const data = await response.json();

            document.getElementById('qPlaintext').textContent = data.plaintext;
            document.getElementById('qCiphertext').textContent = data.ciphertext;
            document.getElementById('quickResult').classList.remove('hidden');

            // Also fill decrypt input
            document.getElementById('decryptInput').value = data.ciphertext;
            
            // Show floating modal
            showQuickEncryptModal(data.plaintext, data.ciphertext);
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        }

        this.disabled = false;
        this.innerHTML = '<i data-lucide="lock"></i> Enkripsi Cepat';
        lucide.createIcons();
    });

    document.getElementById('liveInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') document.getElementById('quickEncryptBtn').click();
    });

    // ============ FLOATING MODAL FUNCTIONS ============
    
    let currentCiphertext = '';
    let currentQuickCiphertext = '';

    function showEncryptModal(data) {
        document.getElementById('modalPlaintext').textContent = data.plaintext;
        document.getElementById('modalPlainLength').textContent = data.plaintext.length + ' chars';
        document.getElementById('modalCiphertext').textContent = data.ciphertext;
        document.getElementById('modalCipherLength').textContent = data.ciphertext.length + ' chars';
        document.getElementById('modalIV').textContent = data.structure.iv;
        document.getElementById('modalValue').textContent = data.structure.value.substring(0, 80) + '...';
        document.getElementById('modalMAC').textContent = data.structure.mac.substring(0, 50) + '...';
        
        if (data.encryption_info) {
            document.getElementById('modalAppKey').textContent = data.encryption_info.app_key_preview;
        }
        
        currentCiphertext = data.ciphertext;
        document.getElementById('encryptModal').classList.add('show');
        document.body.style.overflow = 'hidden';
        lucide.createIcons();
    }

    function closeEncryptModal() {
        document.getElementById('encryptModal').classList.remove('show');
        document.body.style.overflow = '';
    }

    function showQuickEncryptModal(plaintext, ciphertext) {
        document.getElementById('quickModalPlain').textContent = plaintext;
        document.getElementById('quickModalCipher').textContent = ciphertext;
        currentQuickCiphertext = ciphertext;
        document.getElementById('quickEncryptModal').classList.add('show');
        document.body.style.overflow = 'hidden';
        lucide.createIcons();
    }

    function closeQuickEncryptModal() {
        document.getElementById('quickEncryptModal').classList.remove('show');
        document.body.style.overflow = '';
    }

    function showDecryptModal(success, plaintext, error = '') {
        const body = document.getElementById('decryptModalBody');
        
        if (success) {
            body.innerHTML = `
                <div style="text-align: center; margin-bottom: 25px;">
                    <div style="width: 80px; height: 80px; background: var(--gradient-success); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; box-shadow: 0 0 30px rgba(16, 185, 129, 0.4);">
                        <i data-lucide="check" style="width: 40px; height: 40px; color: white;"></i>
                    </div>
                    <h2 class="text-success" style="margin-bottom: 5px;">Dekripsi Berhasil!</h2>
                    <p class="text-muted">Data telah berhasil didekripsi</p>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <span style="font-weight: 600; color: var(--primary);">
                        <i data-lucide="file-text" style="width: 16px; height: 16px; display: inline;"></i>
                        Plaintext (Hasil Dekripsi)
                    </span>
                    <div class="plain-text mt-2" style="font-size: 1.2rem; padding: 20px;">${plaintext}</div>
                </div>
                
                <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); padding: 15px; border-radius: var(--radius-md);">
                    <p style="margin: 0; color: var(--success);">
                        <i data-lucide="shield-check" style="width: 16px; height: 16px; display: inline;"></i>
                        <strong>MAC Terverifikasi</strong> - Data dipastikan tidak dimodifikasi
                    </p>
                </div>
            `;
        } else {
            body.innerHTML = `
                <div style="text-align: center; margin-bottom: 25px;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #ef4444, #dc2626); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; box-shadow: 0 0 30px rgba(239, 68, 68, 0.4);">
                        <i data-lucide="x" style="width: 40px; height: 40px; color: white;"></i>
                    </div>
                    <h2 class="text-danger" style="margin-bottom: 5px;">Dekripsi Gagal!</h2>
                    <p class="text-muted">Terjadi kesalahan saat mendekripsi data</p>
                </div>
                
                <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); padding: 15px; border-radius: var(--radius-md);">
                    <p style="margin: 0; color: var(--danger);">
                        <i data-lucide="alert-triangle" style="width: 16px; height: 16px; display: inline;"></i>
                        <strong>Error:</strong> ${error || 'Ciphertext tidak valid atau APP_KEY berbeda'}
                    </p>
                </div>
            `;
        }
        
        document.getElementById('decryptModal').classList.add('show');
        document.body.style.overflow = 'hidden';
        lucide.createIcons();
    }

    function closeDecryptModal() {
        document.getElementById('decryptModal').classList.remove('show');
        document.body.style.overflow = '';
    }

    function copyCiphertext() {
        navigator.clipboard.writeText(currentCiphertext).then(() => {
            const btn = event.target.closest('.copy-btn');
            btn.classList.add('copied');
            btn.innerHTML = '<i data-lucide="check" style="width: 14px; height: 14px; display: inline;"></i> Copied!';
            lucide.createIcons();
            setTimeout(() => {
                btn.classList.remove('copied');
                btn.innerHTML = '<i data-lucide="copy" style="width: 14px; height: 14px; display: inline;"></i> Copy';
                lucide.createIcons();
            }, 2000);
        });
    }

    function copyQuickCiphertext() {
        navigator.clipboard.writeText(currentQuickCiphertext).then(() => {
            const btn = event.target.closest('.copy-btn');
            btn.classList.add('copied');
            btn.innerHTML = '<i data-lucide="check" style="width: 14px; height: 14px; display: inline;"></i> Copied!';
            lucide.createIcons();
            setTimeout(() => {
                btn.classList.remove('copied');
                btn.innerHTML = '<i data-lucide="copy" style="width: 14px; height: 14px; display: inline;"></i> Copy';
                lucide.createIcons();
            }, 2000);
        });
    }

    function useForDecrypt() {
        closeQuickEncryptModal();
        document.getElementById('decryptInput').value = currentQuickCiphertext;
        // Switch to decrypt tab
        document.querySelectorAll('.demo-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        document.querySelector('[data-mode="decrypt"]').classList.add('active');
        document.getElementById('tab-decrypt').classList.add('active');
        document.getElementById('decryptInput').focus();
    }

    // Close modals on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEncryptModal();
            closeDecryptModal();
            closeQuickEncryptModal();
        }
    });

    // Close modals on overlay click
    document.querySelectorAll('.floating-modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                closeEncryptModal();
                closeDecryptModal();
                closeQuickEncryptModal();
            }
        });
    });
</script>
@endsection
