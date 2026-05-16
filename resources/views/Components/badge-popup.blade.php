{{-- resources/views/Components/badge-popup.blade.php --}}
{{-- Include di layout utama: @include('Components.badge-popup') --}}

@if(session('badge_popup'))
@php $badges = session('badge_popup'); @endphp

<style>
  @import url('https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@700;800&display=swap');

  #badge-popup-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.75);
    backdrop-filter: blur(6px);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: bpFadeIn .3s ease both;
  }
  @keyframes bpFadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
  }

  #badge-popup-card {
    background: linear-gradient(160deg, #1a1040 0%, #0d0b1e 100%);
    border: 1px solid rgba(255,215,0,.25);
    border-radius: 28px;
    padding: 40px 36px 32px;
    text-align: center;
    max-width: 340px;
    width: 90%;
    position: relative;
    box-shadow:
      0 0 60px rgba(255,215,0,.15),
      0 24px 60px rgba(0,0,0,.6);
    animation: bpSlideUp .45s cubic-bezier(.34,1.56,.64,1) both;
  }
  @keyframes bpSlideUp {
    from { opacity: 0; transform: translateY(40px) scale(.92); }
    to   { opacity: 1; transform: translateY(0)   scale(1); }
  }

  /* Sparkles */
  #badge-popup-card::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 28px;
    background: radial-gradient(ellipse at 50% 0%, rgba(255,215,0,.12) 0%, transparent 60%);
    pointer-events: none;
  }

  .bp-label {
    font-family: 'Nunito', sans-serif;
    font-weight: 800;
    font-size: .7rem;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    color: #FFD700;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }
  .bp-label::before,
  .bp-label::after {
    content: '';
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255,215,0,.35));
  }
  .bp-label::after { transform: scaleX(-1); }

  .bp-icon-wrap {
    position: relative;
    display: inline-block;
    margin-bottom: 20px;
  }
  .bp-icon-wrap::after {
    content: '';
    position: absolute;
    inset: -12px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255,215,0,.2) 0%, transparent 70%);
    animation: bpPulse 2s ease-in-out infinite;
  }
  @keyframes bpPulse {
    0%,100% { transform: scale(1);   opacity: 1; }
    50%      { transform: scale(1.15); opacity: .6; }
  }

  .bp-icon {
    font-size: 5rem;
    line-height: 1;
    display: block;
    filter: drop-shadow(0 4px 20px rgba(255,215,0,.5));
    animation: bpBounce .6s cubic-bezier(.34,1.56,.64,1) .3s both;
  }
  @keyframes bpBounce {
    from { transform: scale(0) rotate(-15deg); }
    to   { transform: scale(1) rotate(0deg); }
  }

  .bp-icon-img {
    width: 90px;
    height: 90px;
    object-fit: contain;
    border-radius: 18px;
    display: block;
    filter: drop-shadow(0 4px 20px rgba(255,215,0,.4));
    animation: bpBounce .6s cubic-bezier(.34,1.56,.64,1) .3s both;
  }

  .bp-title {
    font-family: 'Fredoka One', cursive;
    font-size: 1.6rem;
    color: #FFD700;
    text-shadow: 0 0 20px rgba(255,215,0,.4);
    margin-bottom: 6px;
    line-height: 1.2;
  }

  .bp-desc {
    font-family: 'Nunito', sans-serif;
    font-weight: 700;
    font-size: .85rem;
    color: rgba(255,255,255,.55);
    line-height: 1.5;
    margin-bottom: 28px;
  }

  /* Pagination dots */
  .bp-dots {
    display: flex;
    justify-content: center;
    gap: 6px;
    margin-bottom: 20px;
  }
  .bp-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: rgba(255,255,255,.15);
    transition: background .2s;
  }
  .bp-dot.active { background: #FFD700; }

  .bp-btn {
    font-family: 'Fredoka One', cursive;
    font-size: 1rem;
    background: linear-gradient(135deg, #FFD700, #ff9800);
    color: #1a0a00;
    border: none;
    border-radius: 50px;
    padding: 13px 36px;
    cursor: pointer;
    width: 100%;
    transition: transform .15s, box-shadow .15s;
    box-shadow: 0 4px 20px rgba(255,215,0,.35);
  }
  .bp-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(255,215,0,.5);
  }
  .bp-btn:active { transform: scale(.97); }

  /* Particles */
  .bp-particles {
    position: absolute;
    inset: 0;
    border-radius: 28px;
    overflow: hidden;
    pointer-events: none;
  }
  .bp-p {
    position: absolute;
    font-size: .9rem;
    animation: bpFloat linear infinite;
    opacity: .7;
  }
  @keyframes bpFloat {
    from { transform: translateY(100%) rotate(0deg);   opacity: .8; }
    to   { transform: translateY(-120%) rotate(360deg); opacity: 0; }
  }
</style>

<div id="badge-popup-overlay">
  <div id="badge-popup-card">

    {{-- Particle effect --}}
    <div class="bp-particles" id="bp-particles"></div>

    <div class="bp-label">✨ Badge Baru Diperoleh ✨</div>

    {{-- Icon / Gambar --}}
    <div class="bp-icon-wrap" id="bp-icon-wrap">
      {{-- diisi JS --}}
    </div>

    <div class="bp-title" id="bp-title"></div>
    <div class="bp-desc"  id="bp-desc"></div>

    <div style="margin-bottom:16px">
        <span id="bp-xp" style="
            display:none;
            background:rgba(255,215,0,.15);
            border:1px solid rgba(255,215,0,.3);
            color:#FFD700;
            font-family:'Fredoka One',cursive;
            font-size:1rem;
            padding:6px 18px;
            border-radius:50px;
        "></span>
    </div>

    {{-- Dots (kalau lebih dari 1 badge) --}}
    <div class="bp-dots" id="bp-dots"></div>

    <button class="bp-btn" id="bp-btn" onclick="badgePopupNext()">
      klaim 🎮
    </button>
  </div>
</div>

<script>
(function() {
  // Data badge dari PHP (bisa lebih dari 1 sekaligus)
  const badges = @json($badges);
  let current  = 0;

  // Particles
  const PARTS = ['⭐','✨','🌟','💫','🎉','🏅'];
  const pWrap  = document.getElementById('bp-particles');
  for (let i = 0; i < 14; i++) {
    const p = document.createElement('span');
    p.className = 'bp-p';
    p.textContent = PARTS[i % PARTS.length];
    p.style.left     = Math.random() * 100 + '%';
    p.style.fontSize = (.6 + Math.random() * .8) + 'rem';
    p.style.animationDuration  = (2.5 + Math.random() * 3)  + 's';
    p.style.animationDelay     = (Math.random() * 3) + 's';
    pWrap.appendChild(p);
  }

  // Dots
  const dotsEl = document.getElementById('bp-dots');
  if (badges.length > 1) {
    badges.forEach((_, i) => {
      const d = document.createElement('div');
      d.className = 'bp-dot' + (i === 0 ? ' active' : '');
      d.id = 'bp-dot-' + i;
      dotsEl.appendChild(d);
    });
  }

    function showBadge(idx) {
        const b = badges[idx];

        // Icon / Gambar
        const wrap = document.getElementById('bp-icon-wrap');

        if (b.gambar && b.gambar !== '') {
            wrap.innerHTML = `
                <img 
                    class="bp-icon-img" 
                    src="/storage/${b.gambar}" 
                    alt="${b.nama_badge}"
                    onerror="this.outerHTML='<span class=\'bp-icon\'>🏅</span>'"
                >
            `;
        } else {
            wrap.innerHTML = `
                <span class="bp-icon">
                    ${b.icon ?? '🏅'}
                </span>
            `;
        }

        // Title & Desc
        document.getElementById('bp-title').textContent = b.nama_badge;
        document.getElementById('bp-desc').textContent  = b.deskripsi ?? '';

        // XP Reward
        // const xpEl = document.getElementById('bp-xp');

        if (b.xp_reward && b.xp_reward > 0) {
            xpEl.textContent = '+' + b.xp_reward + ' XP';
            xpEl.style.display = 'inline-flex';
        } else {
            xpEl.style.display = 'none';
        }

        // Update dots
        document.querySelectorAll('.bp-dot').forEach((d, i) =>
            d.classList.toggle('active', i === idx)
        );

        // Update button text
        const btn = document.getElementById('bp-btn');

        if (idx < badges.length - 1) {
            btn.textContent = 'Badge Berikutnya →';
        } else {
            btn.textContent = 'Tutup 🎮';
        }
    }

  window.badgePopupNext = function() {
    current++;
    if (current < badges.length) {
      // Animasi ganti badge
      const card = document.getElementById('badge-popup-card');
      card.style.animation = 'none';
      card.offsetHeight; // reflow
      card.style.animation = 'bpSlideUp .35s cubic-bezier(.34,1.56,.64,1) both';
      showBadge(current);
    } else {
      // Tutup popup
      const overlay = document.getElementById('badge-popup-overlay');
      overlay.style.animation = 'bpFadeIn .2s ease reverse both';
      setTimeout(() => overlay.remove(), 200);
    }
  };

  // Init
  showBadge(0);
})();
</script>

@endif