@extends('layouts.app')

@section('title', 'Beranda - AES-256 Learning Platform')

@section('styles')
<style>
    /* Hero Animation */
    .hero-visual {
        position: relative;
        padding: 60px 0;
        text-align: center;
    }

    .hero-matrix {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        opacity: 0.1;
        pointer-events: none;
    }

    .hero-matrix-grid {
        display: grid;
        grid-template-columns: repeat(8, 40px);
        gap: 5px;
    }

    .hero-cell {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.7rem;
        color: var(--primary);
        border: 1px solid rgba(0, 212, 255, 0.2);
        border-radius: 5px;
        animation: heroFloat 3s ease-in-out infinite;
    }

    @keyframes heroFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    /* Animated Stats */
    .stat-card {
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-10px);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--gradient-primary);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .stat-card:hover::before {
        transform: scaleX(1);
    }

    .stat-number {
        font-size: 4rem;
        font-weight: 800;
        line-height: 1;
        position: relative;
    }

    .stat-number.animate {
        animation: statPop 0.5s ease;
    }

    @keyframes statPop {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* Interactive Flow */
    .flow-demo {
        background: linear-gradient(135deg, rgba(10, 10, 15, 0.9), rgba(26, 26, 46, 0.9));
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-lg);
        padding: 40px;
        margin: 40px 0;
        position: relative;
        overflow: hidden;
    }

    .flow-demo::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--secondary), var(--success));
    }

    .flow-stages {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .flow-stage {
        flex: 1;
        text-align: center;
        padding: 20px;
        border-radius: var(--radius-md);
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        transition: all 0.4s ease;
        cursor: pointer;
    }

    .flow-stage:hover, .flow-stage.active {
        background: rgba(0, 212, 255, 0.1);
        border-color: var(--primary);
        transform: translateY(-5px);
    }

    .flow-stage-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        transition: all 0.3s ease;
    }

    .flow-stage.active .flow-stage-icon {
        animation: iconPulse 1s ease-in-out infinite;
    }

    @keyframes iconPulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); box-shadow: 0 0 30px currentColor; }
    }

    .flow-arrow {
        font-size: 24px;
        color: var(--text-muted);
        animation: flowArrow 1.5s ease-in-out infinite;
    }

    @keyframes flowArrow {
        0%, 100% { transform: translateX(0); opacity: 0.5; }
        50% { transform: translateX(5px); opacity: 1; }
    }

    /* Feature Cards Enhanced */
    .feature-card {
        position: relative;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .feature-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .feature-card:hover::after {
        transform: scaleX(1);
    }

    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }

    .feature-number {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 30px;
        height: 30px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    /* Live Matrix Demo */
    .matrix-demo {
        display: grid;
        grid-template-columns: repeat(4, 50px);
        gap: 5px;
        justify-content: center;
        margin: 20px auto;
    }

    .matrix-demo-cell {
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
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .matrix-demo-cell:hover {
        transform: scale(1.2) rotateY(180deg);
    }

    .matrix-demo-cell.c0 { background: linear-gradient(135deg, #00d4ff, #0099cc); }
    .matrix-demo-cell.c1 { background: linear-gradient(135deg, #7c3aed, #5b21b6); }
    .matrix-demo-cell.c2 { background: linear-gradient(135deg, #10b981, #059669); }
    .matrix-demo-cell.c3 { background: linear-gradient(135deg, #f59e0b, #d97706); }
</style>
@endsection

@section('content')
<div class="fade-in">
    <!-- Hero Section with Visual -->
    <div class="hero-visual">
        <div class="hero-matrix">
            <div class="hero-matrix-grid" id="heroMatrix">
                <!-- Generated by JS -->
            </div>
        </div>
        
        <div class="badge badge-primary mb-4">
            <i data-lucide="shield" style="width: 14px; height: 14px;"></i>
            Standar Enkripsi Tingkat Militer
        </div>
        <h1 style="font-size: 3.5rem; margin-bottom: 1.5rem;">
            Pelajari Algoritma<br>AES-256-CBC
        </h1>
        <p style="font-size: 1.2rem; max-width: 700px; margin: 0 auto 2rem; color: var(--text-secondary);">
            Platform pembelajaran interaktif dengan <strong style="color: var(--primary);">visualisasi 3D</strong> untuk memahami 
            cara kerja algoritma enkripsi paling kuat di dunia.
        </p>
        <div class="flex gap-4 justify-center">
            <a href="{{ route('aes256.demo') }}" class="btn btn-primary">
                <i data-lucide="sparkles" style="width: 20px; height: 20px;"></i>
                Coba Demo Interaktif
            </a>
            <a href="{{ route('aes256.3d') }}" class="btn btn-secondary">
                <i data-lucide="box" style="width: 20px; height: 20px;"></i>
                Lihat Visualisasi 3D
            </a>
        </div>
    </div>

    <!-- Animated Statistics -->
    <div class="grid grid-3" style="margin-bottom: 4rem;">
        <div class="card stat-card text-center">
            <div class="stat-number animate" style="background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                256
            </div>
            <div class="text-secondary" style="font-size: 1.2rem;">Bit Kunci</div>
            <p class="text-muted mb-0 mt-2" style="font-size: 0.85rem;">
                2<sup>256</sup> = 10<sup>77</sup> kombinasi
            </p>

            <!-- Mini visualization -->
            <div class="mt-4" style="display: flex; gap: 2px; justify-content: center;">
                @for($i = 0; $i < 32; $i++)
                    <div style="width: 6px; height: 20px; background: var(--primary); border-radius: 2px; opacity: {{ 0.3 + ($i * 0.02) }};"></div>
                @endfor
            </div>
        </div>

        <div class="card stat-card text-center">
            <div class="stat-number animate" style="background: var(--gradient-secondary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; animation-delay: 0.2s;">
                14
            </div>
            <div class="text-secondary" style="font-size: 1.2rem;">Rounds</div>
            <p class="text-muted mb-0 mt-2" style="font-size: 0.85rem;">
                Putaran transformasi
            </p>

            <!-- Rounds visualization -->
            <div class="mt-4" style="display: flex; gap: 4px; justify-content: center; flex-wrap: wrap;">
                @for($i = 0; $i < 14; $i++)
                    <div style="width: 20px; height: 20px; background: var(--secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.6rem; color: white;">{{ $i+1 }}</div>
                @endfor
            </div>
        </div>

        <div class="card stat-card text-center">
            <div class="stat-number animate" style="background: var(--gradient-success); -webkit-background-clip: text; -webkit-text-fill-color: transparent; animation-delay: 0.4s;">
                128
            </div>
            <div class="text-secondary" style="font-size: 1.2rem;">Bit Block</div>
            <p class="text-muted mb-0 mt-2" style="font-size: 0.85rem;">
                16 bytes per blok
            </p>

            <!-- Matrix mini preview -->
            <div class="matrix-demo mt-4" style="grid-template-columns: repeat(4, 25px); gap: 3px;">
                @for($i = 0; $i < 16; $i++)
                    <div style="width: 25px; height: 25px; background: var(--success); border-radius: 4px; opacity: 0.7;"></div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Interactive Flow Demo -->
    <div class="flow-demo">
        <h3 class="text-center mb-4">
            <i data-lucide="workflow" style="width: 24px; height: 24px; display: inline; vertical-align: middle;"></i>
            Proses Enkripsi AES-256-CBC
        </h3>

        <div class="flow-stages">
            <div class="flow-stage active" data-step="1">
                <div class="flow-stage-icon" style="background: var(--gradient-primary); color: white;">
                    <i data-lucide="file-text" style="width: 28px; height: 28px;"></i>
                </div>
                <h4>Plaintext</h4>
                <p class="text-muted mb-0" style="font-size: 0.8rem;">Data asli yang dapat dibaca</p>
            </div>

            <div class="flow-arrow">→</div>

            <div class="flow-stage" data-step="2">
                <div class="flow-stage-icon" style="background: var(--gradient-secondary); color: white;">
                    <i data-lucide="key" style="width: 28px; height: 28px;"></i>
                </div>
                <h4>APP_KEY</h4>
                <p class="text-muted mb-0" style="font-size: 0.8rem;">Kunci 256-bit dari .env</p>
            </div>

            <div class="flow-arrow">→</div>

            <div class="flow-stage" data-step="3">
                <div class="flow-stage-icon" style="background: var(--gradient-success); color: white;">
                    <i data-lucide="cpu" style="width: 28px; height: 28px;"></i>
                </div>
                <h4>AES-256-CBC</h4>
                <p class="text-muted mb-0" style="font-size: 0.8rem;">14 rounds transformasi</p>
            </div>

            <div class="flow-arrow">→</div>

            <div class="flow-stage" data-step="4">
                <div class="flow-stage-icon" style="background: linear-gradient(135deg, #06b6d4, #0891b2); color: white;">
                    <i data-lucide="lock" style="width: 28px; height: 28px;"></i>
                </div>
                <h4>Ciphertext</h4>
                <p class="text-muted mb-0" style="font-size: 0.8rem;">Data tidak dapat dibaca</p>
            </div>
        </div>

        <!-- Live Matrix Demo -->
        <div class="matrix-demo mt-4" id="liveMatrix">
            <!-- Generated by JS -->
        </div>

        <p class="text-center text-muted mt-4 mb-0">
            <i data-lucide="info" style="width: 16px; height: 16px; display: inline;"></i>
            Klik pada cell matriks untuk melihat transformasi
        </p>
    </div>

    <!-- Configuration Info -->
    <div class="card" style="margin-bottom: 3rem;">
        <div class="card-header">
            <div class="card-icon">
                <i data-lucide="settings" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h3 class="mb-0">Konfigurasi Enkripsi Aktif</h3>
                <p class="text-muted mb-0">Pengaturan yang digunakan oleh Laravel</p>
            </div>
        </div>
        <div class="grid grid-2">
            <div>
                <p class="text-muted mb-2">APP_KEY (Kunci Enkripsi):</p>
                <div class="plain-text" style="font-size: 0.8rem;">
                    {{ $appKey }}
                </div>
            </div>
            <div>
                <p class="text-muted mb-2">Cipher (Algoritma):</p>
                <div class="cipher-text">
                    <i data-lucide="shield-check" style="width: 16px; height: 16px; display: inline; vertical-align: middle;"></i>
                    {{ $cipher }}
                </div>
            </div>
        </div>
    </div>

    <!-- Feature Cards -->
    <h2 class="text-center mb-4">Fitur Pembelajaran Interaktif</h2>
    <div class="grid grid-3" style="margin-bottom: 4rem;">
        <a href="{{ route('aes256.theory') }}" class="card feature-card" style="text-decoration: none;">
            <span class="feature-number">1</span>
            <div class="card-header">
                <div class="card-icon">
                    <i data-lucide="book-open" style="width: 24px; height: 24px;"></i>
                </div>
                <h3 class="mb-0">Teori AES-256</h3>
            </div>
            <p>
                Pelajari konsep dasar algoritma AES, struktur matematis, dan mengapa 
                algoritma ini menjadi standar enkripsi dunia.
            </p>
            <span class="text-primary" style="font-weight: 500;">
                Pelajari →
            </span>
        </a>

        <a href="{{ route('aes256.demo') }}" class="card feature-card" style="text-decoration: none;">
            <span class="feature-number">2</span>
            <div class="card-header">
                <div class="card-icon" style="background: var(--gradient-secondary);">
                    <i data-lucide="sparkles" style="width: 24px; height: 24px;"></i>
                </div>
                <h3 class="mb-0">Demo dengan Visualisasi 3D</h3>
            </div>
            <p>
                Coba langsung enkripsi dengan visualisasi 3D interaktif. Lihat proses 
                enkripsi berjalan secara real-time!
            </p>
            <span class="text-primary" style="font-weight: 500;">
                Coba Demo →
            </span>
        </a>

        <a href="{{ route('aes256.3d') }}" class="card feature-card" style="text-decoration: none;">
            <span class="feature-number">3</span>
            <div class="card-header">
                <div class="card-icon" style="background: var(--gradient-success);">
                    <i data-lucide="box" style="width: 24px; height: 24px;"></i>
                </div>
                <h3 class="mb-0">Visualisasi 3D</h3>
            </div>
            <p>
                Eksplorasi State Matrix, Block Flow, 14 Rounds, dan CBC Chain 
                dengan animasi 3D interaktif.
            </p>
            <span class="text-primary" style="font-weight: 500;">
                Lihat Visualisasi →
            </span>
        </a>
    </div>

    <!-- Saved Encrypted Data -->
    @if($data->count() > 0)
    <h2 class="mb-4">
        <i data-lucide="database" style="width: 24px; height: 24px; display: inline; vertical-align: middle;"></i>
        Data Terenkripsi Tersimpan
    </h2>
    <div class="table-container card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Data Asli (Potongan)</th>
                    <th>Waktu Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                <tr class="slide-in" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                    <td>
                        <span class="badge badge-secondary">#{{ $item->id }}</span>
                    </td>
                    <td>
                        <strong>{{ $item->title }}</strong>
                    </td>
                    <td>
                        <code style="color: var(--primary);">
                            {{ Str::limit($item->plain_text, 30) }}
                        </code>
                    </td>
                    <td>
                        <span class="text-muted">{{ $item->created_at->format('d M Y, H:i') }}</span>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('aes256.result', $item->id) }}" class="btn btn-secondary" style="padding: 8px 16px; font-size: 0.85rem;">
                                <i data-lucide="eye" style="width: 16px; height: 16px;"></i>
                                Lihat
                            </a>
                            <form action="{{ route('aes256.destroy', $item->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 8px 16px; font-size: 0.85rem;" onclick="return confirm('Yakin hapus data ini?')">
                                    <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="card text-center" style="padding: 4rem 2rem;">
        <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: rgba(0, 212, 255, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="database" style="width: 40px; height: 40px; color: var(--primary);"></i>
        </div>
        <h3>Belum Ada Data Terenkripsi</h3>
        <p class="text-muted mb-4">Coba demo enkripsi untuk melihat bagaimana AES-256 bekerja</p>
        <a href="{{ route('aes256.demo') }}" class="btn btn-primary">
            <i data-lucide="sparkles" style="width: 20px; height: 20px;"></i>
            Mulai Demo dengan Visualisasi 3D
        </a>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    lucide.createIcons();

    // Generate hero matrix
    const heroMatrix = document.getElementById('heroMatrix');
    for (let i = 0; i < 64; i++) {
        const cell = document.createElement('div');
        cell.className = 'hero-cell';
        cell.textContent = Math.floor(Math.random() * 256).toString(16).toUpperCase().padStart(2, '0');
        cell.style.animationDelay = (i * 0.1) + 's';
        heroMatrix.appendChild(cell);
    }

    // Generate live matrix
    const liveMatrix = document.getElementById('liveMatrix');
    for (let i = 0; i < 16; i++) {
        const cell = document.createElement('div');
        cell.className = `matrix-demo-cell c${Math.floor(i / 4)}`;
        cell.textContent = Math.floor(Math.random() * 256).toString(16).toUpperCase().padStart(2, '0');
        cell.addEventListener('click', function() {
            this.textContent = Math.floor(Math.random() * 256).toString(16).toUpperCase().padStart(2, '0');
            this.style.transform = 'scale(1.3) rotateZ(180deg)';
            setTimeout(() => {
                this.style.transform = '';
            }, 300);
        });
        liveMatrix.appendChild(cell);
    }

    // Flow stages animation
    const stages = document.querySelectorAll('.flow-stage');
    let currentStage = 0;

    setInterval(() => {
        stages.forEach(s => s.classList.remove('active'));
        stages[currentStage].classList.add('active');
        currentStage = (currentStage + 1) % stages.length;
    }, 2000);

    // Randomize matrix periodically
    setInterval(() => {
        const cells = document.querySelectorAll('#liveMatrix .matrix-demo-cell');
        const randomIndex = Math.floor(Math.random() * cells.length);
        cells[randomIndex].textContent = Math.floor(Math.random() * 256).toString(16).toUpperCase().padStart(2, '0');
        cells[randomIndex].style.transform = 'scale(1.2)';
        setTimeout(() => {
            cells[randomIndex].style.transform = '';
        }, 200);
    }, 500);
</script>
@endsection
