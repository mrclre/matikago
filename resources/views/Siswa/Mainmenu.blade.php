<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MatikaGo – Main Menu</title>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@700;800;900&display=swap" rel="stylesheet">
  <style>
    :root {
      --gold:    #FFD700;
      --gold-dk: #B8860B;
      --sky:     #00C6FF;
      --purple:  #7B2FBE;
      --green:   #00E676;
      --red:     #FF1744;
      --navy:    #060B1A;
    }

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html, body { width: 100%; height: 100%; overflow: hidden; }

    body {
      font-family: 'Fredoka One', cursive;
      background: var(--navy);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      user-select: none;
      cursor: default;
    }

    /* ══ BACKGROUND ══ */
    #bg-canvas {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
    }

    /* aurora glow layers */
    .aurora {
      position: fixed;
      border-radius: 50%;
      filter: blur(90px);
      opacity: 0.18;
      pointer-events: none;
      z-index: 0;
    }
    .aurora-1 { width: 700px; height: 400px; background: #1a0050; top: -100px; left: -150px; animation: drift1 12s ease-in-out infinite; }
    .aurora-2 { width: 600px; height: 350px; background: #003060; bottom: -80px; right: -120px; animation: drift2 15s ease-in-out infinite; }
    .aurora-3 { width: 400px; height: 300px; background: #002b00; top: 30%; left: 30%; animation: drift3 10s ease-in-out infinite; }

    @keyframes drift1 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(60px,40px) scale(1.1);} }
    @keyframes drift2 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(-50px,-30px) scale(1.08);} }
    @keyframes drift3 { 0%,100%{transform:translate(0,0);} 50%{transform:translate(30px,-50px);} }

    /* ground glow */
    .ground-glow {
      position: fixed;
      bottom: 0; left: 0; right: 0;
      height: 200px;
      background: linear-gradient(to top, rgba(0,180,255,0.06) 0%, transparent 100%);
      pointer-events: none;
      z-index: 0;
    }

    /* ══ MAIN WRAPPER ══ */
    .menu-wrap {
      position: relative;
      z-index: 10;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0;
      animation: wrapIn 0.8s cubic-bezier(.22,1,.36,1) both;
    }
    @keyframes wrapIn { from{opacity:0;transform:translateY(40px);} to{opacity:1;transform:translateY(0);} }

    /* ══ LOGO AREA ══ */
    .logo-area {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 48px;
      animation: dropIn 0.9s cubic-bezier(.22,1,.36,1) 0.1s both;
    }
    @keyframes dropIn { from{opacity:0;transform:translateY(-30px) scale(0.9);} to{opacity:1;transform:translateY(0) scale(1);} }

    .logo-img { width: 100px; filter: drop-shadow(0 0 16px rgba(255,215,0,0.6)); margin-bottom: 8px; }

    .game-title {
      font-size: clamp(3.2rem, 8vw, 5.5rem);
      line-height: 1;
      color: var(--gold);
      text-shadow:
        0 0 20px rgba(255,215,0,0.8),
        0 0 40px rgba(255,215,0,0.4),
        0 4px 0 #7a5200,
        0 6px 0 #4a3000;
      letter-spacing: 2px;
      position: relative;
    }

    /* shimmer sweep on title */
    .game-title::after {
      content: 'MatikaGo';
      position: absolute;
      inset: 0;
      background: linear-gradient(105deg, transparent 40%, rgba(255,255,255,0.55) 50%, transparent 60%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      background-size: 200% 100%;
      animation: shimmer 3s ease-in-out infinite 1s;
    }
    @keyframes shimmer { 0%,100%{background-position:200% center;} 50%{background-position:-200% center;} }

    .title-sub {
      color: rgba(255,255,255,0.55);
      font-family: 'Nunito', sans-serif;
      font-size: 0.9rem;
      font-weight: 700;
      letter-spacing: 0.25em;
      text-transform: uppercase;
      margin-top: 6px;
    }

    /* star decoration */
    .title-stars {
      display: flex;
      gap: 8px;
      margin-top: 10px;
      animation: starPulse 2s ease-in-out infinite;
    }
    @keyframes starPulse { 0%,100%{opacity:0.6;} 50%{opacity:1;} }
    .star-dot {
      width: 6px; height: 6px;
      border-radius: 50%;
      background: var(--gold);
      box-shadow: 0 0 8px var(--gold);
    }
    .star-dot.big { width: 8px; height: 8px; }

    /* ══ MENU BUTTONS ══ */
    .menu-buttons {
      display: flex;
      flex-direction: column;
      gap: 18px;
      align-items: center;
    }

    .menu-btn {
      position: relative;
      width: 280px;
      padding: 0;
      border: none;
      background: none;
      cursor: pointer;
      text-decoration: none;
      display: block;
      animation: btnSlideIn 0.7s cubic-bezier(.22,1,.36,1) both;
    }
    .menu-btn:nth-child(1) { animation-delay: 0.25s; }
    .menu-btn:nth-child(2) { animation-delay: 0.38s; }
    .menu-btn:nth-child(3) { animation-delay: 0.51s; }

    @keyframes btnSlideIn { from{opacity:0;transform:translateX(-40px);} to{opacity:1;transform:translateX(0);} }

    .btn-inner {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 16px 32px;
      border-radius: 14px;
      font-family: 'Fredoka One', cursive;
      font-size: 1.45rem;
      letter-spacing: 1px;
      color: #fff;
      transition: transform 0.12s, filter 0.12s;
      overflow: hidden;
    }

    /* button press */
    .menu-btn:active .btn-inner { transform: translateY(4px) scale(0.97); }
    .menu-btn:hover .btn-inner  { transform: translateY(-3px); filter: brightness(1.12); }

    /* sweep shine on hover */
    .btn-inner::before {
      content: '';
      position: absolute;
      top: -50%; left: -80%;
      width: 60%; height: 200%;
      background: linear-gradient(105deg, transparent, rgba(255,255,255,0.22), transparent);
      transform: skewX(-20deg);
      transition: left 0.35s;
    }
    .menu-btn:hover .btn-inner::before { left: 130%; }

    /* ── PLAY ── */
    .btn-play .btn-inner {
      background: linear-gradient(135deg, #00C853 0%, #00897B 100%);
      box-shadow:
        0 6px 0 #005229,
        0 10px 24px rgba(0,200,83,0.45),
        inset 0 1px 0 rgba(255,255,255,0.25);
    }
    .btn-play:active .btn-inner { box-shadow: 0 2px 0 #005229, 0 4px 12px rgba(0,200,83,0.4); }
    .btn-play .btn-inner { border: 2px solid rgba(255,255,255,0.2); }

    /* pulse ring on play */
    .btn-play .btn-inner::after {
      content: '';
      position: absolute;
      inset: -4px;
      border-radius: 16px;
      border: 2px solid #00E676;
      opacity: 0;
      animation: ringPulse 2.4s ease-out infinite 0.5s;
    }
    @keyframes ringPulse {
      0%   { opacity: 0.8; transform: scale(0.97); }
      100% { opacity: 0;   transform: scale(1.08); }
    }

    /* ── TUTORIAL ── */
    .btn-tutorial .btn-inner {
      background: linear-gradient(135deg, #1565C0 0%, #0D47A1 100%);
      box-shadow:
        0 6px 0 #0a2e6e,
        0 10px 24px rgba(21,101,192,0.45),
        inset 0 1px 0 rgba(255,255,255,0.2);
      border: 2px solid rgba(255,255,255,0.15);
    }
    .btn-tutorial:active .btn-inner { box-shadow: 0 2px 0 #0a2e6e, 0 4px 12px rgba(21,101,192,0.4); }

    /* ── QUIT ── */
    .btn-quit .btn-inner {
      background: linear-gradient(135deg, #C62828 0%, #8B0000 100%);
      box-shadow:
        0 6px 0 #5a0000,
        0 10px 24px rgba(198,40,40,0.45),
        inset 0 1px 0 rgba(255,255,255,0.15);
      border: 2px solid rgba(255,255,255,0.12);
    }
    .btn-quit:active .btn-inner { box-shadow: 0 2px 0 #5a0000, 0 4px 12px rgba(198,40,40,0.4); }

    /* btn icons */
    .btn-icon { font-size: 1.5rem; flex-shrink: 0; }

    /* btn label */
    .btn-label {
      text-shadow: 0 2px 4px rgba(0,0,0,0.4);
      letter-spacing: 1.5px;
    }

    /* ══ HUD CORNER DECORATIONS ══ */
    .hud-corner {
      position: fixed;
      z-index: 5;
    }

    /* top-left player info */
    .hud-tl {
      top: 20px; left: 20px;
      display: flex; align-items: center; gap: 10px;
    }
    .hud-avatar {
      width: 48px; height: 48px;
      border-radius: 12px;
      background: linear-gradient(135deg, #7B2FBE, #4527A0);
      border: 2px solid rgba(255,215,0,0.5);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.6rem;
      box-shadow: 0 0 12px rgba(123,47,190,0.6);
    }
    .hud-info { }
    .hud-name { font-size: 0.82rem; color: var(--gold); font-family: 'Fredoka One', cursive; }
    .hud-level {
      font-size: 0.72rem;
      color: rgba(255,255,255,0.55);
      font-family: 'Nunito', sans-serif;
      font-weight: 700;
    }
    .hud-xpbar {
      width: 90px; height: 5px;
      background: rgba(255,255,255,0.1);
      border-radius: 3px;
      margin-top: 4px;
      overflow: hidden;
    }
    .hud-xpfill {
      width: 62%;
      height: 100%;
      background: linear-gradient(90deg, #FFD700, #FFA000);
      border-radius: 3px;
      animation: xpGlow 2s ease-in-out infinite;
    }
    @keyframes xpGlow { 0%,100%{box-shadow:none;} 50%{box-shadow:0 0 6px #FFD700;} }

    /* top-right coins/score */
    .hud-tr {
      top: 20px; right: 20px;
      display: flex; gap: 10px;
    }
    .hud-badge {
      background: rgba(0,0,0,0.45);
      border: 1.5px solid rgba(255,215,0,0.3);
      border-radius: 50px;
      padding: 6px 14px;
      display: flex; align-items: center; gap: 6px;
      backdrop-filter: blur(6px);
    }
    .hud-badge-icon { font-size: 1rem; }
    .hud-badge-val {
      font-size: 0.88rem;
      color: var(--gold);
      font-family: 'Fredoka One', cursive;
    }

    /* bottom center version */
    .hud-bc {
      bottom: 10px; left: 50%;
      transform: translateX(-50%);
      font-family: 'Nunito', sans-serif;
      font-size: 0.72rem;
      font-weight: 700;
      color: rgba(255,255,255,0.2);
      letter-spacing: 0.2em;
      text-transform: uppercase;
    }

    /* ══ FLOATING MATH SYMBOLS ══ */
    .floater {
      position: fixed;
      font-family: 'Fredoka One', cursive;
      color: rgba(255,255,255,0.06);
      pointer-events: none;
      z-index: 1;
      animation: floatDrift linear infinite;
    }
    .f1  { font-size: 5rem;  top:8%;  left:4%;  animation-duration:9s;  animation-delay:0s; }
    .f2  { font-size: 3rem;  top:20%; right:6%; animation-duration:11s; animation-delay:2s; }
    .f3  { font-size: 6rem;  bottom:12%;left:7%;animation-duration:13s; animation-delay:1s; }
    .f4  { font-size: 4rem;  bottom:25%;right:5%;animation-duration:10s;animation-delay:3s; }
    .f5  { font-size: 3.5rem;top:50%; left:2%; animation-duration:12s; animation-delay:1.5s;}
    .f6  { font-size: 4.5rem;top:60%; right:3%;animation-duration:8s;  animation-delay:0.5s;}
    .f7  { font-size: 2.8rem;top:35%; left:14%;animation-duration:14s; animation-delay:4s; }
    .f8  { font-size: 3.2rem;bottom:40%;right:15%;animation-duration:11s;animation-delay:2.5s;}

    @keyframes floatDrift {
      0%   { transform: translateY(0px)   rotate(-8deg); }
      25%  { transform: translateY(-18px) rotate(4deg); }
      50%  { transform: translateY(-8px)  rotate(10deg); }
      75%  { transform: translateY(-24px) rotate(-4deg); }
      100% { transform: translateY(0px)   rotate(-8deg); }
    }

    /* ══ MODAL TUTORIAL ══ */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.75);
      backdrop-filter: blur(6px);
      z-index: 50;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.25s;
    }
    .modal-overlay.open { opacity: 1; pointer-events: all; }

    .modal-box {
      background: #0D1B3E;
      border: 2px solid rgba(0,198,255,0.35);
      border-radius: 24px;
      padding: 40px 36px;
      max-width: 420px;
      width: 90%;
      box-shadow: 0 0 60px rgba(0,198,255,0.2), 0 20px 60px rgba(0,0,0,0.6);
      transform: scale(0.9);
      transition: transform 0.25s cubic-bezier(.22,1,.36,1);
      text-align: center;
    }
    .modal-overlay.open .modal-box { transform: scale(1); }

    .modal-title {
      font-family: 'Fredoka One', cursive;
      font-size: 1.8rem;
      color: var(--sky);
      text-shadow: 0 0 16px rgba(0,198,255,0.6);
      margin-bottom: 20px;
    }

    .modal-steps {
      list-style: none;
      text-align: left;
      display: flex;
      flex-direction: column;
      gap: 14px;
      margin-bottom: 28px;
    }
    .modal-steps li {
      display: flex;
      gap: 12px;
      align-items: flex-start;
      font-family: 'Nunito', sans-serif;
      font-weight: 700;
      font-size: 0.9rem;
      color: rgba(255,255,255,0.75);
      line-height: 1.5;
    }
    .step-badge {
      flex-shrink: 0;
      width: 28px; height: 28px;
      border-radius: 8px;
      background: rgba(0,198,255,0.15);
      border: 1.5px solid rgba(0,198,255,0.3);
      display: flex; align-items: center; justify-content: center;
      font-family: 'Fredoka One', cursive;
      font-size: 0.85rem;
      color: var(--sky);
    }

    .modal-close {
      font-family: 'Fredoka One', cursive;
      font-size: 1rem;
      color: rgba(255,255,255,0.5);
      background: rgba(255,255,255,0.06);
      border: 1.5px solid rgba(255,255,255,0.12);
      border-radius: 50px;
      padding: 10px 30px;
      cursor: pointer;
      letter-spacing: 1px;
      transition: all 0.2s;
    }
    .modal-close:hover { background: rgba(255,255,255,0.12); color: #fff; }

    /* ══ CONFIRM MODAL ══ */
    .confirm-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.75);
      backdrop-filter: blur(6px);
      z-index: 60;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.2s;
    }
    .confirm-overlay.open { opacity: 1; pointer-events: all; }

    .confirm-box {
      background: #1A0A0A;
      border: 2px solid rgba(255,50,50,0.4);
      border-radius: 24px;
      padding: 36px 32px;
      max-width: 360px;
      width: 90%;
      text-align: center;
      box-shadow: 0 0 50px rgba(255,50,50,0.2), 0 20px 60px rgba(0,0,0,0.7);
      transform: scale(0.9);
      transition: transform 0.22s cubic-bezier(.22,1,.36,1);
    }
    .confirm-overlay.open .confirm-box { transform: scale(1); }

    .confirm-icon { font-size: 3rem; margin-bottom: 12px; display: block; }
    .confirm-title {
      font-family: 'Fredoka One', cursive;
      font-size: 1.5rem;
      color: #FF5555;
      text-shadow: 0 0 14px rgba(255,50,50,0.5);
      margin-bottom: 8px;
    }
    .confirm-sub {
      font-family: 'Nunito', sans-serif;
      font-size: 0.88rem;
      font-weight: 700;
      color: rgba(255,255,255,0.5);
      margin-bottom: 28px;
    }
    .confirm-btns { display: flex; gap: 12px; justify-content: center; }

    .cbtn {
      font-family: 'Fredoka One', cursive;
      font-size: 1rem;
      padding: 10px 28px;
      border-radius: 50px;
      cursor: pointer;
      border: none;
      transition: transform 0.12s, filter 0.12s;
      letter-spacing: 1px;
    }
    .cbtn:hover { transform: translateY(-2px); filter: brightness(1.1); }
    .cbtn:active { transform: translateY(1px); }
    .cbtn-no  { background: rgba(255,255,255,0.08); color: rgba(255,255,255,0.6); border: 1.5px solid rgba(255,255,255,0.15); }
    .cbtn-yes { background: linear-gradient(135deg,#C62828,#8B0000); color:#fff; box-shadow: 0 4px 0 #5a0000, 0 6px 16px rgba(198,40,40,0.4); }

    /* ══ PAGE LOAD CURTAIN ══ */
    #curtain {
      position: fixed;
      inset: 0;
      background: #060B1A;
      z-index: 999;
      pointer-events: none;
      transition: opacity 0.6s 0.2s;
    }
    #curtain.gone { opacity: 0; }
  </style>
</head>
<body>


  <audio id="click-sound" preload="auto">
      <source src="{{ asset('audio/sfx_click.mp3') }}" type="audio/mpeg">
  </audio>

  <audio id="bg-music" loop preload="auto">
      <source src="{{ asset('audio/bg_music.mp3') }}" type="audio/mpeg">
  </audio>

<!-- Load curtain -->
<div id="curtain"></div>

<!-- Background layers -->
<div class="aurora aurora-1"></div>
<div class="aurora aurora-2"></div>
<div class="aurora aurora-3"></div>
<div class="ground-glow"></div>
<canvas id="bg-canvas"></canvas>

<!-- Floating math symbols -->
<div class="floater f1">π</div>
<div class="floater f2">∑</div>
<div class="floater f3">÷</div>
<div class="floater f4">∞</div>
<div class="floater f5">√</div>
<div class="floater f6">×</div>
<div class="floater f7">∫</div>
<div class="floater f8">%</div>

<!-- HUD: top-left player info -->
<div class="hud-corner hud-tl">
  <div class="hud-avatar">🧙</div>
  <div class="hud-info">
    <div class="hud-name">halo, {{ auth()->user()->name ?? 'Pengguna' }}</div>
    <div class="hud-level">
      Level {{ auth()->user()->level ?? 1 }}
      ·
      {{ auth()->user()->xpKeLevel() }} XP lagi
    </div>
    <div class="hud-xpbar">
      <div 
        class="hud-xpfill" 
        style="width: {{ auth()->user()->progressLevel() }}%">
      </div>
    </div>
  </div>
</div>

<!-- HUD: top-right badges -->
<div class="hud-corner hud-tr">
  <div class="hud-badge">
    <span class="hud-badge-icon">⭐</span>
    <span class="hud-badge-val">
      {{ auth()->user()->xp ?? 0 }} XP
    </span>
  </div>
  <div class="hud-badge">
    <span class="hud-badge-icon">🧩</span>
    <span class="hud-badge-val">
      {{ auth()->user()->koin_user ?? 0 }} 
    </span>
  </div>
</div>

<!-- HUD: version -->
<div class="hud-corner hud-bc">MatikaGo v1.0 · © 2026</div>

<!-- ══ MAIN MENU ══ -->
<div class="menu-wrap">
  <!-- Logo + Title -->
  <div class="logo-area">
    <img src="{{ asset('images/logo/logo-matika.png') }}" alt="MatikaGo" class="logo-img">
    <div class="game-title">MatikaGo</div>
    <div class="title-sub">Petualangan Matematika</div>
    <div class="title-stars">
      <div class="star-dot"></div>
      <div class="star-dot big"></div>
      <div class="star-dot"></div>
      <div class="star-dot big"></div>
      <div class="star-dot"></div>
    </div>
  </div>

  <!-- Buttons -->
  <div class="menu-buttons">

    <!-- PLAY -->
    <a href="/Siswa/lobby" class="menu-btn btn-play">
      <div class="btn-inner">
        <span class="btn-icon">⚔️</span>
        <span class="btn-label">MULAI MAIN</span>
      </div>
    </a>

    <!-- TUTORIAL -->
    <button class="menu-btn btn-tutorial" onclick="openTutorial()">
      <div class="btn-inner">
        <span class="btn-icon">📖</span>
        <span class="btn-label">TUTORIAL</span>
      </div>
    </button>

    <!-- QUIT -->
    <button class="menu-btn btn-quit" onclick="openConfirm()">
      <div class="btn-inner">
        <span class="btn-icon">🚪</span>
        <span class="btn-label">KELUAR</span>
      </div>
    </button>

  </div>
</div>

<!-- ══ TUTORIAL MODAL ══ -->
<div class="modal-overlay" id="tutorialModal">
  <div class="modal-box">
    <div class="modal-title">📖 Cara Bermain</div>
    <ul class="modal-steps">
      <li>
        <div class="step-badge">1</div>
        <span>Pilih <strong>Mulai Main</strong> untuk masuk ke Lobby dan pilih misi matematika yang ingin kamu kerjakan.</span>
      </li>
      <li>
        <div class="step-badge">2</div>
        <span>Selesaikan soal dengan benar untuk mendapatkan <strong>poin bintang ⭐</strong> dan naik level.</span>
      </li>
      <li>
        <div class="step-badge">3</div>
        <span>Kumpulkan <strong>streak 🔥</strong> dengan belajar setiap hari agar skill matematikamu makin tajam!</span>
      </li>
      <li>
        <div class="step-badge">4</div>
        <span>Buka <strong>badge dan reward</strong> istimewa saat berhasil menyelesaikan tantangan spesial.</span>
      </li>
    </ul>
    <button class="modal-close" onclick="closeTutorial()">Mengerti!</button>
  </div>
</div>

<!-- ══ QUIT CONFIRM ══ -->
<div class="confirm-overlay" id="confirmModal">
  <div class="confirm-box">
    <span class="confirm-icon">🚪</span>
    <div class="confirm-title">Mau Keluar?</div>
    <div class="confirm-sub">Progres harian kamu akan tersimpan otomatis.</div>
    <div class="confirm-btns">
      <button class="cbtn cbtn-no" onclick="closeConfirm()">Batal</button>
      <!-- LOGOUT FORM -->
      <form method="POST" action="{{ route('auth.logout') }}" style="display:inline;">
        @csrf
        <button type="submit" class="cbtn cbtn-yes">Logout</button>
      </form>
    </div>
  </div>
</div>

<script>
  // ── Lift curtain
  window.addEventListener('load', () => {
    setTimeout(() => document.getElementById('curtain').classList.add('gone'), 100);
  });

  // ── Star field canvas
  const canvas = document.getElementById('bg-canvas');
  const ctx = canvas.getContext('2d');
  let stars = [];

  function resize() {
    canvas.width  = window.innerWidth;
    canvas.height = window.innerHeight;
  }
  resize();
  window.addEventListener('resize', resize);

  function initStars() {
    stars = [];
    const count = Math.floor((canvas.width * canvas.height) / 5000);
    for (let i = 0; i < count; i++) {
      stars.push({
        x:     Math.random() * canvas.width,
        y:     Math.random() * canvas.height,
        r:     Math.random() * 1.4 + 0.3,
        alpha: Math.random(),
        speed: Math.random() * 0.008 + 0.003,
        phase: Math.random() * Math.PI * 2,
      });
    }
  }
  initStars();
  window.addEventListener('resize', initStars);

  let t = 0;
  function drawStars() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    t += 0.012;
    for (const s of stars) {
      const a = 0.3 + 0.7 * Math.abs(Math.sin(s.phase + t * s.speed * 40));
      ctx.beginPath();
      ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(255,255,255,${a * 0.85})`;
      ctx.fill();
    }
    requestAnimationFrame(drawStars);
  }
  drawStars();

  // ── Modals
  function openTutorial()  { document.getElementById('tutorialModal').classList.add('open'); }
  function closeTutorial() { document.getElementById('tutorialModal').classList.remove('open'); }
  function openConfirm()   { document.getElementById('confirmModal').classList.add('open'); }
  function closeConfirm()  { document.getElementById('confirmModal').classList.remove('open'); }

  // close on overlay click
  document.getElementById('tutorialModal').addEventListener('click', function(e) { if(e.target===this) closeTutorial(); });
  document.getElementById('confirmModal').addEventListener('click',  function(e) { if(e.target===this) closeConfirm(); });

  
/* =========================
   CLICK SOUND
========================= */
document.addEventListener('click', function () {

    const sound =
        document.getElementById('click-sound');

    if (!sound) return;

    sound.volume =
        window._sfxVolume ??
        {{ session('pref_volume', 70) / 100 }};

    sound.currentTime = 0;

    sound.play().catch(() => {});
});
</script>
</body>
</html>