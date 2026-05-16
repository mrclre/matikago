@extends('Components.Navbar')

@section('title', 'Detail Materi')

@push('styles')
<style>
    :root {
      --gold:    #FFD700;
      --gold-dk: #B8860B;
      --sky:     #00C6FF;
      --purple:  #7B2FBE;
      --green:   #00E676;
      --red:     #FF1744;
      --navy:    #060B1A;
      --pink:    #FF6EB4;
      --yellow:  #FFE44D;
    }

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html, body { width: 100%; overflow-x: hidden; }

    body {
      font-family: 'Fredoka One', cursive;
      background: var(--navy);
      min-height: 100vh;
      user-select: none;
    }

    /* ══ BACKGROUND ══ */
    #bg-canvas {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
    }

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

    .ground-glow {
      position: fixed;
      bottom: 0; left: 0; right: 0;
      height: 200px;
      background: linear-gradient(to top, rgba(0,180,255,0.06) 0%, transparent 100%);
      pointer-events: none;
      z-index: 0;
    }

    /* ══ FLOATING MATH SYMBOLS ══ */
    .floater {
      position: fixed;
      font-family: 'Fredoka One', cursive;
      color: rgba(255,255,255,0.05);
      pointer-events: none;
      z-index: 1;
      animation: floatDrift linear infinite;
    }
    .f1  { font-size: 5rem;  top:8%;   left:4%;   animation-duration:9s;  animation-delay:0s; }
    .f2  { font-size: 3rem;  top:20%;  right:6%;  animation-duration:11s; animation-delay:2s; }
    .f3  { font-size: 6rem;  bottom:12%;left:7%;  animation-duration:13s; animation-delay:1s; }
    .f4  { font-size: 4rem;  bottom:25%;right:5%; animation-duration:10s; animation-delay:3s; }
    .f5  { font-size: 3.5rem;top:50%;  left:2%;   animation-duration:12s; animation-delay:1.5s; }
    .f6  { font-size: 4.5rem;top:60%;  right:3%;  animation-duration:8s;  animation-delay:0.5s; }

    @keyframes floatDrift {
      0%   { transform: translateY(0px)   rotate(-8deg); }
      25%  { transform: translateY(-18px) rotate(4deg); }
      50%  { transform: translateY(-8px)  rotate(10deg); }
      75%  { transform: translateY(-24px) rotate(-4deg); }
      100% { transform: translateY(0px)   rotate(-8deg); }
    }

    /* ══ BACK BUTTON ══ */
    .back-btn {
      position: fixed;
      top: 80px; left: 8%;
      transform: translateX(-50%);
      z-index: 20;
      font-family: 'Fredoka One', cursive;
      font-size: 0.9rem;
      color: rgba(255,255,255,0.5);
      background: rgba(255,255,255,0.06);
      border: 1.5px solid rgba(255,255,255,0.12);
      border-radius: 50px;
      padding: 8px 22px;
      cursor: pointer;
      letter-spacing: 1px;
      text-decoration: none;
      transition: all 0.2s;
      display: flex; align-items: center; gap: 6px;
    }
    .back-btn:hover { background: rgba(255,255,255,0.12); color: #fff; }

    .next-btn {
        position: fixed;
        bottom: 20px; right: -50px;
        transform: translateX(-50%);
        z-index: 20;
        font-family: 'Fredoka One', cursive;
        font-size: 0.9rem;
        color: rgba(255,255,255,0.5);
        background: rgba(255,255,255,0.06);
        border: 1.5px solid rgba(255,255,255,0.12);
        border-radius: 50px;
        padding: 8px 22px;
        cursor: pointer;
        letter-spacing: 1px;
        text-decoration: none;
        transition: all 0.2s;
        display: flex; align-items: center; gap: 6px;
    }
    .next-btn:hover { background: rgba(255,255,255,0.12); color: #fff; }

    /* ══ MAIN CONTENT ══ */
    .detail-wrap {
      position: relative;
      z-index: 10;
      max-width: 1100px;
      margin: 0 auto;
      padding: 100px 20px 60px;
      animation: wrapIn 0.8s cubic-bezier(.22,1,.36,1) both;
    }
    @keyframes wrapIn { from{opacity:0;transform:translateY(40px);} to{opacity:1;transform:translateY(0);} }

    /* ══ TITLE SECTION ══ */
    .title-section {
      text-align: center;
      margin-bottom: 50px;
      animation: dropIn 0.9s cubic-bezier(.22,1,.36,1) 0.1s both;
    }
    @keyframes dropIn { from{opacity:0;transform:translateY(-20px) scale(0.95);} to{opacity:1;transform:translateY(0) scale(1);} }

    .materi-title {
      font-size: clamp(2rem, 5vw, 3.5rem);
      color: var(--gold);
      text-shadow:
        0 0 20px rgba(255,215,0,0.7),
        0 0 40px rgba(255,215,0,0.3),
        0 3px 0 #7a5200,
        0 5px 0 #4a3000;
      letter-spacing: 2px;
      margin-bottom: 10px;
      position: relative;
      display: inline-block;
    }

    /* Decorative sparkles around title */
    .title-sparkle {
      position: absolute;
      font-size: 1.5rem;
      animation: sparklePop 2.4s ease-in-out infinite;
    }
    .title-sparkle:nth-child(1) { top: -10px;  left: -30px;  animation-delay: 0s; }
    .title-sparkle:nth-child(2) { top: -10px;  right: -30px; animation-delay: 0.8s; }
    .title-sparkle:nth-child(3) { bottom: -10px; left: 50%;   animation-delay: 1.6s; transform: translateX(-50%); }
    @keyframes sparklePop {
      0%,100% { opacity:0; transform: scale(0.5) translateY(0); }
      40%,60% { opacity:1; transform: scale(1.1) translateY(-8px); }
    }

    .materi-subtitle {
      color: rgba(255,255,255,0.4);
      font-family: 'Nunito', sans-serif;
      font-size: 0.9rem;
      font-weight: 700;
      letter-spacing: 0.2em;
      text-transform: uppercase;
    }

    /* ══ CONTENT CARD ══ */
    .content-card {
      background: rgba(0,0,0,0.4);
      border-radius: 24px;
      border: 2px solid rgba(255,215,0,0.2);
      padding: 40px;
      backdrop-filter: blur(10px);
      box-shadow: 
        0 8px 32px rgba(0,0,0,0.4),
        inset 0 1px 0 rgba(255,255,255,0.05);
      animation: cardIn 0.9s cubic-bezier(.22,1,.36,1) 0.2s both;
      position: relative;
      overflow: hidden;
    }
    @keyframes cardIn { from{opacity:0;transform:translateY(30px);} to{opacity:1;transform:translateY(0);} }

    /* Shine effect on card */
    .content-card::before {
      content: '';
      position: absolute;
      top: 0; left: -100%;
      width: 50%; height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.05), transparent);
      animation: cardShine 8s ease-in-out infinite;
      z-index: 1;
    }
    @keyframes cardShine {
      0%, 100% { left: -100%; }
      50% { left: 150%; }
    }

    /* ══ IMAGE SECTION ══ */
    .image-platform {
      position: relative;
      width: 20%;
      max-width: 700px;
      margin: 0 auto 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 2;
    }

    .image-island {
      position: relative;
      width: 100%;
      padding: 20px;
      background: linear-gradient(160deg, #1a6b3c 0%, #0d4226 60%, #071f12 100%);
      border-radius: 30px;
      box-shadow: 
        0 12px 40px rgba(0,230,118,0.3),
        inset 0 2px 0 rgba(255,255,255,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .image-island:hover {
      transform: translateY(-8px);
      box-shadow: 
        0 20px 50px rgba(0,230,118,0.45),
        inset 0 2px 0 rgba(255,255,255,0.15);
    }

    /* Ring pulse effect */
    .image-island::after {
      content: '';
      position: absolute;
      inset: -4px;
      border-radius: inherit;
      border: 2px solid var(--green);
      opacity: 0;
      animation: ringPulse 2.6s ease-out infinite 0.3s;
      pointer-events: none;
    }
    @keyframes ringPulse {
      0%   { opacity: 0.7; transform: scale(0.97); }
      100% { opacity: 0;   transform: scale(1.07); }
    }

    .image-shadow {
      position: absolute;
      bottom: -20px;
      left: 50%;
      transform: translateX(-50%);
      width: 80%;
      height: 30px;
      background: rgba(0,0,0,0.3);
      border-radius: 50%;
      filter: blur(15px);
      z-index: -1;
    }

    .materi-image {
      width: 100%;
      height: auto;
      border-radius: 20px;
      border: 2px solid rgba(0,230,118,0.2);
      display: block;
      position: relative;
      z-index: 2;
      cursor: zoom-in;
      transition: transform 0.3s ease;
    }

    .materi-image:hover {
      transform: scale(1.02);
    }

    /* Image decorations */
    .image-deco {
      position: absolute;
      font-size: 2rem;
      animation: iconBob 3s ease-in-out infinite;
      filter: drop-shadow(0 4px 8px rgba(0,0,0,0.4));
    }
    .image-deco:nth-child(1) { top: -15px;  left: -15px;  animation-delay: 0s; }
    .image-deco:nth-child(2) { top: -15px;  right: -15px; animation-delay: 1s; }
    .image-deco:nth-child(3) { bottom: -15px; left: 50%; transform: translateX(-50%); animation-delay: 2s; }
    @keyframes iconBob {
      0%,100% { transform: translateY(0); }
      50%      { transform: translateY(-8px); }
    }

    /* ══ DESCRIPTION SECTION ══ */
    .description-wrapper {
      position: relative;
      z-index: 2;
    }

    .description-header {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 20px;
    }

    .description-icon {
      font-size: 1.8rem;
      animation: iconBob 3s ease-in-out infinite;
    }

    .description-label {
      font-size: 1.5rem;
      color: var(--sky);
      text-shadow: 0 0 16px rgba(0,198,255,0.5);
      letter-spacing: 1px;
    }

    .description-content {
      background: rgba(0,0,0,0.3);
      border-radius: 20px;
      border: 1.5px solid rgba(0,198,255,0.2);
      padding: 30px;
      color: rgba(255,255,255,0.85);
      font-family: 'Nunito', sans-serif;
      font-size: 1.1rem;
      font-weight: 600;
      line-height: 1.8;
      box-shadow: 
        0 4px 20px rgba(0,198,255,0.1),
        inset 0 1px 0 rgba(255,255,255,0.05);
    }

    /* Fancy first letter */
    .description-content::first-letter {
      font-size: 3rem;
      float: left;
      line-height: 1;
      margin: 5px 15px 0 0;
      color: var(--sky);
      text-shadow: 0 0 16px rgba(0,198,255,0.6);
      font-family: 'Fredoka One', cursive;
    }

    /* ══ IMAGE ZOOM MODAL ══ */
    .image-zoom-overlay {
      position: fixed;
      inset: 0;
      background: rgba(6, 11, 26, 0.95);
      backdrop-filter: blur(10px);
      z-index: 9999;
      display: none;
      align-items: center;
      justify-content: center;
      cursor: zoom-out;
      animation: overlayFadeIn 0.3s ease;
    }

    .image-zoom-overlay.active {
      display: flex;
    }

    @keyframes overlayFadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    .zoomed-image-wrapper {
      position: relative;
      max-width: 95vw;
      max-height: 95vh;
      animation: zoomIn 0.4s cubic-bezier(.22,1,.36,1);
    }

    @keyframes zoomIn {
      from { 
        opacity: 0;
        transform: scale(0.8);
      }
      to { 
        opacity: 1;
        transform: scale(1);
      }
    }

    .zoomed-image {
      max-width: 100%;
      max-height: 95vh;
      object-fit: contain;
      border-radius: 12px;
      box-shadow: 
        0 0 50px rgba(0,230,118,0.4),
        0 0 100px rgba(0,198,255,0.3);
      border: 3px solid rgba(255,215,0,0.3);
    }

    .zoom-close-btn {
      position: absolute;
      top: 20px;
      right: 20px;
      width: 50px;
      height: 50px;
      background: rgba(255,255,255,0.1);
      border: 2px solid rgba(255,255,255,0.3);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s;
      z-index: 10000;
      font-size: 1.5rem;
      color: rgba(255,255,255,0.7);
    }

    .zoom-close-btn:hover {
      background: rgba(255,255,255,0.2);
      border-color: var(--gold);
      color: var(--gold);
      transform: rotate(90deg) scale(1.1);
      box-shadow: 0 0 20px rgba(255,215,0,0.5);
    }

    .zoom-hint {
      position: absolute;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(0,0,0,0.6);
      padding: 10px 20px;
      border-radius: 50px;
      border: 1px solid rgba(255,215,0,0.3);
      font-family: 'Nunito', sans-serif;
      font-size: 0.85rem;
      color: rgba(255,255,255,0.7);
      backdrop-filter: blur(5px);
      animation: hintPulse 2s ease-in-out infinite;
    }

    @keyframes hintPulse {
      0%, 100% { opacity: 0.6; }
      50% { opacity: 1; }
    }

    /* ══ CORNER BADGES ══ */
    .corner-badge {
      position: absolute;
      padding: 8px 16px;
      border-radius: 50px;
      background: rgba(0,0,0,0.5);
      border: 1.5px solid;
      backdrop-filter: blur(6px);
      font-size: 0.85rem;
      letter-spacing: 1px;
      display: flex;
      align-items: center;
      gap: 6px;
      z-index: 3;
    }

    .badge-top-left {
      top: 20px;
      left: 20px;
      border-color: var(--green);
      color: var(--green);
      text-shadow: 0 0 10px rgba(0,230,118,0.5);
    }

    .badge-top-right {
      top: 20px;
      right: 20px;
      border-color: var(--pink);
      color: var(--pink);
      text-shadow: 0 0 10px rgba(255,110,180,0.5);
    }

    /* ══ FLOATING SPARKLES ══ */
    .card-sparkle {
      position: absolute;
      font-size: 1rem;
      opacity: 0;
      pointer-events: none;
      animation: sparklePop 2.4s ease-in-out infinite;
      z-index: 2;
    }
    .card-sparkle:nth-child(1) { top: 15%;  left: 10%;  animation-delay: 0s; }
    .card-sparkle:nth-child(2) { top: 25%;  right: 15%; animation-delay: 0.8s; }
    .card-sparkle:nth-child(3) { bottom: 20%; left: 15%; animation-delay: 1.6s; }
    .card-sparkle:nth-child(4) { bottom: 30%; right: 10%; animation-delay: 2.4s; }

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

    /* ══ RESPONSIVE ══ */
    @media (max-width: 768px) {
      .detail-wrap {
        padding: 80px 15px 40px;
      }

      .content-card {
        padding: 25px;
      }

      .description-content {
        padding: 20px;
        font-size: 1rem;
      }

      .corner-badge {
        position: static;
        margin-bottom: 15px;
      }

      .badge-top-right {
        margin-left: 10px;
      }
    }
  </style>
@endpush

@section('content')
<!-- Load curtain -->
<div id="curtain"></div>

<!-- Background -->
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

<!-- Back button -->
<a href="{{ route('materi.submateri', $submateri->materi_id) }}" class="back-btn">
  <span>←</span>
  <span>Kembali</span>
</a>

<!-- ══ MAIN CONTENT ══ -->
<div class="detail-wrap">
  
  <!-- Title Section -->
  <div class="title-section">
    <div style="position: relative; display: inline-block;">
      <h1 class="materi-title">{{ $submateri->judul }}</h1>
      <!-- <span class="title-sparkle">✦</span>
      <span class="title-sparkle">✦</span>
      <span class="title-sparkle">✦</span> -->
    </div>
    <div class="materi-subtitle">Apa itu {{ $submateri->judul }}</div>
  </div>

  <!-- Content Card -->
  <div class="content-card">
    
    <!-- Corner Badges -->
    <!-- <div class="corner-badge badge-top-left">
      <span>🌸</span>
      <span>Materi Utama</span>
    </div> -->
    <!-- <div class="corner-badge badge-top-right">
      <span>⭐</span>
    </div> -->

    <!-- Floating Sparkles -->
    <span class="card-sparkle">✦</span>
    <span class="card-sparkle">✦</span>
    <span class="card-sparkle">✦</span>
    <span class="card-sparkle">✦</span>

    <!-- Image Section -->
    @if($submateri->gambar)
    <div class="image-platform">
      <div class="image-island">
        <!-- <span class="image-deco">🌟</span>
        <span class="image-deco">✨</span> -->
        <!-- <span class="image-deco">💫</span> -->
        <img src="{{ asset('storage/'.$submateri->gambar) }}" 
             alt="{{ $submateri->judul }}" 
             class="materi-image">
      </div>
      <div class="image-shadow"></div>
    </div>
    @endif

    <!-- Description Section -->
    <div class="description-wrapper">
      <div class="description-header">
        <span class="description-icon">📖</span>
        <span class="description-label">Penjelasan</span>
      </div>
      <div class="description-content">
        {{ $submateri->deskripsi }}
      </div>
    </div>

  </div>

</div>

{{-- Tombol main game --}}
@if($pizzaLevel)
    <a href="{{ route('submateri.startGame', $submateri->id) }}" class="next-btn">
        Main Game →
    </a>

@elseif($level)
  <a href="{{ route('submateri.startGame', $submateri->id) }}" class="next-btn">
        Main Game →
    </a>
@endif

{{-- Tombol next sub materi --}}
@if($progress?->is_completed)

    @if($nextSub)
        <a href="{{ route('submateri.detail', $nextSub->id) }}"
           class="next-btn"
           style="bottom:80px;">
            Sub Materi Berikutnya →
        </a>
    @endif

@endif

<!-- ══ IMAGE ZOOM MODAL ══ -->
<div class="image-zoom-overlay" id="imageZoomModal">
  <div class="zoom-close-btn" id="closeZoom">✕</div>
  <div class="zoomed-image-wrapper">
    <img src="" alt="" class="zoomed-image" id="zoomedImage">
  </div>
  <div class="zoom-hint">Klik di mana saja untuk menutup</div>
</div>

@endsection

@section('script')
<script>
  // Lift curtain
  window.addEventListener('load', () => {
    setTimeout(() => document.getElementById('curtain').classList.add('gone'), 100);
  });

  // Star field canvas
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

  // ══ IMAGE ZOOM FUNCTIONALITY ══
  const materiImage = document.querySelector('.materi-image');
  const zoomModal = document.getElementById('imageZoomModal');
  const zoomedImage = document.getElementById('zoomedImage');
  const closeZoomBtn = document.getElementById('closeZoom');

  // Open zoom on image click
  if (materiImage) {
    materiImage.addEventListener('click', function() {
      zoomedImage.src = this.src;
      zoomedImage.alt = this.alt;
      zoomModal.classList.add('active');
      document.body.style.overflow = 'hidden'; // Prevent scrolling
    });
  }

  // Close zoom functions
  function closeZoom() {
    zoomModal.classList.remove('active');
    document.body.style.overflow = ''; // Restore scrolling
  }

  // Close on overlay click
  zoomModal.addEventListener('click', function(e) {
    if (e.target === zoomModal || e.target === closeZoomBtn) {
      closeZoom();
    }
  });

  // Close on ESC key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && zoomModal.classList.contains('active')) {
      closeZoom();
    }
  });

</script>

<!-- 🔊 Background Music (opsional) -->
<audio id="bgAudio" loop>
  <source src="{{ asset('audio/bg-music.mp3') }}" type="audio/mpeg">
</audio>
<script>
  const audio = document.getElementById('bgAudio');
  let audioStarted = false;
  function startAudio() {
    if (!audioStarted) {
      audio.volume = 0;
      audio.play().catch(() => {});
      let vol = 0;
      const fade = setInterval(() => {
        if (vol < 0.5) { vol += 0.05; audio.volume = vol; }
        else clearInterval(fade);
      }, 200);
      audioStarted = true;
    }
  }
  window.addEventListener('click', startAudio);
  window.addEventListener('scroll', startAudio);
  window.addEventListener('touchstart', startAudio);
</script>
@endsection