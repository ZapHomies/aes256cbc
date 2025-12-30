@extends('layouts.app')

@section('title', '3D Visualization - AES-256 Learning Platform')

@section('styles')
<style>
    .canvas-container {
        width: 100%;
        height: 500px;
        border-radius: var(--radius-lg);
        overflow: hidden;
        position: relative;
        background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-tertiary) 100%);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .canvas-container canvas {
        width: 100%;
        height: 100%;
    }

    .canvas-overlay {
        position: absolute;
        top: 20px;
        left: 20px;
        z-index: 10;
    }

    .control-panel {
        background: rgba(10, 10, 15, 0.9);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-md);
        padding: 15px 20px;
    }

    .control-btn {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: var(--text-primary);
        padding: 8px 16px;
        border-radius: var(--radius-md);
        cursor: pointer;
        font-family: inherit;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        margin-right: 8px;
    }

    .control-btn:hover {
        background: rgba(0, 212, 255, 0.1);
        border-color: var(--primary);
    }

    .control-btn.active {
        background: var(--gradient-primary);
        border-color: transparent;
    }

    .info-panel {
        position: absolute;
        bottom: 20px;
        left: 20px;
        right: 20px;
        z-index: 10;
    }

    .info-card {
        background: rgba(10, 10, 15, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-md);
        padding: 15px 20px;
    }

    .matrix-3d-container {
        perspective: 1000px;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px;
    }

    .matrix-3d {
        transform-style: preserve-3d;
        animation: rotateMatrix 20s linear infinite;
        display: grid;
        grid-template-columns: repeat(4, 60px);
        gap: 8px;
    }

    .matrix-3d.paused {
        animation-play-state: paused;
    }

    @keyframes rotateMatrix {
        0% { transform: rotateX(-20deg) rotateY(0deg); }
        100% { transform: rotateX(-20deg) rotateY(360deg); }
    }

    .matrix-cell {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.9rem;
        font-weight: 600;
        border-radius: 8px;
        transform-style: preserve-3d;
        transition: all 0.5s ease;
        cursor: pointer;
        position: relative;
    }

    .matrix-cell::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 8px;
        background: inherit;
        transform: translateZ(-20px);
        filter: brightness(0.5);
    }

    .matrix-cell:hover {
        transform: translateZ(20px) scale(1.1);
        z-index: 10;
    }

    .cell-row-0 { background: linear-gradient(135deg, #00d4ff, #0099cc); color: white; }
    .cell-row-1 { background: linear-gradient(135deg, #7c3aed, #5b21b6); color: white; }
    .cell-row-2 { background: linear-gradient(135deg, #10b981, #059669); color: white; }
    .cell-row-3 { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; }

    .block-flow {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
        padding: 40px;
    }

    .block-item {
        width: 120px;
        height: 120px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        font-weight: 600;
        position: relative;
        transition: all 0.5s ease;
        cursor: pointer;
        transform-style: preserve-3d;
    }

    .block-item:hover {
        transform: translateY(-10px) rotateX(10deg);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }

    .block-item.plaintext {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
    }

    .block-item.encrypted {
        background: linear-gradient(135deg, #10b981, #059669);
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
    }

    .block-item.processing {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        box-shadow: 0 10px 30px rgba(245, 158, 11, 0.3);
        animation: pulse 1s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .arrow-3d {
        font-size: 2rem;
        color: var(--text-muted);
        animation: arrowPulse 1.5s ease-in-out infinite;
    }

    @keyframes arrowPulse {
        0%, 100% { opacity: 0.5; transform: translateX(0); }
        50% { opacity: 1; transform: translateX(5px); }
    }

    .round-3d {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
        padding: 30px;
    }

    .round-step {
        width: 200px;
        padding: 15px 25px;
        border-radius: 12px;
        text-align: center;
        font-weight: 600;
        position: relative;
        transform-style: preserve-3d;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }

    .round-step:hover {
        transform: translateZ(30px) scale(1.05);
    }

    .round-step::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: -20px;
        width: 2px;
        height: 15px;
        background: var(--text-muted);
        transform: translateX(-50%);
    }

    .round-step:last-child::after {
        display: none;
    }

    .round-step.subbytes {
        background: linear-gradient(135deg, #00d4ff, #0099cc);
        box-shadow: 0 10px 30px rgba(0, 212, 255, 0.3);
    }

    .round-step.shiftrows {
        background: linear-gradient(135deg, #7c3aed, #5b21b6);
        box-shadow: 0 10px 30px rgba(124, 58, 237, 0.3);
    }

    .round-step.mixcolumns {
        background: linear-gradient(135deg, #10b981, #059669);
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
    }

    .round-step.addroundkey {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        box-shadow: 0 10px 30px rgba(245, 158, 11, 0.3);
    }

    .cbc-chain {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 30px;
        overflow-x: auto;
    }

    .cbc-block {
        min-width: 100px;
        height: 80px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        transform-style: preserve-3d;
        transition: all 0.4s ease;
        cursor: pointer;
    }

    .cbc-block:hover {
        transform: translateY(-10px) rotateY(15deg);
    }

    .cbc-block.iv {
        background: linear-gradient(135deg, #ec4899, #be185d);
        box-shadow: 0 10px 30px rgba(236, 72, 153, 0.3);
    }

    .cbc-block.cipher {
        background: linear-gradient(135deg, #10b981, #059669);
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
    }

    .xor-symbol {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        font-weight: bold;
        color: var(--primary);
        animation: xorPulse 2s ease-in-out infinite;
    }

    @keyframes xorPulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(0, 212, 255, 0.4); }
        50% { box-shadow: 0 0 0 10px rgba(0, 212, 255, 0); }
    }

    .scene-selector {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .tab-3d {
        display: none;
    }

    .tab-3d.active {
        display: block;
    }

    /* Particle effect */
    .particles {
        position: absolute;
        inset: 0;
        pointer-events: none;
        overflow: hidden;
    }

    .particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: var(--primary);
        border-radius: 50%;
        opacity: 0.5;
        animation: floatParticle 3s ease-in-out infinite;
    }

    @keyframes floatParticle {
        0%, 100% { transform: translateY(0) translateX(0); opacity: 0; }
        50% { opacity: 0.8; }
        100% { transform: translateY(-100px) translateX(50px); opacity: 0; }
    }
</style>
@endsection

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="mb-4">
        <div class="badge badge-secondary mb-2">
            <i data-lucide="box" style="width: 14px; height: 14px;"></i>
            Visualisasi 3D Interaktif
        </div>
        <h1>Visualisasi 3D Algoritma AES-256</h1>
        <p style="font-size: 1.1rem;">
            Eksplorasi proses enkripsi dengan animasi 3D yang interaktif dan mudah dipahami.
        </p>
    </div>

    <!-- Scene Selector -->
    <div class="card mb-4">
        <div class="scene-selector">
            <button class="control-btn active" data-scene="matrix">
                <i data-lucide="grid-3x3" style="width: 16px; height: 16px; display: inline; vertical-align: middle;"></i>
                State Matrix 3D
            </button>
            <button class="control-btn" data-scene="flow">
                <i data-lucide="arrow-right" style="width: 16px; height: 16px; display: inline; vertical-align: middle;"></i>
                Block Flow
            </button>
            <button class="control-btn" data-scene="rounds">
                <i data-lucide="repeat" style="width: 16px; height: 16px; display: inline; vertical-align: middle;"></i>
                14 Rounds
            </button>
            <button class="control-btn" data-scene="cbc">
                <i data-lucide="link" style="width: 16px; height: 16px; display: inline; vertical-align: middle;"></i>
                CBC Chain
            </button>
            <button class="control-btn" data-scene="subbytes">
                <i data-lucide="shuffle" style="width: 16px; height: 16px; display: inline; vertical-align: middle;"></i>
                SubBytes Animation
            </button>
            <button class="control-btn" data-scene="shiftrows">
                <i data-lucide="move-horizontal" style="width: 16px; height: 16px; display: inline; vertical-align: middle;"></i>
                ShiftRows Animation
            </button>
        </div>
    </div>

    <!-- 3D Visualization Container -->
    <div class="canvas-container" id="visualization-container">
        <!-- Particles Background -->
        <div class="particles" id="particles"></div>

        <!-- Scene 1: State Matrix 3D -->
        <div class="tab-3d active" id="scene-matrix">
            <div class="canvas-overlay">
                <div class="control-panel">
                    <button class="control-btn" id="toggleRotation">
                        <i data-lucide="pause" style="width: 14px; height: 14px; display: inline;"></i>
                        Pause
                    </button>
                    <button class="control-btn" id="randomizeMatrix">
                        <i data-lucide="shuffle" style="width: 14px; height: 14px; display: inline;"></i>
                        Randomize
                    </button>
                </div>
            </div>
            
            <div class="matrix-3d-container" style="height: 400px;">
                <div class="matrix-3d" id="matrix3d">
                    <!-- Matrix cells will be generated by JS -->
                </div>
            </div>

            <div class="info-panel">
                <div class="info-card">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="info" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <strong>State Matrix 4×4</strong>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        AES bekerja dengan state matrix 4×4 byte (128-bit). Setiap warna mewakili baris yang berbeda.
                        Hover pada cell untuk melihat detail. Klik untuk mengubah nilai.
                    </p>
                </div>
            </div>
        </div>

        <!-- Scene 2: Block Flow -->
        <div class="tab-3d" id="scene-flow">
            <div class="block-flow" style="height: 450px;">
                <div class="block-item plaintext" id="flow-plain">
                    <i data-lucide="file-text" style="width: 32px; height: 32px; margin-bottom: 8px;"></i>
                    <span>Plaintext</span>
                    <small class="text-muted" style="font-size: 0.7rem;">16 bytes</small>
                </div>
                <div class="arrow-3d">→</div>
                <div class="block-item processing" id="flow-process">
                    <i data-lucide="cpu" style="width: 32px; height: 32px; margin-bottom: 8px;"></i>
                    <span>AES-256</span>
                    <small style="font-size: 0.7rem;">14 Rounds</small>
                </div>
                <div class="arrow-3d">→</div>
                <div class="block-item encrypted" id="flow-cipher">
                    <i data-lucide="lock" style="width: 32px; height: 32px; margin-bottom: 8px;"></i>
                    <span>Ciphertext</span>
                    <small class="text-muted" style="font-size: 0.7rem;">16 bytes</small>
                </div>
            </div>

            <div class="info-panel">
                <div class="info-card">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="workflow" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <strong>Block Encryption Flow</strong>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        AES adalah block cipher - mengenkripsi data dalam blok 128-bit (16 bytes).
                        Setiap blok plaintext diproses melalui 14 putaran transformasi menggunakan kunci 256-bit.
                    </p>
                </div>
            </div>
        </div>

        <!-- Scene 3: 14 Rounds -->
        <div class="tab-3d" id="scene-rounds">
            <div style="display: flex; height: 450px; overflow-x: auto; padding: 20px;">
                <div class="round-3d" style="min-width: 250px;">
                    <div class="text-center mb-4">
                        <span class="badge badge-primary">Initial Round</span>
                    </div>
                    <div class="round-step addroundkey" data-step="addroundkey-initial" onclick="showStepDetail(this)">
                        <i data-lucide="key" style="width: 20px; height: 20px; display: inline;"></i>
                        AddRoundKey
                    </div>
                </div>

                <div class="round-3d" style="min-width: 250px;">
                    <div class="text-center mb-4">
                        <span class="badge badge-secondary">Rounds 1-13</span>
                    </div>
                    <div class="round-step subbytes" data-step="subbytes" onclick="showStepDetail(this)">
                        <i data-lucide="shuffle" style="width: 20px; height: 20px; display: inline;"></i>
                        SubBytes
                    </div>
                    <div class="round-step shiftrows" data-step="shiftrows" onclick="showStepDetail(this)">
                        <i data-lucide="move-horizontal" style="width: 20px; height: 20px; display: inline;"></i>
                        ShiftRows
                    </div>
                    <div class="round-step mixcolumns" data-step="mixcolumns" onclick="showStepDetail(this)">
                        <i data-lucide="blend" style="width: 20px; height: 20px; display: inline;"></i>
                        MixColumns
                    </div>
                    <div class="round-step addroundkey" data-step="addroundkey" onclick="showStepDetail(this)">
                        <i data-lucide="key" style="width: 20px; height: 20px; display: inline;"></i>
                        AddRoundKey
                    </div>
                </div>

                <div class="round-3d" style="min-width: 250px;">
                    <div class="text-center mb-4">
                        <span class="badge badge-success">Final Round (14)</span>
                    </div>
                    <div class="round-step subbytes" data-step="subbytes-final" onclick="showStepDetail(this)">
                        <i data-lucide="shuffle" style="width: 20px; height: 20px; display: inline;"></i>
                        SubBytes
                    </div>
                    <div class="round-step shiftrows" data-step="shiftrows-final" onclick="showStepDetail(this)">
                        <i data-lucide="move-horizontal" style="width: 20px; height: 20px; display: inline;"></i>
                        ShiftRows
                    </div>
                    <div class="round-step addroundkey" data-step="addroundkey-final" onclick="showStepDetail(this)">
                        <i data-lucide="key" style="width: 20px; height: 20px; display: inline;"></i>
                        AddRoundKey
                    </div>
                </div>
            </div>

            <div class="info-panel">
                <div class="info-card">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="repeat" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <strong>14 Rounds of Transformation</strong>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        AES-256 menjalankan 14 putaran. Setiap putaran terdiri dari 4 operasi (kecuali round terakhir tanpa MixColumns).
                        <strong style="color: var(--primary);">Klik pada setiap step untuk melihat detail operasinya.</strong>
                    </p>
                </div>
            </div>
        </div>

        <!-- Modal for Step Details -->
        <div id="stepDetailModal" style="display: none; position: fixed; inset: 0; z-index: 1000; background: rgba(0,0,0,0.8); backdrop-filter: blur(10px); align-items: center; justify-content: center;">
            <div style="background: var(--bg-secondary); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-lg); max-width: 600px; width: 90%; max-height: 80vh; overflow-y: auto; position: relative;">
                <button onclick="closeStepDetail()" style="position: absolute; top: 15px; right: 15px; background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.5rem;">&times;</button>
                <div id="stepDetailContent" style="padding: 2rem;"></div>
            </div>
        </div>

        <!-- Scene 4: CBC Chain -->
        <div class="tab-3d" id="scene-cbc">
            <div class="cbc-chain" style="height: 400px; justify-content: center;">
                <div class="cbc-block iv">
                    <i data-lucide="dice-5" style="width: 24px; height: 24px;"></i>
                    <span>IV</span>
                    <small style="font-size: 0.65rem;">Random</small>
                </div>
                
                <div class="xor-symbol">⊕</div>
                
                <div class="cbc-block cipher" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                    <span>P₁</span>
                    <small style="font-size: 0.65rem;">Block 1</small>
                </div>
                
                <div class="arrow-3d" style="font-size: 1.5rem;">→</div>
                
                <div class="cbc-block cipher">
                    <i data-lucide="lock" style="width: 20px; height: 20px;"></i>
                    <span>C₁</span>
                </div>
                
                <div class="xor-symbol">⊕</div>
                
                <div class="cbc-block cipher" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                    <span>P₂</span>
                    <small style="font-size: 0.65rem;">Block 2</small>
                </div>
                
                <div class="arrow-3d" style="font-size: 1.5rem;">→</div>
                
                <div class="cbc-block cipher">
                    <i data-lucide="lock" style="width: 20px; height: 20px;"></i>
                    <span>C₂</span>
                </div>
                
                <div class="xor-symbol">⊕</div>
                
                <div class="cbc-block cipher" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                    <span>P₃</span>
                    <small style="font-size: 0.65rem;">Block 3</small>
                </div>
                
                <div class="arrow-3d" style="font-size: 1.5rem;">→</div>
                
                <div class="cbc-block cipher">
                    <i data-lucide="lock" style="width: 20px; height: 20px;"></i>
                    <span>C₃</span>
                </div>
            </div>

            <div class="info-panel">
                <div class="info-card">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="link" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <strong>CBC Mode - Cipher Block Chaining</strong>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        Setiap blok plaintext di-XOR dengan ciphertext blok sebelumnya sebelum dienkripsi.
                        Blok pertama di-XOR dengan IV (Initialization Vector) yang acak. Ini mencegah pola data terlihat.
                    </p>
                </div>
            </div>
        </div>

        <!-- Scene 5: SubBytes Animation -->
        <div class="tab-3d" id="scene-subbytes">
            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 400px; gap: 30px;">
                <div class="text-center">
                    <h3 class="text-primary mb-2">SubBytes Transformation</h3>
                    <p class="text-muted">Setiap byte diganti dengan nilai dari S-Box</p>
                </div>
                
                <div style="display: flex; align-items: center; gap: 40px;">
                    <div>
                        <p class="text-muted text-center mb-2">Input Byte</p>
                        <div class="matrix-cell cell-row-0" style="width: 80px; height: 80px; font-size: 1.2rem;" id="sub-input">
                            53
                        </div>
                    </div>
                    
                    <div style="text-align: center;">
                        <div style="font-size: 3rem; color: var(--primary);">→</div>
                        <div class="badge badge-primary">S-Box</div>
                    </div>
                    
                    <div>
                        <p class="text-muted text-center mb-2">Output Byte</p>
                        <div class="matrix-cell cell-row-2" style="width: 80px; height: 80px; font-size: 1.2rem;" id="sub-output">
                            ED
                        </div>
                    </div>
                </div>

                <button class="btn btn-primary" id="animateSubBytes">
                    <i data-lucide="play" style="width: 18px; height: 18px;"></i>
                    Animate Substitution
                </button>
            </div>

            <div class="info-panel">
                <div class="info-card">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="shuffle" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <strong>Non-Linear Substitution</strong>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        SubBytes memberikan <strong>non-linearitas</strong> ke dalam enkripsi. Setiap byte (0x00-0xFF) dipetakan ke nilai 
                        berbeda menggunakan tabel substitusi (S-Box) yang dirancang untuk menahan serangan kriptanalisis linear.
                    </p>
                </div>
            </div>
        </div>

        <!-- Scene 6: ShiftRows Animation -->
        <div class="tab-3d" id="scene-shiftrows">
            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 400px; gap: 20px;">
                <div class="text-center">
                    <h3 class="text-secondary mb-2">ShiftRows Transformation</h3>
                    <p class="text-muted">Setiap baris digeser ke kiri</p>
                </div>
                
                <div style="display: flex; align-items: center; gap: 50px;">
                    <!-- Before -->
                    <div>
                        <p class="text-muted text-center mb-2">Before</p>
                        <div id="shift-before" style="display: grid; grid-template-columns: repeat(4, 50px); gap: 6px;">
                            <!-- Generated by JS -->
                        </div>
                    </div>
                    
                    <div style="font-size: 3rem; color: var(--secondary);">→</div>
                    
                    <!-- After -->
                    <div>
                        <p class="text-muted text-center mb-2">After</p>
                        <div id="shift-after" style="display: grid; grid-template-columns: repeat(4, 50px); gap: 6px;">
                            <!-- Generated by JS -->
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 20px; margin-top: 20px;">
                    <div class="flex items-center gap-2">
                        <div style="width: 20px; height: 20px; background: var(--primary); border-radius: 4px;"></div>
                        <span class="text-muted">Row 0: 0 shift</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div style="width: 20px; height: 20px; background: var(--secondary); border-radius: 4px;"></div>
                        <span class="text-muted">Row 1: 1 shift</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div style="width: 20px; height: 20px; background: var(--success); border-radius: 4px;"></div>
                        <span class="text-muted">Row 2: 2 shifts</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div style="width: 20px; height: 20px; background: var(--warning); border-radius: 4px;"></div>
                        <span class="text-muted">Row 3: 3 shifts</span>
                    </div>
                </div>

                <button class="btn btn-secondary" id="animateShiftRows">
                    <i data-lucide="play" style="width: 18px; height: 18px;"></i>
                    Animate Shift
                </button>
            </div>

            <div class="info-panel">
                <div class="info-card">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="move-horizontal" style="width: 16px; height: 16px; color: var(--secondary);"></i>
                        <strong>Cyclic Row Shifting</strong>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        ShiftRows memberikan <strong>difusi</strong> dengan menggeser baris secara siklis. 
                        Ini menyebarkan byte dari satu kolom ke kolom lain, memastikan setiap byte mempengaruhi 
                        hasil enkripsi secara global.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Info Cards -->
    <div class="grid grid-3 gap-4 mt-4">
        <div class="card text-center">
            <div style="font-size: 2.5rem; margin-bottom: 10px;">🔐</div>
            <h4>256-bit Key</h4>
            <p class="text-muted mb-0" style="font-size: 0.85rem;">
                Kunci 32 byte memberikan 2<sup>256</sup> kombinasi yang tidak mungkin di-bruteforce
            </p>
        </div>
        <div class="card text-center">
            <div style="font-size: 2.5rem; margin-bottom: 10px;">🔄</div>
            <h4>14 Rounds</h4>
            <p class="text-muted mb-0" style="font-size: 0.85rem;">
                Setiap round menerapkan 4 transformasi untuk keamanan maksimal
            </p>
        </div>
        <div class="card text-center">
            <div style="font-size: 2.5rem; margin-bottom: 10px;">📦</div>
            <h4>128-bit Blocks</h4>
            <p class="text-muted mb-0" style="font-size: 0.85rem;">
                Data diproses dalam blok 16 byte untuk efisiensi dan keamanan
            </p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    lucide.createIcons();

    // Scene Switching
    document.querySelectorAll('[data-scene]').forEach(btn => {
        btn.addEventListener('click', function() {
            const scene = this.dataset.scene;
            
            // Update buttons
            document.querySelectorAll('[data-scene]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Update scenes
            document.querySelectorAll('.tab-3d').forEach(t => t.classList.remove('active'));
            document.getElementById('scene-' + scene).classList.add('active');
            
            lucide.createIcons();
        });
    });

    // Generate Matrix Cells
    function generateMatrix() {
        const matrix = document.getElementById('matrix3d');
        matrix.innerHTML = '';
        
        for (let row = 0; row < 4; row++) {
            for (let col = 0; col < 4; col++) {
                const cell = document.createElement('div');
                cell.className = `matrix-cell cell-row-${row}`;
                cell.textContent = Math.floor(Math.random() * 256).toString(16).toUpperCase().padStart(2, '0');
                cell.dataset.row = row;
                cell.dataset.col = col;
                
                cell.addEventListener('click', function() {
                    this.textContent = Math.floor(Math.random() * 256).toString(16).toUpperCase().padStart(2, '0');
                    this.style.transform = 'translateZ(30px) scale(1.2)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 300);
                });
                
                matrix.appendChild(cell);
            }
        }
    }

    generateMatrix();

    // Toggle Rotation
    document.getElementById('toggleRotation').addEventListener('click', function() {
        const matrix = document.getElementById('matrix3d');
        matrix.classList.toggle('paused');
        
        const icon = this.querySelector('i');
        if (matrix.classList.contains('paused')) {
            this.innerHTML = '<i data-lucide="play" style="width: 14px; height: 14px; display: inline;"></i> Play';
        } else {
            this.innerHTML = '<i data-lucide="pause" style="width: 14px; height: 14px; display: inline;"></i> Pause';
        }
        lucide.createIcons();
    });

    // Randomize Matrix
    document.getElementById('randomizeMatrix').addEventListener('click', function() {
        const cells = document.querySelectorAll('.matrix-cell');
        cells.forEach((cell, i) => {
            setTimeout(() => {
                cell.textContent = Math.floor(Math.random() * 256).toString(16).toUpperCase().padStart(2, '0');
                cell.style.transform = 'translateZ(40px) rotateY(180deg)';
                setTimeout(() => {
                    cell.style.transform = '';
                }, 300);
            }, i * 50);
        });
    });

    // Generate Particles
    function generateParticles() {
        const container = document.getElementById('particles');
        for (let i = 0; i < 20; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.top = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 3 + 's';
            particle.style.animationDuration = (3 + Math.random() * 2) + 's';
            container.appendChild(particle);
        }
    }

    generateParticles();

    // ShiftRows Animation
    function generateShiftRowsMatrix(container, shifted = false) {
        container.innerHTML = '';
        const values = [
            ['00', '04', '08', '0C'],
            ['01', '05', '09', '0D'],
            ['02', '06', '0A', '0E'],
            ['03', '07', '0B', '0F']
        ];
        
        const shiftedValues = [
            ['00', '04', '08', '0C'],
            ['05', '09', '0D', '01'],
            ['0A', '0E', '02', '06'],
            ['0F', '03', '07', '0B']
        ];
        
        const data = shifted ? shiftedValues : values;
        
        for (let row = 0; row < 4; row++) {
            for (let col = 0; col < 4; col++) {
                const cell = document.createElement('div');
                cell.className = `matrix-cell cell-row-${row}`;
                cell.style.width = '50px';
                cell.style.height = '50px';
                cell.style.fontSize = '0.8rem';
                cell.textContent = data[row][col];
                container.appendChild(cell);
            }
        }
    }

    generateShiftRowsMatrix(document.getElementById('shift-before'), false);
    generateShiftRowsMatrix(document.getElementById('shift-after'), true);

    // Animate ShiftRows
    document.getElementById('animateShiftRows').addEventListener('click', function() {
        const before = document.getElementById('shift-before');
        const after = document.getElementById('shift-after');
        
        before.querySelectorAll('.matrix-cell').forEach((cell, i) => {
            const row = Math.floor(i / 4);
            setTimeout(() => {
                cell.style.transform = `translateX(${row * 60}px)`;
                cell.style.opacity = '0.5';
            }, row * 200);
            
            setTimeout(() => {
                cell.style.transform = '';
                cell.style.opacity = '1';
            }, 1500);
        });
    });

    // Animate SubBytes
    const subValues = ['00', '53', 'A7', 'FF', '2B', '7E', '15', 'C9'];
    const subResults = ['63', 'ED', '5C', '16', 'F1', 'F3', '59', 'DD'];
    let subIndex = 0;

    document.getElementById('animateSubBytes').addEventListener('click', function() {
        const input = document.getElementById('sub-input');
        const output = document.getElementById('sub-output');
        
        subIndex = (subIndex + 1) % subValues.length;
        
        input.style.transform = 'scale(0.8) rotateY(90deg)';
        
        setTimeout(() => {
            input.textContent = subValues[subIndex];
            input.style.transform = 'scale(1) rotateY(0)';
        }, 200);
        
        setTimeout(() => {
            output.style.transform = 'scale(1.2)';
            output.style.boxShadow = '0 0 30px var(--success)';
            output.textContent = subResults[subIndex];
        }, 400);
        
        setTimeout(() => {
            output.style.transform = '';
            output.style.boxShadow = '';
        }, 800);
    });

    // Block Flow Animation
    setInterval(() => {
        const process = document.getElementById('flow-process');
        if (process) {
            process.style.boxShadow = '0 0 50px rgba(245, 158, 11, 0.6)';
            setTimeout(() => {
                process.style.boxShadow = '0 10px 30px rgba(245, 158, 11, 0.3)';
            }, 500);
        }
    }, 2000);

    // Step Detail Modal Functions
    const stepDetails = {
        'subbytes': {
            title: 'SubBytes - Substitusi Byte',
            icon: 'shuffle',
            color: '#00d4ff',
            description: 'SubBytes adalah operasi substitusi non-linear yang mengganti setiap byte dalam state dengan nilai dari S-Box (Substitution Box).',
            analogy: '🔄 <strong>Analogi:</strong> Bayangkan seperti menggunakan kamus rahasia dimana setiap huruf diganti dengan huruf lain berdasarkan aturan tertentu.',
            details: [
                'Setiap byte (8-bit) diganti dengan nilai dari tabel S-Box 16×16',
                'S-Box dirancang untuk menahan serangan kriptanalisis linear dan diferensial',
                'Contoh: Byte 0x53 akan menjadi 0xED setelah substitusi',
                'Operasi ini bersifat non-linear, memberikan "confusion" pada enkripsi'
            ],
            formula: 'Output[i,j] = S-Box[Input[i,j]]',
            example: `
                <div style="display: flex; gap: 20px; justify-content: center; margin-top: 15px;">
                    <div style="text-align: center;">
                        <div style="background: rgba(0,212,255,0.2); padding: 15px 25px; border-radius: 8px; font-family: monospace; font-size: 1.2rem;">53</div>
                        <small style="color: var(--text-muted);">Input</small>
                    </div>
                    <div style="font-size: 2rem; color: var(--primary);">→</div>
                    <div style="text-align: center;">
                        <div style="background: rgba(16,185,129,0.2); padding: 15px 25px; border-radius: 8px; font-family: monospace; font-size: 1.2rem;">ED</div>
                        <small style="color: var(--text-muted);">Output</small>
                    </div>
                </div>
            `
        },
        'subbytes-final': {
            title: 'SubBytes - Round Terakhir',
            icon: 'shuffle',
            color: '#00d4ff',
            description: 'Pada round terakhir (round 14), SubBytes tetap dilakukan sama seperti round lainnya.',
            analogy: '🔐 <strong>Analogi:</strong> Seperti mengunci pintu terakhir dengan kode yang sama kuatnya.',
            details: [
                'Sama persis dengan SubBytes pada round 1-13',
                'Memberikan lapisan konfusi terakhir sebelum output',
                'Setiap byte tetap diganti berdasarkan S-Box'
            ],
            formula: 'Output[i,j] = S-Box[Input[i,j]]'
        },
        'shiftrows': {
            title: 'ShiftRows - Pergeseran Baris',
            icon: 'move-horizontal',
            color: '#7c3aed',
            description: 'ShiftRows menggeser setiap baris state matrix ke kiri secara siklis dengan jumlah berbeda.',
            analogy: '↔️ <strong>Analogi:</strong> Seperti menggeser kartu di setiap baris dengan jumlah berbeda - baris pertama tidak digeser, baris kedua digeser 1 posisi, dan seterusnya.',
            details: [
                'Baris 0: Tidak digeser (0 posisi)',
                'Baris 1: Digeser 1 posisi ke kiri',
                'Baris 2: Digeser 2 posisi ke kiri',
                'Baris 3: Digeser 3 posisi ke kiri',
                'Operasi ini menyebarkan byte dari satu kolom ke kolom lain (diffusion)'
            ],
            formula: 'Row[r] = RotateLeft(Row[r], r)',
            example: `
                <div style="display: flex; gap: 30px; justify-content: center; margin-top: 15px; flex-wrap: wrap;">
                    <div style="text-align: center;">
                        <small style="color: var(--text-muted);">Before</small>
                        <div style="display: grid; grid-template-columns: repeat(4, 30px); gap: 4px; margin-top: 8px;">
                            <div style="background: var(--primary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">00</div>
                            <div style="background: var(--primary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">04</div>
                            <div style="background: var(--primary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">08</div>
                            <div style="background: var(--primary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">0C</div>
                            <div style="background: var(--secondary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">01</div>
                            <div style="background: var(--secondary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">05</div>
                            <div style="background: var(--secondary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">09</div>
                            <div style="background: var(--secondary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">0D</div>
                            <div style="background: var(--success); padding: 5px; border-radius: 4px; font-size: 0.7rem;">02</div>
                            <div style="background: var(--success); padding: 5px; border-radius: 4px; font-size: 0.7rem;">06</div>
                            <div style="background: var(--success); padding: 5px; border-radius: 4px; font-size: 0.7rem;">0A</div>
                            <div style="background: var(--success); padding: 5px; border-radius: 4px; font-size: 0.7rem;">0E</div>
                            <div style="background: var(--warning); padding: 5px; border-radius: 4px; font-size: 0.7rem;">03</div>
                            <div style="background: var(--warning); padding: 5px; border-radius: 4px; font-size: 0.7rem;">07</div>
                            <div style="background: var(--warning); padding: 5px; border-radius: 4px; font-size: 0.7rem;">0B</div>
                            <div style="background: var(--warning); padding: 5px; border-radius: 4px; font-size: 0.7rem;">0F</div>
                        </div>
                    </div>
                    <div style="font-size: 2rem; color: var(--secondary); align-self: center;">→</div>
                    <div style="text-align: center;">
                        <small style="color: var(--text-muted);">After</small>
                        <div style="display: grid; grid-template-columns: repeat(4, 30px); gap: 4px; margin-top: 8px;">
                            <div style="background: var(--primary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">00</div>
                            <div style="background: var(--primary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">04</div>
                            <div style="background: var(--primary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">08</div>
                            <div style="background: var(--primary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">0C</div>
                            <div style="background: var(--secondary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">05</div>
                            <div style="background: var(--secondary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">09</div>
                            <div style="background: var(--secondary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">0D</div>
                            <div style="background: var(--secondary); padding: 5px; border-radius: 4px; font-size: 0.7rem;">01</div>
                            <div style="background: var(--success); padding: 5px; border-radius: 4px; font-size: 0.7rem;">0A</div>
                            <div style="background: var(--success); padding: 5px; border-radius: 4px; font-size: 0.7rem;">0E</div>
                            <div style="background: var(--success); padding: 5px; border-radius: 4px; font-size: 0.7rem;">02</div>
                            <div style="background: var(--success); padding: 5px; border-radius: 4px; font-size: 0.7rem;">06</div>
                            <div style="background: var(--warning); padding: 5px; border-radius: 4px; font-size: 0.7rem;">0F</div>
                            <div style="background: var(--warning); padding: 5px; border-radius: 4px; font-size: 0.7rem;">03</div>
                            <div style="background: var(--warning); padding: 5px; border-radius: 4px; font-size: 0.7rem;">07</div>
                            <div style="background: var(--warning); padding: 5px; border-radius: 4px; font-size: 0.7rem;">0B</div>
                        </div>
                    </div>
                </div>
            `
        },
        'shiftrows-final': {
            title: 'ShiftRows - Round Terakhir',
            icon: 'move-horizontal',
            color: '#7c3aed',
            description: 'Pada round terakhir, ShiftRows tetap dilakukan untuk menjaga keamanan.',
            analogy: '↔️ <strong>Analogi:</strong> Pengacakan posisi terakhir sebelum hasil akhir.',
            details: [
                'Sama dengan ShiftRows pada round sebelumnya',
                'Baris digeser 0, 1, 2, dan 3 posisi',
                'Memastikan setiap byte mempengaruhi seluruh output'
            ],
            formula: 'Row[r] = RotateLeft(Row[r], r)'
        },
        'mixcolumns': {
            title: 'MixColumns - Pencampuran Kolom',
            icon: 'blend',
            color: '#10b981',
            description: 'MixColumns mencampur setiap kolom state dengan operasi perkalian matriks di Galois Field (2^8).',
            analogy: '🎨 <strong>Analogi:</strong> Seperti mencampur warna - mengambil 4 warna dalam satu kolom dan mencampur mereka dengan resep tertentu untuk menghasilkan 4 warna baru yang saling bergantung.',
            details: [
                'Setiap kolom diperlakukan sebagai polynomial di GF(2^8)',
                'Dikalikan dengan matriks tetap (MDS Matrix)',
                'Operasi ini menyebarkan pengaruh satu byte ke semua byte dalam kolom',
                'TIDAK dilakukan pada round terakhir (round 14)',
                'Memberikan "diffusion" - perubahan 1 byte input mempengaruhi banyak byte output'
            ],
            formula: `
                <div style="font-family: monospace; background: rgba(0,0,0,0.3); padding: 15px; border-radius: 8px; margin-top: 10px;">
                    [02 03 01 01]   [a0]   [b0]<br>
                    [01 02 03 01] × [a1] = [b1]<br>
                    [01 01 02 03]   [a2]   [b2]<br>
                    [03 01 01 02]   [a3]   [b3]
                </div>
            `,
            note: '⚠️ <strong>Catatan:</strong> MixColumns TIDAK dilakukan pada round terakhir (round 14) untuk memungkinkan dekripsi yang simetris.'
        },
        'addroundkey': {
            title: 'AddRoundKey - Penambahan Kunci',
            icon: 'key',
            color: '#f59e0b',
            description: 'AddRoundKey melakukan operasi XOR antara state dengan round key yang sesuai.',
            analogy: '🔑 <strong>Analogi:</strong> Seperti menggabungkan dua gambar transparansi - gambar asli dan gambar kunci - untuk menghasilkan gambar baru yang berbeda.',
            details: [
                'Setiap byte state di-XOR dengan byte dari round key',
                'Round key dihasilkan dari Key Schedule (ekspansi kunci)',
                'Operasi XOR bersifat reversible (dapat dibalik)',
                'Ini adalah satu-satunya operasi yang melibatkan kunci',
                'Dilakukan di setiap round (termasuk initial dan final)'
            ],
            formula: 'State[i,j] = State[i,j] ⊕ RoundKey[i,j]',
            example: `
                <div style="display: flex; gap: 15px; justify-content: center; align-items: center; margin-top: 15px; flex-wrap: wrap;">
                    <div style="text-align: center;">
                        <div style="background: rgba(0,212,255,0.2); padding: 10px 20px; border-radius: 8px; font-family: monospace;">State: 5A</div>
                    </div>
                    <div style="font-size: 1.5rem; color: var(--warning);">⊕</div>
                    <div style="text-align: center;">
                        <div style="background: rgba(245,158,11,0.2); padding: 10px 20px; border-radius: 8px; font-family: monospace;">Key: 3C</div>
                    </div>
                    <div style="font-size: 1.5rem; color: var(--success);">=</div>
                    <div style="text-align: center;">
                        <div style="background: rgba(16,185,129,0.2); padding: 10px 20px; border-radius: 8px; font-family: monospace;">Result: 66</div>
                    </div>
                </div>
            `
        },
        'addroundkey-initial': {
            title: 'AddRoundKey - Initial Round',
            icon: 'key',
            color: '#f59e0b',
            description: 'Pada initial round, plaintext langsung di-XOR dengan kunci awal (Round Key 0) sebelum masuk ke putaran utama.',
            analogy: '🚪 <strong>Analogi:</strong> Seperti memasang gembok pertama pada pintu sebelum menambahkan lapisan keamanan lainnya.',
            details: [
                'Ini adalah langkah pertama dalam enkripsi AES',
                'Plaintext di-XOR dengan Round Key 0 (kunci asli)',
                'Tidak ada SubBytes, ShiftRows, atau MixColumns di tahap ini',
                'Memberikan perlindungan awal bahkan jika hanya 1 round yang diselesaikan'
            ],
            formula: 'State = Plaintext ⊕ RoundKey[0]'
        },
        'addroundkey-final': {
            title: 'AddRoundKey - Final Round',
            icon: 'key',
            color: '#f59e0b',
            description: 'Pada round terakhir, AddRoundKey adalah operasi penutup yang menghasilkan ciphertext final.',
            analogy: '🔒 <strong>Analogi:</strong> Seperti mengunci pintu terakhir - hasil XOR ini adalah ciphertext yang siap dikirim.',
            details: [
                'Menggunakan Round Key terakhir (Round Key 14 untuk AES-256)',
                'Hasil dari operasi ini adalah ciphertext final',
                'Sama pentingnya dengan AddRoundKey pada round lainnya'
            ],
            formula: 'Ciphertext = State ⊕ RoundKey[14]'
        }
    };

    function showStepDetail(element) {
        const stepType = element.dataset.step;
        const detail = stepDetails[stepType];
        
        if (!detail) return;
        
        const modal = document.getElementById('stepDetailModal');
        const content = document.getElementById('stepDetailContent');
        
        let html = `
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <div style="width: 60px; height: 60px; background: ${detail.color}; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <i data-lucide="${detail.icon}" style="width: 30px; height: 30px; color: white;"></i>
                </div>
                <h2 style="color: ${detail.color}; margin-bottom: 0.5rem;">${detail.title}</h2>
            </div>
            
            <p style="font-size: 1rem; line-height: 1.7; margin-bottom: 1.5rem;">${detail.description}</p>
            
            <div style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <p style="margin-bottom: 0;">${detail.analogy}</p>
            </div>
            
            <h4 style="color: var(--text-primary); margin-bottom: 1rem;">📋 Detail Operasi:</h4>
            <ul style="color: var(--text-secondary); margin-bottom: 1.5rem; padding-left: 1.5rem;">
                ${detail.details.map(d => `<li style="margin-bottom: 0.5rem;">${d}</li>`).join('')}
            </ul>
        `;
        
        if (detail.formula) {
            html += `
                <h4 style="color: var(--text-primary); margin-bottom: 0.5rem;">📐 Formula:</h4>
                <div style="background: rgba(0,0,0,0.3); padding: 1rem; border-radius: 8px; font-family: 'JetBrains Mono', monospace; color: var(--primary); margin-bottom: 1.5rem;">
                    ${detail.formula}
                </div>
            `;
        }
        
        if (detail.example) {
            html += `
                <h4 style="color: var(--text-primary); margin-bottom: 0.5rem;">💡 Contoh:</h4>
                ${detail.example}
            `;
        }
        
        if (detail.note) {
            html += `
                <div style="background: rgba(245,158,11,0.1); border: 1px solid rgba(245,158,11,0.3); padding: 1rem; border-radius: 8px; margin-top: 1.5rem;">
                    <p style="margin-bottom: 0; color: var(--warning);">${detail.note}</p>
                </div>
            `;
        }
        
        content.innerHTML = html;
        modal.style.display = 'flex';
        lucide.createIcons();
        
        // Animate step
        element.style.transform = 'translateZ(50px) scale(1.1)';
        setTimeout(() => {
            element.style.transform = '';
        }, 300);
    }

    function closeStepDetail() {
        document.getElementById('stepDetailModal').style.display = 'none';
    }

    // Close modal on outside click
    document.getElementById('stepDetailModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeStepDetail();
        }
    });

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeStepDetail();
        }
    });
</script>
@endsection
