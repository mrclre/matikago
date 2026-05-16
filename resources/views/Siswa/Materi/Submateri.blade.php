@extends('Components.Navbar') 

@section('content')

  <style>
    :root {
      --navbar-h: 1px;
      --gold:       #FFD700;
      --gold-dim:   rgba(255, 215, 0, 0.35);
      --purple:     #7B2FBE;
      --cyan:       #00C6FF;
      --dark:       #020617;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { overflow: hidden; background: var(--dark); }

    /* ════ ROOT ════ */
    #islandRoot {
      width: 100vw;
      height: calc(100vh - var(--navbar-h));
      overflow: hidden;
      position: relative;
      font-family: 'Fredoka One', cursive;
      margin-top: var(--navbar-h);
    }

    /* ════ STAGE SLIDER ════ */
    #stageWrapper   { width: 100%; height: 100%; overflow: hidden; position: relative; }
    #stageContainer {
      display: flex;
      width: 100%;
      height: 100%;
      transition: transform 0.72s cubic-bezier(0.77, 0, 0.18, 1);
    }

    /* ════ SLIDE ════ */
    .stage-slide {
      width: 100%;
      height: 100%;
      flex-shrink: 0;
      position: relative;
      overflow: hidden;
      background: var(--dark);
    }

    /* Nebula overlay */
    .bg-nebula {
      position: absolute;
      inset: 0;
      pointer-events: none;
    }

    /* Canvas stars */
    .star-canvas {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
    }

    /* ════ HEADER ════ */
    .island-header {
      position: absolute;
      top: 0; left: 0; right: 0;
      z-index: 40;
      padding: 14px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      background: linear-gradient(to bottom, rgba(2,6,23,0.88) 0%, transparent 100%);
      pointer-events: none;
    }

    .island-title {
      display: flex;
      align-items: center;
      gap: 10px;
      pointer-events: all;
      flex-shrink: 0;
    }
    .island-emoji { font-size: 1.5rem; }
    .island-title-text {
      font-size: 1.5rem;
      color: var(--gold);
      text-shadow: 0 0 28px rgba(255,215,0,0.55), 0 2px 0 #6a4500;
      letter-spacing: 0.5px;
    }

    .header-center {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      flex: 1;
      pointer-events: none;
    }
    .stage-label {
      font-size: 0.7rem;
      color: rgba(255,255,255,0.4);
      letter-spacing: 2.5px;
      text-transform: uppercase;
    }
    .stage-dots {
      display: flex;
      gap: 8px;
      align-items: center;
      pointer-events: all;
    }
    .stage-dot {
      width: 8px; height: 8px;
      border-radius: 50%;
      background: rgba(255,255,255,0.2);
      border: 1.5px solid rgba(255,255,255,0.2);
      cursor: pointer;
      transition: all 0.35s ease;
    }
    .stage-dot.active {
      background: var(--gold);
      border-color: var(--gold);
      box-shadow: 0 0 12px rgba(255,215,0,0.8);
      width: 26px;
      border-radius: 4px;
    }

    .btn-back {
      display: flex;
      align-items: center;
      gap: 7px;
      background: rgba(13,27,62,0.7);
      border: 1.5px solid rgba(0,198,255,0.25);
      color: rgba(255,255,255,0.8);
      font-family: 'Fredoka One', cursive;
      font-size: 0.88rem;
      padding: 8px 18px;
      border-radius: 50px;
      text-decoration: none;
      backdrop-filter: blur(10px);
      transition: all 0.2s;
      pointer-events: all;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.4);
      flex-shrink: 0;
    }
    .btn-back:hover {
      background: rgba(0,198,255,0.14);
      border-color: rgba(0,198,255,0.55);
      color: #fff;
      transform: translateX(-3px);
    }
    .btn-back-icon { font-size: 0.72rem; transition: transform 0.2s; }
    .btn-back:hover .btn-back-icon { transform: translateX(-2px); }

    /* ════ CONNECTING PATH SVG ════
       FIX: gunakan absolute positioning pixel-based, bukan SVG viewBox none
       agar path tidak ketarik/gepeng */
    .path-svg {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 2;
      overflow: visible;
    }

    .path-trail {
      fill: none;
      stroke-width: 3;
      stroke-linecap: round;
      stroke-dasharray: 8 13;
      animation: dashFlow 2.8s linear infinite;
    }
    .path-trail.state-done   { stroke: rgba(0, 230, 118, 0.65); }
    .path-trail.state-active { stroke: rgba(255, 215,   0, 0.55); }
    .path-trail.state-locked { stroke: rgba(255, 255, 255, 0.12); animation: none; }

    @keyframes dashFlow {
      to { stroke-dashoffset: -42; }
    }

    /* ════ LEVEL NODES ════ */
    .node-wrap {
      position: absolute;
      transform: translate(-50%, -50%);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      z-index: 10;
      opacity: 0;
      animation: nodeEnter 0.55s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }
    .node-wrap:nth-child(2) { animation-delay: 0.08s; }
    .node-wrap:nth-child(3) { animation-delay: 0.16s; }
    .node-wrap:nth-child(4) { animation-delay: 0.24s; }
    .node-wrap:nth-child(5) { animation-delay: 0.32s; }

    @keyframes nodeEnter {
      from { opacity: 0; transform: translate(-50%, -50%) scale(0.5); }
      to   { opacity: 1; transform: translate(-50%, -50%) scale(1);   }
    }

    /* ── Wrapper untuk float agar transform di hover tidak konflik ── */
    .orb-floater {
      animation: floatOrb 4s ease-in-out infinite;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    @keyframes floatOrb {
      0%, 100% { transform: translateY(0);    }
      50%       { transform: translateY(-10px); }
    }

    /* The orb */
    .level-node {
      width: 72px; height: 72px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Fredoka One', cursive;
      font-size: 1.45rem;
      color: #fff;
      cursor: pointer;
      position: relative;
      text-decoration: none;
      transition: transform 0.25s ease, box-shadow 0.25s ease, filter 0.25s ease;

      background: radial-gradient(circle at 35% 30%, #9B4FD8, #2D0E7A);
      box-shadow:
        0 0 0 3px rgba(123,47,190,0.35),
        0 0 22px rgba(123,47,190,0.7),
        0 0 55px rgba(123,47,190,0.3),
        inset 0 1px 4px rgba(255,255,255,0.3);
    }

    .level-node:hover {
      transform: scale(1.18);
      filter: brightness(1.15);
      box-shadow:
        0 0 0 4px rgba(0,198,255,0.5),
        0 0 30px rgba(0,198,255,0.9),
        0 0 70px rgba(0,198,255,0.4),
        inset 0 1px 4px rgba(255,255,255,0.4);
    }
    /* Pause float saat hover */
    .node-wrap:hover .orb-floater {
      animation-play-state: paused;
    }

    /* Ring pulse */
    .level-node::before {
      content: '';
      position: absolute;
      inset: -9px;
      border-radius: 50%;
      border: 2px solid rgba(255,215,0,0.4);
      animation: ringPulse 2.6s ease-out infinite;
      pointer-events: none;
    }
    /* Inner shine */
    .level-node::after {
      content: '';
      position: absolute;
      top: 13%; left: 19%;
      width: 27%; height: 20%;
      background: rgba(255,255,255,0.45);
      border-radius: 50%;
      transform: rotate(-30deg);
      pointer-events: none;
    }

    @keyframes ringPulse {
      0%   { opacity: 0.85; transform: scale(0.9);  }
      100% { opacity: 0;    transform: scale(1.38); }
    }

    /* ── Locked ── */
    /* FIX: tambahkan !important dan matikan semua animasi di orb-floater juga */
    .node-wrap.is-locked .orb-floater {
      animation: none !important;
    }
    .level-node.level-locked {
      background: radial-gradient(circle, #1F2937, #0D1117) !important;
      box-shadow: 0 0 0 2px rgba(75,85,99,0.35), inset 0 1px 2px rgba(255,255,255,0.04) !important;
      opacity: 0.42;
      cursor: not-allowed;
    }
    .level-node.level-locked::before { display: none !important; }
    .level-node.level-locked:hover   {
      transform: none !important;
      filter: none !important;
      box-shadow: 0 0 0 2px rgba(75,85,99,0.4) !important;
    }

    /* ── Done ── */
    .level-node.level-done {
      background: radial-gradient(circle at 35% 30%, #00E676, #045C38);
      box-shadow:
        0 0 0 3px rgba(0,230,118,0.35),
        0 0 22px rgba(0,230,118,0.7),
        0 0 50px rgba(0,230,118,0.3),
        inset 0 1px 4px rgba(255,255,255,0.3);
    }
    .level-node.level-done::before { border-color: rgba(0,230,118,0.45); }

    /* Status badge */
    .badge-icon {
      display: none;
      position: absolute;
      bottom: -3px; right: -3px;
      width: 24px; height: 24px;
      border-radius: 50%;
      align-items: center;
      justify-content: center;
      font-size: 0.65rem;
    }
    .level-node.level-done   .badge-check { display: flex; background: #15803D; border: 2px solid #86EFAC; color: #fff; }
    .level-node.level-locked .badge-lock  { display: flex; background: #374151; border: 2px solid #6B7280; color: #9CA3AF; }

    /* Tooltip */
    .node-tooltip {
      background: rgba(2,6,23,0.92);
      border: 1.5px solid var(--gold-dim);
      color: var(--gold);
      font-family: 'Fredoka One', cursive;
      font-size: 0.8rem;
      padding: 5px 14px;
      border-radius: 50px;
      white-space: nowrap;
      opacity: 0;
      transform: translateY(6px);
      transition: opacity 0.2s, transform 0.2s;
      pointer-events: none;
      backdrop-filter: blur(8px);
      letter-spacing: 0.5px;
      box-shadow: 0 4px 18px rgba(0,0,0,0.5);
    }
    .node-wrap:hover .node-tooltip { opacity: 1; transform: translateY(0); }

    /* Stagger float delay per node */
    .node-wrap:nth-child(2) .orb-floater { animation-delay: 0.7s;  }
    .node-wrap:nth-child(3) .orb-floater { animation-delay: 1.4s;  }
    .node-wrap:nth-child(4) .orb-floater { animation-delay: 2.1s;  }
    .node-wrap:nth-child(5) .orb-floater { animation-delay: 2.8s;  }

    /* ════ STAGE BANNER ════ */
    .stage-banner {
      position: absolute;
      bottom: 72px;
      left: 50%;
      transform: translateX(-50%);
      font-family: 'Fredoka One', cursive;
      font-size: 0.72rem;
      color: rgba(255,255,255,0.22);
      letter-spacing: 4px;
      text-transform: uppercase;
      pointer-events: none;
      user-select: none;
    }

    /* ════ NAV ARROWS ════ */
    .stage-arrow {
      position: absolute;
      bottom: 24px;
      display: flex;
      align-items: center;
      gap: 8px;
      background: rgba(13,27,62,0.78);
      color: var(--gold);
      font-family: 'Fredoka One', cursive;
      font-size: 0.88rem;
      padding: 10px 24px;
      border-radius: 50px;
      cursor: pointer;
      transition: all 0.22s ease;
      backdrop-filter: blur(12px);
      letter-spacing: 0.5px;
      z-index: 30;
      box-shadow: 0 4px 24px rgba(0,0,0,0.45);
      border: 1.5px solid rgba(255,215,0,0.3);
    }
    .stage-arrow:hover {
      background: rgba(255,215,0,0.14);
      border-color: rgba(255,215,0,0.6);
      transform: scale(1.05);
      box-shadow: 0 6px 28px rgba(255,215,0,0.22);
    }
    .stage-arrow.arrow-next { right: 28px; }
    .stage-arrow.arrow-prev {
      left: 28px;
      color: rgba(255,255,255,0.6);
      border-color: rgba(255,255,255,0.15);
    }
    .stage-arrow.arrow-prev:hover {
      color: #fff;
      background: rgba(255,255,255,0.08);
      border-color: rgba(255,255,255,0.35);
      box-shadow: 0 6px 24px rgba(0,0,0,0.3);
    }

    /* ════ FOG TRANSITION ════ */
    #fog {
      position: fixed;
      inset: 0;
      pointer-events: none;
      opacity: 0;
      z-index: 999;
      background: radial-gradient(circle at center, rgba(100,30,170,0.15), rgba(0,0,0,0.97));
      backdrop-filter: blur(14px);
      transition: opacity 0.5s ease;
    }
    #fog.fog-in  { opacity: 1; }
    #fog.fog-out { opacity: 0; }
  </style>
</head>
<body>

<div id="islandRoot">

  <!-- ══════════════ HEADER ══════════════ -->
  <div class="island-header">
    <div class="island-title">
      <span class="island-emoji">🏝️</span>
      <span class="island-title-text">{{ $materi->judul }}</span>
    </div>

    <div class="header-center">
      <span class="stage-label">Pilih Stage</span>
      <div class="stage-dots">
        <div class="stage-dot active" onclick="goToStage(0)" id="dot-0"></div>
        <div class="stage-dot"        onclick="goToStage(1)" id="dot-1"></div>
      </div>
    </div>

    <a href="/Siswa/lobby" class="btn-back">
      <span class="btn-back-icon">◀</span>
      Kembali
    </a>
  </div>

  <!-- ══════════════ STAGE SLIDER ══════════════ -->
  <div id="stageWrapper">
    <div id="stageContainer">

      <!-- ════════ STAGE 1 ════════ -->
      <div class="stage-slide" id="slide-0">
        <div class="bg-nebula" style="background:
          radial-gradient(ellipse 65% 55% at 18% 28%, rgba(123,47,190,0.28) 0%, transparent 65%),
          radial-gradient(ellipse 55% 45% at 82% 72%, rgba(0,198,255,0.18) 0%, transparent 65%),
          radial-gradient(ellipse 40% 35% at 55% 8%,  rgba(255,100,160,0.1) 0%, transparent 60%);">
        </div>
        <canvas class="star-canvas" id="stars-0"></canvas>

        @php
          /*
           * FIX: Posisi pakai pixel (%) yang lebih zigzag & natural
           * Path SVG akan dihitung via JS dari posisi DOM node agar akurat
           */
          $positions1 = [
            ['top' => '82%', 'left' => '22%'],
            ['top' => '60%', 'left' => '40%'],
            ['top' => '75%', 'left' => '60%'],
            ['top' => '45%', 'left' => '78%'],
          ];
        @endphp

        <!-- SVG path: dikosongkan dulu, diisi JS setelah DOM ready -->
        <svg class="path-svg" id="pathSvg0"></svg>

        <!-- Level nodes -->
        @foreach($stage1 as $index => $level)
          @php
            $isDone     = $progress[$level->id] ?? false;
            $isUnlocked = $index === 0 || ($progress[$stage1[$index - 1]->id] ?? false);
            $pos        = $positions1[$index] ?? $positions1[0];
            $cls        = $isDone ? 'level-done' : (!$isUnlocked ? 'level-locked' : '');
            $lockedClass = !$isUnlocked ? 'is-locked' : '';
          @endphp

          <div class="node-wrap {{ $lockedClass }}"
               id="node-0-{{ $index }}"
               style="top:{{ $pos['top'] }};left:{{ $pos['left'] }};">
            <a href="{{ $isUnlocked ? route('submateri.detail', $level->id) : '#' }}"
               style="text-decoration:none;"
               @unless($isUnlocked) onclick="return false;" @endunless>
              <div class="orb-floater">
                <div class="level-node {{ $cls }}"
                     data-done="{{ $isDone ? 'true' : 'false' }}"
                     data-unlocked="{{ $isUnlocked ? 'true' : 'false' }}">
                  {{ $index + 1 }}
                  <span class="badge-icon badge-check">✓</span>
                  <span class="badge-icon badge-lock">🔒</span>
                </div>
              </div>
            </a>
            <div class="node-tooltip">{{ $level->judul }}</div>
          </div>
        @endforeach

        <span class="stage-banner">STAGE 1</span>
        <button class="stage-arrow arrow-next" onclick="goToStage(1)">Stage 2 ›</button>
      </div>

      <!-- ════════ STAGE 2 ════════ -->
      <div class="stage-slide" id="slide-1">
        <div class="bg-nebula" style="background:
          radial-gradient(ellipse 60% 50% at 78% 22%, rgba(0,100,255,0.24) 0%, transparent 65%),
          radial-gradient(ellipse 55% 45% at 22% 72%, rgba(180,47,200,0.18) 0%, transparent 65%),
          radial-gradient(ellipse 40% 35% at 50% 90%, rgba(0,198,255,0.1)  0%, transparent 55%);">
        </div>
        <canvas class="star-canvas" id="stars-1"></canvas>

        @php
          $positions2 = [
            ['top' => '82%', 'left' => '22%'],
            ['top' => '60%', 'left' => '42%'],
            ['top' => '75%', 'left' => '62%'],
            ['top' => '45%', 'left' => '80%'],
          ];
        @endphp

        <svg class="path-svg" id="pathSvg1"></svg>

        @foreach($stage2 as $index => $level)
          @php
            $isDone         = $progress[$level->id] ?? false;
            $lastStage1Done = !empty($stage1) && ($progress[$stage1[count($stage1) - 1]->id] ?? false);
            $isUnlocked     = ($index === 0)
                                ? $lastStage1Done
                                : ($progress[$stage2[$index - 1]->id] ?? false);
            $pos        = $positions2[$index] ?? $positions2[0];
            $cls        = $isDone ? 'level-done' : (!$isUnlocked ? 'level-locked' : '');
            $lockedClass = !$isUnlocked ? 'is-locked' : '';
          @endphp

          <div class="node-wrap {{ $lockedClass }}"
               id="node-1-{{ $index }}"
               style="top:{{ $pos['top'] }};left:{{ $pos['left'] }};">
            <a href="{{ $isUnlocked ? route('submateri.detail', $level->id) : '#' }}"
               style="text-decoration:none;"
               @unless($isUnlocked) onclick="return false;" @endunless>
              <div class="orb-floater">
                <div class="level-node {{ $cls }}"
                     data-done="{{ $isDone ? 'true' : 'false' }}"
                     data-unlocked="{{ $isUnlocked ? 'true' : 'false' }}">
                  {{ $index + 4 }}
                  <span class="badge-icon badge-check">✓</span>
                  <span class="badge-icon badge-lock">🔒</span>
                </div>
              </div>
            </a>
            <div class="node-tooltip">{{ $level->judul }}</div>
          </div>
        @endforeach

        <span class="stage-banner">STAGE 2</span>
        <button class="stage-arrow arrow-prev" onclick="goToStage(0)">‹ Stage 1</button>
      </div>

    </div>
  </div>
</div>

<div id="fog"></div>

<script>
  /* ── Canvas star field ── */
  function initStars(canvasId) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    function resize() { canvas.width = canvas.offsetWidth; canvas.height = canvas.offsetHeight; }
    resize();
    window.addEventListener('resize', resize);
    const COUNT = 160;
    const stars = Array.from({ length: COUNT }, () => ({
      x: Math.random(), y: Math.random(),
      r: Math.random() * 1.4 + 0.3,
      a: Math.random(),
      da: (Math.random() - 0.5) * 0.005,
      speed: Math.random() * 0.00006 + 0.00002,
    }));
    function draw() {
      const w = canvas.width, h = canvas.height;
      ctx.clearRect(0, 0, w, h);
      stars.forEach(s => {
        s.a = Math.max(0.1, Math.min(1, s.a + s.da));
        if (s.a <= 0.1 || s.a >= 1) s.da *= -1;
        s.y -= s.speed;
        if (s.y < 0) { s.y = 1; s.x = Math.random(); }
        ctx.beginPath();
        ctx.arc(s.x * w, s.y * h, s.r, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(255,255,255,${s.a.toFixed(2)})`;
        ctx.fill();
      });
      requestAnimationFrame(draw);
    }
    draw();
  }

  initStars('stars-0');
  initStars('stars-1');

  /*
   * FIX UTAMA: Gambar path SVG berdasarkan posisi DOM node yang sudah di-render
   * Sehingga garis selalu tepat di antara node, tidak terdistorsi viewBox
   */
  function drawPaths(stageIndex, nodeCount) {
    const svg = document.getElementById(`pathSvg${stageIndex}`);
    if (!svg) return;

    const slide = document.getElementById(`slide-${stageIndex}`);
    const slideRect = slide.getBoundingClientRect();

    svg.innerHTML = ''; // clear

    for (let i = 0; i < nodeCount - 1; i++) {
      const fromWrap = document.getElementById(`node-${stageIndex}-${i}`);
      const toWrap   = document.getElementById(`node-${stageIndex}-${i + 1}`);
      if (!fromWrap || !toWrap) continue;

      const fromRect = fromWrap.getBoundingClientRect();
      const toRect   = toWrap.getBoundingClientRect();

      // Titik tengah masing-masing node relatif terhadap slide
      const x1 = fromRect.left + fromRect.width  / 2 - slideRect.left;
      const y1 = fromRect.top  + fromRect.height / 2 - slideRect.top;
      const x2 = toRect.left   + toRect.width    / 2 - slideRect.left;
      const y2 = toRect.top    + toRect.height   / 2 - slideRect.top;

      // Control point untuk kurva Bezier (melengkung ke atas sedikit)
      const cx = (x1 + x2) / 2;
      const cy = (y1 + y2) / 2 - Math.abs(x2 - x1) * 0.18;

      // Tentukan state berdasarkan data attribute
      const fromNode = fromWrap.querySelector('.level-node');
      const toNode   = toWrap.querySelector('.level-node');
      const d1 = fromNode?.dataset.done === 'true';
      const d2 = toNode?.dataset.done   === 'true';
      const u2 = toNode?.dataset.unlocked === 'true';

      let state = 'state-locked';
      if (d1 && d2)      state = 'state-done';
      else if (d1 && u2) state = 'state-active';
      else if (d1)       state = 'state-active';

      const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
      path.setAttribute('class', `path-trail ${state}`);
      path.setAttribute('d', `M ${x1} ${y1} Q ${cx} ${cy} ${x2} ${y2}`);
      svg.appendChild(path);
    }
  }

  // Set ukuran SVG agar sesuai slide (pixel, bukan viewBox)
  function setupSvg(stageIndex) {
    const svg   = document.getElementById(`pathSvg${stageIndex}`);
    const slide = document.getElementById(`slide-${stageIndex}`);
    if (!svg || !slide) return;
    const rect = slide.getBoundingClientRect();
    svg.setAttribute('width',  rect.width);
    svg.setAttribute('height', rect.height);
    svg.style.position = 'absolute';
    svg.style.top  = '0';
    svg.style.left = '0';
  }

  function initAllPaths() {
    setupSvg(0); drawPaths(0, {{ $stage1->count() }});
    setupSvg(1); drawPaths(1, {{ $stage2->count() }});
  }

  // Jalankan setelah DOM + layout selesai
  window.addEventListener('load', initAllPaths);
  window.addEventListener('resize', initAllPaths);

  /* ── Stage navigation ── */
  let currentStage = 0;

  function goToStage(index) {
    if (index === currentStage) return;
    const container = document.getElementById('stageContainer');
    const fog = document.getElementById('fog');

    fog.classList.remove('fog-out');
    fog.classList.add('fog-in');

    setTimeout(() => {
      container.style.transform = `translateX(-${index * 100}%)`;
      currentStage = index;
      updateDots(index);

      // Gambar ulang path setelah slide pindah (layout bisa berubah)
      setTimeout(() => {
        initAllPaths();
        fog.classList.remove('fog-in');
        fog.classList.add('fog-out');
      }, 350);
    }, 420);
  }

  function updateDots(index) {
    document.querySelectorAll('.stage-dot').forEach((d, i) => {
      d.classList.toggle('active', i === index);
    });
  }
  
</script>

@endsection