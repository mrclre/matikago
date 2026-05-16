@extends('Components.Navbar')
@section('title', 'Fruit Basket - MatikaGo')
@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700&display=swap');
:root {
  --sky1:#4FA3D1; --sky2:#B0E0FF;
  --grass1:#5aad32; --grass2:#2d5a1b;
  --card:rgba(255,255,255,0.92);
  --shadow:0 8px 20px rgba(0,0,0,0.2);
  --primary:#f5a623; --danger:#e03030;
  --bar-h:64px;
}
*{box-sizing:border-box;margin:0;padding:0}

html,body{height:100%;overflow:hidden;}

#game-wrap{
  font-family:'Nunito',sans-serif;
  height:calc(100vh - var(--bar-h));
  margin-top:var(--bar-h);
  position:relative;
  overflow:hidden;
  background:linear-gradient(180deg,var(--sky1),var(--sky2) 40%,#90EE90 40%,#228B22);
}
#ground{position:absolute;bottom:0;width:100%;height:70px;background:linear-gradient(180deg,var(--grass1),var(--grass2));}
#grass-strip{position:absolute;bottom:65px;width:100%;height:10px;background:#7ed957;}

/* HUD */
#hud{position:absolute;top:15px;left:0;right:0;display:flex;justify-content:space-between;padding:0 15px;z-index:20;}
.box{background:var(--card);border-radius:14px;padding:8px 16px;box-shadow:var(--shadow);text-align:center;}
.label{font-size:11px;color:#777;font-weight:700;text-transform:uppercase;}
.value{font-family:'Fredoka One';font-size:22px;}
#target-box{background:#ffe066}
#hearts{font-size:18px}

/* PROGRESS */
#progress-bar{position:absolute;top:90px;left:50%;transform:translateX(-50%);width:220px;}
#pb-track{height:10px;background:rgba(0,0,0,0.2);border-radius:10px;overflow:hidden;}
#pb-fill{height:100%;background:linear-gradient(90deg,var(--primary),var(--danger));transition:width .2s;width:0%}
#pb-label{text-align:center;font-size:12px;margin-top:4px;color:#fff;}

#arena{position:absolute;inset:0;width:100%;height:100%;}
.item{position:absolute;font-size:34px;user-select:none;pointer-events:none;}

#basket{
  position:absolute;font-size:48px;
  bottom:80px;left:50%;
  transform:translateX(-50%);
  pointer-events:none;user-select:none;
}

