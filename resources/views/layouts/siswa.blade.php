<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MatikaGo</title>
  <link rel="icon" type="image/png" href="{{ asset('images/logo/logo.webp') }}">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --gold:       #FFD700;
      --gold-dk:    #B8860B;
      --sky:        #00C6FF;
      --navy:       #060B1A;
      --navy-med:   #0D1B3E;
      --green:      #00E676;
      --red:        #FF5252;
      --orange:     #FF7043;
      --bar-h:      64px;
    }

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Nunito', sans-serif;
      background: #0A1628;
      min-height: 100vh;
    }

    /* ══ NAVBAR ══ */
    .game-navbar {
      position: sticky;
      top: 0;
      z-index: 200;
      width: 100%;
      height: var(--bar-h);
      background: linear-gradient(180deg, #0D1B3E 0%, #060B1A 100%);
      border-bottom: 2px solid rgba(0,198,255,0.18);
      box-shadow:
        0 4px 32px rgba(0,0,0,0.6),
        0 1px 0 rgba(255,255,255,0.04) inset;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 28px;
      gap: 16px;
    }

    /* scanline texture overlay */
    .game-navbar::before {
      content: '';
      position: absolute;
      inset: 0;
      background: repeating-linear-gradient(
        0deg,
        transparent,
        transparent 2px,
        rgba(0,0,0,0.08) 2px,
        rgba(0,0,0,0.08) 4px
      );
      pointer-events: none;
      z-index: 0;
    }

    /* bottom glow line */
    .game-navbar::after {
      content: '';
      position: absolute;
      bottom: -1px; left: 10%; right: 10%;
      height: 1px;
      background: linear-gradient(90deg, transparent, var(--sky), transparent);
      opacity: 0.5;
    }

    .game-navbar > * { position: relative; z-index: 1; }

    /* ── LEFT: LOGO ── */
    .nav-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      flex-shrink: 0;
    }

    .nav-logo img {
      width: 44px;
      filter: drop-shadow(0 0 8px rgba(255,215,0,0.5));
      transition: filter 0.25s, transform 0.2s;
    }
    .nav-logo:hover img {
      filter: drop-shadow(0 0 14px rgba(255,215,0,0.8));
      transform: scale(1.08);
    }

    .nav-logo-text {
      font-family: 'Fredoka One', cursive;
      font-size: 1.4rem;
      color: var(--gold);
      text-shadow: 0 0 12px rgba(255,215,0,0.5), 0 2px 0 #7a5200;
      letter-spacing: 1px;
      line-height: 1;
    }
    .nav-logo-text span { color: var(--sky); text-shadow: 0 0 12px rgba(0,198,255,0.5); }

    /* ── CENTER: STAT PILLS ── */
    .nav-stats {
      display: flex;
      align-items: center;
      gap: 10px;
      flex: 1;
      justify-content: center;
    }

    .stat-pill {
      display: flex;
      align-items: center;
      gap: 6px;
      padding: 6px 14px;
      border-radius: 50px;
      font-family: 'Fredoka One', cursive;
      font-size: 0.92rem;
      border: 1.5px solid transparent;
      cursor: default;
      transition: transform 0.18s, filter 0.18s;
      white-space: nowrap;
      position: relative;
    }
    .stat-pill:hover { transform: translateY(-2px); filter: brightness(1.15); }

    /* Level pill */
    .pill-level {
      background: rgba(255,215,0,0.10);
      border-color: rgba(255,215,0,0.30);
      color: var(--gold);
      box-shadow: 0 0 12px rgba(255,215,0,0.12) inset;
    }
    .pill-level .pill-icon { font-size: 1rem; }

    /* Coins pill */
    .pill-coins {
      background: rgba(0,230,118,0.10);
      border-color: rgba(0,230,118,0.28);
      color: var(--green);
      box-shadow: 0 0 12px rgba(0,230,118,0.10) inset;
    }

    /* HP pill */
    .pill-hp {
      background: rgba(255,82,82,0.10);
      border-color: rgba(255,82,82,0.28);
      color: var(--red);
      box-shadow: 0 0 12px rgba(255,82,82,0.10) inset;
      align-items: center;
      gap: 8px;
    }

    /* HP hearts */
    .hp-hearts { display: flex; gap: 3px; align-items: center; }
    .heart {
      font-size: 0.9rem;
      transition: transform 0.2s;
      filter: drop-shadow(0 0 3px rgba(255,82,82,0.6));
    }
    .heart.empty { filter: grayscale(1) opacity(0.35); }

    /* XP bar inside level pill */
    .level-wrap { display: flex; flex-direction: column; gap: 3px; }
    .level-top { display: flex; align-items: center; gap: 6px; }
    .xp-bar {
      width: 60px;
      height: 4px;
      background: rgba(255,255,255,0.1);
      border-radius: 4px;
      overflow: hidden;
    }
    .xp-fill {
      height: 100%;
      border-radius: 4px;
      background: linear-gradient(90deg, var(--gold-dk), var(--gold));
      animation: xpPulse 2.5s ease-in-out infinite;
    }
    @keyframes xpPulse { 0%,100%{box-shadow:none;} 50%{box-shadow:0 0 6px var(--gold);} }

    /* ── RIGHT: PROFILE ── */
    .nav-right {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-shrink: 0;
    }

    /* streak badge */
    .streak-badge {
      display: flex;
      align-items: center;
      gap: 5px;
      background: rgba(255,112,67,0.12);
      border: 1.5px solid rgba(255,112,67,0.3);
      border-radius: 50px;
      padding: 5px 12px;
      font-family: 'Fredoka One', cursive;
      font-size: 0.88rem;
      color: var(--orange);
      cursor: default;
      transition: transform 0.18s;
    }
    .streak-badge:hover { transform: translateY(-2px); }
    .streak-fire { animation: fireWobble 1.2s ease-in-out infinite; display: inline-block; }
    @keyframes fireWobble { 0%,100%{transform:rotate(-8deg);} 50%{transform:rotate(8deg);} }

    /* profile button */
    .profile-wrap {
      position: relative;
    }

    .profile-btn {
      display: flex;
      align-items: center;
      gap: 10px;
      background: rgba(255,255,255,0.05);
      border: 1.5px solid rgba(255,255,255,0.12);
      border-radius: 50px;
      padding: 5px 14px 5px 6px;
      cursor: pointer;
      transition: background 0.2s, border-color 0.2s, transform 0.15s;
    }
    .profile-btn:hover {
      background: rgba(255,255,255,0.09);
      border-color: rgba(0,198,255,0.35);
      transform: translateY(-1px);
    }

    .profile-avatar {
      width: 38px; height: 38px;
      border-radius: 50%;
      background: linear-gradient(135deg, #FF7043, #E91E63);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.3rem;
      border: 2px solid rgba(255,255,255,0.2);
      box-shadow: 0 0 10px rgba(255,112,67,0.4);
      flex-shrink: 0;
    }

    .profile-info { line-height: 1.2; }
    .profile-name {
      font-family: 'Fredoka One', cursive;
      font-size: 0.85rem;
      color: rgba(255,255,255,0.9);
    }
    .profile-rank {
      font-size: 0.7rem;
      font-weight: 700;
      color: rgba(255,255,255,0.4);
      text-transform: uppercase;
      letter-spacing: 0.08em;
    }

    .profile-chevron {
      font-size: 0.65rem;
      color: rgba(255,255,255,0.3);
      margin-left: 2px;
      transition: transform 0.2s;
    }
    .profile-wrap.open .profile-chevron { transform: rotate(180deg); }

    /* dropdown */
    .profile-dropdown {
      position: absolute;
      top: calc(100% + 10px);
      right: 0;
      width: 200px;
      background: #0D1B3E;
      border: 1.5px solid rgba(0,198,255,0.2);
      border-radius: 16px;
      padding: 8px;
      box-shadow: 0 16px 48px rgba(0,0,0,0.6), 0 0 24px rgba(0,198,255,0.08);
      opacity: 0;
      visibility: hidden;
      transform: translateY(-6px) scale(0.97);
      transform-origin: top right;
      transition: opacity 0.2s, transform 0.2s, visibility 0.2s;
    }
    .profile-wrap.open .profile-dropdown,
    .profile-wrap:focus-within .profile-dropdown {
      opacity: 1;
      visibility: visible;
      transform: translateY(0) scale(1);
    }

    /* dropdown arrow */
    .profile-dropdown::before {
      content: '';
      position: absolute;
      top: -6px; right: 18px;
      width: 10px; height: 10px;
      background: #0D1B3E;
      border-left: 1.5px solid rgba(0,198,255,0.2);
      border-top: 1.5px solid rgba(0,198,255,0.2);
      transform: rotate(45deg);
    }

    .dd-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 12px;
      border-radius: 10px;
      font-size: 0.88rem;
      font-weight: 700;
      color: rgba(255,255,255,0.7);
      text-decoration: none;
      cursor: pointer;
      transition: background 0.15s, color 0.15s;
      border: none;
      background: none;
      width: 100%;
      text-align: left;
    }
    .dd-item:hover { background: rgba(255,255,255,0.07); color: #fff; }

    .dd-icon {
      width: 28px; height: 28px;
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      font-size: 0.9rem;
      flex-shrink: 0;
    }
    .dd-icon.icon-edit    { background: rgba(0,198,255,0.15); }
    .dd-icon.icon-trophy  { background: rgba(255,215,0,0.12); }
    .dd-icon.icon-logout  { background: rgba(255,82,82,0.12); }

    .dd-separator {
      height: 1px;
      background: rgba(255,255,255,0.06);
      margin: 6px 4px;
    }

    .dd-item.danger { color: var(--red); }
    .dd-item.danger:hover { background: rgba(255,82,82,0.1); }

    /* ══ CONTENT ══ */
    .page-content {
      /* your content goes here */
    }

    /* ══ MOBILE ══ */
    @media (max-width: 640px) {
      .game-navbar { padding: 0 16px; gap: 10px; }
      .nav-logo-text { display: none; }
      .streak-badge { display: none; }
      .stat-pill { padding: 5px 10px; font-size: 0.82rem; }
      .xp-bar { display: none; }
      .profile-info { display: none; }
      .profile-btn { padding: 4px; border-radius: 50%; }
    }
  </style>
</head>
<body>

<!-- ══ GAME NAVBAR ══ -->
<header class="game-navbar">

  <!-- LEFT: Logo -->
  <a href="/Siswa/lobby" class="nav-logo">
    <img src="{{ asset('images/logo/logo-matika.png') }}" alt="MatikaGo">
    <span class="nav-logo-text">Matika<span>Go</span></span>
  </a>

  <!-- CENTER: Stats -->
  <div class="nav-stats">

    <!-- Level + XP -->
    <div class="stat-pill pill-level">
      <span class="pill-icon">⭐</span>
      <div class="level-wrap">
        <div class="level-top">
          <span>Lv. 10</span>
        </div>
        <div class="xp-bar">
          <div class="xp-fill" style="width: {{ ($xp_percent ?? 62) }}%"></div>
        </div>
      </div>
    </div>

    <!-- Coins -->
    <div class="stat-pill pill-coins">
      <span>🪙</span>
      <span>{{ auth()->user()->coins ?? 0 }}</span>
    </div>

    <!-- HP Hearts -->
    <div class="stat-pill pill-hp">
      <div class="hp-hearts">
        @php $hati = $hati ?? 3; @endphp
        @for ($i = 1; $i <= 5; $i++)
          <span class="heart {{ $i <= $hati ? '' : 'empty' }}">❤️</span>
        @endfor
      </div>
    </div>

  </div>

  <!-- RIGHT: Streak + Profile -->
  <div class="nav-right">

    <!-- Streak -->
    <div class="streak-badge">
      <span class="streak-fire">🔥</span>
      <span>7 Hari</span>
    </div>

    <!-- Profile dropdown -->
    <div class="profile-wrap" id="profileWrap" tabindex="0">
      <button class="profile-btn" onclick="toggleProfile(event)" type="button">
        <div class="profile-avatar">👤</div>
        <div class="profile-info">
          <div class="profile-name">{{ auth()->user()->name ?? 'Petualang' }}</div>
          <div class="profile-rank">Matematikawan</div>
        </div>
        <span class="profile-chevron">▼</span>
      </button>

      <div class="profile-dropdown">
        <a href="/profile/edit" class="dd-item">
          <div class="dd-icon icon-edit">✏️</div>
          Edit Profil
        </a>
        <a href="/leaderboard" class="dd-item">
          <div class="dd-icon icon-trophy">🏆</div>
          Leaderboard
        </a>
        <div class="dd-separator"></div>
        <form method="POST" action="{{ route('auth.logout') }}">
          @csrf
          <button type="submit" class="dd-item danger">
            <div class="dd-icon icon-logout">🚪</div>
            Logout
          </button>
        </form>
      </div>
    </div>

  </div>
</header>

<!-- ══ PAGE CONTENT ══ -->
<div class="page-content">
  @yield('content')
</div>

<script>
  function toggleProfile(e) {
    e.stopPropagation();
    document.getElementById('profileWrap').classList.toggle('open');
  }

  document.addEventListener('click', function(e) {
    const wrap = document.getElementById('profileWrap');
    if (!wrap.contains(e.target)) wrap.classList.remove('open');
  });
</script>

</body>
</html>