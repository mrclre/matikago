@extends('components.navbar')

@section('title', 'Edit Profil')

    @push('styles')
    <style>
        :root {
        --gold:    #FFD700;
        --gold-dk: #B8860B;
        --sky:     #00C6FF;
        --green:   #00E676;
        --navy:    #060B1A;
        --card-bg: rgba(255,255,255,0.04);
        --border:  rgba(255,255,255,0.09);
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
        font-family: 'Fredoka One', cursive;
        background: var(--navy);
        min-height: 100vh;
        color: #fff;
        overflow-x: hidden;
        }

        /* ══ BACKGROUND ══ */
        #bg-canvas {
        position: fixed; inset: 0;
        z-index: 0; pointer-events: none;
        }

        .aurora {
        position: fixed; border-radius: 50%;
        filter: blur(90px); opacity: 0.16;
        pointer-events: none; z-index: 0;
        }
        .aurora-1 { width:700px; height:400px; background:#1a0050; top:-100px; left:-150px; animation:drift1 12s ease-in-out infinite; }
        .aurora-2 { width:600px; height:350px; background:#003060; bottom:-80px; right:-120px; animation:drift2 15s ease-in-out infinite; }
        .aurora-3 { width:350px; height:280px; background:#002b00; top:35%; left:35%; animation:drift3 10s ease-in-out infinite; }

        @keyframes drift1 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(60px,40px) scale(1.1);} }
        @keyframes drift2 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(-50px,-30px) scale(1.08);} }
        @keyframes drift3 { 0%,100%{transform:translate(0,0);} 50%{transform:translate(30px,-50px);} }

        .floater {
        position: fixed; font-family: 'Fredoka One', cursive;
        color: rgba(255,255,255,0.04); pointer-events: none; z-index: 1;
        animation: floatDrift linear infinite;
        }
        .f1 { font-size:5rem; top:8%;   left:3%;   animation-duration:9s; }
        .f2 { font-size:3rem; top:18%;  right:5%;  animation-duration:11s; animation-delay:2s; }
        .f3 { font-size:6rem; bottom:10%;left:6%;  animation-duration:13s; animation-delay:1s; }
        .f4 { font-size:4rem; bottom:22%;right:4%; animation-duration:10s; animation-delay:3s; }

        @keyframes floatDrift {
        0%   { transform:translateY(0px) rotate(-8deg); }
        25%  { transform:translateY(-18px) rotate(4deg); }
        50%  { transform:translateY(-8px) rotate(10deg); }
        75%  { transform:translateY(-24px) rotate(-4deg); }
        100% { transform:translateY(0px) rotate(-8deg); }
        }

        /* ══ PAGE WRAPPER ══ */
        .page-wrap {
        position: relative; z-index: 10;
        min-height: 100vh;
        padding: 100px 20px 60px;
        display: flex; flex-direction: column;
        align-items: center; gap: 32px;
        animation: pageIn 0.7s cubic-bezier(.22,1,.36,1) both;
        }
        @keyframes pageIn { from{opacity:0;transform:translateY(30px);} to{opacity:1;transform:translateY(0);} }

        /* ══ PAGE TITLE ══ */
        .page-title {
        font-size: clamp(1.8rem, 4vw, 2.4rem);
        color: var(--gold);
        text-shadow:
            0 0 20px rgba(255,215,0,0.7),
            0 0 40px rgba(255,215,0,0.3),
            0 3px 0 #7a5200,
            0 5px 0 #4a3000;
        letter-spacing: 2px;
        text-align: center;
        animation: dropIn 0.8s cubic-bezier(.22,1,.36,1) 0.1s both;
        }
        @keyframes dropIn { from{opacity:0;transform:translateY(-20px) scale(0.95);} to{opacity:1;transform:translateY(0) scale(1);} }

        .page-sub {
        color: rgba(255,255,255,0.35);
        font-family: 'Nunito', sans-serif;
        font-size: 0.8rem; font-weight: 700;
        letter-spacing: 0.25em; text-transform: uppercase;
        text-align: center; margin-top: 4px;
        }

        /* ══ MAIN CARD ══ */
        .profile-card {
        width: 100%; max-width: 560px;
        background: rgba(6, 11, 26, 0.7);
        border: 1.5px solid var(--border);
        border-radius: 24px;
        padding: 36px 32px;
        backdrop-filter: blur(12px);
        box-shadow: 0 0 60px rgba(0,198,255,0.06), 0 20px 60px rgba(0,0,0,0.5);
        animation: cardIn 0.8s cubic-bezier(.22,1,.36,1) 0.15s both;
        }
        @keyframes cardIn { from{opacity:0;transform:translateY(24px) scale(0.98);} to{opacity:1;transform:translateY(0) scale(1);} }

        /* ══ AVATAR SECTION ══ */
        .avatar-section {
        display: flex; flex-direction: column;
        align-items: center; gap: 12px;
        margin-bottom: 32px;
        }

        .avatar-ring {
        position: relative;
        width: 96px; height: 96px;
        }

        /* spinning gold ring */
        .avatar-ring::before {
        content: '';
        position: absolute; inset: -4px;
        border-radius: 50%;
        background: conic-gradient(#FFD700 0%, #FFA000 40%, transparent 40%, transparent 60%, #FFD700 60%, #FFA000 100%);
        animation: spinRing 4s linear infinite;
        }
        @keyframes spinRing { to { transform: rotate(360deg); } }

        .avatar-inner {
        position: absolute; inset: 3px;
        border-radius: 50%;
        background: linear-gradient(135deg, #7B2FBE, #4527A0);
        border: 3px solid var(--navy);
        display: flex; align-items: center; justify-content: center;
        font-size: 2.8rem;
        z-index: 1;
        box-shadow: 0 0 20px rgba(123,47,190,0.5);
        }

        /* upload overlay */
        .avatar-upload {
        position: absolute; inset: 3px;
        border-radius: 50%;
        background: rgba(0,0,0,0.6);
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        gap: 2px; z-index: 2;
        opacity: 0; cursor: pointer;
        transition: opacity 0.2s;
        }
        .avatar-ring:hover .avatar-upload { opacity: 1; }
        .avatar-upload span:first-child { font-size: 1.3rem; }
        .avatar-upload span:last-child {
        font-family: 'Nunito', sans-serif;
        font-size: 0.6rem; font-weight: 800;
        color: var(--gold); letter-spacing: 0.5px;
        }

        .avatar-name {
        font-size: 1.1rem;
        color: rgba(255,255,255,0.85);
        letter-spacing: 0.5px;
        }

        .avatar-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 3px 12px;
        background: rgba(0,230,118,0.1);
        border: 1.5px solid rgba(0,230,118,0.3);
        border-radius: 50px;
        font-family: 'Nunito', sans-serif;
        font-size: 0.72rem; font-weight: 800;
        color: var(--green);
        letter-spacing: 0.3px;
        }

        /* ══ DIVIDER ══ */
        .divider {
        width: 100%; height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255,215,0,0.2), transparent);
        margin-bottom: 28px;
        }

        /* ══ FORM ══ */
        .form-group {
        margin-bottom: 20px;
        animation: fieldIn 0.6s cubic-bezier(.22,1,.36,1) both;
        }
        .form-group:nth-child(1) { animation-delay: 0.2s; }
        .form-group:nth-child(2) { animation-delay: 0.28s; }
        .form-group:nth-child(3) { animation-delay: 0.36s; }
        .form-group:nth-child(4) { animation-delay: 0.44s; }
        .form-group:nth-child(5) { animation-delay: 0.52s; }
        @keyframes fieldIn { from{opacity:0;transform:translateX(-16px);} to{opacity:1;transform:translateX(0);} }

        .form-label {
        display: flex; align-items: center; gap: 7px;
        font-size: 0.82rem;
        color: rgba(255,215,0,0.7);
        letter-spacing: 0.5px;
        margin-bottom: 8px;
        }
        .form-label-icon { font-size: 0.9rem; }

        .form-input {
        width: 100%;
        background: rgba(255,255,255,0.04);
        border: 1.5px solid rgba(255,255,255,0.1);
        border-radius: 12px;
        padding: 13px 16px;
        color: #fff;
        font-family: 'Nunito', sans-serif;
        font-size: 0.92rem;
        font-weight: 700;
        outline: none;
        transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        }
        .form-input::placeholder { color: rgba(255,255,255,0.2); font-weight: 600; }
        .form-input:focus {
        border-color: rgba(255,215,0,0.45);
        background: rgba(255,215,0,0.04);
        box-shadow: 0 0 0 3px rgba(255,215,0,0.08);
        }
        .form-input:disabled {
        opacity: 0.4; cursor: not-allowed;
        }

        /* password toggle wrapper */
        .input-wrap { position: relative; }
        .toggle-pw {
        position: absolute; right: 14px; top: 50%;
        transform: translateY(-50%);
        background: none; border: none;
        color: rgba(255,255,255,0.3);
        cursor: pointer; font-size: 1rem;
        transition: color 0.2s;
        padding: 0;
        }
        .toggle-pw:hover { color: var(--gold); }

        .form-hint {
        margin-top: 5px;
        font-family: 'Nunito', sans-serif;
        font-size: 0.72rem; font-weight: 700;
        color: rgba(255,255,255,0.25);
        padding-left: 2px;
        }

        /* section separator */
        .form-section-title {
        font-size: 0.78rem;
        color: rgba(0,198,255,0.6);
        letter-spacing: 0.3em;
        text-transform: uppercase;
        margin: 28px 0 16px;
        display: flex; align-items: center; gap: 10px;
        }
        .form-section-title::after {
        content: '';
        flex: 1; height: 1px;
        background: linear-gradient(90deg, rgba(0,198,255,0.2), transparent);
        }

        /* ══ BUTTONS ══ */
        .btn-row {
        display: flex; gap: 14px;
        margin-top: 32px;
        animation: fieldIn 0.6s cubic-bezier(.22,1,.36,1) 0.6s both;
        }

        .btn {
        flex: 1; position: relative;
        display: flex; align-items: center; justify-content: center;
        gap: 8px;
        padding: 15px 20px;
        border-radius: 14px;
        font-family: 'Fredoka One', cursive;
        font-size: 1.1rem;
        letter-spacing: 1px;
        cursor: pointer; border: none;
        text-decoration: none;
        transition: transform 0.12s, filter 0.12s;
        overflow: hidden;
        }
        .btn::before {
        content: '';
        position: absolute; top: -50%; left: -80%;
        width: 60%; height: 200%;
        background: linear-gradient(105deg, transparent, rgba(255,255,255,0.18), transparent);
        transform: skewX(-20deg);
        transition: left 0.35s;
        }
        .btn:hover::before { left: 130%; }
        .btn:hover { transform: translateY(-3px); filter: brightness(1.1); }
        .btn:active { transform: translateY(2px); }

        .btn-save {
        color: #fff;
        background: linear-gradient(135deg, #00897B 0%, #00695C 100%);
        box-shadow: 0 5px 0 #003d35, 0 8px 20px rgba(0,150,136,0.4);
        text-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }
        .btn-save:active { box-shadow: 0 2px 0 #003d35, 0 3px 10px rgba(0,150,136,0.3); }

        .btn-cancel {
        color: rgba(255,255,255,0.55);
        background: rgba(255,255,255,0.06);
        border: 1.5px solid rgba(255,255,255,0.12);
        box-shadow: none;
        }
        .btn-cancel:hover { color: #fff; background: rgba(255,255,255,0.1); }

        /* ══ SUCCESS TOAST ══ */
        .toast {
        position: fixed; top: 90px; left: 50%;
        transform: translateX(-50%) translateY(-20px);
        background: rgba(0,137,107,0.9);
        border: 1.5px solid rgba(0,230,118,0.4);
        border-radius: 50px;
        padding: 10px 24px;
        font-family: 'Fredoka One', cursive;
        font-size: 0.9rem; letter-spacing: 0.5px;
        color: #fff;
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 20px rgba(0,150,100,0.4);
        z-index: 100;
        opacity: 0; pointer-events: none;
        transition: opacity 0.3s, transform 0.3s;
        }
        .toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }

        /* ══ CURTAIN ══ */
        #curtain {
        position: fixed; inset: 0;
        background: #060B1A; z-index: 999;
        pointer-events: none;
        transition: opacity 0.5s 0.1s;
        }
        #curtain.gone { opacity: 0; }

        /* responsive */
        @media (max-width: 480px) {
        .profile-card { padding: 28px 20px; }
        .btn-row { flex-direction: column-reverse; }
        }
    </style>
    @endpush

@section('content')
    <div id="curtain"></div>

    <!-- Background -->
    <div class="aurora aurora-1"></div>
    <div class="aurora aurora-2"></div>
    <div class="aurora aurora-3"></div>
    <canvas id="bg-canvas"></canvas>

    <div class="floater f1">π</div>
    <div class="floater f2">∑</div>
    <div class="floater f3">÷</div>
    <div class="floater f4">∞</div>

    <!-- Toast notification -->
    <div class="toast" id="toast">✅ Profil berhasil disimpan!</div>

    <!-- ══ PAGE ══ -->
    <div class="page-wrap">

    <div>
        <div class="page-title">🧙 Edit Profil</div>
        <div class="page-sub">Sesuaikan identitas petualanganmu</div>
    </div>

    <div class="profile-card">

        <!-- Avatar -->
        <div class="avatar-section">
        <div class="avatar-ring">
            <div class="avatar-inner">🧙</div>
            <label for="avatarInput" class="avatar-upload">
            <span>📷</span>
            <span>GANTI</span>
            </label>
            <input type="file" id="avatarInput" accept="image/*" style="display:none">
        </div>
        <div class="avatar-name">{{ auth()->user()->name ?? 'Pengguna' }}</div>
        <div class="avatar-badge">⭐ Level {{ auth()->user()->level ?? 1 }} · Matematikawan</div>
        </div>

        <div class="divider"></div>

        <!-- Form -->
        <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Informasi Dasar -->
        <div class="form-section-title">Informasi Dasar</div>

        <div class="form-group">
            <div class="form-label">
            <span class="form-label-icon">👤</span> Nama Lengkap
            </div>
            <input type="text" name="name" class="form-input"
                placeholder="Masukkan nama kamu…"
                value="{{ old('name', auth()->user()->name) }}">
            @error('name')
            <div class="form-hint" style="color:#FF6B6B;">⚠ {{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <div class="form-label">
            <span class="form-label-icon">📧</span> Email
            </div>
            <input type="email" name="email" class="form-input"
                placeholder="email@kamu.com"
                value="{{ old('email', auth()->user()->email) }}">
            @error('email')
            <div class="form-hint" style="color:#FF6B6B;">⚠ {{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <div class="form-label">
            <span class="form-label-icon">🏫</span> Kelas
            </div>
            <input type="text" name="kelas" class="form-input"
                placeholder="Contoh: 5A"
                value="{{ old('kelas', auth()->user()->kelas ?? '') }}">
        </div>

        <!-- Ganti Password -->
        <div class="form-section-title">Ganti Password</div>

        <div class="form-group">
            <div class="form-label">
            <span class="form-label-icon">🔒</span> Password Baru
            </div>
            <div class="input-wrap">
            <input type="password" name="password" id="pw1" class="form-input"
                    placeholder="Kosongkan jika tidak ingin ganti">
            <button type="button" class="toggle-pw" onclick="togglePw('pw1', this)">👁</button>
            </div>
            @error('password')
            <div class="form-hint" style="color:#FF6B6B;">⚠ {{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <div class="form-label">
            <span class="form-label-icon">🔑</span> Konfirmasi Password
            </div>
            <div class="input-wrap">
            <input type="password" name="password_confirmation" id="pw2" class="form-input"
                    placeholder="Ulangi password baru">
            <button type="button" class="toggle-pw" onclick="togglePw('pw2', this)">👁</button>
            </div>
            <div class="form-hint">Wajib diisi jika mengubah password</div>
        </div>

        <!-- Buttons -->
        <div class="btn-row">
            <a href="{{ url()->previous() }}" class="btn btn-cancel">← Batal</a>
            <button type="submit" class="btn btn-save">💾 Simpan</button>
        </div>

        </form>
    </div>

</div>
@endsection
    @section('script')
        <script>
            // Curtain
            window.addEventListener('load', () => {
                setTimeout(() => document.getElementById('curtain').classList.add('gone'), 100);
            });

            // Starfield
            const canvas = document.getElementById('bg-canvas');
            const ctx = canvas.getContext('2d');
            let stars = [];

            function resize() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
            resize();
            window.addEventListener('resize', resize);

            function initStars() {
                stars = [];
                const n = Math.floor((canvas.width * canvas.height) / 5500);
                for (let i = 0; i < n; i++) {
                stars.push({ x: Math.random()*canvas.width, y: Math.random()*canvas.height,
                    r: Math.random()*1.3+0.3, speed: Math.random()*0.008+0.003, phase: Math.random()*Math.PI*2 });
                }
            }
            initStars();
            window.addEventListener('resize', initStars);

            let t = 0;
            (function draw() {
                ctx.clearRect(0,0,canvas.width,canvas.height);
                t += 0.012;
                for (const s of stars) {
                const a = 0.3 + 0.7*Math.abs(Math.sin(s.phase + t*s.speed*40));
                ctx.beginPath();
                ctx.arc(s.x, s.y, s.r, 0, Math.PI*2);
                ctx.fillStyle = `rgba(255,255,255,${a*0.8})`;
                ctx.fill();
                }
                requestAnimationFrame(draw);
            })();

            // Password toggle
            function togglePw(id, btn) {
                const el = document.getElementById(id);
                const isText = el.type === 'text';
                el.type = isText ? 'password' : 'text';
                btn.style.color = isText ? 'rgba(255,255,255,0.3)' : 'var(--gold)';
            }

            // Show toast if success (from Laravel session)
            @if(session('success'))
                const toast = document.getElementById('toast');
                toast.textContent = '✅ {{ session("success") }}';
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 3500);
            @endif
            
            </script>    
    @endsection