/* ── OVERLAY BASE ── */
#overlay{
  position:absolute;inset:0;
  background:rgba(0,0,0,0.65);
  display:flex;flex-direction:column;
  align-items:center;justify-content:center;
  gap:15px;z-index:30;
}
#overlay h1{font-family:'Fredoka One';color:#fff;font-size:36px;text-align:center;}
#overlay p{color:#eee;max-width:300px;text-align:center;line-height:1.5;}
.ov-btn{
  background:var(--primary);border:none;padding:12px 30px;
  border-radius:50px;font-family:'Fredoka One';color:#fff;
  cursor:pointer;font-size:18px;transition:.2s;text-decoration:none;
  display:inline-block;
}
.ov-btn:hover{transform:scale(1.08);}
.ov-btn.secondary{background:#555;}

/* ── WIN CARD ── */
#win-card{
  background:linear-gradient(135deg,#1a1a2e,#16213e);
  border:2px solid rgba(255,215,0,0.4);
  border-radius:24px;
  padding:32px 40px;
  display:flex;flex-direction:column;
  align-items:center;gap:16px;
  box-shadow:0 0 60px rgba(255,215,0,0.15);
  animation:cardPop .5s cubic-bezier(0.34,1.56,0.64,1) forwards;
}
@keyframes cardPop{
  from{transform:scale(0.5);opacity:0}
  to{transform:scale(1);opacity:1}
}

.loader {
  width: 40px;
  height: 40px;
  border: 5px solid rgba(255,255,255,0.2);
  border-top: 5px solid #FFD700;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

/* ── STARS ── */
.stars-row{display:flex;gap:8px;align-items:flex-end;margin:8px 0;}
.star{
  font-size:52px;
  filter:grayscale(1) opacity(0.3);
  transform:scale(0.7);
  transition:filter .3s, transform .3s;
}
.star.lit{
  filter:drop-shadow(0 0 12px #FFD700) drop-shadow(0 0 24px #FFA500);
  transform:scale(1.1);
  animation:starPop .4s cubic-bezier(0.34,1.56,0.64,1) forwards;
}
.star.lit.big{font-size:64px;}
@keyframes starPop{
  0%{transform:scale(0)}
  70%{transform:scale(1.3)}
  100%{transform:scale(1.1)}
}

.win-title{
  font-family:'Fredoka One';
  font-size:32px;color:#FFD700;
  text-shadow:0 0 20px rgba(255,215,0,0.5);
}
.win-sub{color:rgba(255,255,255,0.7);font-size:14px;}
.win-score{
  font-family:'Fredoka One';font-size:28px;color:#fff;
  background:rgba(255,255,255,0.08);
  border-radius:12px;padding:8px 24px;
}

/* ── CONFETTI ── */
.confetti-piece{
  position:absolute;
  width:8px;height:8px;
  border-radius:2px;
  animation:confettiFall linear forwards;
  pointer-events:none;
  z-index:35;
}
@keyframes confettiFall{
  0%  {transform:translateY(-20px) rotate(0deg);  opacity:1;}
  100%{transform:translateY(110vh) rotate(720deg);opacity:0;}
}

/* EFFECTS */
.score-pop{
  position:absolute;pointer-events:none;
  font-size:16px;color:#fff;font-family:'Fredoka One';
  animation:scorePop .7s forwards;z-index:25;
}
@keyframes scorePop{0%{opacity:1;transform:translateY(0)}100%{opacity:0;transform:translateY(-50px)}}
</style>

<div id="game-wrap">
  <div id="ground"></div>
  <div id="grass-strip"></div>

  <div id="hud">
    <div class="box"><div class="label">Skor</div><div id="score-num" class="value">0</div></div>
    <div class="box" id="target-box"><div class="label">Target</div><div id="target-num" class="value">?</div></div>
    <div class="box"><div class="label">Nyawa</div><div id="hearts"></div></div>
  </div>

  <div id="progress-bar">
    <div id="pb-track"><div id="pb-fill"></div></div>
    <div id="pb-label">0 / 0</div>
  </div>

  <div id="arena">
    <div id="basket">🧺</div>
  </div>

  <!-- START / GAME OVER overlay -->
  <div id="overlay">
    <h1>{{ $level->deskripsi ?? 'Tangkaplah sesuatu disini!' }}</h1>
    <p>Tangkap <strong id="ov-target"></strong> sebanyak <strong id="ov-jumlah"></strong>x<br>dan hindari menangkap yang lainnya atau malah menjatuhkan target!</p>
    <button class="ov-btn" onclick="startGame()">Mulai 🚀</button>
  </div>

  <!-- WIN overlay -->
  <div id="win-overlay" style="position:absolute;inset:0;background:rgba(0,0,0,0.75);display:none;flex-direction:column;align-items:center;justify-content:center;z-index:30;">
    <div id="win-card">
      <div class="win-title">Berhasil! 🎉</div>
      <div class="stars-row">
        <div class="star" id="star1">⭐</div>
        <div class="star big" id="star2">⭐</div>
        <div class="star" id="star3">⭐</div>
      </div>
      <div class="win-score" id="win-score-text">Skor: 0</div>
      <div class="win-sub" id="win-sub-text">Tangkapan: 0</div>
      <div id="saving-box" style="display:none;flex-direction:column;align-items:center;gap:8px;">
        <div class="loader"></div>
        <div id="saving-text" style="color:#fff;font-size:14px;">Menyimpan progress...</div>
      </div>

      <div style="display:flex;gap:12px;margin-top:8px;">
        <button class="ov-btn secondary" onclick="startGame()">Main Lagi 🔄</button>
        <!-- <a id="btn-next" class="ov-btn" href="{{ url('/Siswa/lobby') }}">Ke Lobby 🏠</a> -->
         <a id="btn-next" class="ov-btn" href="javascript:void(0)" style="pointer-events:none;opacity:0.6;">
          Menyimpan...
        </a>
      </div>
    </div>
  </div>
</div>

<script src="{{ asset('js/game-completion.js') }}"></script>
<script>
window.csrfToken = "{{ csrf_token() }}";
const COMPLETE_URL = "{{ route('fruit.complete', $level->id) }}";
const CSRF_TOKEN = "{{ csrf_token() }}";
const LEVEL = {
  id:          {{ $level->id }},
  deskripsi:    @json($level->deskripsi ?? null),
  targetItem:   @json($level->target_item),
  targetJumlah: {{ $level->target_jumlah }},
  items:        @json($level->items),
  lives:        {{ $level->lives }},
  speed:        {{ $level->speed }},
};

const TARGET_ITEM   = LEVEL.targetItem;
const TARGET_JUMLAH = LEVEL.targetJumlah;
const ALL_ITEMS     = LEVEL.items;
const FALL_SPEED    = LEVEL.speed;

let score=0, lives=LEVEL.lives, caught=0;
let gameRunning=false, spawnTimer=null;

const arena      = document.getElementById('arena');
const basket     = document.getElementById('basket');
const scoreEl    = document.getElementById('score-num');
const targetEl   = document.getElementById('target-num');
const heartsEl   = document.getElementById('hearts');
const pbFill     = document.getElementById('pb-fill');
const pbLabel    = document.getElementById('pb-label');
const overlay    = document.getElementById('overlay');
const winOverlay = document.getElementById('win-overlay');

document.getElementById('ov-target').textContent = TARGET_ITEM;
document.getElementById('ov-jumlah').textContent = TARGET_JUMLAH;

// ── START ──
function startGame(){
  score=0; caught=0; lives=LEVEL.lives;
  scoreEl.textContent=0;
  targetEl.textContent=TARGET_ITEM;
  updateHearts(); updateProgress();
  arena.querySelectorAll('.item,.score-pop,.confetti-piece').forEach(e=>e.remove());
  overlay.style.display    = 'none';
  winOverlay.style.display = 'none';
  gameRunning=true;
  spawnLoop();
}

function updateHearts(){
  heartsEl.textContent = '❤️'.repeat(lives);
}

function updateProgress(){
  const percent = (caught / TARGET_JUMLAH) * 100;
  pbFill.style.width = percent + '%';
  pbLabel.textContent = `${caught} / ${TARGET_JUMLAH}`;
}

function showPop(text, x, y){
  const pop = document.createElement('div');
  pop.className = 'score-pop';
  pop.textContent = text;
  pop.style.left = x + 'px';
  pop.style.top = y + 'px';
  arena.appendChild(pop);
  setTimeout(() => pop.remove(), 700);
}

// ── SPAWN ──
function spawnLoop(){
  if(!gameRunning) return;
  spawnItem();
  const delay = Math.max(400, FALL_SPEED - caught*15);
  spawnTimer = setTimeout(spawnLoop, delay);
}

function spawnItem(){
  const emoji  = ALL_ITEMS[Math.floor(Math.random()*ALL_ITEMS.length)];
  const isBomb = emoji==='💣';
  const arenaRect = arena.getBoundingClientRect();
  const arenaW = arenaRect.width, arenaH = arenaRect.height;
  if(arenaW<10||arenaH<10) return;

  const el = document.createElement('div');
  el.classList.add('item');
  el.textContent=emoji;
  el.style.left=(Math.random()*(arenaW-60)+10)+'px';
  el.style.top='-50px';
  arena.appendChild(el);

  const xPx  = parseFloat(el.style.left);
  const FALL_DURATION_MS = 3000;
  const speed = (arenaH+100)/(FALL_DURATION_MS/30);
  let posY=-50;

  const tick=setInterval(()=>{
    if(!gameRunning){clearInterval(tick);el.remove();return;}
    posY+=speed;
    el.style.top=posY+'px';

    const elW=el.offsetWidth||34, elH=el.offsetHeight||34;
    const itemCX=xPx+elW/2, itemB=posY+elH;

    const bRect=basket.getBoundingClientRect();
    const aRect=arena.getBoundingClientRect();
    const bLeft=bRect.left-aRect.left, bRight=bRect.right-aRect.left;
    const bTop=bRect.top-aRect.top,   bBot=bRect.bottom-aRect.top;
    const bCX=(bLeft+bRight)/2, bHW=(bRight-bLeft)/2;

    if(Math.abs(itemCX-bCX)<bHW+5 && itemB>=bTop && posY<=bBot){
      clearInterval(tick);el.remove();
      onCatch(emoji,isBomb,xPx,posY);return;
    }
    if(posY>arenaH+20){
      clearInterval(tick);el.remove();
      if(!isBomb&&emoji===TARGET_ITEM) loseLife();
    }
  },30);
}

// ── CATCH ──
function onCatch(emoji, isBomb, x, y){
  if(isBomb){
    showPop('💥 -❤️', x, y);
    loseLife();
  } else if(emoji === TARGET_ITEM){
    caught++; score += 10;
    scoreEl.textContent = score;
    updateProgress();
    showPop('+10 ✓', x, y);
    if(caught >= TARGET_JUMLAH) winGame();
  } else {
    showPop('✗ -❤️', x, y);
    loseLife();
  }
}

function loseLife(){
  if(!gameRunning) return;
  lives--;
  updateHearts();
  if(lives <= 0) gameOver();
}

// ── WIN ──
function winGame(){
  gameRunning = false;
  clearTimeout(spawnTimer);
  arena.querySelectorAll('.item').forEach(i => i.remove());

  const maxScore    = TARGET_JUMLAH * 10;
  const efficiency  = score / maxScore;
  const starsEarned = efficiency >= 0.8 ? 3 : efficiency >= 0.5 ? 2 : 1;

  document.getElementById('win-score-text').textContent = `Skor: ${score}`;
  document.getElementById('win-sub-text').textContent   = `Tangkapan: ${caught}/${TARGET_JUMLAH}`;

  ['star1','star2','star3'].forEach(id => {
    const s = document.getElementById(id);
    s.classList.remove('lit','big');
  });

  winOverlay.style.display = 'flex';

  ['star1','star2','star3'].forEach((id, i) => {
    if(i < starsEarned){
      setTimeout(() => {
        const s = document.getElementById(id);
        s.classList.add('lit');
        if(id === 'star2') s.classList.add('big');
      }, 300 + i * 350);
    }
  });

  saveFruitProgress();

  // completeGame({
  //     url: COMPLETE_URL,
  //     score: score,
  //     nextButtonId: 'btn-next',
  // });
}

// ── SAVE PROGRESS ──
async function saveFruitProgress() {

  const btn = document.getElementById('btn-next');
  const savingBox = document.getElementById('saving-box');
  const savingText = document.getElementById('saving-text');

  // tampilkan loading
  savingBox.style.display = 'flex';
  btn.textContent = 'Menyimpan...';
  btn.style.pointerEvents = 'none';
  btn.style.opacity = '0.6';

  try {
    console.log('🔥 Mengirim request ke:', COMPLETE_URL);

    const res = await fetch(COMPLETE_URL, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': CSRF_TOKEN,
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        score: score
      }),
    });

    const data = await res.json();

    console.log('🔥 Response:', data);

    if (data.success) {

      spawnConfetti();

      if (data.paket_id) {

        btn.href = `/Siswa/soal/play/${data.paket_id}`;
        // btn.href = `/Siswa/soal/play/${data.sub_materi_id}`;
        btn.textContent = '📝 Kerjakan Soal';
        btn.style.pointerEvents = 'auto';
        btn.style.opacity = '1';

        savingText.textContent = 'Berhasil disimpan ✅';

      } else {

        savingText.textContent = 'Tidak ada soal 😢';

        btn.textContent = 'Selesai';
        btn.style.pointerEvents = 'auto';
        btn.style.opacity = '1';
      }

    } else {

      savingText.textContent = 'Gagal menyimpan ❌';

      btn.textContent = 'Coba Lagi';
      btn.style.pointerEvents = 'auto';
      btn.style.opacity = '1';
    }

  } catch (err) {

    console.error(err);

    savingText.textContent = 'Terjadi error ❌';

    btn.textContent = 'Retry';
    btn.style.pointerEvents = 'auto';
    btn.style.opacity = '1';
  }
} 

