@extends('Components.Navbar')

@section('title', $level->nama_level . ' – Pizza Pecahan')

@push('styles')
<style>
:root {
  --orange:  #FF6B35;
  --red:     #E63946;
  --yellow:  #FFD166;
  --green:   #06D6A0;
  --cream:   #FFF8EE;
  --brown:   #7B3F00;
  --crust:   #C97D4E;
  --cheese:  #F4A261;
  --dark:    #2D1B0E;
  --shsm:    0 3px 10px rgba(45,27,14,.15);
  --shmd:    0 6px 20px rgba(45,27,14,.20);
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: 'Nunito', sans-serif;
  background: var(--cream);
  min-height: 100vh;
  overflow-x: hidden;
  user-select: none;
  background-image:
    repeating-linear-gradient(0deg,  rgba(255,107,53,.04) 0 40px, transparent 40px 80px),
    repeating-linear-gradient(90deg, rgba(255,107,53,.04) 0 40px, transparent 40px 80px);
}

/* ══ INTRO SCREEN ══ */
.intro-screen {
  position: fixed; inset: 0; z-index: 300;
  background: linear-gradient(135deg, #FFF8EE 0%, #FFE4CC 100%);
  display: flex; align-items: center; justify-content: center;
  padding: 20px; overflow-y: auto;
}
.intro-card {
  background: #fff; border-radius: 28px;
  padding: 36px 32px; max-width: 540px; width: 100%;
  text-align: center; box-shadow: 0 20px 60px rgba(45,27,14,.2);
  display: flex; flex-direction: column; align-items: center; gap: 18px;
  animation: popIn .5s cubic-bezier(.175,.885,.32,1.275);
}
.intro-pizza-icon { font-size: 4.5rem; animation: floatPizza 3s ease-in-out infinite; }
@keyframes floatPizza {
  0%,100% { transform: translateY(0) rotate(-5deg); }
  50%      { transform: translateY(-10px) rotate(5deg); }
}
.intro-title {
  font-family: 'Fredoka One', cursive;
  font-size: 2rem; color: var(--orange); line-height: 1.1;
}
.intro-badges { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; }
.intro-badge {
  background: var(--cream); border: 2px solid #ffddb3;
  border-radius: 50px; padding: 6px 16px;
  font-family: 'Fredoka One', cursive; font-size: .95rem; color: var(--brown);
}
.intro-divider {
  width: 100%; border: none; border-top: 2px dashed #ffddb3; margin: 0;
}
.intro-soal-header {
  font-family: 'Fredoka One', cursive; font-size: 1rem;
  color: var(--brown); align-self: flex-start;
}
.intro-soal-list {
  width: 100%; display: flex; flex-direction: column; gap: 8px;
  text-align: left; max-height: 240px; overflow-y: auto; padding-right: 4px;
}
.intro-soal-list::-webkit-scrollbar { width: 4px; }
.intro-soal-list::-webkit-scrollbar-thumb { background: #ffddb3; border-radius: 4px; }
.intro-soal-item {
  background: #FFF8EE; border: 1.5px solid #ffddb3;
  border-radius: 14px; padding: 10px 14px;
  display: flex; align-items: flex-start; gap: 10px;
  transition: border-color .2s;
}
.intro-soal-item:hover { border-color: var(--orange); }
.intro-soal-num {
  font-family: 'Fredoka One', cursive; font-size: 1.1rem;
  color: var(--orange); min-width: 22px; margin-top: 1px;
}
.intro-soal-text { font-size: .9rem; font-weight: 700; color: var(--dark); line-height: 1.4; }
.intro-soal-frac { font-size: .78rem; font-weight: 700; color: #aaa; margin-top: 3px; }

.btn-start {
  font-family: 'Fredoka One', cursive; font-size: 1.2rem;
  padding: 14px 48px; border-radius: 50px; border: none; cursor: pointer;
  background: linear-gradient(135deg, var(--orange), #FF8C42);
  color: #fff; box-shadow: 0 8px 24px rgba(255,107,53,.4);
  transition: transform .2s, box-shadow .2s; letter-spacing: .5px;
}
.btn-start:hover {
  transform: translateY(-3px) scale(1.03);
  box-shadow: 0 12px 32px rgba(255,107,53,.5);
}

/* ══ HEADER ══ */
header {
  background: linear-gradient(135deg, #E63946, #FF6B35);
  padding: 10px 18px;
  display: flex; align-items: center; justify-content: space-between;
  box-shadow: 0 4px 18px rgba(230,57,70,.45);
  position: sticky; top: 0; z-index: 100;
}
header h1 {
  font-family: 'Fredoka One', cursive;
  font-size: 1.4rem; color: #fff;
  text-shadow: 2px 3px 0 rgba(0,0,0,.22);
}
.hud { display: flex; gap: 8px; align-items: center; }
.hud-badge {
  font-family: 'Fredoka One', cursive; font-size: .9rem;
  background: rgba(255,255,255,.22); border: 2px solid rgba(255,255,255,.4);
  border-radius: 20px; padding: 4px 13px; color: #fff;
}

/* ══ GAME WRAP ══ */
.game-wrap {
  max-width: 900px; margin: 0 auto;
  padding: 18px 14px 60px;
  display: flex; flex-direction: column; align-items: center; gap: 16px;
}
.q-meta {
  display: flex; align-items: center; gap: 12px;
  width: 100%; max-width: 560px;
}
.q-meta-label { font-family: 'Fredoka One', cursive; font-size: .9rem; color: var(--brown); white-space: nowrap; }
.progress-track { flex: 1; height: 10px; background: #e5ddd0; border-radius: 10px; overflow: hidden; }
.progress-fill {
  height: 100%; background: linear-gradient(90deg, var(--orange), var(--yellow));
  border-radius: 10px; transition: width .5s ease;
}

/* ══ QUESTION CARD ══ */
.question-card {
  background: #fff; border-radius: 22px;
  padding: 14px 26px; box-shadow: var(--shmd);
  text-align: center; width: 100%; max-width: 560px;
  border-top: 6px solid var(--yellow);
  position: relative; overflow: hidden;
}
.question-card::after {
  content: '🍕'; position: absolute; font-size: 5rem;
  opacity: .05; right: -8px; top: -10px; pointer-events: none;
}
.q-deskripsi {
  font-size: .95rem; font-weight: 700; color: #888; margin-bottom: 8px;
  font-style: italic;
}
.q-label { font-size: .72rem; font-weight: 800; color: #bbb; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 5px; }
.q-text {
  font-size: 1.2rem; font-weight: 800; color: var(--dark);
  display: flex; align-items: center; justify-content: center; gap: 8px; flex-wrap: wrap;
}
.frac-box {
  display: inline-flex; flex-direction: column; align-items: center;
  background: var(--yellow); border-radius: 10px; padding: 4px 14px;
  font-family: 'Fredoka One', cursive;
  box-shadow: 0 3px 8px rgba(255,209,102,.5); line-height: 1.1;
}
.frac-top { font-size: 1.4rem; color: var(--orange); }
.frac-line { width: 100%; height: 3px; background: var(--brown); border-radius: 2px; margin: 2px 0; }
.frac-bot  { font-size: 1.4rem; color: var(--brown); }

/* ══ GAME AREA ══ */
.game-area {
  display: grid; grid-template-columns: 1fr 1fr;
  gap: 16px; width: 100%; max-width: 820px; align-items: start;
}
@media(max-width: 600px) { .game-area { grid-template-columns: 1fr; } }

.panel {
  background: #fff; border-radius: 22px; padding: 14px;
  box-shadow: var(--shmd);
  display: flex; flex-direction: column; align-items: center; gap: 10px;
  min-height: 280px;
}
.panel-title { font-family: 'Fredoka One', cursive; font-size: .95rem; color: var(--brown); }

/* Tray */
.tray-grid {
  display: flex; flex-wrap: wrap; gap: 9px;
  justify-content: center; align-content: flex-start;
  padding: 9px; min-height: 190px; width: 100%;
  background: #FFF3E0; border: 2px dashed #FFCC80; border-radius: 14px;
}
.tray-grid.empty-tray {
  align-items: center; justify-content: center;
  font-family: 'Fredoka One', cursive; font-size: .9rem; color: #FFAB40;
}
.slice-item {
  width: 74px; height: 74px; background: #fff; border-radius: 12px;
  box-shadow: var(--shsm);
  display: flex; align-items: center; justify-content: center;
  cursor: grab; position: relative;
  touch-action: none; user-select: none; -webkit-user-select: none;
  transition: transform .15s, box-shadow .15s, opacity .2s;
  border: 2px solid transparent;
}
.slice-item:hover { transform: scale(1.09) translateY(-3px) rotate(-2deg); box-shadow: var(--shmd); border-color: var(--cheese); }
.slice-item.is-dragging { opacity: .22; transform: scale(.94); cursor: grabbing; }
.slice-item svg { pointer-events: none; width: 60px; height: 60px; }
.slice-num { position: absolute; bottom: 3px; right: 6px; font-size: .58rem; font-weight: 800; color: var(--brown); opacity: .6; }

/* Plate */
.plate-wrap { display: flex; flex-direction: column; align-items: center; gap: 10px; }
.plate-zone {
  position: relative; width: 220px; height: 220px; border-radius: 50%;
  transition: box-shadow .2s, transform .15s; cursor: default;
}
.plate-zone.drop-hover {
  box-shadow: 0 0 0 5px var(--green), 0 0 24px rgba(6,214,160,.4);
  transform: scale(1.03);
}
.plate-zone svg { width: 100%; height: 100%; overflow: visible; }
.plate-hint { font-size: .75rem; font-weight: 700; color: #ccc; text-align: center; max-width: 200px; }
.counter-pill {
  font-family: 'Fredoka One', cursive; font-size: 1.1rem;
  background: var(--cream); border: 2px solid var(--crust);
  border-radius: 30px; padding: 5px 20px; color: var(--dark); box-shadow: var(--shsm);
}
.counter-pill .cnt { color: var(--orange); }

/* ══ BUTTONS ══ */
.btn-row { display: flex; gap: 11px; flex-wrap: wrap; justify-content: center; }
.btn {
  font-family: 'Fredoka One', cursive; font-size: .98rem;
  padding: 10px 26px; border-radius: 30px; border: none; cursor: pointer;
  box-shadow: var(--shsm); transition: transform .18s, box-shadow .18s;
}
.btn:hover { transform: translateY(-3px); box-shadow: var(--shmd); }
.btn:active { transform: translateY(0); }
.btn-check { background: var(--green); color: #fff; }
.btn-clear { background: #fff; color: var(--dark); border: 2px solid #e0d5c8; }
.btn-danger { background: var(--red); color: #fff; }
.btn-back-result { background: #fff; color: var(--dark); border: 2px solid #e0d5c8; }

/* ══ FEEDBACK ══ */
.feedback {
  font-family: 'Fredoka One', cursive; font-size: 1.2rem;
  padding: 11px 26px; border-radius: 16px; text-align: center;
  display: none; width: 100%; max-width: 500px;
  animation: popIn .3s cubic-bezier(.175,.885,.32,1.275);
}
.feedback.show { display: block; }
.feedback.ok  { background: #d8f7ef; color: #057a55; border: 3px solid var(--green); }
.feedback.bad { background: #fde8ec; color: #c0152b; border: 3px solid var(--red); }

/* ══ DRAG GHOST ══ */
#drag-ghost {
  position: fixed; pointer-events: none; z-index: 9999;
  width: 74px; height: 74px;
  background: rgba(255,255,255,.93); border-radius: 14px;
  box-shadow: 0 14px 36px rgba(0,0,0,.35);
  display: none; align-items: center; justify-content: center;
  transform: translate(-50%,-50%) scale(1.15) rotate(4deg);
}
#drag-ghost svg { width: 60px; height: 60px; pointer-events: none; }
#drag-ghost.visible { display: flex; }


/* ══ INPUT SEDERHANAKAN ══ */
.simplify-panel {
  background: #fff; border-radius: 22px; padding: 20px;
  box-shadow: var(--shmd); text-align: center;
  width: 100%; max-width: 420px;
}
.simplify-label {
  font-family: 'Fredoka One', cursive; font-size: 1rem;
  color: var(--brown); margin-bottom: 14px;
}
.fraction-input-row {
  display: flex; align-items: center; justify-content: center;
  gap: 12px; margin-bottom: 18px;
}
.fraction-input-box {
  display: flex; flex-direction: column; align-items: center;
  gap: 6px;
}
.fraction-input {
  width: 80px; height: 60px; text-align: center;
  font-family: 'Fredoka One', cursive; font-size: 1.8rem;
  border: 3px solid var(--yellow); border-radius: 12px;
  background: #FFF8EE; color: var(--dark);
  transition: border-color .2s, transform .2s;
}
.fraction-input:focus {
  outline: none; border-color: var(--orange);
  transform: scale(1.05);
}
.fraction-slash {
  font-family: 'Fredoka One', cursive; font-size: 2.5rem;
  color: var(--brown); margin: 0 4px;
}
.hint-simplify {
  font-size: .85rem; color: #999; font-weight: 600;
  margin-top: 8px;
}


/* ══ RESULT MODAL ══ */
.modal-bg {
  position: fixed; inset: 0;
  background: rgba(45,27,14,.65); backdrop-filter: blur(5px);
  z-index: 500; display: flex; align-items: center; justify-content: center;
  opacity: 0; pointer-events: none; transition: opacity .35s;
}
.modal-bg.show { opacity: 1; pointer-events: all; }
.modal-card {
  background: #fff; border-radius: 26px;
  padding: 36px 40px; max-width: 420px; width: 92%;
  text-align: center; box-shadow: 0 24px 64px rgba(0,0,0,.35);
  display: flex; flex-direction: column; align-items: center; gap: 14px;
  animation: popIn .4s cubic-bezier(.175,.885,.32,1.275);
}
.res-emoji { font-size: 3.5rem; }
.res-title { font-family: 'Fredoka One', cursive; font-size: 1.8rem; color: var(--orange); }
.res-score {
  font-family: 'Fredoka One', cursive; font-size: 1.05rem; color: #555;
  background: var(--cream); border-radius: 14px;
  padding: 8px 22px; border: 2px solid #ffddb3;
}
.res-stars { font-size: 2rem; letter-spacing: 4px; min-height: 40px; }
.res-sub { font-size: .9rem; font-weight: 700; color: #aaa; }
.res-saving {
  font-family: 'Fredoka One', cursive; font-size: .8rem; color: #ccc;
}

/* ══ GAMEOVER FLASH ══ */
@keyframes heartLost {
  0%   { transform: scale(1.4); opacity: 1; }
  100% { transform: scale(0.6); opacity: .3; }
}

/* ══ ANIMATIONS ══ */
@keyframes popIn { from{transform:scale(.6);opacity:0} to{transform:scale(1);opacity:1} }
@keyframes plateWrong { 0%,100%{transform:translateX(0)} 20%,60%{transform:translateX(-8px)} 40%,80%{transform:translateX(8px)} }
@keyframes plateCorrect { 0%,100%{transform:scale(1)} 40%{transform:scale(1.06)} 70%{transform:scale(.97)} }
.anim-wrong   { animation: plateWrong   .45s ease; }
.anim-correct { animation: plateCorrect .45s ease; }
@keyframes cfFall { to { transform: translateY(110vh) rotate(720deg); opacity: 0; } }
.confetti-dot { position: fixed; pointer-events: none; z-index: 9998; border-radius: 3px; animation: cfFall linear forwards; }

@keyframes starPop {
  0%   { transform: scale(0) rotate(-30deg); opacity: 0; }
  60%  { transform: scale(1.35) rotate(6deg); opacity: 1; }
  100% { transform: scale(1) rotate(0); }
}
.star-anim { display: inline-block; animation: starPop .45s cubic-bezier(.175,.885,.32,1.275) both; }
.star-anim:nth-child(2) { animation-delay: .14s; }
.star-anim:nth-child(3) { animation-delay: .28s; }
.star-empty { display: inline-block; opacity: .2; filter: grayscale(1); }

@media(max-width: 768px) {
  header h1 { font-size: 1.1rem; }
  .hud-badge { font-size: .75rem; padding: 4px 8px; }
  .modal-card { padding: 28px 20px; }
}
</style>
@endpush

@section('content')

<!-- ══ INTRO SCREEN ══ -->
<div class="intro-screen" id="introScreen">
  <div class="intro-card">
    <div class="intro-pizza-icon">🍕</div>
    <div class="intro-title">{{ $level->nama_level }}</div>

    <div class="intro-badges">
      <div class="intro-badge">📋 {{ $level->soals->count() }} Soal</div>
      <div class="intro-badge">❤️ {{ $level->lives }} Nyawa</div>
      <div class="intro-badge">⭐ {{ $level->xp_reward }} XP</div>
    </div>

    <hr class="intro-divider">

    <div class="intro-soal-header">📝 Daftar Soal:</div>
        <div class="intro-soal-list">
          @foreach($level->soals->sortBy('urutan') as $soal)
            <div class="intro-soal-item">
              <div class="intro-soal-num">{{ $soal->urutan }}.</div>
              <div class="intro-soal-text">{{ $soal->deskripsi }}</div>
              {{-- Hapus intro-soal-frac --}}
            </div>
          @endforeach
        </div>
    <!-- <div class="intro-soal-list">
      @foreach($level->soals->sortBy('urutan') as $soal)
        <div class="intro-soal-item">
          <div class="intro-soal-num">{{ $soal->urutan }}.</div>
          <div>
            <div class="intro-soal-text">{{ $soal->deskripsi }}</div>
            <div class="intro-soal-frac">
              Pecahan:
              <strong>{{ $soal->pembilang }}/{{ $soal->penyebut }}</strong>
              dari {{ $soal->total_potongan }} potongan
            </div>
          </div>
        </div>
      @endforeach
    </div> -->

    <button class="btn-start" onclick="startGame()">🎮 Mulai Game!</button>
  </div>
</div>

<!-- Drag Ghost -->
<div id="drag-ghost"></div>

<!-- ══ RESULT MODAL ══ -->
<div class="modal-bg" id="resultModal">
  <div class="modal-card">
    <div class="res-emoji" id="resEmoji">🏆</div>
    <div class="res-title" id="resTitle">Selesai!</div>
    <div class="res-score" id="resScore">Benar: 0/0</div>
    <div class="res-stars" id="resStars"></div>
    <div class="res-sub"   id="resSub"></div>
    <div class="res-saving" id="resSaving">💾 Menyimpan hasil...</div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-top:4px;">
      <a class="btn btn-back-result" id="btnNextSoal" href="#">
        Lanjut Soal ➡️
      </a>
    </div>
  </div>
</div>

<!-- ══ GAME UI ══ -->
<div id="gameUI" style="display:none;">

  <header>
    <h1>🍕 {{ $level->nama_level }}</h1>
    <div class="hud">
      <div class="hud-badge">✅ <span id="scoreDisplay">0</span>/{{ $level->soals->count() }}</div>
      <div class="hud-badge" id="livesDisplay">❤️</div>
    </div>
  </header>

  <div class="game-wrap">

    <!-- Progress bar -->
    <div class="q-meta">
      <div class="q-meta-label">Soal <span id="qNum">1</span>/{{ $level->soals->count() }}</div>
      <div class="progress-track">
        <div class="progress-fill" id="progressFill" style="width:0%"></div>
      </div>
    </div>

    <!-- Question card -->
    <div class="question-card">
      <div class="q-deskripsi" id="qDeskripsi"></div>
      <div class="q-label">Seret potongan pizza ke piring!</div>
      <div class="q-text">Susun <span id="fracBox"></span> bagian pizza</div>
    </div>

    <!-- Game area -->
    <div class="game-area" id="gameAreaPotong">
      <!-- Tray -->
      <div class="panel">
        <div class="panel-title">🍕 Potongan Pizza</div>
        <div class="tray-grid" id="trayGrid"></div>
      </div>
      <!-- Plate -->
      <div class="panel">
        <div class="panel-title">🍽️ Piring Saji</div>
        <div class="plate-wrap">
          <div class="plate-zone" id="plateZone">
            <svg id="plateSvg" viewBox="-130 -130 260 260"></svg>
          </div>
          <div class="counter-pill">
            Potongan: <span class="cnt" id="placedCnt">0</span> / <span id="neededCnt">?</span>
          </div>
          <div class="plate-hint">Klik potongan di piring untuk mengembalikannya</div>
        </div>
      </div>
    </div>

    <!-- Mode Sederhanakan -->
    <div class="simplify-panel" id="gameAreaSederhanakan" style="display:none;">
      <div class="simplify-label">✏️ Sederhanakan Pecahan Ini</div>
      <div class="fraction-input-row">
        <div class="fraction-input-box">
          <input type="number" class="fraction-input" id="inputPembilang" 
                min="1" placeholder="?" autocomplete="off">
          <small style="color:#aaa;font-size:.7rem;">Pembilang</small>
        </div>
        <div class="fraction-slash">/</div>
        <div class="fraction-input-box">
          <input type="number" class="fraction-input" id="inputPenyebut" 
                min="1" placeholder="?" autocomplete="off">
          <small style="color:#aaa;font-size:.7rem;">Penyebut</small>
        </div>
      </div>
      <div class="hint-simplify">
        💡 Masukkan bentuk paling sederhana dari pecahan di atas
      </div>
    </div>

    <!-- Feedback -->
    <div class="feedback" id="feedback"></div>

    <!-- Buttons -->
    <div class="btn-row">
      <button class="btn btn-clear" onclick="clearPlate()">🔄 Kosongkan</button>
      <button class="btn btn-check" id="btnCheck" onclick="checkAnswer()">✅ Cek Jawaban</button>
    </div>

  </div>
</div>

@endsection

@section('script')
<script>
/* ════════════════════════════════════
   DATA FROM PHP
════════════════════════════════════ */
const LEVEL_DATA = @json($levelData);

const CSRF_TOKEN = '{{ csrf_token() }}';
const SAVE_URL   = '{{ route("pizza.complete", $level->id) }}';
const CHECK_URL  = '{{ route("pizza.check", $level->id) }}';
/* ════════════════════════════════════
   GAME STATE
════════════════════════════════════ */
const gState = {
  soalIdx:      0,
  livesLeft:    LEVEL_DATA.lives,
  totalCorrect: 0,
  answered:     false,
  plate:        [],
  tray:         [],
  saved:        false,
};

/* ════════════════════════════════════
   HELPERS
════════════════════════════════════ */
const currentSoal = () => LEVEL_DATA.soals[gState.soalIdx];
const totalSoals  = () => LEVEL_DATA.soals.length;
const currentDen  = () => currentSoal().total_potongan;

/* ════════════════════════════════════
   SVG HELPERS
════════════════════════════════════ */
const NS   = 'http://www.w3.org/2000/svg';
const PR   = 110;
const CEXT = 10;
const C = {
  crust:'#C97D4E', sauce:'#E63946', cheese:'#F4A261',
  pepOuter:'#8B1A1A', pepInner:'#c0392b',
  olive:'#2d6a4f', divider:'#7B3F00',
  ghost:'#FFF3E0', ghostStroke:'#FFCC80',
};

function svgEl(tag, attrs = {}) {
  const e = document.createElementNS(NS, tag);
  for (const [k, v] of Object.entries(attrs)) e.setAttribute(k, String(v));
  return e;
}
function wedge(r, a1, a2) {
  const large = (a2 - a1 > Math.PI) ? 1 : 0;
  const x1 = r*Math.cos(a1), y1 = r*Math.sin(a1);
  const x2 = r*Math.cos(a2), y2 = r*Math.sin(a2);
  return `M 0 0 L ${x1.toFixed(2)} ${y1.toFixed(2)} A ${r} ${r} 0 ${large} 1 ${x2.toFixed(2)} ${y2.toFixed(2)} Z`;
}
function toppings(slotIdx, n, r) {
  const step = (2*Math.PI)/n;
  const mid  = -Math.PI/2 + step*slotIdx + step/2;
  const seed = (slotIdx*13 + n*7) % 10;
  const arr  = [];
  arr.push({ type:'pep', x: r*0.57*Math.cos(mid), y: r*0.57*Math.sin(mid) });
  if (seed < 5) arr.push({ type:'olive', x: r*0.33*Math.cos(mid+0.35), y: r*0.33*Math.sin(mid+0.35) });
  return arr;
}

/* ════════════════════════════════════
   LIVES UI
════════════════════════════════════ */
function renderLives() {
  let html = '';
  for (let i = 0; i < LEVEL_DATA.lives; i++) {
    html += i < gState.livesLeft ? '❤️' : '🖤';
  }
  document.getElementById('livesDisplay').innerHTML = html;
}

/* ════════════════════════════════════
   START GAME
════════════════════════════════════ */
function startGame() {
  document.getElementById('introScreen').style.display = 'none';
  document.getElementById('gameUI').style.display = 'block';
  renderLives();
  loadQuestion();
}

/* ════════════════════════════════════
   LOAD QUESTION
════════════════════════════════════ */
function loadQuestion() {
  const soal = currentSoal();
  const den  = soal.total_potongan;
  const num  = soal.jawaban_benar;

  gState.answered = false;

  // Question card
  document.getElementById('qDeskripsi').textContent = soal.deskripsi;
  
  // Progress
  document.getElementById('qNum').textContent         = gState.soalIdx + 1;
  document.getElementById('progressFill').style.width = (gState.soalIdx / totalSoals() * 100) + '%';
  document.getElementById('scoreDisplay').textContent = gState.totalCorrect;

  hideFeedback();

  // ═══ CEK TIPE SOAL ═══
  if (soal.tipe_soal === 'sederhanakan') {
    // MODE SEDERHANAKAN
    document.getElementById('fracBox').innerHTML = `
      <span class="frac-box">
        <span class="frac-top">${soal.pembilang}</span>
        <span class="frac-line"></span>
        <span class="frac-bot">${soal.penyebut}</span>
      </span>`;
    
    document.querySelector('.q-label').textContent = 'Sederhanakan pecahan ini!';
    document.querySelector('.q-text').innerHTML = 
      `Bentuk sederhana dari <span id="fracBox"></span>`;
    document.getElementById('fracBox').innerHTML = `
      <span class="frac-box">
        <span class="frac-top">${soal.pembilang}</span>
        <span class="frac-line"></span>
        <span class="frac-bot">${soal.penyebut}</span>
      </span>`;

    // Sembunyikan drag-drop, tampilkan input
    document.getElementById('gameAreaPotong').style.display = 'none';
    document.getElementById('gameAreaSederhanakan').style.display = 'block';
    
    // Reset input
    document.getElementById('inputPembilang').value = '';
    document.getElementById('inputPenyebut').value = '';
    document.getElementById('inputPembilang').focus();

  } else {
    // MODE POTONG (logic lama)
    document.getElementById('fracBox').innerHTML = `
      <span class="frac-box">
        <span class="frac-top">${soal.pembilang}</span>
        <span class="frac-line"></span>
        <span class="frac-bot">${soal.penyebut}</span>
      </span>`;
    
    document.querySelector('.q-label').textContent = 'Seret potongan pizza ke piring!';
    document.querySelector('.q-text').innerHTML = 
      `Susun <span id="fracBox"></span> bagian pizza`;
    document.getElementById('fracBox').innerHTML = `
      <span class="frac-box">
        <span class="frac-top">${soal.pembilang}</span>
        <span class="frac-line"></span>
        <span class="frac-bot">${soal.penyebut}</span>
      </span>`;

    // Tampilkan drag-drop, sembunyikan input
    document.getElementById('gameAreaPotong').style.display = 'grid';
    document.getElementById('gameAreaSederhanakan').style.display = 'none';

    gState.plate = Array(den).fill(null);
    gState.tray  = Array.from({ length: den }, (_, i) => i);
    gState.tray.sort(() => Math.random() - .5);

    document.getElementById('neededCnt').textContent = `? dari ${den}`;
    document.getElementById('placedCnt').textContent = '0';

    drawPlate();
    drawTray();
  }
}

/* ════════════════════════════════════
   DRAW PLATE
════════════════════════════════════ */
function drawPlate() {
  const svg = document.getElementById('plateSvg');
  svg.innerHTML = '';
  const den  = currentDen();
  const step = (2*Math.PI)/den;
  const off  = -Math.PI/2;

  svg.appendChild(svgEl('circle', { cx:0, cy:6, r:PR+CEXT+4, fill:'rgba(0,0,0,.18)' }));
  svg.appendChild(svgEl('circle', { cx:0, cy:0, r:PR+CEXT,   fill:C.crust }));

  for (let i = 0; i < den; i++) {
    const a1 = off + i*step, a2 = off + (i+1)*step;
    if (gState.plate[i] !== null) {
      svg.appendChild(svgEl('path', { d:wedge(PR,a1,a2), fill:C.sauce }));
      svg.appendChild(svgEl('path', { d:wedge(PR,a1,a2), fill:C.cheese, opacity:.6 }));
      toppings(i, den, PR).forEach(t => {
        if (t.type === 'pep') {
          svg.appendChild(svgEl('circle', { cx:t.x.toFixed(1), cy:t.y.toFixed(1), r:10, fill:C.pepOuter }));
          svg.appendChild(svgEl('circle', { cx:t.x.toFixed(1), cy:t.y.toFixed(1), r:5,  fill:C.pepInner, opacity:.7 }));
        } else {
          svg.appendChild(svgEl('circle', { cx:t.x.toFixed(1), cy:t.y.toFixed(1), r:7,  fill:C.olive }));
        }
      });
      // Clickable hit area to remove slice
      const hit = svgEl('path', { d:wedge(PR,a1,a2), fill:'transparent', stroke:C.divider, 'stroke-width':2.5, cursor:'pointer' });
      hit.addEventListener('pointerdown', e => { e.stopPropagation(); if (!gState.answered) removeFromPlate(i); });
      svg.appendChild(hit);
    } else {
      svg.appendChild(svgEl('path', { d:wedge(PR,a1,a2), fill:C.ghost, stroke:C.ghostStroke, 'stroke-width':2, 'stroke-dasharray':'7 3' }));
    }
  }

  for (let i = 0; i < den; i++) {
    const a = off + i*step;
    svg.appendChild(svgEl('line', {
      x1:0, y1:0,
      x2:((PR+CEXT)*Math.cos(a)).toFixed(2), y2:((PR+CEXT)*Math.sin(a)).toFixed(2),
      stroke:C.divider, 'stroke-width':2.5,
    }));
  }
  svg.appendChild(svgEl('circle', { cx:0, cy:0, r:6, fill:C.crust }));
}

/* ════════════════════════════════════
   BUILD MINI SLICE SVG
════════════════════════════════════ */
function buildSliceSVG(n) {
  const step = (2*Math.PI)/n;
  const a1   = -Math.PI/2 - step/2;
  const a2   = -Math.PI/2 + step/2;
  const r    = 27;
  const svg  = document.createElementNS(NS, 'svg');
  svg.setAttribute('viewBox', '-32 -32 64 64');
  svg.setAttribute('width',  '60');
  svg.setAttribute('height', '60');
  svg.appendChild(svgEl('path', { d:wedge(r+3,a1,a2), fill:'rgba(0,0,0,.12)', transform:'translate(0,2)' }));
  svg.appendChild(svgEl('path', { d:wedge(r+2,a1,a2), fill:C.crust }));
  svg.appendChild(svgEl('path', { d:wedge(r,a1,a2),   fill:C.sauce }));
  svg.appendChild(svgEl('path', { d:wedge(r,a1,a2),   fill:C.cheese, opacity:.6 }));
  svg.appendChild(svgEl('circle', { cx:0, cy:-(r*0.55), r:7,   fill:C.pepOuter }));
  svg.appendChild(svgEl('circle', { cx:0, cy:-(r*0.55), r:3.5, fill:C.pepInner, opacity:.7 }));
  const lx1 = (r+2)*Math.cos(a1), ly1 = (r+2)*Math.sin(a1);
  const lx2 = (r+2)*Math.cos(a2), ly2 = (r+2)*Math.sin(a2);
  svg.appendChild(svgEl('line', { x1:0, y1:0, x2:lx1.toFixed(1), y2:ly1.toFixed(1), stroke:C.divider, 'stroke-width':1.5 }));
  svg.appendChild(svgEl('line', { x1:0, y1:0, x2:lx2.toFixed(1), y2:ly2.toFixed(1), stroke:C.divider, 'stroke-width':1.5 }));
  svg.appendChild(svgEl('circle', { cx:0, cy:0, r:3, fill:C.crust }));
  return svg;
}

/* ════════════════════════════════════
   DRAW TRAY
════════════════════════════════════ */
function drawTray() {
  const grid = document.getElementById('trayGrid');
  const den  = currentDen();
  grid.innerHTML = '';
  if (gState.tray.length === 0) {
    grid.classList.add('empty-tray');
    grid.textContent = 'Semua potongan dipindahkan!';
    return;
  }
  grid.classList.remove('empty-tray');
  gState.tray.forEach(si => {
    const item = document.createElement('div');
    item.className = 'slice-item';
    item.dataset.slice = si;
    item.appendChild(buildSliceSVG(den));
    const lbl = document.createElement('span');
    lbl.className = 'slice-num';
    lbl.textContent = `1/${den}`;
    item.appendChild(lbl);
    item.addEventListener('pointerdown', onSlicePointerDown);
    grid.appendChild(item);
  });
}

/* ════════════════════════════════════
   PLATE ACTIONS
════════════════════════════════════ */
function placeOnPlate(sliceIdx) {
  const slot = gState.plate.indexOf(null);
  if (slot === -1) return false;
  gState.plate[slot] = sliceIdx;
  const ti = gState.tray.indexOf(sliceIdx);
  if (ti !== -1) gState.tray.splice(ti, 1);
  updatePlate();
  return true;
}
function removeFromPlate(slotIdx) {
  if (gState.answered) return;
  const si = gState.plate[slotIdx];
  if (si === null) return;
  gState.plate[slotIdx] = null;
  gState.tray.push(si);
  updatePlate();
}
function clearPlate() {
  if (gState.answered) return;
  const den = currentDen();
  for (let i = 0; i < den; i++) {
    if (gState.plate[i] !== null) { gState.tray.push(gState.plate[i]); gState.plate[i] = null; }
  }
  updatePlate();
  hideFeedback();
}
function updatePlate() {
  const placed = gState.plate.filter(s => s !== null).length;
  document.getElementById('placedCnt').textContent = placed;
  drawPlate();
  drawTray();
}

/* ════════════════════════════════════
   DRAG & DROP
════════════════════════════════════ */
const ghost = document.getElementById('drag-ghost');
let drag = null;

function onSlicePointerDown(e) {
  if (gState.answered) return;
  e.preventDefault();
  e.currentTarget.setPointerCapture(e.pointerId);
  const si = parseInt(e.currentTarget.dataset.slice, 10);
  drag = { sliceIdx: si, sourceEl: e.currentTarget };
  ghost.innerHTML = '';
  ghost.appendChild(buildSliceSVG(currentDen()));
  ghost.classList.add('visible');
  e.currentTarget.classList.add('is-dragging');
  moveGhost(e.clientX, e.clientY);
  e.currentTarget.addEventListener('pointermove',   onPointerMove);
  e.currentTarget.addEventListener('pointerup',     onPointerUp);
  e.currentTarget.addEventListener('pointercancel', onPointerUp);
}
function onPointerMove(e) {
  e.preventDefault();
  moveGhost(e.clientX, e.clientY);
  document.getElementById('plateZone').classList.toggle('drop-hover', isOverPlate(e.clientX, e.clientY));
}
function onPointerUp(e) {
  e.currentTarget.removeEventListener('pointermove',   onPointerMove);
  e.currentTarget.removeEventListener('pointerup',     onPointerUp);
  e.currentTarget.removeEventListener('pointercancel', onPointerUp);
  ghost.classList.remove('visible');
  ghost.innerHTML = '';
  document.getElementById('plateZone').classList.remove('drop-hover');
  if (drag) {
    drag.sourceEl.classList.remove('is-dragging');
    if (isOverPlate(e.clientX, e.clientY)) {
      if (!placeOnPlate(drag.sliceIdx)) flashPlate('wrong');
    }
    drag = null;
  }
}
function moveGhost(cx, cy) { ghost.style.left = cx + 'px'; ghost.style.top = cy + 'px'; }
function isOverPlate(cx, cy) {
  const r = document.getElementById('plateZone').getBoundingClientRect();
  return Math.hypot(cx - (r.left + r.width/2), cy - (r.top + r.height/2)) <= r.width/2;
}
function flashPlate(type) {
  const pz = document.getElementById('plateZone');
  pz.classList.remove('anim-wrong', 'anim-correct');
  void pz.offsetWidth;
  pz.classList.add(type === 'wrong' ? 'anim-wrong' : 'anim-correct');
}

/* ════════════════════════════════════
   CHECK ANSWER
════════════════════════════════════ */
const OK_MSGS  = ['🎉 Luar biasa!','✨ Kamu hebat!','🍕 Benar!','🌟 Sempurna!','👏 Mantap!'];
const BAD_MSGS = ['😅 Kurang tepat!','🤔 Coba lagi ya!','💪 Hampir benar!','📚 Semangat!'];

// Ganti seluruh fungsi checkAnswer():
async function checkAnswer() {
  if (gState.answered) return;

  const soal = currentSoal();
  let body = { soal_id: soal.id };

  if (soal.tipe_soal === 'sederhanakan') {
    const inputP = parseInt(document.getElementById('inputPembilang').value);
    const inputS = parseInt(document.getElementById('inputPenyebut').value);
    if (!inputP || !inputS || inputP < 1 || inputS < 1) {
      showFeedback('⚠️ Isi pembilang dan penyebut dengan benar!', false);
      return;
    }
    body.jawaban_pembilang = inputP;
    body.jawaban_penyebut  = inputS;
  } else {
    body.placed = gState.plate.filter(s => s !== null).length;
  }

  // Disable tombol sementara nunggu response
  document.getElementById('btnCheck').disabled = true;

  let isRight = false;
  try {
    const res  = await fetch(CHECK_URL, {
      method:  'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
      body:    JSON.stringify(body),
    });
    const data = await res.json();
    isRight = data.correct;
  } catch (err) {
    showFeedback('⚠️ Gagal menghubungi server!', false);
    document.getElementById('btnCheck').disabled = false;
    return;
  }

  document.getElementById('btnCheck').disabled = false;

  if (isRight) {
    gState.answered = true;
    gState.totalCorrect++;
    document.getElementById('scoreDisplay').textContent = gState.totalCorrect;
    showFeedback(OK_MSGS[Math.floor(Math.random() * OK_MSGS.length)], true);
    if (soal.tipe_soal === 'potong') flashPlate('correct');
    spawnConfetti();
    setTimeout(async () => {
      gState.soalIdx++;
      if (gState.soalIdx >= totalSoals()) {
          showResult(true);
          await saveProgress(true);
      } else {
        loadQuestion();
      }
    }, 1000);

  } else {
    gState.livesLeft = Math.max(0, gState.livesLeft - 1);
    renderLives();

    let hint = '';
    if (soal.tipe_soal === 'sederhanakan') {
      hint = '❌ Belum tepat! Coba periksa lagi.';
    } else {
      const placed = body.placed;
      hint = `❌ Jumlah potongan belum tepat!`;
    }
    showFeedback(hint + ' ' + BAD_MSGS[Math.floor(Math.random() * BAD_MSGS.length)], false);
    if (soal.tipe_soal === 'potong') flashPlate('wrong');

    if (gState.livesLeft <= 0) {
      gState.answered = true;
      setTimeout(async () => { showResult(false); await saveProgress(false); }, 900);
    }
  }
} 
/* ════════════════════════════════════
   KE HALAMAN SOAL BERIKUTNYA
════════════════════════════════════ */
  async function finishGameAndGoToSoal(levelId) {
    try {
      const res = await fetch(`/game/${levelId}/complete`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': CSRF_TOKEN,
        }
      });

      const data = await res.json();

      if (data.success && data.paket_id) {
        // 🔥 langsung ke soal
        window.location.href = `/Siswa/soal/${data.paket_id}`;
      } else {
        alert('Soal belum tersedia 😢');
      }

    } catch (err) {
      console.error(err);
      alert('Terjadi error');
    }
  }

/* ════════════════════════════════════
   SHOW RESULT MODAL
════════════════════════════════════ */
// Ganti fungsi showResult
function showResult(isWin) {
  const total = totalSoals();
  const pct   = gState.totalCorrect / total;
  const stars = pct === 1 ? 3 : pct >= 0.5 ? 2 : pct > 0 ? 1 : 0;

  const configs = {
    win: [
      { s:3, emoji:'🏆', title:'Sempurna!',    sub:'Kamu master pecahan pizza!' },
      { s:2, emoji:'🎉', title:'Bagus Sekali!', sub:'Hampir sempurna, tetap semangat!' },
      { s:1, emoji:'👍', title:'Lumayan!',      sub:'Terus berlatih ya!' },
      { s:0, emoji:'💪', title:'Selesai!',      sub:'Coba lagi untuk hasil lebih baik.' },
    ],
    lose: { emoji:'😢', title:'Kehabisan Nyawa!', sub:'Jangan menyerah, coba lagi!' },
  };

  let emoji, title, sub;
  if (isWin) {
    const d = configs.win.find(x => x.s === stars) || configs.win[3];
    emoji = d.emoji; title = d.title; sub = d.sub;
  } else {
    emoji = configs.lose.emoji; title = configs.lose.title; sub = configs.lose.sub;
  }

  document.getElementById('resEmoji').textContent = emoji;
  document.getElementById('resTitle').textContent = title;
  document.getElementById('resScore').textContent = `Benar: ${gState.totalCorrect} / ${total}`;
  document.getElementById('resSub').textContent   = sub;

  let starsHtml = '';
  for (let i = 0; i < 3; i++) {
    starsHtml += i < stars
      ? `<span class="star-anim" style="animation-delay:${i*.14}s">⭐</span>`
      : `<span class="star-empty">⭐</span>`;
  }
  document.getElementById('resStars').innerHTML = starsHtml;

  // 🔥 Sembunyikan tombol soal dulu, tunggu saveProgress selesai
  document.getElementById('btnNextSoal').style.display = 'none';

  document.getElementById('resultModal').classList.add('show');

  if (isWin && stars >= 2) setTimeout(spawnConfetti, 300);
}

// Ganti saveProgress — setelah simpan, munculkan tombol soal
async function saveProgress(isCompleted) {
  if (gState.saved) return;
  gState.saved = true;

  try {
    const res = await fetch(SAVE_URL, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': CSRF_TOKEN,
      },
      body: JSON.stringify({
        is_completed: Boolean(isCompleted),
        score: Number(gState.totalCorrect),
        total: Number(totalSoals()),
      }),
    });

    const data = await res.json();

    if (data.success) {
      document.getElementById('resSaving').textContent = '✅ Hasil berhasil disimpan!';

      // 🔥 Jika ada paket soal, munculkan tombol
      if (data.paket_id) {
        const btn = document.getElementById('btnNextSoal');
        btn.href = `/Siswa/soal/${data.paket_id}`;
        btn.style.display = 'inline-flex';
        btn.textContent = '📝 Kerjakan Soal ➡️';
      } else {
        document.getElementById('resSaving').textContent += ' (Soal belum tersedia)';
      }
    } else {
      throw new Error();
    }

  } catch (err) {
    console.error('Save failed:', err);
    document.getElementById('resSaving').textContent = '⚠️ Gagal menyimpan hasil.';
  }
}

/* ════════════════════════════════════
   RETRY
════════════════════════════════════ */
function retryLevel() {
  gState.soalIdx      = 0;
  gState.livesLeft    = LEVEL_DATA.lives;
  gState.totalCorrect = 0;
  gState.answered     = false;
  gState.saved        = false;
  document.getElementById('resultModal').classList.remove('show');
  document.getElementById('resSaving').textContent = '💾 Menyimpan hasil...';
  renderLives();
  loadQuestion();
}

/* ════════════════════════════════════
   FEEDBACK
════════════════════════════════════ */
function showFeedback(msg, ok) {
  const fb = document.getElementById('feedback');
  fb.textContent = msg;
  fb.className = 'feedback show ' + (ok ? 'ok' : 'bad');
}
function hideFeedback() {
  document.getElementById('feedback').className = 'feedback';
}

/* ════════════════════════════════════
   CONFETTI
════════════════════════════════════ */
function spawnConfetti() {
  const cols = ['#FF6B35','#FFD166','#06D6A0','#E63946','#F4A261','#118AB2'];
  for (let i = 0; i < 42; i++) {
    const d  = document.createElement('div');
    const sz = 5 + Math.random() * 8;
    d.className = 'confetti-dot';
    d.style.cssText = `width:${sz}px;height:${sz}px;background:${cols[i%cols.length]};left:${Math.random()*100}vw;top:-10px;animation-duration:${.75+Math.random()*.85}s;animation-delay:${Math.random()*.35}s`;
    document.body.appendChild(d);
    d.addEventListener('animationend', () => d.remove());
  }
}
</script>
@endsection