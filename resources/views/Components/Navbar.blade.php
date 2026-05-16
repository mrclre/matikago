<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>MatikaGo</title>

  <link rel="icon" type="image/png" href="{{ asset('images/logo/logo.webp') }}">

  <link
      href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@600;700;800&display=swap"
      rel="stylesheet"
  >

  @stack('styles')

  <style>
    :root{
      --gold:#FFD700;
      --gold-dk:#B8860B;
      --sky:#00C6FF;
      --navy:#060B1A;
      --navy-med:#0D1B3E;
      --green:#00E676;
      --red:#FF5252;
      --orange:#FF7043;
      --purple:#B388FF;
      --bar-h:64px;
    }

    *,
    *::before,
    *::after{
      margin:0;
      padding:0;
      box-sizing:border-box;
    }

    html,
    body{
      width:100%;
      min-height:100%;
      overflow-x:hidden;
    }

    body{
      font-family:'Nunito',sans-serif;
      background:#0A1628;
      color:#fff;
    }

    a{
      text-decoration:none;
    }

    button{
      font-family:inherit;
    }

    /* =========================
       NAVBAR
    ========================= */
    .game-navbar{
      position:fixed;
      top:0;
      left:0;

      width:100%;
      height:var(--bar-h);

      z-index:1000;

      background:
        linear-gradient(
          180deg,
          #0D1B3E 0%,
          #060B1A 100%
        );

      border-bottom:
        2px solid rgba(0,198,255,0.18);

      box-shadow:
        0 4px 32px rgba(0,0,0,0.7),
        0 1px 0 rgba(255,255,255,0.04) inset;

      display:flex;
      align-items:center;
      justify-content:space-between;

      gap:16px;

      padding:0 24px;

      overflow:visible;
    }

    .game-navbar::before{
      content:'';
      position:absolute;
      inset:0;

      background:
        repeating-linear-gradient(
          0deg,
          transparent,
          transparent 2px,
          rgba(0,0,0,0.08) 2px,
          rgba(0,0,0,0.08) 4px
        );

      pointer-events:none;
    }

    .game-navbar::after{
      content:'';

      position:absolute;

      left:10%;
      right:10%;
      bottom:-1px;

      height:1px;

      background:
        linear-gradient(
          90deg,
          transparent,
          var(--sky),
          transparent
        );

      opacity:.5;
    }

    .game-navbar > *{
      position:relative;
      z-index:2;
    }

    /* =========================
       LOGO
    ========================= */
    .nav-logo{
      display:flex;
      align-items:center;
      gap:10px;

      flex-shrink:0;
    }

    .nav-logo img{
      width:44px;

      filter:
        drop-shadow(
          0 0 8px rgba(255,215,0,0.5)
        );

      transition:
        transform .2s,
        filter .25s;
    }

    .nav-logo:hover img{
      transform:scale(1.08);

      filter:
        drop-shadow(
          0 0 14px rgba(255,215,0,0.85)
        );
    }

    .nav-logo-text{
      font-family:'Fredoka One',cursive;
      font-size:1.4rem;

      color:var(--gold);

      letter-spacing:1px;

      line-height:1;

      text-shadow:
        0 0 12px rgba(255,215,0,0.5),
        0 2px 0 #7a5200;
    }

    .nav-logo-text span{
      color:var(--sky);

      text-shadow:
        0 0 12px rgba(0,198,255,0.5);
    }

    /* =========================
       CENTER
    ========================= */
    .nav-center{
      flex:1;

      display:flex;
      align-items:center;
      justify-content:center;
      gap:10px;

      min-width:0;
    }

    .stat-pill{
      display:flex;
      align-items:center;
      gap:6px;

      padding:6px 14px;

      border-radius:999px;

      font-family:'Fredoka One',cursive;
      font-size:.92rem;

      border:1.5px solid transparent;

      white-space:nowrap;

      transition:
        transform .18s,
        filter .18s;

      flex-shrink:0;
    }

    .stat-pill:hover{
      transform:translateY(-2px);
      filter:brightness(1.15);
    }

    .pill-quest{
      background:rgba(179,136,255,.12);
      border-color:rgba(179,136,255,.30);
      color:var(--purple);
      box-shadow:0 0 12px rgba(179,136,255,.10) inset;
    }

    .pill-achieve{
      background:rgba(0,198,255,.10);
      border-color:rgba(0,198,255,.28);
      color:var(--sky);
      box-shadow:0 0 12px rgba(0,198,255,.10) inset;
    }

    .pill-shop{
      background:rgba(255,215,0,.10);
      border-color:rgba(255,215,0,.28);
      color:var(--gold);
      box-shadow:0 0 12px rgba(255,215,0,.10) inset;
    }

    .pill-points{
      background:rgba(0,230,118,.10);
      border-color:rgba(0,230,118,.28);
      color:var(--green);
      box-shadow:0 0 12px rgba(0,230,118,.10) inset;
    }

    .nav-divider{
      width:1px;
      height:28px;

      background:rgba(255,255,255,.08);

      flex-shrink:0;
    }

    /* =========================
       BOOSTER
    ========================= */
    .booster-pill{
      max-width: 160px;
    }

    .booster-pill span{
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .booster-pill::before{
      content:'';

      position:absolute;
      inset:0;

      background:
        linear-gradient(
          120deg,
          transparent,
          rgba(255,255,255,.08),
          transparent
        );

      transform:translateX(-100%);

      animation:
        boosterShine 3s infinite;
    }

    .booster-xp{
      background:rgba(255,215,0,.12);
      border-color:rgba(255,215,0,.25);
      color:#FFD700;

      box-shadow:
        0 0 14px rgba(255,215,0,.18),
        inset 0 0 10px rgba(255,215,0,.08);
    }

    .booster-coin{
      background:rgba(0,230,118,.12);
      border-color:rgba(0,230,118,.25);
      color:#00E676;

      box-shadow:
        0 0 14px rgba(0,230,118,.18),
        inset 0 0 10px rgba(0,230,118,.08);
    }

    .booster-timer{
      font-size:.72rem;
      font-weight:800;

      color:#fff;

      background:rgba(255,255,255,.08);

      padding:2px 8px;

      border-radius:999px;
    }

    @keyframes boosterPulse{
      0%,100%{
        transform:scale(1);
      }
      50%{
        transform:scale(1.03);
      }
    }

    @keyframes boosterShine{
      0%{
        transform:translateX(-100%);
      }
      100%{
        transform:translateX(200%);
      }
    }

    /* =========================
       RIGHT
    ========================= */
    .nav-right{
      display:flex;
      align-items:center;
      gap:12px;

      flex-shrink:0;
    }

    /* =========================
       PROFILE
    ========================= */
    .profile-wrap{
      position:relative;
    }

    .profile-btn{
      display:flex;
      align-items:center;
      gap:10px;

      background:rgba(255,255,255,.05);

      border:
        1.5px solid rgba(255,255,255,.12);

      border-radius:14px;

      padding:6px 12px 6px 6px;

      cursor:pointer;

      transition:
        background .2s,
        border-color .2s,
        transform .15s;
    }

    .profile-btn:hover{
      background:rgba(255,255,255,.09);

      border-color:
        rgba(0,198,255,.35);

      transform:translateY(-1px);
    }

    .profile-avatar{
      width:38px;
      height:38px;

      border-radius:50%;

      background:
        linear-gradient(
          135deg,
          #FF7043,
          #E91E63
        );

      display:flex;
      align-items:center;
      justify-content:center;

      font-size:1.3rem;

      border:
        2px solid rgba(255,255,255,.2);

      box-shadow:
        0 0 10px rgba(255,112,67,.4);

      flex-shrink:0;
    }

    .profile-info{
      display:flex;
      flex-direction:column;
      gap:5px;

      min-width:120px;
    }

    .profile-name{
      font-family:'Fredoka One',cursive;
      font-size:.88rem;

      color:rgba(255,255,255,.92);

      line-height:1;
    }

    .profile-level-row{
      display:flex;
      align-items:center;
      gap:6px;
    }

    .profile-lv-badge{
      font-family:'Fredoka One',cursive;
      font-size:.7rem;

      color:var(--gold);

      background:rgba(255,215,0,.12);

      border:
        1px solid rgba(255,215,0,.28);

      border-radius:999px;

      padding:1px 7px;

      white-space:nowrap;

      line-height:1.5;
    }

    .profile-xp-bar{
      flex:1;

      height:5px;

      background:rgba(255,255,255,.08);

      border-radius:999px;

      overflow:hidden;

      position:relative;
    }

    .profile-xp-fill{
      height:100%;

      border-radius:999px;

      background:
        linear-gradient(
          90deg,
          var(--gold-dk),
          var(--gold)
        );

      animation:
        xpGlow 2.5s ease-in-out infinite;
    }

    @keyframes xpGlow{
      0%,100%{
        box-shadow:none;
      }
      50%{
        box-shadow:
          0 0 8px rgba(255,215,0,.45);
      }
    }

    .profile-chevron{
      font-size:.65rem;
      color:rgba(255,255,255,.3);

      transition:transform .2s;
    }

    .profile-wrap.open .profile-chevron{
      transform:rotate(180deg);
    }

    /* =========================
       DROPDOWN
    ========================= */
    .profile-dropdown{
      position:absolute;

      top:calc(100% + 10px);
      right:0;

      width:220px;

      background:#0D1B3E;

      border:
        1.5px solid rgba(0,198,255,.2);

      border-radius:16px;

      padding:8px;

      box-shadow:
        0 16px 48px rgba(0,0,0,.6),
        0 0 24px rgba(0,198,255,.08);

      opacity:0;
      visibility:hidden;

      transform:
        translateY(-6px) scale(.97);

      transition:
        opacity .2s,
        transform .2s,
        visibility .2s;
    }

    .profile-wrap.open .profile-dropdown{
      opacity:1;
      visibility:visible;

      transform:
        translateY(0) scale(1);
    }

    .dd-stat-row{
      display:flex;
      justify-content:space-around;

      padding:10px 8px;

      border-bottom:
        1px solid rgba(255,255,255,.06);

      margin-bottom:4px;
    }

    .dd-stat-item{
      display:flex;
      flex-direction:column;
      align-items:center;
      gap:2px;
    }

    .dd-stat-val{
      font-family:'Fredoka One',cursive;
      font-size:.95rem;
    }

    .dd-stat-lbl{
      font-size:.6rem;
      font-weight:700;

      color:rgba(255,255,255,.28);

      text-transform:uppercase;
    }

    .dd-item{
      width:100%;

      display:flex;
      align-items:center;
      gap:10px;

      padding:10px 12px;

      border:none;
      border-radius:10px;

      background:none;

      color:rgba(255,255,255,.7);

      font-size:.88rem;
      font-weight:700;

      text-align:left;

      cursor:pointer;

      transition:
        background .15s,
        color .15s;
    }

    .dd-item:hover{
      background:rgba(255,255,255,.07);
      color:#fff;
    }

    .dd-icon{
      width:28px;
      height:28px;

      border-radius:8px;

      display:flex;
      align-items:center;
      justify-content:center;

      font-size:.9rem;

      flex-shrink:0;
    }

    .icon-edit{
      background:rgba(0,198,255,.15);
    }

    .icon-trophy{
      background:rgba(255,215,0,.12);
    }

    .icon-logout{
      background:rgba(255,82,82,.12);
    }

    .dd-separator{
      height:1px;

      background:rgba(255,255,255,.06);

      margin:6px 4px;
    }

    .danger{
      color:var(--red);
    }

    .danger:hover{
      background:rgba(255,82,82,.1);
    }

    /* =========================
       MAIN CONTENT
    ========================= */
    main{
      width:100%;
      min-height:100vh;

       padding-top: 64px;

      position:relative;
      z-index:1;
    }

    /* =========================
       MOBILE
    ========================= */
    @media (max-width: 900px){

      .game-navbar{
        padding:0 14px;
      }

      .nav-center{
        gap:6px;
      }

      .stat-pill{
        padding:6px 10px;
        font-size:.8rem;
      }

      .profile-info{
        display:none;
      }

      .profile-btn{
        padding:4px;
        border-radius:50%;
      }
    }

    @media (max-width: 640px){

      .nav-logo-text{
        display:none;
      }

      .pill-quest span,
      .pill-achieve span,
      .pill-shop span{
        display:none;
      }

      .nav-divider{
        display:none;
      }

      .booster-pill{
        display:none;
      }
    }
  </style>
</head>

<body>

<header class="game-navbar">

  <audio id="click-sound" preload="auto">
      <source src="{{ asset('audio/sfx_click.mp3') }}" type="audio/mpeg">
  </audio>

  <audio id="bg-music" loop preload="auto">
      <source src="{{ asset('audio/bg_music.mp3') }}" type="audio/mpeg">
  </audio>

  <!-- LOGO -->
  <a href="/Siswa/mainmenu" class="nav-logo">
      <img
          src="{{ asset('images/logo/logo-matika.png') }}"
          alt="MatikaGo"
      >

      <span class="nav-logo-text">
          Matika<span>Go</span>
      </span>
  </a>

  <!-- CENTER -->
  <div class="nav-center">

      <a href="/Siswa/quest" class="stat-pill pill-quest">
          📜 <span>Quest</span>
      </a>

      <a href="/Siswa/achievement" class="stat-pill pill-achieve">
          🏆 <span>Achievement</span>
      </a>

      <a href="/Siswa/shop" class="stat-pill pill-shop">
          🛒 <span>Shop</span>
      </a>

      <div class="nav-divider"></div>

      <div class="stat-pill pill-points">
          🧩
          <span id="navbar-fragment">
              {{ auth()->user()->koin_user ?? 0 }}
          </span>
      </div>

      @php
          $xpBooster = auth()->user()->activeXpBooster();
          $coinBooster = auth()->user()->activeCoinBooster();
      @endphp

      @if($xpBooster)
      <div
          class="stat-pill booster-pill booster-xp"
          data-expired="{{ strtotime($xpBooster->expired_at) }}"
      >
          <span>⚡ XP x{{ $xpBooster->effect_value }}</span>

          <span class="booster-timer">
              Loading...
          </span>
      </div>
      @endif

      @if($coinBooster)
      <div
          class="stat-pill booster-pill booster-coin"
          data-expired="{{ strtotime($coinBooster->expired_at) }}"
      >
          <span>🧩 Fragment x{{ $coinBooster->effect_value }}</span>

          <span class="booster-timer">
              Loading...
          </span>
      </div>
      @endif

  </div>

  <!-- RIGHT -->
  <div class="nav-right">

      <div class="profile-wrap" id="profileWrap">

          <button
              class="profile-btn"
              type="button"
              onclick="toggleProfile(event)"
          >

              <div class="profile-avatar">
                  👤
              </div>

              <div class="profile-info">

                  <div class="profile-name">
                      halo, {{ auth()->user()->name ?? 'Pengguna' }}
                  </div>

                  <div class="profile-level-row">

                      <span
                          class="profile-lv-badge"
                          id="navbar-level"
                      >
                          Lv. {{ auth()->user()->fresh()->level }}
                      </span>

                      <div class="profile-xp-bar">

                          <div
                              class="profile-xp-fill"
                              id="navbar-xp-fill"
                              style="width: {{ auth()->user()->fresh()->progressLevel() }}%"
                          ></div>

                      </div>

                  </div>

              </div>

              <span class="profile-chevron">
                  ▼
              </span>

          </button>

          <!-- DROPDOWN -->
          <div class="profile-dropdown">

              <div class="dd-stat-row">

                  <div class="dd-stat-item">
                      <span
                          class="dd-stat-val"
                          style="color:var(--gold)"
                      >
                          {{ auth()->user()->fresh()->level }}
                      </span>

                      <span class="dd-stat-lbl">
                          Level
                      </span>
                  </div>

                  <div class="dd-stat-item">
                      <span
                          class="dd-stat-val"
                          style="color:var(--gold)"
                      >
                          {{ auth()->user()->fresh()->xp }}
                      </span>

                      <span class="dd-stat-lbl">
                          XP
                      </span>
                  </div>

              </div>

              <a
                  href="/Siswa/edit-profile"
                  class="dd-item"
              >
                  <div class="dd-icon icon-edit">
                      ✏️
                  </div>

                  Edit Profil
              </a>

              <a
                  href="/leaderboard"
                  class="dd-item"
              >
                  <div class="dd-icon icon-trophy">
                      🏆
                  </div>

                  Leaderboard
              </a>

              <div class="dd-separator"></div>

              <form
                  method="POST"
                  action="{{ route('auth.logout') }}"
              >
                  @csrf

                  <button
                      type="submit"
                      class="dd-item danger"
                      onclick="return confirm('Yakin logout?')"
                  >
                      <div class="dd-icon icon-logout">
                          🚪
                      </div>

                      Logout
                  </button>
              </form>

          </div>

      </div>

  </div>

</header>

<!-- CONTENT -->
<main>
    @yield('content')
</main>

<script>
/* =========================
   PROFILE DROPDOWN
========================= */
function toggleProfile(e){

    e.stopPropagation();

    document
        .getElementById('profileWrap')
        .classList.toggle('open');
}

/* =========================
   CLOSE DROPDOWN
========================= */
document.addEventListener('click', function(e){

    const wrap =
        document.getElementById('profileWrap');

    if (
        wrap &&
        !wrap.contains(e.target)
    ) {

        wrap.classList.remove('open');
    }
});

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

/* =========================
   BOOSTER TIMER
========================= */
function startBoosterTimers(){

    const boosters =
        document.querySelectorAll('.booster-pill');

    boosters.forEach((el) => {

        const expired =
            parseInt(el.dataset.expired);

        const timerEl =
            el.querySelector('.booster-timer');

        if (!expired || !timerEl) return;

        function updateTimer(){

            const now =
                Math.floor(Date.now() / 1000);

            let diff =
                expired - now;

            if (diff <= 0){

                el.remove();

                return;
            }

            const hours =
                Math.floor(diff / 3600);

            const minutes =
                Math.floor((diff % 3600) / 60);

            const seconds =
                diff % 60;

            if (hours > 0){

                timerEl.textContent =
                    `${hours}j ${minutes}m`;

            } else {

                timerEl.textContent =
                    `${minutes}:${seconds
                        .toString()
                        .padStart(2, '0')}`;
            }
        }

        updateTimer();

        setInterval(updateTimer, 1000);
    });
}

startBoosterTimers();
</script>

<script src="{{ asset('js/game-completion.js') }}"></script>

@yield('script')

@include('Components.badge-popup')

@php
    session()->forget('badge_popup');
@endphp

</body>
</html>