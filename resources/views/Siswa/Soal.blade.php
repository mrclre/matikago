@extends('Components.Navbar')

@section('title', $paket->nama_paket_soal)

@push('styles')
<style>
:root {
  --orange: #FF6B35; --green: #06D6A0; --red: #E63946;
  --yellow: #FFD166; --cream: #FFF8EE; --dark: #2D1B0E; --brown: #7B3F00;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: 'Nunito', sans-serif;
  background: var(--cream); min-height: 100vh;
  background-image:
    repeating-linear-gradient(0deg,  rgba(255,107,53,.03) 0 40px, transparent 40px 80px),
    repeating-linear-gradient(90deg, rgba(255,107,53,.03) 0 40px, transparent 40px 80px);
}
.soal-wrap {
  max-width: 680px; margin: 0 auto; padding: 24px 16px 80px;
  padding-top: 80px; /* ← tambah ini saja */
  display: flex; flex-direction: column; gap: 18px;
}
.soal-header {
  background: linear-gradient(135deg, #E63946, #FF6B35);
  border-radius: 22px; padding: 22px 26px; color: #fff;
  box-shadow: 0 8px 24px rgba(230,57,70,.35);
  position: relative; overflow: hidden;
}
.soal-header::after {
  content: '📝'; position: absolute; font-size: 6rem;
  opacity: .07; right: -10px; top: -10px; pointer-events: none;
}
.soal-header h1 { font-family: 'Fredoka One', cursive; font-size: 1.4rem; margin-bottom: 6px; }
.soal-header p  { font-size: .88rem; opacity: .88; }
.header-badges  { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px; }
.header-badge {
  background: rgba(255,255,255,.22); border: 1.5px solid rgba(255,255,255,.35);
  border-radius: 20px; padding: 4px 12px;
  font-family: 'Fredoka One', cursive; font-size: .82rem; color: #fff;
}
.progress-wrap { display: flex; flex-direction: column; gap: 6px; }
.progress-info {
  display: flex; justify-content: space-between;
  font-family: 'Fredoka One', cursive; font-size: .9rem; color: var(--brown);
}
.progress-track { height: 11px; background: #e5ddd0; border-radius: 10px; overflow: hidden; }
.progress-fill {
  height: 100%; background: linear-gradient(90deg, var(--orange), var(--yellow));
  border-radius: 10px; transition: width .45s ease;
}
.soal-card {
  background: #fff; border-radius: 22px;
  padding: 26px 22px; box-shadow: 0 6px 20px rgba(45,27,14,.12);
  border-top: 5px solid var(--orange);
  display: none; flex-direction: column; gap: 18px;
}
.soal-card.active { display: flex; animation: popIn .3s cubic-bezier(.175,.885,.32,1.275); }
@keyframes popIn { from{transform:scale(.96);opacity:0} to{transform:scale(1);opacity:1} }
.soal-nomor {
  font-family: 'Fredoka One', cursive; font-size: .78rem;
  color: var(--orange); letter-spacing: 1.5px; text-transform: uppercase;
}
.soal-pertanyaan { font-size: 1.05rem; font-weight: 800; color: var(--dark); line-height: 1.6; }
.pilihan-list { display: flex; flex-direction: column; gap: 10px; }
.pilihan-btn {
  width: 100%; text-align: left; padding: 13px 16px;
  border: 2.5px solid #e5ddd0; border-radius: 14px;
  background: #fff; font-family: 'Nunito', sans-serif;
  font-size: .95rem; font-weight: 700; color: var(--dark);
  cursor: pointer; transition: all .2s;
  display: flex; align-items: center; gap: 12px;
}
.pilihan-btn:hover:not(:disabled) { border-color: var(--orange); background: #FFF3E0; transform: translateX(5px); }
.pilihan-btn.correct { border-color: var(--green); background: #d8f7ef; color: #057a55; }
.pilihan-btn.wrong   { border-color: var(--red);   background: #fde8ec; color: #c0152b; }
.pilihan-btn:disabled { cursor: default; transform: none; }
.pilihan-label {
  width: 30px; height: 30px; border-radius: 50%; flex-shrink: 0;
  background: #f0ece6; display: flex; align-items: center; justify-content: center;
  font-family: 'Fredoka One', cursive; font-size: .88rem; transition: background .2s;
}
.pilihan-btn.correct .pilihan-label { background: var(--green); color: #fff; }
.pilihan-btn.wrong   .pilihan-label { background: var(--red);   color: #fff; }
.isian-wrap { display: flex; gap: 10px; }
.isian-input {
  flex: 1; padding: 13px 18px; border: 2.5px solid #e5ddd0;
  border-radius: 14px; font-family: 'Nunito', sans-serif;
  font-size: 1rem; font-weight: 700; color: var(--dark);
  outline: none; transition: border-color .2s;
}
.isian-input:focus   { border-color: var(--orange); }
.isian-input.correct { border-color: var(--green); background: #d8f7ef; }
.isian-input.wrong   { border-color: var(--red);   background: #fde8ec; }
.feedback-inline {
  padding: 11px 16px; border-radius: 12px;
  font-family: 'Fredoka One', cursive; font-size: .95rem;
  display: none; align-items: center; gap: 8px;
}
.feedback-inline.ok  { display: flex; background: #d8f7ef; color: #057a55; border: 2px solid var(--green); }
.feedback-inline.bad { display: flex; background: #fde8ec; color: #c0152b; border: 2px solid var(--red); }
.btn-row { display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap; }
.btn {
  font-family: 'Fredoka One', cursive; font-size: .95rem;
  padding: 11px 26px; border-radius: 30px; border: none;
  cursor: pointer; transition: transform .18s, box-shadow .18s;
  box-shadow: 0 4px 14px rgba(0,0,0,.12);
}
.btn:hover  { transform: translateY(-2px); box-shadow: 0 7px 20px rgba(0,0,0,.15); }
.btn:active { transform: translateY(0); }
.btn-check { background: var(--orange); color: #fff; }
.btn-next  { background: var(--green);  color: #fff; display: none; }
.btn-next-sub { background: var(--green); color: #fff; }
.btn-ulang { background: var(--orange); color: #fff; }
.hasil-card {
  background: #fff; border-radius: 24px; padding: 40px 28px;
  box-shadow: 0 10px 36px rgba(45,27,14,.15); text-align: center;
  display: none; flex-direction: column; align-items: center; gap: 16px;
}
.hasil-card.show { display: flex; animation: popIn .4s cubic-bezier(.175,.885,.32,1.275); }
.hasil-emoji { font-size: 4rem; }
.hasil-title { font-family: 'Fredoka One', cursive; font-size: 2rem; color: var(--orange); }
.hasil-score {
  font-family: 'Fredoka One', cursive; font-size: 1.1rem;
  background: var(--cream); padding: 10px 28px;
  border-radius: 14px; border: 2px solid #ffddb3; color: var(--dark);
}
.hasil-sub   { font-size: .9rem; font-weight: 700; color: #aaa; }
.hasil-lulus {
  font-family: 'Fredoka One', cursive; font-size: .95rem;
  padding: 8px 20px; border-radius: 20px;
}
.hasil-lulus.lulus     { background: #d8f7ef; color: #057a55; border: 2px solid var(--green); }
.hasil-lulus.not-lulus { background: #fde8ec; color: #c0152b; border: 2px solid var(--red); }
.saving-info { font-family: 'Fredoka One', cursive; font-size: .82rem; color: #ccc; }
.btn-home { background: #f0ece6; color: var(--dark); }
@keyframes cfFall { to { transform: translateY(110vh) rotate(720deg); opacity: 0; } }
.confetti-dot {
  position: fixed; pointer-events: none; z-index: 9999;
  border-radius: 3px; animation: cfFall linear forwards;
}
@media(max-width: 480px) {
  .soal-header h1 { font-size: 1.15rem; }
  .soal-card { padding: 20px 16px; }
}
</style>
@endpush

@section('content')
<div class="soal-wrap">

  {{-- HEADER --}}
  <!-- <div class="soal-header">
    <h1>📝 {{ $paket->nama_paket_soal }}</h1>
    <p>{{ $paket->subMateri->nama_sub_materi ?? 'Latihan Soal' }}</p>
    <div class="header-badges">
      <div class="header-badge">📋 {{ $soals->count() }} Soal</div>
      <div class="header-badge">⭐ {{ $paket->xp }} XP</div>
      <div class="header-badge">🎯 Passing: {{ $paket->passing_score ?? 60 }}%</div>
    </div>
  </div> -->

  {{-- PROGRESS --}}
  <div class="progress-wrap">
    <div class="progress-info">
      <span>Soal <span id="qNum">1</span> / {{ $soals->count() }}</span>
      <span id="scoreInfo">Benar: 0</span>
    </div>
    <div class="progress-track">
      <div class="progress-fill" id="progressFill" style="width:0%"></div>
    </div>
  </div>

  {{-- SOAL CARDS --}}
  @foreach($soals as $i => $soal)
  @php $isPilgan = !empty($soal->pilihan_a); @endphp

  <div class="soal-card {{ $i === 0 ? 'active' : '' }}" id="soal-{{ $i }}">
    <div class="soal-nomor">Soal {{ $i + 1 }} dari {{ $soals->count() }}</div>
    <div class="soal-pertanyaan">{!! nl2br(e($soal->pertanyaan)) !!}</div>

    @if($isPilgan)
    <div class="pilihan-list" id="pilihan-{{ $i }}">
      @foreach(['a','b','c','d'] as $opt)
        @if(!empty($soal->{"pilihan_{$opt}"}))
        <button class="pilihan-btn"
                data-soal="{{ $i }}"
                data-opt="{{ $opt }}"
                onclick="pilihJawaban({{ $i }}, '{{ $opt }}', '{{ $soal->jawaban_benar }}', {{ $soal->bobot }})">
          <span class="pilihan-label">{{ strtoupper($opt) }}</span>
          <span>{{ $soal->{"pilihan_{$opt}"} }}</span>
        </button>
        @endif
      @endforeach
    </div>
    @else
    <div class="isian-wrap">
      <input class="isian-input"
             id="isian-{{ $i }}"
             type="text"
             placeholder="Ketik jawabanmu di sini..."
             autocomplete="off"
             onkeydown="if(event.key==='Enter') cekIsian({{ $i }}, '{{ $soal->jawaban_benar }}', {{ $soal->bobot }})">
      <button class="btn btn-check"
              id="btn-check-{{ $i }}"
              onclick="cekIsian({{ $i }}, '{{ $soal->jawaban_benar }}', {{ $soal->bobot }})">
        ✅ Cek
      </button>
    </div>
    @endif

    <div class="feedback-inline" id="feedback-{{ $i }}"></div>

    <div class="btn-row">
      <button class="btn btn-next" id="next-{{ $i }}"
              onclick="nextSoal({{ $i }}, {{ $soals->count() }})">
        {{ $i + 1 < $soals->count() ? 'Lanjut ➡️' : 'Selesai 🎉' }}
      </button>
    </div>
  </div>
  @endforeach

  {{-- HASIL AKHIR --}}
  <div class="hasil-card" id="hasilCard">
    <div class="hasil-emoji" id="hasilEmoji">🏆</div>
    <div class="hasil-title" id="hasilTitle">Selesai!</div>
    <div class="hasil-score" id="hasilScore"></div>
    <div class="hasil-lulus" id="hasilLulus"></div>
    <div class="hasil-sub"   id="hasilSub"></div>
    <div class="saving-info" id="savingInfo">💾 Menyimpan hasil...</div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-top:6px;">
      <button class="btn btn-ulang" id="btnUlangi" onclick="ulangiSoal()" style="display:none;">
        🔄 Ulangi Soal
      </button>
      {{-- 🔥 Tombol next sub — muncul kalau lulus dan ada next --}}
      <a class="btn btn-next-sub" id="btnNextSub" href="#" style="display:none;">
        Materi Berikutnya ➡️
      </a>
      <a class="btn btn-home" href="{{ url('/') }}">🏠 Beranda</a>
    </div>
  </div>

</div>
<audio id="click-sound" preload="auto">
    <source src="{{ asset('audio/click.mp3') }}" type="audio/mpeg">
</audio>
@endsection

@section('script')
<script>
const TOTAL      = {{ $soals->count() }};
const PASSING    = {{ $paket->passing_score ?? 60 }};
const PAKET_ID   = {{ $paket->id_paket_soal }};
const CSRF_TOKEN = '{{ csrf_token() }}';
const SAVE_URL = '{{ route("soal.simpanHasil") }}';

let correct    = 0;
let totalBobot = 0;
let maxBobot   = 0;
let answered   = Array(TOTAL).fill(false);

@foreach($soals as $soal)
  maxBobot += {{ $soal->bobot }};
@endforeach

function updateProgress(idx) {
  document.getElementById('qNum').textContent         = Math.min(idx + 1, TOTAL);
  document.getElementById('progressFill').style.width = ((idx / TOTAL) * 100) + '%';
  document.getElementById('scoreInfo').textContent    = `Benar: ${correct}`;
}

function pilihJawaban(soalIdx, opt, jawaban, bobot) {
  if (answered[soalIdx]) return;
  answered[soalIdx] = true;

  const isRight = opt.toLowerCase() === jawaban.toLowerCase();
  if (isRight) { correct++; totalBobot += bobot; }

  document.querySelectorAll(`[data-soal="${soalIdx}"]`).forEach(btn => {
    btn.disabled = true;
    if (btn.dataset.opt === jawaban.toLowerCase())           btn.classList.add('correct');
    else if (btn.dataset.opt === opt.toLowerCase() && !isRight) btn.classList.add('wrong');
  });

  showFeedback(soalIdx, isRight, isRight
    ? '🎉 Jawaban benar!'
    : `❌ Jawaban benar: ${jawaban.toUpperCase()}`);

  document.getElementById('scoreInfo').textContent = `Benar: ${correct}`;
  document.getElementById(`next-${soalIdx}`).style.display = 'inline-flex';
}

function cekIsian(soalIdx, jawaban, bobot) {
  if (answered[soalIdx]) return;
  const input = document.getElementById(`isian-${soalIdx}`);
  const val   = input.value.trim();
  if (!val) { input.focus(); return; }

  answered[soalIdx] = true;
  const isRight = val.toLowerCase() === jawaban.toLowerCase();
  if (isRight) { correct++; totalBobot += bobot; input.classList.add('correct'); }
  else { input.classList.add('wrong'); }

  input.disabled = true;
  const cb = document.getElementById(`btn-check-${soalIdx}`);
  if (cb) cb.disabled = true;

  showFeedback(soalIdx, isRight, isRight
    ? '🎉 Jawaban benar!'
    : `❌ Jawaban benar: "${jawaban}"`);

  document.getElementById('scoreInfo').textContent = `Benar: ${correct}`;
  document.getElementById(`next-${soalIdx}`).style.display = 'inline-flex';
}

function showFeedback(soalIdx, isRight, msg) {
  const fb = document.getElementById(`feedback-${soalIdx}`);
  fb.textContent = msg;
  fb.className   = 'feedback-inline ' + (isRight ? 'ok' : 'bad');
}

function nextSoal(currentIdx, total) {
  document.getElementById(`soal-${currentIdx}`).classList.remove('active');
  const nextIdx = currentIdx + 1;
  if (nextIdx < total) {
    const nextCard = document.getElementById(`soal-${nextIdx}`);
    nextCard.classList.add('active');
    nextCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
    updateProgress(nextIdx);
  } else {
    showHasil();
  }
}

function showHasil() {
  document.getElementById('progressFill').style.width = '100%';
  document.getElementById('qNum').textContent         = TOTAL;

  const pct   = maxBobot > 0 ? (totalBobot / maxBobot * 100) : (correct / TOTAL * 100);
  const lulus = pct >= PASSING;

  const emoji = pct === 100 ? '🏆' : pct >= 80 ? '🎉' : pct >= PASSING ? '👍' : '📚';
  const title = pct === 100 ? 'Sempurna!'
              : pct >= 80  ? 'Bagus Sekali!'
              : lulus      ? 'Lulus!'
              :               'Belum Lulus';

  document.getElementById('hasilEmoji').textContent = emoji;
  document.getElementById('hasilTitle').textContent = title;
  document.getElementById('hasilScore').textContent = `Benar: ${correct} / ${TOTAL} (${Math.round(pct)}%)`;
  document.getElementById('hasilSub').textContent   = lulus
    ? `Selamat! Kamu melewati passing score ${PASSING}%.`
    : `Nilai kamu ${Math.round(pct)}%, butuh ${PASSING}% untuk lulus. Yuk ulangi!`;

  const lulusEl = document.getElementById('hasilLulus');
  lulusEl.textContent = lulus ? '✅ LULUS' : '❌ BELUM LULUS';
  lulusEl.className   = 'hasil-lulus ' + (lulus ? 'lulus' : 'not-lulus');

  // 🔥 Tampilkan tombol ulangi kalau belum lulus
  document.getElementById('btnUlangi').style.display = lulus ? 'none' : 'inline-flex';

  document.getElementById('hasilCard').classList.add('show');
  document.getElementById('hasilCard').scrollIntoView({ behavior: 'smooth' });

  if (lulus) spawnConfetti();
  saveHasil(Math.round(pct), lulus);
}

/* ══════════════════════════════
   ULANGI SOAL
══════════════════════════════ */
function ulangiSoal() {
  // Reset state
  correct    = 0;
  totalBobot = 0;
  answered   = Array(TOTAL).fill(false);

  // Reset semua soal card ke kondisi awal
  for (let i = 0; i < TOTAL; i++) {
    const card = document.getElementById(`soal-${i}`);

    // Reset feedback
    const fb = document.getElementById(`feedback-${i}`);
    fb.className   = 'feedback-inline';
    fb.textContent = '';

    // Reset tombol lanjut
    document.getElementById(`next-${i}`).style.display = 'none';

    // Reset pilihan ganda — hapus class correct/wrong, enable tombol
    card.querySelectorAll('.pilihan-btn').forEach(btn => {
      btn.disabled = false;
      btn.classList.remove('correct', 'wrong');
    });

    // Reset isian — kosongkan input, enable, hapus class
    const input = card.querySelector('.isian-input');
    if (input) {
      input.value    = '';
      input.disabled = false;
      input.classList.remove('correct', 'wrong');
    }
    const checkBtn = card.querySelector('.btn-check');
    if (checkBtn) checkBtn.disabled = false;

    // Semua card disembunyikan dulu
    card.classList.remove('active');
  }

  // Sembunyikan hasil
  document.getElementById('hasilCard').classList.remove('show');
  document.getElementById('savingInfo').textContent = '💾 Menyimpan hasil...';

  // Reset progress bar
  document.getElementById('progressFill').style.width = '0%';
  document.getElementById('qNum').textContent         = '1';
  document.getElementById('scoreInfo').textContent    = 'Benar: 0';

  // Tampilkan soal pertama
  document.getElementById('soal-0').classList.add('active');
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

async function saveHasil(nilai, lulus) {
  try {
    const res = await fetch(SAVE_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
      body: JSON.stringify({
        id_paket_soal: PAKET_ID,
        nilai:         nilai,
        is_lulus:      lulus,
        correct_count: correct, // ✅ tambahkan ini — variabel `correct` sudah ada
      }),
    });
    const data = await res.json();

    if (data.success) {
      document.getElementById('savingInfo').textContent = '✅ Hasil berhasil disimpan!';

      if (lulus && data.next_url) {
        const btnNext = document.getElementById('btnNextSub');
        btnNext.href          = data.next_url;
        btnNext.style.display = 'inline-flex';
      }
    } else {
      document.getElementById('savingInfo').textContent = '⚠️ Gagal menyimpan hasil.';
    }
  } catch (err) {
    document.getElementById('savingInfo').textContent = '⚠️ Gagal menyimpan hasil.';
  }
}

function spawnConfetti() {
  const cols = ['#FF6B35','#FFD166','#06D6A0','#E63946','#F4A261','#118AB2'];
  for (let i = 0; i < 55; i++) {
    const d = document.createElement('div');
    const sz = 5 + Math.random() * 9;
    d.className = 'confetti-dot';
    d.style.cssText = `width:${sz}px;height:${sz}px;background:${cols[i%cols.length]};left:${Math.random()*100}vw;top:-10px;animation-duration:${.8+Math.random()*.9}s;animation-delay:${Math.random()*.4}s`;
    document.body.appendChild(d);
    d.addEventListener('animationend', () => d.remove());
  }
}

</script>
@endsection