// ── GAME OVER ──
function gameOver(){
  gameRunning=false;
  clearTimeout(spawnTimer);
  arena.querySelectorAll('.item').forEach(i=>i.remove());

  overlay.querySelector('h1').textContent='💔 Game Over';
  overlay.querySelector('p').innerHTML=`Nyawa habis. Skor kamu: <strong>${score}</strong>`;
  const btn=overlay.querySelector('button');
  btn.textContent='Main Lagi 🔄';
  btn.onclick=startGame;
  overlay.style.display='flex';
}

// ── CONFETTI ──
function spawnConfetti(){
  const colors=['#FFD700','#FF6B6B','#4ECDC4','#45B7D1','#96CEB4','#FFEAA7','#DDA0DD'];
  const wrap=document.getElementById('game-wrap');
  for(let i=0;i<60;i++){
    setTimeout(()=>{
      const c=document.createElement('div');
      c.classList.add('confetti-piece');
      c.style.left=Math.random()*100+'%';
      c.style.top='-10px';
      c.style.background=colors[Math.floor(Math.random()*colors.length)];
      c.style.animationDuration=(2+Math.random()*2)+'s';
      c.style.animationDelay='0s';
      c.style.borderRadius=Math.random()>0.5?'50%':'2px';
      wrap.appendChild(c);
      c.addEventListener('animationend',()=>c.remove());
    }, Math.random()*1000);
  }
}

// ── BASKET CONTROL ──
document.addEventListener('mousemove',e=>{
  if(!gameRunning) return;
  const rect=arena.getBoundingClientRect();
  const x=e.clientX-rect.left;
  const clamped=Math.min(rect.width-basket.offsetWidth/2,Math.max(basket.offsetWidth/2,x));
  basket.style.left=clamped+'px';
});

document.addEventListener('touchmove',e=>{
  if(!gameRunning) return;
  e.preventDefault();
  const rect=arena.getBoundingClientRect();
  const x=e.touches[0].clientX-rect.left;
  const clamped=Math.min(rect.width-basket.offsetWidth/2,Math.max(basket.offsetWidth/2,x));
  basket.style.left=clamped+'px';
},{passive:false});
</script>

@endsection