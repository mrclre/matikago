@extends('Components.Navbar')

@section('title', 'Achievement')

@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@700;800&display=swap');

  /* ── Root & Background ──────────────────────────────────── */
  #ach-root {
    --navbar-h: 10px;
    font-family: 'Fredoka One', cursive;
    background: #060B1A;
    min-height: 100vh;
    padding-top: auto;
    position: relative;
    overflow: hidden;
  }
  #ach-root::before {
    content: '';
    position: absolute;
    width: 500px; height: 300px;
    background: radial-gradient(ellipse, rgba(123,47,190,.18) 0%, transparent 70%);
    top: -80px; left: -100px;
    pointer-events: none;
  }
  #ach-root::after {
    content: '';
    position: absolute;
    width: 400px; height: 280px;
    background: radial-gradient(ellipse, rgba(0,150,255,.12) 0%, transparent 70%);
    bottom: -60px; right: -80px;
    pointer-events: none;
  }

  /* ── Title ──────────────────────────────────────────────── */
  .ach-title {
    text-align: center;
    font-size: 2rem;
    color: #FFD700;
    text-shadow: 0 0 20px rgba(255,215,0,.5), 0 3px 0 #7a5200;
    margin-bottom: 22px;
    letter-spacing: 1px;
    margin-top: var(--navbar-h);
  }

  /* ── Tabs ───────────────────────────────────────────────── */
  .tab-bar {
    display: flex;
    justify-content: center;
    gap: 0;
    margin-bottom: 28px;
    background: rgba(255,255,255,.04);
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 50px;
    padding: 4px;
    width: fit-content;
    margin-left: auto;
    margin-right: auto;
  }
  .tab-btn {
    font-family: 'Fredoka One', cursive;
    font-size: .82rem;
    padding: 8px 18px;
    border-radius: 50px;
    border: none;
    background: none;
    color: rgba(255,255,255,.45);
    cursor: pointer;
    letter-spacing: .5px;
    transition: all .2s;
    white-space: nowrap;
  }
  .tab-btn.active {
    background: linear-gradient(135deg, #7B2FBE, #4527A0);
    color: #FFD700;
    box-shadow: 0 0 16px rgba(123,47,190,.5);
  }
  .tab-btn:not(.active):hover { color: rgba(255,255,255,.75); }

  .tab-panel { display: none; animation: fadeUp .3s ease both; }
  .tab-panel.active { display: block; }
  @keyframes fadeUp {
    from { opacity:0; transform: translateY(10px); }
    to   { opacity:1; transform: translateY(0); }
  }

  /* ── Card ───────────────────────────────────────────────── */
  .card {
    background: rgba(255,255,255,.04);
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 20px;
    padding: 24px 20px;
  }
  .card-title {
    font-size: .75rem;
    color: rgba(255,255,255,.5);
    letter-spacing: 1.5px;
    text-transform: uppercase;
    font-family: 'Nunito', sans-serif;
    font-weight: 800;
    margin-bottom: 20px;
  }

  /* ════════════════════════════════════════════════════════
     PODIUM  (tangga 3 besar)
  ════════════════════════════════════════════════════════ */
  .podium-wrap {
    display: flex;
    justify-content: center;
    align-items: flex-end;
    gap: 10px;
    margin-bottom: 32px;
    padding: 0 8px;
  }

  /* Each podium column */
  .podium-col {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    max-width: 130px;
  }

  /* Avatar circle above podium */
  .podium-avatar {
    width: 52px; height: 52px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 6px;
    border: 3px solid transparent;
    position: relative;
    flex-shrink: 0;
  }
  .podium-col.p1 .podium-avatar {
    width: 60px; height: 60px;
    border-color: #FFD700;
    background: rgba(255,215,0,.15);
    box-shadow: 0 0 20px rgba(255,215,0,.4);
  }
  .podium-col.p2 .podium-avatar {
    border-color: #C0C0C0;
    background: rgba(192,192,192,.1);
    box-shadow: 0 0 12px rgba(192,192,192,.2);
  }
  .podium-col.p3 .podium-avatar {
    border-color: #CD7F32;
    background: rgba(205,127,50,.1);
    box-shadow: 0 0 12px rgba(205,127,50,.2);
  }

  /* Crown for #1 */
  .crown {
    position: absolute;
    top: -18px;
    font-size: 1.1rem;
    animation: crownFloat 2s ease-in-out infinite;
  }
  @keyframes crownFloat {
    0%,100% { transform: translateY(0); }
    50%      { transform: translateY(-4px); }
  }

  .podium-name {
    font-size: .85rem;
    color: #fff;
    text-align: center;
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 110px;
  }
  .podium-col.p1 .podium-name { font-size: .95rem; color: #FFD700; }

  .podium-pts {
    font-size: .75rem;
    color: rgba(255,255,255,.55);
    font-family: 'Nunito', sans-serif;
    font-weight: 700;
    margin-bottom: 6px;
  }
  .podium-col.p1 .podium-pts { color: #FFD700; }

  /* The actual stair block */
  .podium-block {
    width: 100%;
    border-radius: 12px 12px 0 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    font-family: 'Fredoka One', cursive;
  }
  .podium-col.p1 .podium-block {
    height: 90px;
    background: linear-gradient(180deg, rgba(255,215,0,.3) 0%, rgba(255,215,0,.1) 100%);
    border: 1px solid rgba(255,215,0,.4);
    color: #FFD700;
    box-shadow: 0 -4px 20px rgba(255,215,0,.2);
  }
  .podium-col.p2 .podium-block {
    height: 64px;
    background: linear-gradient(180deg, rgba(192,192,192,.2) 0%, rgba(192,192,192,.05) 100%);
    border: 1px solid rgba(192,192,192,.25);
    color: #C0C0C0;
  }
  .podium-col.p3 .podium-block {
    height: 44px;
    background: linear-gradient(180deg, rgba(205,127,50,.2) 0%, rgba(205,127,50,.05) 100%);
    border: 1px solid rgba(205,127,50,.25);
    color: #CD7F32;
  }

  /* Ground bar under podium */
  .podium-ground {
    height: 4px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.08), transparent);
    border-radius: 2px;
    margin-bottom: 24px;
  }

  /* ── Leaderboard rows (4th onward) ──────────────────────── */
  .lb-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    border-radius: 14px;
    margin-bottom: 8px;
    border: 1px solid transparent;
    transition: transform .15s;
  }
  .lb-row:hover { transform: translateX(4px); }
  .lb-row.rank-me {
    background: linear-gradient(90deg, rgba(168,85,247,.22), rgba(99,50,190,.1));
    border-color: rgba(168,85,247,.5);
    box-shadow: 0 0 20px rgba(168,85,247,.18);
    transform: scale(1.02);
  }
  .lb-row.rank-me:hover { transform: scale(1.02) translateX(2px); }
  .lb-row.rank-other {
    background: rgba(255,255,255,.03);
    border-color: rgba(255,255,255,.06);
  }

  .lb-left { display: flex; align-items: center; gap: 12px; }
  .lb-rank-num {
    font-size: 1rem;
    color: rgba(255,255,255,.35);
    width: 28px;
    text-align: center;
  }
  .lb-name { font-size: 1rem; color: #fff; }
  .lb-name-me { color: #E9B4FF; }
  .lb-pts { font-size: 1rem; color: #FFD700; }
  .lb-pts-me { font-size: 1.05rem; color: #FFD700; }

  .you-tag {
    font-family: 'Nunito', sans-serif;
    font-size: .65rem;
    font-weight: 800;
    background: rgba(168,85,247,.35);
    border: 1px solid rgba(168,85,247,.5);
    color: #D9A8FF;
    padding: 2px 8px;
    border-radius: 50px;
    margin-left: 8px;
    vertical-align: middle;
    letter-spacing: .5px;
  }

  /* ── Badge Tab ──────────────────────────────────────────── */
  .badge-progress {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
    font-family: 'Nunito', sans-serif;
    font-weight: 800;
    font-size: .8rem;
    color: rgba(255,255,255,.4);
  }
  .progress-bar {
    flex: 1; height: 6px;
    background: rgba(255,255,255,.08);
    border-radius: 4px;
    overflow: hidden;
  }
  .progress-fill {
    height: 100%;
    width: 40%;
    background: linear-gradient(90deg, #7B2FBE, #FFD700);
    border-radius: 4px;
  }
  .progress-count { color: #FFD700; }

  .badge-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
    gap: 12px;
  }
  .badge-card {
    background: rgba(255,255,255,.04);
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 16px;
    padding: 16px 10px;
    text-align: center;
    transition: transform .2s, border-color .2s;
    cursor: pointer;
  }
  .badge-card.earned {
    border-color: rgba(255,215,0,.3);
    background: rgba(255,215,0,.05);
  }
  .badge-card.earned:hover {
    transform: translateY(-4px) scale(1.04);
    border-color: rgba(255,215,0,.6);
    box-shadow: 0 8px 24px rgba(255,215,0,.15);
  }
  .badge-card.locked { opacity: .35; }
  .badge-card.locked:hover { transform: scale(1.02); }

  /* .badge-icon { font-size: 2.2rem; margin-bottom: 8px; display: block; } */
  .badge-name { font-size: .78rem; color: #FFD700; margin-bottom: 4px; }
  .badge-name-locked { color: rgba(255,255,255,.35); }
  .badge-status {
    font-family: 'Nunito', sans-serif;
    font-weight: 700;
    font-size: .62rem;
    color: rgba(0,230,118,.8);
    text-transform: uppercase;
    letter-spacing: .5px;
  }
  .badge-status-locked {
    font-family: 'Nunito', sans-serif;
    font-weight: 700;
    font-size: .62rem;
    color: rgba(255,255,255,.25);
    text-transform: uppercase;
    letter-spacing: .5px;
  }

  /* ── Divider ────────────────────────────────────────────── */
  .divider {
    border: none;
    border-top: 1px solid rgba(255,255,255,.06);
    margin: 16px 0;
  }

  /* ── Empty state ────────────────────────────────────────── */
  .empty-state {
    text-align: center;
    padding: 32px 16px;
    color: rgba(255,255,255,.3);
    font-family: 'Nunito', sans-serif;
    font-weight: 700;
    font-size: .9rem;
  }
  .achievement-badge-image{
    width: 52px;
    height: 52px;
    object-fit: cover;
    border-radius: 12px;
    padding: 4px;
  }
  /* ─────────────────────────────────────
   BADGE HOVER EFFECT
───────────────────────────────────── */

.badge-card{
  position: relative;
  overflow: visible;
}

/* gambar/icon membesar */
.badge-card:hover .achievement-badge-image,
.badge-card:hover .achievement-badge-icon{
  transform: scale(1.25);
  filter: drop-shadow(0 0 14px rgba(255,215,0,.55));
}

.achievement-badge-image,
.achievement-badge-icon{
  transition: all .25s ease;
}

  /* TOOLTIP */
  .badge-tooltip{
    position: absolute;
    left: 50%;
    bottom: 115%;
    transform: translateX(-50%) scale(.9);
    
    width: 220px;
    padding: 14px;

    background: rgba(15,18,35,.96);
    border: 1px solid rgba(255,215,0,.25);
    border-radius: 16px;

    box-shadow:
      0 10px 30px rgba(0,0,0,.45),
      0 0 20px rgba(255,215,0,.12);

    opacity: 0;
    pointer-events: none;

    transition: all .22s ease;

    z-index: 999;
    backdrop-filter: blur(10px);
  }

  .badge-card:hover .badge-tooltip{
    opacity: 1;
    transform: translateX(-50%) scale(1);
  }

  .badge-tooltip::after{
    content:'';
    position:absolute;
    left:50%;
    top:100%;
    transform:translateX(-50%);

    border-width:8px;
    border-style:solid;
    border-color:
      rgba(15,18,35,.96)
      transparent
      transparent
      transparent;
  }

  .tooltip-title{
    color:#FFD700;
    font-size:.9rem;
    margin-bottom:6px;
  }

  .tooltip-desc{
    font-family:'Nunito',sans-serif;
    color:rgba(255,255,255,.78);
    font-size:.75rem;
    line-height:1.4;
  }

  .tooltip-progress{
    margin-top:8px;
    font-size:.7rem;
    color:#8BFFB0;
    font-family:'Nunito',sans-serif;
    font-weight:800;
  }
  /* ICON BADGE */
  .achievement-badge-icon{
    width: 52px;
    height: 52px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin: 0 auto 8px;

    font-size: 2.2rem;

    border-radius: 12px;

    background: rgba(255,255,255,.05);

    transition: all .25s ease;
  }

  /* IMAGE BADGE */
  .achievement-badge-image{
    width: 52px;
    height: 52px;

    object-fit: cover;

    border-radius: 12px;

    padding: 4px;

    transition: all .25s ease;
  }

  /* HOVER EFFECT */
  .badge-card:hover .achievement-badge-image,
  .badge-card:hover .achievement-badge-icon{
    transform: scale(1.28);

    filter:
      drop-shadow(0 0 14px rgba(255,215,0,.55))
      drop-shadow(0 0 24px rgba(255,215,0,.35));
  }
</style>

@php
  $authUser = auth()->user();
@endphp

<div id="ach-root">
  <h1 class="ach-title">🏆 Achievement</h1>

  <div class="tab-bar">
    <button class="tab-btn active" onclick="switchTab('poin', this)">🏆 Poin</button>
    <button class="tab-btn" onclick="switchTab('badge', this)">🎖️ Badge</button>
    <button class="tab-btn" onclick="switchTab('koin', this)">🧩 Fragment</button>
  </div>

  {{-- ══════════════════════════════════════════════════════
       TAB: POIN
  ══════════════════════════════════════════════════════ --}}
  <div id="tab-poin" class="tab-panel active">
    <div class="card">
      <div class="card-title">Papan Peringkat Poin Siswa</div>

      {{-- Podium 3 besar --}}
      @if($topXP->count() >= 1)
      <div class="podium-wrap">

        {{-- Rank 2 (kiri) --}}
        @if($topXP->count() >= 2)
        <div class="podium-col p2">
          <div class="podium-avatar">🥈</div>
          <div class="podium-name">{{ $topXP[1]->name }}</div>
          <div class="podium-pts">{{ number_format($topXP[1]->xp) }} ⭐</div>
          <div class="podium-block">2</div>
        </div>
        @endif

        {{-- Rank 1 (tengah) --}}
        <div class="podium-col p1">
          <div class="podium-avatar">
            <span class="crown">👑</span>
            🥇
          </div>
          <div class="podium-name">{{ $topXP[0]->name }}</div>
          <div class="podium-pts"
              {{ $authUser && $authUser->id === $topXP[0]->id ? 'id=podium-xp' : '' }}>
              {{ number_format($topXP[0]->xp) }} ⭐
          </div>
          <div class="podium-block">1</div>
        </div>

        {{-- Rank 3 (kanan) --}}
        @if($topXP->count() >= 3)
        <div class="podium-col p3">
          <div class="podium-avatar">🥉</div>
          <div class="podium-name">{{ $topXP[2]->name }}</div>
          <div class="podium-pts">{{ number_format($topXP[2]->xp) }} ⭐</div>
          <div class="podium-block">3</div>
        </div>
        @endif

      </div>
      <div class="podium-ground"></div>
      @endif

      {{-- Rank 4 ke bawah --}}
      @foreach($topXP->slice(3) as $i => $user)
        @php $rank = $i + 4; $isMe = $authUser && $authUser->id === $user->id; @endphp
        <div class="lb-row {{ $isMe ? 'rank-me' : 'rank-other' }}">
          <div class="lb-left">
            <span class="lb-rank-num">{{ $rank }}</span>
            <div class="lb-name {{ $isMe ? 'lb-name-me' : '' }}">
              {{ $user->name }}
              @if($isMe)<span class="you-tag">YOU</span>@endif
            </div>
          </div>
          <div class="lb-pts {{ $isMe ? 'lb-pts-me' : '' }}">{{ number_format($user->xp) }} ⭐</div>
        </div>
      @endforeach

      {{-- Kalau user login tidak masuk top 10 tapi role siswa --}}
      @if($authUser && $authUser->role === 'siswa' && $myXPRank > 10)
        <hr class="divider">
        <div class="lb-row rank-me">
          <div class="lb-left">
            <span class="lb-rank-num">{{ $myXPRank }}</span>
            <div class="lb-name lb-name-me">
              {{ $authUser->name }} <span class="you-tag">YOU</span>
            </div>
          </div>
          <div class="lb-pts lb-pts-me" id="achievement-my-xp">
              {{ number_format($authUser->xp) }} ⭐
          </div>
        </div>
      @endif

      @if($topXP->isEmpty())
        <div class="empty-state">Belum ada data siswa 😔</div>
      @endif

    </div>
  </div>

  {{-- ══════════════════════════════════════════════════════
       TAB: BADGE
  ══════════════════════════════════════════════════════ --}}
  <div id="tab-badge" class="tab-panel">
    <div class="card">
      <div class="card-title">Badge yang Sudah Diperoleh</div>

      @php
        $earned = $myBadges->where('diterima_at', '!=', null)->count();
        $total  = $allBadges->count();
        $pct    = $total > 0 ? round($earned / $total * 100) : 0;
      @endphp

      <div class="badge-progress">
        <div class="progress-bar">
          <div class="progress-fill"
              id="badge-progress-fill"
              style="width: {{ $pct }}%">
          </div>
        </div>
        <span>
          <span class="progress-count" id="earned-badge-count">
              {{ $earned }}
          </span>
          /
          <span id="total-badge-count">
              {{ $total }}
          </span>
          Badge
        </span>
      </div>

      @if($allBadges->isEmpty())
        <div class="empty-state">Belum ada data badge 😔</div>
      @else
        <div class="badge-grid">
          @foreach($allBadges as $badge)
            @php
              $userBadge = $myBadges->get($badge->id);
              $isEarned  = $userBadge && $userBadge->diterima_at !== null;
              $progress  = $userBadge ? $userBadge->progress : 0;
            @endphp

            <div class="badge-card {{ $isEarned ? 'earned' : 'locked' }}"
            id="badge-card-{{ $badge->id }}"
                title="{{ $badge->deskripsi ?? $badge->nama_badge }}">
                <div class="badge-tooltip">

                  <div class="tooltip-title">
                    {{ $isEarned ? $badge->nama_badge : '??? Badge' }}
                  </div>

                  <div class="tooltip-desc">
                    {{ $badge->deskripsi ?? 'Badge misterius...' }}
                  </div>

                  @if(!$isEarned)
                    <div class="tooltip-progress">
                      Progress: {{ $progress }}%
                    </div>
                  @endif

                </div>

              {{-- Prioritas gambar dulu --}}
              @if($badge->gambar)
                <img 
                    src="{{ asset('storage/' . $badge->gambar) }}" 
                    alt="{{ $badge->nama_badge }}"
                    class="achievement-badge-image"
                >
            @else
                <span class="achievement-badge-icon">
                    {{ $badge->icon ?? '🏅' }}
                </span>
            @endif

              <div class="badge-name {{ $isEarned ? '' : 'badge-name-locked' }}"
                  id="badge-name-{{ $badge->id }}">
                  {{ $isEarned ? $badge->nama_badge : '???' }}
              </div>

              @if($isEarned)
                <div
                    class="badge-status-locked"
                    id="badge-status-{{ $badge->id }}"
                >
                    Diperoleh
                </div>
              @elseif($progress > 0)
                <div class="badge-status-locked"
                    id="badge-status-{{ $badge->id }}">
                    {{ $progress }}%
                </div>
              @else
                <div class="badge-status-locked"
                    id="badge-status-{{ $badge->id }}">
                    Terkunci
                </div>
              @endif

            </div>
          @endforeach
        </div>
      @endif

    </div>
  </div>

  {{-- ══════════════════════════════════════════════════════
       TAB: KOIN
  ══════════════════════════════════════════════════════ --}}
  <div id="tab-koin" class="tab-panel">
    <div class="card">
      <div class="card-title">Papan Peringkat Koin Siswa</div>

      {{-- Podium 3 besar --}}
      @if($topKoin->count() >= 1)
      <div class="podium-wrap">

        @if($topKoin->count() >= 2)
        <div class="podium-col p2">
          <div class="podium-avatar">🥈</div>
          <div class="podium-name">{{ $topKoin[1]->name }}</div>
          <div class="podium-pts">{{ number_format($topKoin[1]->koin_user) }} 🧩</div>
          <div class="podium-block">2</div>
        </div>
        @endif

        <div class="podium-col p1">
          <div class="podium-avatar">
            <span class="crown">👑</span>
            🥇
          </div>
          <div class="podium-name">{{ $topKoin[0]->name }}</div>
          <div class="podium-pts">{{ number_format($topKoin[0]->koin_user) }} 🧩</div>
          <div class="podium-block">1</div>
        </div>

        @if($topKoin->count() >= 3)
        <div class="podium-col p3">
          <div class="podium-avatar">🥉</div>
          <div class="podium-name">{{ $topKoin[2]->name }}</div>
          <div class="podium-pts">{{ number_format($topKoin[2]->koin_user) }} 🧩</div>
          <div class="podium-block">3</div>
        </div>
        @endif

      </div>
      <div class="podium-ground"></div>
      @endif

      @foreach($topKoin->slice(3) as $i => $user)
        @php $rank = $i + 4; $isMe = $authUser && $authUser->id === $user->id; @endphp
        <div class="lb-row {{ $isMe ? 'rank-me' : 'rank-other' }}">
          <div class="lb-left">
            <span class="lb-rank-num">{{ $rank }}</span>
            <div class="lb-name {{ $isMe ? 'lb-name-me' : '' }}">
              {{ $user->name }}
              @if($isMe)<span class="you-tag">YOU</span>@endif
            </div>
          </div>
          <div class="lb-pts {{ $isMe ? 'lb-pts-me' : '' }}">{{ number_format($user->koin_user) }} 🪙</div>
        </div>
      @endforeach

      @if($authUser && $authUser->role === 'siswa' && $myKoinRank > 10)
        <hr class="divider">
        <div class="lb-row rank-me">
          <div class="lb-left">
            <span class="lb-rank-num">{{ $myKoinRank }}</span>
            <div class="lb-name lb-name-me">
              {{ $authUser->name }} <span class="you-tag">YOU</span>
            </div>
          </div>
          <div class="lb-pts lb-pts-me" id="achievement-my-koin">
              {{ number_format($authUser->koin_user) }} 🧩
          </div>
        </div>
      @endif

      @if($topKoin->isEmpty())
        <div class="empty-state">Belum ada data siswa 😔</div>
      @endif

    </div>
  </div>

</div>

<script>
  function switchTab(id, btn) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + id).classList.add('active');
    btn.classList.add('active');
  }

  async function loadRealtimeAchievement() {

    try {

        const res = await fetch("{{ route('achievement.realtime') }}");
        const data = await res.json();

        // =========================
        // XP
        // =========================
        const xpEl = document.getElementById('achievement-my-xp');

        if (xpEl) {
            xpEl.innerHTML =
                Number(data.xp).toLocaleString('id-ID') + ' ⭐';
        }

        // =========================
        // KOIN
        // =========================
        const koinEl = document.getElementById('achievement-my-koin');

        if (koinEl) {
            koinEl.innerHTML =
                Number(data.koin).toLocaleString('id-ID') + ' 🧩';
        }

        // =========================
        // BADGE PROGRESS
        // =========================
        document.getElementById('earned-badge-count').innerText =
            data.earned_count;

        document.getElementById('total-badge-count').innerText =
            data.total_badges;

        let percent = 0;

        if (data.total_badges > 0) {
            percent =
                Math.round(
                    (data.earned_count / data.total_badges) * 100
                );
        }

        document.getElementById('badge-progress-fill')
            .style.width = percent + '%';

        // =========================
        // BADGE CARD
        // =========================
        data.badges.forEach(badge => {

            const card =
                document.getElementById(
                    'badge-card-' + badge.id
                );

            const badgeName =
                document.getElementById(
                    'badge-name-' + badge.id
                );

            const status =
                document.getElementById(
                    'badge-status-' + badge.id
                );

            if (!card || !status) return;

            if (badge.earned) {

                badgeName.innerText = badge.nama;
                badgeName.classList.remove('badge-name-locked');

                card.classList.remove('locked');
                card.classList.add('earned');

                status.className = 'badge-status';
                status.innerText = 'Diperoleh';

            } else {

            badgeName.innerText = '???';
            badgeName.classList.add('badge-name-locked');
                card.classList.remove('earned');
                card.classList.add('locked');

                status.className = 'badge-status-locked';

                if (badge.progress > 0) {
                    status.innerText = badge.progress + '%';
                } else {
                    status.innerText = 'Terkunci';
                }
            }
        });

    } catch (err) {
        console.log('Realtime achievement gagal', err);
    }
}

// refresh tiap 3 detik
setInterval(loadRealtimeAchievement, 3000);

</script>
@endsection