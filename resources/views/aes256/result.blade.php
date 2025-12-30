@extends('layouts.app')

@section('title', 'Hasil Enkripsi - AES-256 Learning Platform')

@section('styles')
<style>
    /* Success Animation */
    .success-header {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(0, 212, 255, 0.1));
        border: 1px solid rgba(16, 185, 129, 0.3);
        border-radius: var(--radius-lg);
        padding: 30px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .success-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--success), var(--primary), var(--success));
        background-size: 200% 100%;
        animation: gradientMove 3s linear infinite;
    }

    @keyframes gradientMove {
        0% { background-position: 0% 0%; }
        100% { background-position: 200% 0%; }
    }

    .success-icon {
        width: 80px;
        height: 80px;
        background: var(--gradient-success);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        animation: successPulse 2s ease-in-out infinite;
    }

    @keyframes successPulse {
        0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
        50% { transform: scale(1.05); box-shadow: 0 0 30px rgba(16, 185, 129, 0.4); }
    }

    /* Comparison Visual */
    .comparison-visual {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 30px;
        background: rgba(0, 0, 0, 0.2);
        border-radius: var(--radius-lg);
        margin: 20px 0;
    }

    .compare-box {
        flex: 1;
        padding: 20px;
        border-radius: var(--radius-md);
        position: relative;
    }

    .compare-box.plain {
        background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(59, 130, 246, 0.1));
        border: 2px solid rgba(0, 212, 255, 0.3);
    }

    .compare-box.cipher {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.1));
        border: 2px solid rgba(16, 185, 129, 0.3);
    }

    .compare-label {
        position: absolute;
        top: -12px;
        left: 20px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .compare-box.plain .compare-label {
        background: var(--primary);
        color: white;
    }

    .compare-box.cipher .compare-label {
        background: var(--success);
        color: white;
    }

    .compare-value {
        font-family: 'JetBrains Mono', monospace;
        font-size: 1rem;
        word-break: break-all;
        margin-top: 10px;
    }

    .transform-arrow {
        font-size: 3rem;
        color: var(--primary);
        animation: arrowPulse 1.5s ease-in-out infinite;
        flex-shrink: 0;
    }

    @keyframes arrowPulse {
        0%, 100% { transform: translateX(0); opacity: 0.5; }
        50% { transform: translateX(10px); opacity: 1; }
    }

    /* Length Comparison */
    .length-compare {
        display: flex;
        gap: 20px;
        margin-top: 20px;
    }

    .length-bar-container {
        flex: 1;
    }

    .length-bar {
        height: 30px;
        border-radius: 15px;
        position: relative;
        overflow: hidden;
    }

    .length-bar.plain {
        background: rgba(0, 212, 255, 0.2);
    }

    .length-bar.cipher {
        background: rgba(16, 185, 129, 0.2);
    }

    .length-bar-fill {
        height: 100%;
        border-radius: 15px;
        display: flex;
        align-items: center;
        padding: 0 15px;
        font-size: 0.8rem;
        font-weight: 600;
        color: white;
        transition: width 1s ease;
    }

    .length-bar.plain .length-bar-fill {
        background: var(--gradient-primary);
    }

    .length-bar.cipher .length-bar-fill {
        background: var(--gradient-success);
    }

    /* Structure Animation */
    .structure-visual {
        display: flex;
        gap: 15px;
        margin: 30px 0;
    }

    .structure-block {
        flex: 1;
        padding: 20px;
        border-radius: var(--radius-md);
        text-align: center;
        position: relative;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .structure-block:hover {
        transform: translateY(-5px);
    }

    .structure-block.iv {
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.1), rgba(190, 24, 93, 0.1));
        border: 2px solid #ec4899;
    }

    .structure-block.value {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.1));
        border: 2px solid #10b981;
    }

    .structure-block.mac {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.1));
        border: 2px solid #f59e0b;
    }

    .structure-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
    }

    .structure-block.iv .structure-icon { background: #ec4899; }
    .structure-block.value .structure-icon { background: #10b981; }
    .structure-block.mac .structure-icon { background: #f59e0b; }

    .structure-content {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.7rem;
        color: var(--text-muted);
        word-break: break-all;
        max-height: 60px;
        overflow: hidden;
        margin-top: 10px;
    }

    /* Connecting Lines */
    .structure-connector {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 20px 0;
    }

    .connector-line {
        flex: 1;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--primary), transparent);
    }

    .connector-plus {
        width: 30px;
        height: 30px;
        background: var(--bg-tertiary);
        border: 2px solid var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: var(--primary);
    }

    /* Security Score */
    .security-score {
        text-align: center;
        padding: 30px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.05), rgba(0, 212, 255, 0.05));
        border-radius: var(--radius-lg);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .score-circle {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 8px solid var(--success);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        position: relative;
    }

    .score-circle::before {
        content: '';
        position: absolute;
        inset: -20px;
        border-radius: 50%;
        border: 2px dashed rgba(16, 185, 129, 0.3);
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        100% { transform: rotate(360deg); }
    }

    .score-value {
        font-size: 3rem;
        font-weight: 800;
        color: var(--success);
    }

    .score-label {
        font-size: 0.8rem;
        color: var(--text-muted);
    }
