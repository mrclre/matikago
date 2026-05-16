@extends('Components.Navbar')

@section('title', 'Lobby')
@section('content')
@include('Components.Floatingbutton')
@push('styles')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@700;800;900&display=swap');

  :root {
    --gold:   #FFD700;
    --sky:    #00C6FF;
    --green:  #00E676;
    --navy:   #060B1A;
    --pink:   #FF6EB4;
  }

  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
  html, body { width: 100%; height: 100%; }

  body {
    font-family: 'Fredoka One', cursive;
    background: var(--navy);
    min-height: 100vh;
    user-select: none;
    overflow-x: hidden;
  }

  #bg-canvas { position: fixed; inset: 0; z-index: 0; pointer-events: none; }

  .aurora { position: fixed; border-radius: 50%; filter: blur(100px); opacity: .16; pointer-events: none; z-index: 0; }
  .aurora-1 { width:700px;height:420px;background:#1a0050;top:-120px;left:-160px;animation:drift1 14s ease-in-out infinite; }
  .aurora-2 { width:620px;height:360px;background:#003060;bottom:-90px;right:-130px;animation:drift2 17s ease-in-out infinite; }
  .aurora-3 { width:420px;height:300px;background:#001f00;top:35%;left:32%;animation:drift3 11s ease-in-out infinite; }
  @keyframes drift1{0%,100%{transform:translate(0,0) scale(1);}50%{transform:translate(60px,40px) scale(1.1);}}
  @keyframes drift2{0%,100%{transform:translate(0,0) scale(1);}50%{transform:translate(-50px,-30px) scale(1.08);}}
  @keyframes drift3{0%,100%{transform:translate(0,0);}50%{transform:translate(30px,-50px);}}

  .ground-glow {
    position: fixed; bottom:0; left:0; right:0; height:220px;
    background: linear-gradient(to top, rgba(0,180,255,.07) 0%, transparent 100%);
    pointer-events: none; z-index: 0;
  }

  .floater {
    position: fixed; font-family:'Fredoka One',cursive;
    color: rgba(255,255,255,.045); pointer-events:none; z-index:1;
    animation: floatDrift linear infinite;
  }
  .f1{font-size:5rem;top:8%;left:4%;animation-duration:9s;}
  .f2{font-size:3rem;top:20%;right:6%;animation-duration:11s;animation-delay:2s;}
  .f3{font-size:6rem;bottom:12%;left:7%;animation-duration:13s;animation-delay:1s;}
  .f4{font-size:4rem;bottom:25%;right:5%;animation-duration:10s;animation-delay:3s;}
  .f5{font-size:3.5rem;top:50%;left:2%;animation-duration:12s;animation-delay:1.5s;}
  .f6{font-size:4.5rem;top:60%;right:3%;animation-duration:8s;animation-delay:.5s;}
  @keyframes floatDrift{
    0%  {transform:translateY(0)    rotate(-8deg);}
    25% {transform:translateY(-18px) rotate(4deg);}
    50% {transform:translateY(-8px)  rotate(10deg);}
    75% {transform:translateY(-24px) rotate(-4deg);}
    100%{transform:translateY(0)    rotate(-8deg);}
  }

  .back-btn {
    position: fixed; top:22px; left:50%; transform:translateX(-50%);
    z-index:20; font-family:'Fredoka One',cursive; font-size:.9rem;
    color:rgba(255,255,255,.5); background:rgba(255,255,255,.06);
    border:1.5px solid rgba(255,255,255,.12); border-radius:50px;
    padding:8px 22px; cursor:pointer; letter-spacing:1px;
    text-decoration:none; transition:all .2s;
    display:flex; align-items:center; gap:6px;
  }
  .back-btn:hover{background:rgba(255,255,255,.13);color:#fff;}

  #curtain{position:fixed;inset:0;background:#060B1A;z-index:999;pointer-events:none;transition:opacity .7s .15s;}
  #curtain.gone{opacity:0;}

  /* ══ LOBBY WRAP ══ */
  .lobby-wrap {
    position:relative; z-index:10;
    display:flex; flex-direction:column; align-items:center;
    padding-top: 100px;
    padding-bottom: 80px;
    gap: 0;
    animation: wrapIn .9s cubic-bezier(.22,1,.36,1) both;
  }
  @keyframes wrapIn{from{opacity:0;transform:translateY(40px);}to{opacity:1;transform:translateY(0);}}

  .section-title {
    font-size: clamp(2rem,5vw,3rem);
    color: var(--gold);
    text-shadow: 0 0 24px rgba(255,215,0,.7), 0 0 50px rgba(255,215,0,.25), 0 4px 0 #7a5200, 0 7px 0 #3a2000;
    letter-spacing:3px; text-align:center;
    animation: dropIn .9s cubic-bezier(.22,1,.36,1) .1s both;
  }
  @keyframes dropIn{from{opacity:0;transform:translateY(-22px) scale(.95);}to{opacity:1;transform:none;}}

  .section-sub {
    color:rgba(255,255,255,.38); font-family:'Nunito',sans-serif;
    font-size:.84rem; font-weight:800; letter-spacing:.28em;
    text-transform:uppercase; text-align:center; margin-bottom:60px;
  }

  /* ══ ISLANDS — vertical stack, alternating left/right ══ */
  .islands-col {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0;
    width: 100%;
    max-width: 1100px;
    padding: 0 24px;
  }

  /* ══ ISLAND ROW (each island alternates) ══ */
  .island-row {
    display: flex;
    align-items: center;
    gap: 48px;
    width: 100%;
    padding: 40px 0;
    border-bottom: 1px solid rgba(255,255,255,.06);
    animation: islandIn .8s cubic-bezier(.22,1,.36,1) both;
  }
  .island-row:last-child { border-bottom: none; }
  .island-row:nth-child(1){ animation-delay:.2s; }
  .island-row:nth-child(2){ animation-delay:.4s; }

  /* odd rows: image left, label right */
  .island-row.row-left  { flex-direction: row; }
  /* even rows: label left, image right */
  .island-row.row-right { flex-direction: row-reverse; }

  @keyframes islandIn{from{opacity:0;transform:translateY(40px);}to{opacity:1;transform:translateY(0);}}

  /* ── Island Image ── */
  .island-img-wrap {
    flex-shrink: 0;
    width: 380px;
    height: 380px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .island-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    filter: drop-shadow(0 20px 60px rgba(0,0,0,.6));
    animation: islandBob 5s ease-in-out infinite;
    transition: transform .4s cubic-bezier(.22,1,.36,1), filter .4s;
  }
  .island-row:nth-child(2) .island-img { animation-delay: 2s; }
  @keyframes islandBob {
    0%,100% { transform: translateY(0) rotate(-1deg); }
    50%      { transform: translateY(-16px) rotate(1deg); }
  }

  .island-img-wrap:hover .island-img {
    transform: translateY(-20px) scale(1.04) rotate(0deg);
    filter: drop-shadow(0 30px 80px rgba(0,200,255,.25)) drop-shadow(0 10px 30px rgba(0,0,0,.5));
  }

  /* ── Island Label ── */
  .island-label {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }

  .island-tag {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 16px; border-radius: 50px;
    font-size: .78rem; letter-spacing: .5px; width: fit-content;
  }

  .island-name {
    font-size: clamp(1.8rem, 3.5vw, 2.8rem);
    letter-spacing: 2px; line-height: 1.1;
  }

  .island-desc {
    font-family: 'Nunito', sans-serif;
    font-weight: 700; font-size: 1rem;
    color: rgba(255,255,255,.55);
    line-height: 1.7;
    max-width: 380px;
  }

  .island-btn {
    display: inline-flex; align-items: center; gap: 10px;
    padding: 14px 32px; border-radius: 50px;
    font-family: 'Fredoka One', cursive; font-size: 1.05rem;
    letter-spacing: .5px; text-decoration: none;
    transition: transform .25s, box-shadow .25s;
    width: fit-content; margin-top: 8px;
  }
  .island-btn:hover { transform: translateY(-4px) scale(1.04); }

  /* sparkles near image */
  .sparkle {
    position: absolute; pointer-events: none;
    opacity: 0; font-size: 1.3rem;
    animation: sparklePop 2.8s ease-in-out infinite;
  }
  .sparkle:nth-child(2){ animation-delay: .9s; }
  .sparkle:nth-child(3){ animation-delay: 1.8s; }
  @keyframes sparklePop{
    0%,100%{opacity:0;transform:scale(.4) translateY(0);}
    45%,55%{opacity:1;transform:scale(1.2) translateY(-10px);}
  }

  /* ════ CARD A — Fragment Isle (Green) ════ */
  .card-a .island-name { color: #00E676; text-shadow: 0 0 20px rgba(0,230,118,.5); }
  .card-a .island-tag  { background: rgba(0,230,118,.1); border: 1.5px solid rgba(0,230,118,.35); color: #00E676; }
  .card-a .island-btn  {
    background: linear-gradient(135deg, #00b050, #00E676);
    color: #001a0a;
    box-shadow: 0 8px 28px rgba(0,200,100,.35);
  }
  .card-a .island-btn:hover { box-shadow: 0 14px 40px rgba(0,200,100,.5); }

  /* ════ CARD B — Origin Isle (Blue) ════ */
  .card-b .island-name { color: #00C6FF; text-shadow: 0 0 20px rgba(0,198,255,.5); }
  .card-b .island-tag  { background: rgba(0,198,255,.1); border: 1.5px solid rgba(0,198,255,.35); color: #00C6FF; }
  .card-b .island-btn  {
    background: linear-gradient(135deg, #0077b8, #00C6FF);
    color: #001020;
    box-shadow: 0 8px 28px rgba(0,180,255,.35);
  }
  .card-b .island-btn:hover { box-shadow: 0 14px 40px rgba(0,180,255,.5); }

  /* ── Divider between islands ── */
  .island-divider {
    width: 1px;
    height: 80px;
    background: linear-gradient(to bottom, transparent, rgba(255,255,255,.12), transparent);
  }

  @media(max-width: 768px) {
    .island-row, .island-row.row-right { flex-direction: column; text-align: center; }
    .island-img-wrap { width: 280px; height: 280px; }
    .island-desc { max-width: 100%; }
    .island-btn, .island-tag { align-self: center; }
  }
</style>
@endpush

<div id="curtain"></div>

<div class="aurora aurora-1"></div>
<div class="aurora aurora-2"></div>
<div class="aurora aurora-3"></div>
<div class="ground-glow"></div>
<canvas id="bg-canvas"></canvas>

<div class="floater f1">π</div>
<div class="floater f2">∑</div>
<div class="floater f3">÷</div>
<div class="floater f4">∞</div>
<div class="floater f5">√</div>
<div class="floater f6">×</div>

<a href="/Siswa/mainmenu" class="back-btn">← Menu Utama</a>

<div class="lobby-wrap">
  <div class="section-title">Isle</div>
  <div class="section-sub">Pulau mana yang ingin kamu taklukkan?</div>

  <div class="islands-col">

    <!-- ── PULAU A: Fragment Isle ── -->
    <div class="island-row row-left card-a">
      <div class="island-img-wrap">
        <img
          src="{{ asset('images/island-fragment.png') }}"
          alt="Fragment Isle"
          class="island-img"
        >
        <span class="sparkle" style="top:15%;left:10%;color:#00E676;">✦</span>
        <span class="sparkle" style="top:10%;right:12%;color:#69FFB4;">✦</span>
        <span class="sparkle" style="bottom:18%;left:18%;color:#B2FFD6;">✦</span>
      </div>

      <div class="island-label">
        <span class="island-tag">🌸 Pecahan</span>
        <div class="island-name">Fragment Isle</div>
        <div class="island-desc">
          Kuasai dunia bilangan pecahan — biasa, campuran, dan desimal.
          Setiap sub materi membawa kamu selangkah lebih dekat menuju penguasaan penuh.
        </div>
        <a href="{{ route('materi.submateri', 1) }}" class="island-btn">
          Jelajahi Pulau →
        </a>
      </div>
    </div>

    <!-- Divider -->
    <div class="island-divider"></div>

    <!-- ── PULAU B: Origin Isle ── -->
    <div class="island-row row-right card-b">
      <div class="island-img-wrap">
        <img
          src="{{ asset('images/island-origin.png') }}"
          alt="Origin Isle"
          class="island-img"
        >
        <span class="sparkle" style="top:12%;left:12%;color:#00C6FF;">✦</span>
        <span class="sparkle" style="top:8%;right:10%;color:#80E8FF;">✦</span>
        <span class="sparkle" style="bottom:15%;right:15%;color:#C0F4FF;">✦</span>
      </div>

      <div class="island-label">
        <span class="island-tag">⭐ Cacah</span>
        <div class="island-name">Origin Isle</div>
        <div class="island-desc">
          Tempat asal semua angka — eksplorasi bilangan cacah dari dasar.
          Bangun fondasi matematika yang kuat di pulau ajaib ini.
        </div>
        <a href="{{ route('materi.submateri', 2) }}" class="island-btn">
          Jelajahi Pulau →
        </a>
      </div>
    </div>

  </div>
</div>

@endsection

@section('script')
<script>
  window.addEventListener('load', () => {
    setTimeout(() => document.getElementById('curtain').classList.add('gone'), 100);
  });

  const canvas = document.getElementById('bg-canvas');
  const ctx    = canvas.getContext('2d');
  let stars = [];

  function resize() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
  resize();
  window.addEventListener('resize', () => { resize(); initStars(); });

  function initStars() {
    stars = [];
    const count = Math.floor((canvas.width * canvas.height) / 4800);
    for (let i = 0; i < count; i++) {
      stars.push({
        x:     Math.random() * canvas.width,
        y:     Math.random() * canvas.height,
        r:     Math.random() * 1.5 + 0.25,
        alpha: Math.random(),
        speed: Math.random() * 0.007 + 0.003,
        phase: Math.random() * Math.PI * 2,
      });
    }
  }
  initStars();

  let t = 0;
  (function drawStars() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    t += 0.012;
    for (const s of stars) {
      const a = 0.25 + 0.75 * Math.abs(Math.sin(s.phase + t * s.speed * 40));
      ctx.beginPath();
      ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(255,255,255,${a * 0.8})`;
      ctx.fill();
    }
    requestAnimationFrame(drawStars);
  })();
</script>

<audio id="bgAudio" loop>
  <source src="{{ asset('audio/bg-music.mp3') }}" type="audio/mpeg">
</audio>
<script>
  const audio = document.getElementById('bgAudio');
  let audioStarted = false;
  function startAudio() {
    if (!audioStarted) {
      audio.volume = 0; audio.play().catch(()=>{});
      let vol = 0;
      const fade = setInterval(() => { if (vol < 0.5){vol+=0.05;audio.volume=vol;}else clearInterval(fade); }, 200);
      audioStarted = true;
    }
  }
  ['click','scroll','touchstart'].forEach(e => window.addEventListener(e, startAudio));
</script>
@endsection