<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login – MatikaGo</title>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --gold:    #FFD700;
      --gold-dk: #B8860B;
      --sky:     #00C6FF;
      --navy:    #060B1A;
      --navy-md: #0D1B3E;
      --green:   #00C853;
      --green-dk:#007B33;
      --red:     #FF5252;
    }

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html, body { width: 100%; height: 100%; }

    body {
      font-family: 'Nunito', sans-serif;
      background: var(--navy);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      position: relative;
    }

    /* ── STAR CANVAS ── */
    #bg-canvas {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
    }

    /* ── AURORA BLOBS ── */
    .aurora {
      position: fixed;
      border-radius: 50%;
      filter: blur(90px);
      opacity: 0.16;
      pointer-events: none;
      z-index: 0;
    }
    .a1 { width:600px;height:400px;background:#1a0050;top:-80px;left:-120px; animation:d1 12s ease-in-out infinite; }
    .a2 { width:500px;height:350px;background:#003060;bottom:-60px;right:-100px; animation:d2 15s ease-in-out infinite; }
    .a3 { width:350px;height:280px;background:#002b10;top:40%;left:35%; animation:d3 10s ease-in-out infinite; }

    @keyframes d1{0%,100%{transform:translate(0,0)}50%{transform:translate(50px,30px)}}
    @keyframes d2{0%,100%{transform:translate(0,0)}50%{transform:translate(-40px,-25px)}}
    @keyframes d3{0%,100%{transform:translate(0,0)}50%{transform:translate(25px,-40px)}}

    /* ── FLOATING MATH SYMBOLS ── */
    .floater {
      position: fixed;
      font-family: 'Fredoka One', cursive;
      color: rgba(255,255,255,0.055);
      pointer-events: none;
      z-index: 1;
      animation: floatDrift ease-in-out infinite;
    }
    .f1{font-size:5rem;top:8%;left:4%;animation-duration:9s;animation-delay:0s}
    .f2{font-size:3rem;top:18%;right:5%;animation-duration:11s;animation-delay:2s}
    .f3{font-size:6rem;bottom:10%;left:6%;animation-duration:13s;animation-delay:1s}
    .f4{font-size:4rem;bottom:22%;right:4%;animation-duration:10s;animation-delay:3s}
    .f5{font-size:3rem;top:52%;left:2%;animation-duration:12s;animation-delay:1.5s}
    .f6{font-size:4rem;top:62%;right:3%;animation-duration:8s;animation-delay:0.5s}

    @keyframes floatDrift {
      0%,100%{transform:translateY(0) rotate(-8deg)}
      50%{transform:translateY(-20px) rotate(8deg)}
    }

    /* ── CURTAIN ── */
    #curtain {
      position: fixed;
      inset: 0;
      background: var(--navy);
      z-index: 999;
      pointer-events: none;
      transition: opacity 0.6s 0.1s;
    }
    #curtain.gone { opacity: 0; }

    /* ── CARD ── */
    .login-wrap {
      position: relative;
      z-index: 10;
      width: 100%;
      max-width: 440px;
      padding: 0 20px;
      animation: cardIn 0.8s cubic-bezier(.22,1,.36,1) 0.2s both;
    }
    @keyframes cardIn {
      from { opacity:0; transform:translateY(36px) scale(0.97); }
      to   { opacity:1; transform:translateY(0) scale(1); }
    }

    /* logo above card */
    .card-logo {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 24px;
    }
    .card-logo img {
      width: 72px;
      filter: drop-shadow(0 0 16px rgba(255,215,0,0.65));
      animation: logoFloat 3s ease-in-out infinite;
    }
    @keyframes logoFloat {
      0%,100%{transform:translateY(0)}
      50%{transform:translateY(-8px)}
    }
    .card-logo-text {
      font-family: 'Fredoka One', cursive;
      font-size: 2rem;
      color: var(--gold);
      text-shadow: 0 0 18px rgba(255,215,0,0.6), 0 2px 0 #7a5200;
      letter-spacing: 1px;
      margin-top: 6px;
    }
    .card-logo-text span { color: var(--sky); text-shadow: 0 0 14px rgba(0,198,255,0.5); }

    .login-card {
      background: linear-gradient(160deg, #111E40 0%, #0A1228 100%);
      border: 1.5px solid rgba(0,198,255,0.2);
      border-radius: 28px;
      padding: 36px 32px 32px;
      box-shadow:
        0 0 0 1px rgba(255,255,255,0.04) inset,
        0 24px 60px rgba(0,0,0,0.7),
        0 0 40px rgba(0,198,255,0.06);
      position: relative;
      overflow: hidden;
    }

    /* top accent line */
    .login-card::before {
      content: '';
      position: absolute;
      top: 0; left: 10%; right: 10%;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--sky), transparent);
      opacity: 0.6;
    }

    /* scanline */
    .login-card::after {
      content: '';
      position: absolute;
      inset: 0;
      background: repeating-linear-gradient(0deg, transparent, transparent 3px, rgba(0,0,0,0.05) 3px, rgba(0,0,0,0.05) 6px);
      pointer-events: none;
      border-radius: 28px;
    }

    .card-inner { position: relative; z-index: 1; }

    .card-heading {
      text-align: center;
      margin-bottom: 28px;
    }
    .card-title {
      font-family: 'Fredoka One', cursive;
      font-size: 1.6rem;
      color: #fff;
      letter-spacing: 0.5px;
    }
    .card-sub {
      font-size: 0.84rem;
      font-weight: 700;
      color: rgba(255,255,255,0.35);
      margin-top: 4px;
      letter-spacing: 0.05em;
      text-transform: uppercase;
    }

    /* ── ERROR ── */
    .alert-error {
      display: flex;
      align-items: center;
      gap: 10px;
      background: rgba(255,82,82,0.12);
      border: 1.5px solid rgba(255,82,82,0.35);
      color: #FF9090;
      border-radius: 12px;
      padding: 10px 14px;
      font-size: 0.88rem;
      font-weight: 700;
      margin-bottom: 20px;
    }

    /* ── FORM FIELDS ── */
    .field {
      margin-bottom: 18px;
    }

    .field label {
      display: flex;
      align-items: center;
      gap: 7px;
      font-family: 'Fredoka One', cursive;
      font-size: 0.88rem;
      color: rgba(255,255,255,0.55);
      letter-spacing: 0.4px;
      margin-bottom: 8px;
    }
    .field label .lbl-icon { font-size: 0.95rem; }

    .field input {
      width: 100%;
      background: rgba(255,255,255,0.05);
      border: 1.5px solid rgba(255,255,255,0.1);
      border-radius: 14px;
      padding: 13px 16px;
      color: rgba(255,255,255,0.9);
      font-family: 'Nunito', sans-serif;
      font-size: 0.95rem;
      font-weight: 700;
      outline: none;
      transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
    }
    .field input::placeholder { color: rgba(255,255,255,0.2); font-weight: 600; }
    .field input:focus {
      border-color: rgba(0,198,255,0.55);
      background: rgba(0,198,255,0.06);
      box-shadow: 0 0 0 3px rgba(0,198,255,0.12);
    }

    /* ── EXTRAS ROW ── */
    .extras-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 24px;
      margin-top: -4px;
    }

    .remember-label {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      font-size: 0.84rem;
      font-weight: 700;
      color: rgba(255,255,255,0.4);
      user-select: none;
    }
    .remember-label input[type=checkbox] {
      width: 16px; height: 16px;
      accent-color: var(--sky);
      cursor: pointer;
    }
    .remember-label:hover { color: rgba(255,255,255,0.65); }

    .forgot-link {
      font-size: 0.82rem;
      font-weight: 700;
      color: rgba(0,198,255,0.65);
      text-decoration: none;
      transition: color 0.2s;
    }
    .forgot-link:hover { color: var(--sky); }

    /* ── SUBMIT BTN ── */
    .btn-submit {
      width: 100%;
      position: relative;
      background: linear-gradient(135deg, #00C853 0%, #00897B 100%);
      border: none;
      border-radius: 14px;
      padding: 15px;
      color: #fff;
      font-family: 'Fredoka One', cursive;
      font-size: 1.1rem;
      letter-spacing: 1px;
      cursor: pointer;
      box-shadow:
        0 6px 0 var(--green-dk),
        0 10px 24px rgba(0,200,83,0.4),
        inset 0 1px 0 rgba(255,255,255,0.25);
      border: 1.5px solid rgba(255,255,255,0.15);
      transition: transform 0.15s, box-shadow 0.15s, filter 0.15s;
      overflow: hidden;
    }
    .btn-submit::before {
      content: '';
      position: absolute;
      top: -50%; left: -80%;
      width: 55%; height: 200%;
      background: linear-gradient(105deg, transparent, rgba(255,255,255,0.2), transparent);
      transform: skewX(-20deg);
      transition: left 0.35s;
    }
    .btn-submit:hover::before { left: 130%; }
    .btn-submit:hover { transform: translateY(-2px); filter: brightness(1.1); box-shadow: 0 8px 0 var(--green-dk), 0 14px 28px rgba(0,200,83,0.5), inset 0 1px 0 rgba(255,255,255,0.25); }
    .btn-submit:active { transform: translateY(4px); box-shadow: 0 2px 0 var(--green-dk), 0 4px 12px rgba(0,200,83,0.3), inset 0 1px 0 rgba(255,255,255,0.25); }

    /* pulse ring on btn */
    .btn-submit::after {
      content: '';
      position: absolute;
      inset: -3px;
      border-radius: 16px;
      border: 2px solid rgba(0,230,118,0.4);
      opacity: 0;
      animation: btnRing 2.5s ease-out infinite 1s;
    }
    @keyframes btnRing {
      0%  { opacity:0.7; transform:scale(0.98); }
      100%{ opacity:0;   transform:scale(1.05); }
    }

    /* ── DIVIDER + REGISTER ── */
    .card-divider {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 22px 0 18px;
    }
    .card-divider::before, .card-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: rgba(255,255,255,0.07);
    }
    .card-divider span {
      font-size: 0.72rem;
      font-weight: 700;
      color: rgba(255,255,255,0.2);
      text-transform: uppercase;
      letter-spacing: 0.1em;
      white-space: nowrap;
    }

    .register-row {
      text-align: center;
      font-size: 0.84rem;
      font-weight: 700;
      color: rgba(255,255,255,0.3);
    }
    .register-row a {
      color: var(--sky);
      text-decoration: none;
      transition: color 0.2s;
    }
    .register-row a:hover { color: #7DF9FF; }

    /* ── AUDIO TOGGLE ── */
    .audio-btn {
      position: fixed;
      bottom: 20px; right: 20px;
      width: 44px; height: 44px;
      border-radius: 50%;
      background: rgba(13,27,62,0.85);
      border: 1.5px solid rgba(0,198,255,0.3);
      display: flex; align-items: center; justify-content: center;
      cursor: pointer;
      font-size: 1.15rem;
      box-shadow: 0 4px 16px rgba(0,0,0,0.4);
      transition: transform 0.2s, background 0.2s;
      z-index: 50;
    }
    .audio-btn:hover { transform: scale(1.1); background: rgba(0,198,255,0.15); }
  </style>
</head>
<body>

<div id="curtain"></div>
<canvas id="bg-canvas"></canvas>

<div class="aurora a1"></div>
<div class="aurora a2"></div>
<div class="aurora a3"></div>

<div class="floater f1">π</div>
<div class="floater f2">∑</div>
<div class="floater f3">÷</div>
<div class="floater f4">∞</div>
<div class="floater f5">√</div>
<div class="floater f6">×</div>

<!-- CARD -->
<div class="login-wrap">
  <!-- Logo above -->
  <div class="card-logo">
    <img src="{{ asset('images/logo/logo-matika.png') }}" alt="MatikaGo">
    <span class="card-logo-text">Matika<span>Go</span></span>
  </div>

  <div class="login-card">
    <div class="card-inner">

      <div class="card-heading">
        <div class="card-title">Selamat Datang! 👋</div>
        <div class="card-sub">Masuk ke dunia matematika seru</div>
      </div>

      {{-- Error --}}
      @if(session('error'))
        <div class="alert-error">
          <span>⚠️</span>
          <span>{{ session('error') }}</span>
        </div>
      @endif

      <form method="POST" action="/auth/login">
        @csrf

        <div class="field">
          <label><span class="lbl-icon">📧</span> Email</label>
          <input name="email" type="email" placeholder="email@kamu.com" required>
        </div>

        <div class="field">
          <label><span class="lbl-icon">🔒</span> Password</label>
          <input name="password" type="password" placeholder="••••••••" required>
        </div>

        <div class="extras-row">
          <label class="remember-label">
            <input type="checkbox" name="remember">
            Ingat saya
          </label>
          <a href="#" class="forgot-link">Lupa password?</a>
        </div>

        <button type="submit" class="btn-submit">
          🚀 &nbsp;MASUK
        </button>
      </form>
<!-- 
      <div class="card-divider"><span>Belum punya akun?</span></div>

      <div class="register-row">
        Daftar sekarang dan <a href="/auth/register">mulai petualangan →</a>
      </div> -->

    </div>
  </div>
</div>

<!-- Audio toggle -->
<button class="audio-btn" id="audioBtn" onclick="toggleAudio()" title="Toggle musik">🔇</button>

<audio id="bgAudio" loop>
  <source src="{{ asset('audio/bg-music.mp3') }}" type="audio/mpeg">
</audio>

<script>
  // Curtain
  window.addEventListener('load', () => {
    setTimeout(() => document.getElementById('curtain').classList.add('gone'), 80);
  });

  // Stars
  const canvas = document.getElementById('bg-canvas');
  const ctx = canvas.getContext('2d');
  let stars = [];

  function resizeCanvas() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
  resizeCanvas();
  window.addEventListener('resize', resizeCanvas);

  function initStars() {
    stars = [];
    const n = Math.floor((canvas.width * canvas.height) / 5500);
    for (let i = 0; i < n; i++) {
      stars.push({ x: Math.random()*canvas.width, y: Math.random()*canvas.height, r: Math.random()*1.3+0.3, phase: Math.random()*Math.PI*2, speed: Math.random()*0.007+0.003 });
    }
  }
  initStars();
  window.addEventListener('resize', initStars);

  let t = 0;
  function drawStars() {
    ctx.clearRect(0,0,canvas.width,canvas.height);
    t += 0.012;
    for (const s of stars) {
      const a = 0.3 + 0.7*Math.abs(Math.sin(s.phase + t*s.speed*40));
      ctx.beginPath();
      ctx.arc(s.x, s.y, s.r, 0, Math.PI*2);
      ctx.fillStyle = `rgba(255,255,255,${a*0.8})`;
      ctx.fill();
    }
    requestAnimationFrame(drawStars);
  }
  drawStars();

  // Audio
  const audio = document.getElementById('bgAudio');
  const btn   = document.getElementById('audioBtn');
  let playing = false;

  function startAudio() {
    audio.volume = 0;
    audio.play().then(() => {
      btn.textContent = '🔊';
      playing = true;
      let v = 0;
      const fi = setInterval(() => { if(v < 0.45){ v += 0.04; audio.volume = v; } else clearInterval(fi); }, 200);
    }).catch(()=>{});
    ['click','scroll','touchstart'].forEach(e => window.removeEventListener(e, startAudio));
  }
  ['click','scroll','touchstart'].forEach(e => window.addEventListener(e, startAudio));

  function toggleAudio() {
    if (playing) { audio.pause(); btn.textContent = '🔇'; playing = false; }
    else { audio.play(); btn.textContent = '🔊'; playing = true; }
  }
</script>
</body>
</html>