</style>
@endsection

@section('content')
<div class="fade-in">
    <!-- Success Header -->
    <div class="success-header mb-4">
        <div class="success-icon">
            <i data-lucide="shield-check" style="width: 40px; height: 40px; color: white;"></i>
        </div>
        <h1 style="margin-bottom: 10px;">Enkripsi Berhasil!</h1>
        <p class="text-muted mb-0">
            Data "{{ $data->title }}" telah dilindungi dengan AES-256-CBC
        </p>
        <div class="flex gap-2 justify-center mt-4">
            <span class="badge badge-primary">ID: #{{ $data->id }}</span>
            <span class="badge badge-secondary">{{ $data->created_at->format('d M Y, H:i') }}</span>
        </div>
    </div>

    <!-- Navigation -->
    <div class="flex justify-between items-center mb-4">
        <h2>Detail Perbandingan</h2>
        <div class="flex gap-2">
            <a href="{{ route('aes256.demo') }}" class="btn btn-secondary">
                <i data-lucide="plus" style="width: 18px; height: 18px;"></i>
                Buat Baru
            </a>
            <a href="{{ route('aes256.index') }}" class="btn btn-primary">
                <i data-lucide="home" style="width: 18px; height: 18px;"></i>
                Beranda
            </a>
        </div>
    </div>

    <!-- Comparison Cards -->
    @foreach(['text' => ['label' => 'Teks', 'icon' => 'text'], 'email' => ['label' => 'Email', 'icon' => 'mail'], 'phone' => ['label' => 'Telepon', 'icon' => 'phone']] as $field => $config)
    <div class="card mb-4">
        <div class="card-header">
            <div class="card-icon" style="background: {{ $loop->index == 0 ? 'var(--gradient-primary)' : ($loop->index == 1 ? 'var(--gradient-secondary)' : 'var(--gradient-success)') }};">
                <i data-lucide="{{ $config['icon'] }}" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h3 class="mb-0">{{ $config['label'] }}</h3>
                <p class="text-muted mb-0">Transformasi enkripsi AES-256-CBC</p>
            </div>
        </div>

        <!-- Visual Comparison -->
        <div class="comparison-visual">
            <div class="compare-box plain">
                <span class="compare-label">Plaintext</span>
                <p class="text-muted mb-1" style="font-size: 0.75rem;">Data Asli (Dapat Dibaca)</p>
                <div class="compare-value text-primary">{{ $comparison[$field]['plain'] }}</div>
            </div>
            
            <div class="transform-arrow">→</div>
            
            <div class="compare-box cipher">
                <span class="compare-label">Ciphertext</span>
                <p class="text-muted mb-1" style="font-size: 0.75rem;">Data Terenkripsi (Di Database)</p>
                <div class="compare-value text-success" style="font-size: 0.7rem;">{{ Str::limit($comparison[$field]['raw_in_db'], 100) }}</div>
            </div>
        </div>

        <!-- Length Comparison -->
        @php
            $plainLen = strlen($comparison[$field]['plain']);
            $cipherLen = strlen($comparison[$field]['raw_in_db']);
            $maxLen = max($plainLen, $cipherLen);
        @endphp
        <div class="length-compare">
            <div class="length-bar-container">
                <p class="text-muted mb-2" style="font-size: 0.75rem;">Panjang Plaintext</p>
                <div class="length-bar plain">
                    <div class="length-bar-fill" style="width: {{ ($plainLen / $maxLen) * 100 }}%;">
                        {{ $plainLen }} karakter
                    </div>
                </div>
            </div>
            <div class="length-bar-container">
                <p class="text-muted mb-2" style="font-size: 0.75rem;">Panjang Ciphertext <span class="text-warning">({{ round($cipherLen / $plainLen, 1) }}x)</span></p>
                <div class="length-bar cipher">
                    <div class="length-bar-fill" style="width: 100%;">
                        {{ $cipherLen }} karakter
                    </div>
                </div>
            </div>
        </div>

        <!-- Verification Badge -->
        <div class="mt-4 text-center">
            @if($comparison[$field]['decrypted'] === $comparison[$field]['plain'])
                <div class="badge badge-success" style="padding: 10px 20px; font-size: 0.85rem;">
                    <i data-lucide="check-circle" style="width: 16px; height: 16px;"></i>
                    Dekripsi Berhasil - Data dapat dikembalikan sempurna
                </div>
            @else
                <div class="badge badge-danger" style="padding: 10px 20px; font-size: 0.85rem;">
                    <i data-lucide="x-circle" style="width: 16px; height: 16px;"></i>
                    Error - Data tidak cocok
                </div>
            @endif
        </div>
    </div>
    @endforeach

    <!-- Ciphertext Structure -->
    <div class="card mb-4">
        <div class="card-header">
            <div class="card-icon">
                <i data-lucide="layers" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h3 class="mb-0">Struktur Ciphertext Laravel</h3>
                <p class="text-muted mb-0">3 komponen yang menyusun data terenkripsi</p>
            </div>
        </div>

        @php
            $sampleCipher = $comparison['text']['raw_in_db'];
            $decoded = json_decode(base64_decode($sampleCipher), true);
        @endphp

        <div class="structure-visual">
            <div class="structure-block iv">
                <div class="structure-icon">
                    <i data-lucide="dice-5" style="width: 24px; height: 24px; color: white;"></i>
                </div>
                <h4 style="color: #ec4899;">IV</h4>
                <p class="text-muted mb-0" style="font-size: 0.75rem;">Initialization Vector</p>
                <p style="font-size: 0.7rem; color: var(--text-secondary);">16 bytes acak</p>
                <div class="structure-content">{{ $decoded['iv'] ?? 'N/A' }}</div>
            </div>

            <div class="structure-block value">
                <div class="structure-icon">
                    <i data-lucide="lock" style="width: 24px; height: 24px; color: white;"></i>
                </div>
                <h4 style="color: #10b981;">VALUE</h4>
                <p class="text-muted mb-0" style="font-size: 0.75rem;">Encrypted Data</p>
                <p style="font-size: 0.7rem; color: var(--text-secondary);">AES-256-CBC output</p>
                <div class="structure-content">{{ Str::limit($decoded['value'] ?? 'N/A', 50) }}</div>
            </div>

            <div class="structure-block mac">
                <div class="structure-icon">
                    <i data-lucide="shield-check" style="width: 24px; height: 24px; color: white;"></i>
                </div>
                <h4 style="color: #f59e0b;">MAC</h4>
                <p class="text-muted mb-0" style="font-size: 0.75rem;">Message Auth Code</p>
                <p style="font-size: 0.7rem; color: var(--text-secondary);">HMAC-SHA256</p>
                <div class="structure-content">{{ Str::limit($decoded['mac'] ?? 'N/A', 50) }}</div>
            </div>
        </div>

        <div class="structure-connector">
            <div class="connector-line"></div>
            <div class="connector-plus">+</div>
            <div class="connector-line"></div>
            <div class="connector-plus">+</div>
            <div class="connector-line"></div>
        </div>

        <div class="text-center">
            <p class="text-muted mb-2">Digabung menjadi:</p>
            <div class="badge badge-primary" style="padding: 10px 20px;">
                Base64(JSON({ iv, value, mac }))
            </div>
        </div>
    </div>

    <!-- Security Score -->
    <div class="grid grid-2 gap-4">
        <div class="card">
            <div class="security-score">
                <div class="score-circle">
                    <div class="score-value">A+</div>
                    <div class="score-label">Security Grade</div>
                </div>
                <h3>Tingkat Keamanan Maksimal</h3>
                <p class="text-muted mb-0">
                    AES-256 adalah standar enkripsi tingkat militer yang digunakan oleh pemerintah dan institusi keuangan di seluruh dunia.
                </p>
            </div>
        </div>

        <div class="card">
            <h3>
                <i data-lucide="shield-alert" style="width: 24px; height: 24px; display: inline; color: var(--warning);"></i>
                Implikasi Keamanan
            </h3>
            
            <div class="mt-4">
                <h4 class="text-success" style="font-size: 0.9rem;">
                    <i data-lucide="check" style="width: 16px; height: 16px; display: inline;"></i>
                    Jika Database Dicuri:
                </h4>
                <ul style="color: var(--text-secondary); padding-left: 1.5rem; font-size: 0.85rem;">
                    <li>Penyerang hanya mendapat ciphertext</li>
                    <li>Tidak dapat dibaca tanpa APP_KEY</li>
                    <li>Brute force > usia alam semesta</li>
                </ul>
            </div>

            <div class="mt-4">
                <h4 class="text-warning" style="font-size: 0.9rem;">
                    <i data-lucide="alert-triangle" style="width: 16px; height: 16px; display: inline;"></i>
                    Yang Harus Dijaga:
                </h4>
                <ul style="color: var(--text-secondary); padding-left: 1.5rem; font-size: 0.85rem;">
                    <li>Simpan APP_KEY dengan aman</li>
                    <li>Jangan commit ke repository</li>
                    <li>Backup di lokasi terpisah</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    lucide.createIcons();

    // Animate length bars on load
    document.querySelectorAll('.length-bar-fill').forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => {
            bar.style.width = width;
        }, 500);
    });
</script>
@endsection
