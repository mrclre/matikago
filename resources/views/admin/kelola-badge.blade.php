@extends('layouts.admin')

@section('title', 'Kelola Badge')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap');

    :root {
        --bg: #0f1117;
        --surface: #1a1d27;
        --surface2: #22263a;
        --surface3: #2a2f47;
        --border: #2e3350;
        --accent: #6c63ff;
        --accent2: #00d4aa;
        --accent3: #ff6b6b;
        --accent4: #ffb347;
        --accent5: #c084fc;
        --text: #e8eaf6;
        --text2: #9196b5;
        --text3: #5c6280;
        --radius: 16px;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); }

    .kb-wrap { padding: 28px 32px; max-width: 1400px; }

    /* ── Header ── */
    .kb-header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 32px; gap: 16px; }
    .kb-header-left h1 { font-size: 28px; font-weight: 800; letter-spacing: -0.5px; }
    .kb-header-left p  { font-size: 13.5px; color: var(--text2); margin-top: 4px; }
    .kb-breadcrumb {
        display: flex; align-items: center; gap: 6px;
        font-size: 12px; color: var(--text3); margin-bottom: 6px;
    }
    .kb-breadcrumb span { color: var(--accent); }

    /* ── Stats ── */
    .kb-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }
    .kb-stat {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: var(--radius); padding: 20px 22px;
        display: flex; align-items: center; gap: 16px;
        transition: transform .2s, border-color .2s;
    }
    .kb-stat:hover { transform: translateY(-2px); border-color: var(--accent); }
    .kb-stat-icon {
        width: 44px; height: 44px; border-radius: 12px;
        display: grid; place-items: center; font-size: 20px; flex-shrink: 0;
    }
    .kb-stat-icon.purple { background: rgba(108,99,255,.15); }
    .kb-stat-icon.teal   { background: rgba(0,212,170,.15); }
    .kb-stat-icon.orange { background: rgba(255,179,71,.15); }
    .kb-stat-icon.red    { background: rgba(255,107,107,.15); }
    .kb-stat-val { font-size: 26px; font-weight: 800; line-height: 1; }
    .kb-stat-lbl { font-size: 12px; color: var(--text2); margin-top: 3px; }

    /* ── Layout ── */
    .kb-layout { display: grid; grid-template-columns: 240px 1fr; gap: 20px; align-items: start; }

    /* ── Panel ── */
    .kb-panel { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; }
    .kb-panel-head {
        padding: 18px 20px; border-bottom: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between;
    }
    .kb-panel-title { font-size: 14px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
    .dot { width: 8px; height: 8px; border-radius: 50%; }
    .dot-purple { background: var(--accent); }
    .dot-teal   { background: var(--accent2); }

    /* ── Tipe List (left panel) ── */
    .tipe-list { padding: 8px 0; }
    .tipe-item {
        padding: 11px 20px; cursor: pointer;
        display: flex; align-items: center; gap: 12px;
        transition: background .15s; position: relative;
    }
    .tipe-item:hover { background: var(--surface2); }
    .tipe-item.active { background: rgba(108,99,255,.08); }
    .tipe-item.active::before {
        content: ''; position: absolute; left: 0; top: 0; bottom: 0;
        width: 3px; background: var(--accent); border-radius: 0 3px 3px 0;
    }
    .tipe-icon {
        width: 34px; height: 34px; border-radius: 9px;
        background: var(--surface2); display: grid; place-items: center;
        font-size: 16px; flex-shrink: 0;
    }
    .tipe-info { flex: 1; min-width: 0; }
    .tipe-name  { font-size: 13px; font-weight: 600; }
    .tipe-count { font-size: 11.5px; color: var(--text2); margin-top: 1px; }
    .tipe-pill {
        min-width: 22px; height: 22px; border-radius: 20px;
        background: var(--surface3); display: grid; place-items: center;
        font-size: 11px; font-weight: 700; font-family: 'JetBrains Mono', monospace;
        color: var(--text2); padding: 0 6px;
    }
    .tipe-item.active .tipe-pill { background: rgba(108,99,255,.2); color: var(--accent); }

    /* ── Toolbar ── */
    .badge-toolbar {
        padding: 14px 20px; background: var(--surface);
        border: 1px solid var(--border); border-radius: var(--radius) var(--radius) 0 0;
        display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
    }
    .badge-toolbar-title { font-size: 15px; font-weight: 700; flex: 1; }
    .badge-toolbar-title small { font-size: 12px; font-weight: 400; color: var(--text2); margin-left: 8px; }

    .view-toggle {
        display: flex; gap: 4px; background: var(--surface2);
        border: 1px solid var(--border); border-radius: 9px; padding: 3px;
    }
    .view-btn {
        width: 30px; height: 28px; border: none; border-radius: 6px;
        background: none; color: var(--text3); cursor: pointer;
        display: grid; place-items: center; font-size: 14px; transition: all .15s;
    }
    .view-btn.active { background: var(--accent); color: #fff; }

    .search-box {
        display: flex; align-items: center; background: var(--surface2);
        border: 1px solid var(--border); border-radius: 10px; padding: 0 12px; gap: 8px;
    }
    .search-box input {
        background: none; border: none; outline: none;
        font-family: inherit; font-size: 13px; color: var(--text); padding: 8px 0; width: 190px;
    }
    .search-box input::placeholder { color: var(--text3); }
    .search-box svg { color: var(--text3); flex-shrink: 0; }

    /* ── Buttons ── */
    .btn {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 9px 16px; border-radius: 10px; border: none;
        font-family: inherit; font-size: 13px; font-weight: 600;
        cursor: pointer; transition: all .2s; line-height: 1;
    }
    .btn-primary  { background: var(--accent); color: #fff; }
    .btn-primary:hover { background: #7b73ff; transform: translateY(-1px); box-shadow: 0 4px 16px rgba(108,99,255,.35); }
    .btn-secondary { background: var(--surface2); color: var(--text); border: 1px solid var(--border); }
    .btn-secondary:hover { background: var(--surface3); }
    .btn-danger   { background: rgba(255,107,107,.12); color: var(--accent3); border: 1px solid rgba(255,107,107,.2); }
    .btn-danger:hover { background: rgba(255,107,107,.22); }
    .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 8px; }

    /* ── Content wrap ── */
    .badge-content-wrap {
        background: var(--surface); border: 1px solid var(--border);
        border-top: none; border-radius: 0 0 var(--radius) var(--radius);
        min-height: 400px; overflow: hidden;
    }

    /* ── Grid View ── */
    .badge-grid {
        display: grid; grid-template-columns: repeat(auto-fill, minmax(200px,1fr));
        gap: 16px; padding: 20px;
    }
    .badge-card {
        background: var(--surface2); border: 1px solid var(--border);
        border-radius: 14px; padding: 20px 16px; text-align: center;
        position: relative; transition: transform .2s, border-color .2s, box-shadow .2s;
        overflow: hidden;
    }
    .badge-card::before {
        content: ''; position: absolute; inset: 0;
        background: radial-gradient(circle at 50% 0%, rgba(108,99,255,.07) 0%, transparent 70%);
        pointer-events: none;
    }
    .badge-card:hover { transform: translateY(-3px); border-color: var(--accent); box-shadow: 0 8px 28px rgba(108,99,255,.15); }

    /* Tipe-badge glow */
    .badge-card[data-tipe="prestasi"]  { border-color: rgba(255,179,71,.3); }
    .badge-card[data-tipe="prestasi"]::before  { background: radial-gradient(circle at 50% 0%, rgba(255,179,71,.1) 0%, transparent 70%); }
    .badge-card[data-tipe="prestasi"] .bc-emoji { filter: drop-shadow(0 2px 14px rgba(255,179,71,.6)); }
    .badge-card[data-tipe="streak"]   { border-color: rgba(255,107,107,.3); }
    .badge-card[data-tipe="streak"]::before   { background: radial-gradient(circle at 50% 0%, rgba(255,107,107,.1) 0%, transparent 70%); }
    .badge-card[data-tipe="streak"] .bc-emoji { filter: drop-shadow(0 2px 14px rgba(255,107,107,.5)); }
    .badge-card[data-tipe="sosial"]   { border-color: rgba(0,212,170,.3); }
    .badge-card[data-tipe="sosial"]::before   { background: radial-gradient(circle at 50% 0%, rgba(0,212,170,.08) 0%, transparent 70%); }
    .badge-card[data-tipe="khusus"]   { border-color: rgba(192,132,252,.3); }
    .badge-card[data-tipe="khusus"]::before   { background: radial-gradient(circle at 50% 0%, rgba(192,132,252,.08) 0%, transparent 70%); }
    .badge-card[data-tipe="khusus"] .bc-emoji { filter: drop-shadow(0 2px 14px rgba(192,132,252,.5)); }

    .badge-card-actions {
        position: absolute; top: 10px; right: 10px;
        display: flex; gap: 4px; opacity: 0; transition: opacity .15s;
    }
    .badge-card:hover .badge-card-actions { opacity: 1; }

    .bc-emoji {
        font-size: 44px; line-height: 1; margin-bottom: 10px;
        display: block; position: relative; z-index: 1;
        filter: drop-shadow(0 2px 8px rgba(0,0,0,.4));
    }
    .bc-name { font-size: 13.5px; font-weight: 700; margin-bottom: 5px; line-height: 1.3; }
    .bc-desc {
        font-size: 11.5px; color: var(--text2); line-height: 1.5; margin-bottom: 10px;
        display: -webkit-box; -webkit-line-clamp: 2;
        -webkit-box-orient: vertical; overflow: hidden;
    }
    .bc-meta { display: flex; align-items: center; justify-content: center; gap: 6px; flex-wrap: wrap; }

    /* ── Table View ── */
    .badge-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .badge-table th {
        padding: 11px 18px; text-align: left; font-size: 11.5px; font-weight: 700;
        text-transform: uppercase; letter-spacing: .6px; color: var(--text3);
        background: var(--surface2); border-bottom: 1px solid var(--border);
    }
    .badge-table td { padding: 13px 18px; border-bottom: 1px solid var(--border); vertical-align: middle; }
    .badge-table tr:last-child td { border-bottom: none; }
    .badge-table tbody tr { transition: background .15s; }
    .badge-table tbody tr:hover { background: var(--surface2); }

    .badge-icon-cell {
        width: 40px; height: 40px; background: var(--surface3);
        border-radius: 10px; display: grid; place-items: center;
        font-size: 22px; flex-shrink: 0;
    }

    /* ── Pills / Badges ── */
    .pill {
        display: inline-flex; align-items: center;
        padding: 2px 9px; border-radius: 20px;
        font-size: 11px; font-weight: 600; line-height: 1.6;
    }
    .pill-aktif    { background: rgba(0,212,170,.12); color: var(--accent2); }
    .pill-nonaktif { background: rgba(255,107,107,.12); color: var(--accent3); }

    /* tipe_badge color map */
    .tipe-pill-badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 2px 9px; border-radius: 20px;
        font-size: 11px; font-weight: 700; line-height: 1.6;
        font-family: 'JetBrains Mono', monospace;
    }
    .tipe-belajar  { background: rgba(108,99,255,.12); color: var(--accent); }
    .tipe-prestasi { background: rgba(255,179,71,.12);  color: var(--accent4); }
    .tipe-streak   { background: rgba(255,107,107,.12); color: var(--accent3); }
    .tipe-sosial   { background: rgba(0,212,170,.12);   color: var(--accent2); }
    .tipe-khusus   { background: rgba(192,132,252,.12); color: var(--accent5); }

    .xp-chip {
        display: inline-flex; align-items: center; gap: 4px;
        background: rgba(255,179,71,.1); color: var(--accent4);
        padding: 3px 9px; border-radius: 20px;
        font-size: 11.5px; font-weight: 700; font-family: 'JetBrains Mono', monospace;
    }

    /* ── Filter chips ── */
    .filter-chips { display: flex; gap: 6px; align-items: center; }
    .chip {
        padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;
        border: 1px solid var(--border); background: var(--surface2); color: var(--text2);
        cursor: pointer; transition: all .15s;
    }
    .chip.active { background: rgba(108,99,255,.15); border-color: var(--accent); color: var(--accent); }
    .chip:hover:not(.active) { background: var(--surface3); color: var(--text); }

    /* ── Icon Buttons ── */
    .icon-btn {
        width: 28px; height: 28px; border-radius: 8px; border: none;
        cursor: pointer; display: grid; place-items: center;
        font-size: 13px; transition: background .15s;
    }
    .icon-btn.edit { background: rgba(108,99,255,.15); color: var(--accent); }
    .icon-btn.edit:hover { background: rgba(108,99,255,.3); }
    .icon-btn.del  { background: rgba(255,107,107,.1);  color: var(--accent3); }
    .icon-btn.del:hover  { background: rgba(255,107,107,.25); }

    /* ── Empty State ── */
    .empty-state { padding: 60px 20px; text-align: center; }
    .empty-state-icon { font-size: 48px; margin-bottom: 16px; }
    .empty-state h3 { font-size: 16px; font-weight: 700; margin-bottom: 6px; }
    .empty-state p { font-size: 13px; color: var(--text2); }

    /* ── Modal ── */
    .modal-overlay {
        position: fixed; inset: 0; background: rgba(0,0,0,.6);
        backdrop-filter: blur(4px); z-index: 1000;
        display: grid; place-items: center;
        opacity: 0; pointer-events: none; transition: opacity .2s;
    }
    .modal-overlay.open { opacity: 1; pointer-events: all; }
    .modal {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: 20px; width: 560px; max-width: 95vw;
        max-height: 90vh; overflow-y: auto;
        transform: scale(.95) translateY(12px);
        transition: transform .25s cubic-bezier(.34,1.56,.64,1);
        scrollbar-width: thin;
    }
    .modal-overlay.open .modal { transform: scale(1) translateY(0); }
    .modal-head {
        padding: 22px 24px 18px; border-bottom: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between;
        position: sticky; top: 0; background: var(--surface); z-index: 1;
    }
    .modal-head h2 { font-size: 16px; font-weight: 700; }
    .modal-close {
        width: 32px; height: 32px; border-radius: 10px; border: none;
        background: var(--surface2); color: var(--text2);
        cursor: pointer; font-size: 16px; display: grid; place-items: center;
    }
    .modal-close:hover { background: var(--surface3); color: var(--text); }
    .modal-body { padding: 22px 24px; }
    .modal-foot { padding: 16px 24px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 10px; }

    /* ── Form ── */
    .form-group { margin-bottom: 18px; }
    .form-group:last-child { margin-bottom: 0; }
    .form-label {
        display: block; font-size: 12.5px; font-weight: 600;
        color: var(--text2); margin-bottom: 7px;
        text-transform: uppercase; letter-spacing: .5px;
    }
    .form-control {
        width: 100%; background: var(--surface2); border: 1px solid var(--border);
        border-radius: 10px; padding: 10px 14px; font-family: inherit;
        font-size: 13.5px; color: var(--text); outline: none;
        transition: border-color .2s, box-shadow .2s;
    }
    .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(108,99,255,.15); }
    .form-control::placeholder { color: var(--text3); }
    textarea.form-control { resize: vertical; min-height: 72px; line-height: 1.5; }
    select.form-control { cursor: pointer; }
    .form-row   { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* ── Emoji Picker ── */
    .emoji-input-wrap { display: flex; gap: 10px; align-items: center; position: relative; }
    .emoji-preview {
        width: 52px; height: 52px; background: var(--surface2);
        border: 1px solid var(--border); border-radius: 12px;
        display: grid; place-items: center; font-size: 28px;
        cursor: pointer; flex-shrink: 0; transition: border-color .2s; user-select: none;
    }
    .emoji-preview:hover { border-color: var(--accent); }
    .emoji-grid {
        display: none; grid-template-columns: repeat(8,1fr); gap: 4px;
        background: var(--surface2); border: 1px solid var(--border);
        border-radius: 12px; padding: 12px; position: absolute;
        top: 58px; left: 0; z-index: 100;
        box-shadow: 0 12px 40px rgba(0,0,0,.4); max-width: 300px;
    }
    .emoji-grid.open { display: grid; }
    .emoji-opt {
        width: 30px; height: 30px; border-radius: 7px; border: none;
        background: none; font-size: 18px; cursor: pointer;
        display: grid; place-items: center; transition: background .1s;
    }
    .emoji-opt:hover { background: var(--surface3); }

    /* ── Tipe Toggle ── */
    .tipe-toggle {
        display: flex; gap: 6px; flex-wrap: wrap;
        background: var(--surface2); border: 1px solid var(--border);
        border-radius: 11px; padding: 4px;
    }
    .tipe-btn {
        flex: 1; padding: 8px 6px; border: none; border-radius: 8px;
        background: none; font-family: inherit; font-size: 12.5px; font-weight: 600;
        color: var(--text2); cursor: pointer; text-align: center; transition: all .2s;
        white-space: nowrap;
    }
    .tipe-btn.active { background: var(--accent); color: #fff; box-shadow: 0 2px 8px rgba(108,99,255,.3); }

    /* ── Confirm ── */
    .confirm-icon { font-size: 40px; text-align: center; margin-bottom: 12px; }
    .confirm-msg { font-size: 14px; color: var(--text2); text-align: center; line-height: 1.6; }

    /* ── Responsive ── */
    @media (max-width: 1100px) {
        .kb-layout { grid-template-columns: 210px 1fr; }
        .kb-stats  { grid-template-columns: repeat(2,1fr); }
    }
    @media (max-width: 800px) {
        .kb-layout { grid-template-columns: 1fr; }
        .kb-wrap { padding: 16px; }
        .badge-grid { grid-template-columns: repeat(auto-fill, minmax(150px,1fr)); }
    }
</style>

<div class="kb-wrap">

    {{-- Header --}}
    <div class="kb-header">
        <div class="kb-header-left">
            <div class="kb-breadcrumb">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Dashboard
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="9 18 15 12 9 6"/></svg>
                <span>Kelola Badge</span>
            </div>
            <h1>🏅 Kelola Badge</h1>
            <p>Buat dan atur badge penghargaan untuk pencapaian pengguna</p>
        </div>
        <button class="btn btn-primary" onclick="openModalBadge()">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Badge Baru
        </button>
    </div>

    {{-- Stats --}}
    <div class="kb-stats">
        <div class="kb-stat">
            <div class="kb-stat-icon purple">🏅</div>
            <div>
                <div class="kb-stat-val">{{ $totalBadge ?? 0 }}</div>
                <div class="kb-stat-lbl">Total Badge</div>
            </div>
        </div>
        <div class="kb-stat">
            <div class="kb-stat-icon teal">✅</div>
            <div>
                <div class="kb-stat-val">{{ $badgeAktif ?? 0 }}</div>
                <div class="kb-stat-lbl">Badge Aktif</div>
            </div>
        </div>
        <div class="kb-stat">
            <div class="kb-stat-icon orange">🎖️</div>
            <div>
                <div class="kb-stat-val">{{ $badgePerTipe['prestasi'] ?? 0 }}</div>
                <div class="kb-stat-lbl">Badge Prestasi</div>
            </div>
        </div>
        <div class="kb-stat">
            <div class="kb-stat-icon red">👥</div>
            <div>
                <div class="kb-stat-val">{{ $totalClaimed ?? 0 }}</div>
                <div class="kb-stat-lbl">Total Diklaim</div>
            </div>
        </div>
    </div>

    {{-- Main Layout --}}
    <div class="kb-layout">

        {{-- Left: Filter Tipe --}}
        <div>
            <div class="kb-panel">
                <div class="kb-panel-head">
                    <div class="kb-panel-title">
                        <span class="dot dot-purple"></span>
                        Tipe Badge
                    </div>
                </div>
                <div class="tipe-list">

                    {{-- Semua --}}
                    <div class="tipe-item active"
                         onclick="selectTipe('semua','Semua Badge',this)"
                         data-tipe="semua">
                        <div class="tipe-icon">🏅</div>
                        <div class="tipe-info">
                            <div class="tipe-name">Semua</div>
                            <div class="tipe-count">Semua tipe</div>
                        </div>
                        <div class="tipe-pill">{{ $totalBadge ?? 0 }}</div>
                    </div>

                    @php
                    $tipeList = [
                        'belajar'  => ['icon'=>'📚', 'label'=>'Belajar'],
                        'prestasi' => ['icon'=>'🏆', 'label'=>'Prestasi'],
                        'streak'   => ['icon'=>'🔥', 'label'=>'Streak'],
                        'sosial'   => ['icon'=>'👥', 'label'=>'Sosial'],
                        'khusus'   => ['icon'=>'🌟', 'label'=>'Khusus'],
                    ];
                    @endphp

                    @foreach($tipeList as $tipeKey => $tipeData)
                    <div class="tipe-item"
                         onclick="selectTipe('{{ $tipeKey }}','{{ $tipeData['label'] }}',this)"
                         data-tipe="{{ $tipeKey }}">
                        <div class="tipe-icon">{{ $tipeData['icon'] }}</div>
                        <div class="tipe-info">
                            <div class="tipe-name">{{ $tipeData['label'] }}</div>
                            <div class="tipe-count">{{ $badgePerTipe[$tipeKey] ?? 0 }} badge</div>
                        </div>
                        <div class="tipe-pill">{{ $badgePerTipe[$tipeKey] ?? 0 }}</div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>

        {{-- Right: Badge Content --}}
        <div>
            <div class="badge-toolbar">
                <div class="badge-toolbar-title">
                    <span id="badge-panel-title">Semua Badge</span>
                    <small id="badge-panel-count"></small>
                </div>
                <div class="filter-chips">
                    <span class="chip active" onclick="filterStatus('semua',this)">Semua</span>
                    <span class="chip" onclick="filterStatus('aktif',this)">Aktif</span>
                    <span class="chip" onclick="filterStatus('nonaktif',this)">Non-aktif</span>
                </div>
                <div class="search-box">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" placeholder="Cari badge…" oninput="searchBadge(this.value)">
                </div>
                <div class="view-toggle">
                    <button class="view-btn active" id="view-grid"  title="Grid"  onclick="setView('grid')">⊞</button>
                    <button class="view-btn"        id="view-table" title="Tabel" onclick="setView('table')">☰</button>
                </div>
            </div>
            <div class="badge-content-wrap">
                <div id="badge-content">
                    <div class="empty-state">
                        <div class="empty-state-icon">⏳</div>
                        <h3>Memuat badge…</h3>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ═══ MODAL: BADGE ═══ --}}
<div class="modal-overlay" id="modal-badge">
    <div class="modal" style="width:580px">
        <div class="modal-head">
            <h2 id="modal-badge-title">🏅 Tambah Badge</h2>
            <button class="modal-close" onclick="closeModal('modal-badge')">✕</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="badge-id-edit">

            {{-- Icon + Nama --}}
            <div class="form-group">
                <label class="form-label">Ikon & Nama Badge</label>
                <div class="emoji-input-wrap">
                    <div class="emoji-preview" id="emoji-preview" onclick="toggleEmojiPicker()">🏅</div>
                    <input type="hidden" id="badge-icon" value="🏅">
                    <input type="text" class="form-control" id="badge-nama-badge" placeholder="Nama badge, mis. Pejuang Pertama">
                    <div class="emoji-grid" id="emoji-grid"></div>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" id="badge-deskripsi" rows="2"
                    placeholder="Jelaskan cara mendapatkan badge ini…"></textarea>
            </div>

            {{-- Tipe Badge --}}
            <div class="form-group">
                <label class="form-label">Tipe Badge</label>
                <div class="tipe-toggle">
                    <button class="tipe-btn active" data-val="belajar"  onclick="setTipeBadge('belajar')">📚 Belajar</button>
                    <button class="tipe-btn"        data-val="prestasi" onclick="setTipeBadge('prestasi')">🏆 Prestasi</button>
                    <button class="tipe-btn"        data-val="streak"   onclick="setTipeBadge('streak')">🔥 Streak</button>
                    <button class="tipe-btn"        data-val="sosial"   onclick="setTipeBadge('sosial')">👥 Sosial</button>
                    <button class="tipe-btn"        data-val="khusus"   onclick="setTipeBadge('khusus')">🌟 Khusus</button>
                </div>
                <input type="hidden" id="badge-tipe-badge" value="belajar">
            </div>

            {{-- Syarat + Status --}}
            <div class="form-group">
                <label class="form-label">Syarat Mendapatkan Badge</label>
                <input type="text" class="form-control" id="badge-syarat"
                    placeholder="cth: Selesaikan 5 kuis dengan skor ≥ 80">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">XP Reward</label>
                    <input type="number" class="form-control" id="badge-xp-reward"
                        placeholder="50" min="0" value="50">
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select class="form-control" id="badge-status">
                        <option value="aktif">✅ Aktif</option>
                        <option value="nonaktif">❌ Non-aktif</option>
                    </select>
                </div>
            </div>

            {{-- Gambar (file upload) --}}
            <div class="form-group">
                <label class="form-label">Gambar Badge 
                    <span style="color:var(--text3);font-weight:400;text-transform:none">(opsional)</span>
                </label>
                
                {{-- Preview gambar --}}
                <div id="gambar-preview-wrap" style="margin-bottom:10px;display:none">
                    <img id="gambar-preview" src="" style="
                        width:80px;height:80px;object-fit:contain;border-radius:12px;
                        background:var(--surface2);border:1px solid var(--border);padding:8px;
                    ">
                </div>
                
                <input type="file" class="form-control" id="badge-gambar" 
                    accept="image/*" onchange="previewGambar(this)">
                <input type="hidden" id="badge-gambar-existing" value="">
                <div style="font-size:11.5px;color:var(--text3);margin-top:6px">
                    PNG, JPG, GIF maks 2MB. Kosongkan jika pakai ikon emoji.
                </div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-badge')">Batal</button>
            <button class="btn btn-primary" onclick="saveBadge()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Simpan Badge
            </button>
        </div>
    </div>
</div>

{{-- ═══ MODAL: KONFIRMASI HAPUS ═══ --}}
<div class="modal-overlay" id="modal-confirm">
    <div class="modal" style="width:400px">
        <div class="modal-body" style="padding-top:32px;padding-bottom:8px">
            <div class="confirm-icon">🗑️</div>
            <h3 style="text-align:center;margin-bottom:8px">Konfirmasi Hapus</h3>
            <p class="confirm-msg" id="confirm-msg">Apakah kamu yakin ingin menghapus badge ini?</p>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-confirm')">Batal</button>
            <button class="btn btn-danger" onclick="doDelete()">Hapus</button>
        </div>
    </div>
</div>

{{-- Toast --}}
<div id="toast" style="
    position:fixed;bottom:28px;right:28px;
    background:var(--surface);border:1px solid var(--border);
    border-radius:12px;padding:12px 20px;
    font-size:13.5px;font-weight:600;
    display:flex;align-items:center;gap:10px;
    transform:translateY(80px);opacity:0;
    transition:all .3s cubic-bezier(.34,1.56,.64,1);
    z-index:2000;box-shadow:0 8px 32px rgba(0,0,0,.3);
"></div>

<script>
// ── State ──────────────────────────────────────────────
let allBadge      = [];
let currentTipe   = 'semua';
let currentStatus = 'semua';
let currentSearch = '';
let currentView   = 'grid';
let deleteId      = null;
let selectedTipeBadge = 'belajar';

// ── Modal ──────────────────────────────────────────────
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

document.querySelectorAll('.modal-overlay').forEach(el =>
    el.addEventListener('click', e => { if (e.target === el) closeModal(el.id); })
);

// ── Emoji Picker ───────────────────────────────────────
const EMOJIS = [
    '🏅','🥇','🥈','🥉','🏆','🎖️','🎗️','⭐','🌟','💫',
    '✨','🔥','💎','👑','🚀','⚡','💯','🎯','🧠','📚',
    '✏️','🔑','🌈','❄️','🌙','☀️','💪','🦁','🐉','🦅',
    '🎓','🎲','🎮','🧩','🌺','🍀','🎁','🎀','🔮','⚔️',
    '🛡️','🏹','🌍','🎪','💌','🪄','🧲','🏄','🤝','👥'
];

(function buildEmoji() {
    const grid = document.getElementById('emoji-grid');
    EMOJIS.forEach(em => {
        const btn = document.createElement('button');
        btn.className = 'emoji-opt';
        btn.textContent = em;
        btn.onclick = () => {
            document.getElementById('badge-icon').value = em;
            document.getElementById('emoji-preview').textContent = em;
            grid.classList.remove('open');
        };
        grid.appendChild(btn);
    });
})();

function toggleEmojiPicker() {
    document.getElementById('emoji-grid').classList.toggle('open');
}
document.addEventListener('click', e => {
    if (!e.target.closest('.emoji-input-wrap'))
        document.getElementById('emoji-grid').classList.remove('open');
});

// ── Tipe Badge Toggle ──────────────────────────────────
function setTipeBadge(val) {
    selectedTipeBadge = val;
    document.getElementById('badge-tipe-badge').value = val;
    document.querySelectorAll('.tipe-toggle .tipe-btn').forEach(b =>
        b.classList.toggle('active', b.dataset.val === val)
    );
}

// ── View ───────────────────────────────────────────────
function setView(v) {
    currentView = v;
    document.getElementById('view-grid').classList.toggle('active',  v === 'grid');
    document.getElementById('view-table').classList.toggle('active', v === 'table');
    renderBadge(applyFilters());
}

// ── Load ───────────────────────────────────────────────
function loadBadge() {
    document.getElementById('badge-content').innerHTML =
        `<div class="empty-state"><div class="empty-state-icon">⏳</div><h3>Memuat badge…</h3></div>`;

    fetch('/admin/kelola-badge/all')
        .then(r => r.json())
        .then(data => { allBadge = data; renderBadge(applyFilters()); })
        .catch(() => { allBadge = []; renderBadge([]); });
}

// ── Filters ────────────────────────────────────────────
function applyFilters() {
    return allBadge.filter(b => {
        const matchTipe   = currentTipe   === 'semua' || b.tipe_badge === currentTipe;
        const matchStatus = currentStatus === 'semua' || b.status     === currentStatus;
        const matchSearch = !currentSearch ||
            (b.nama_badge ?? '').toLowerCase().includes(currentSearch.toLowerCase());
        return matchTipe && matchStatus && matchSearch;
    });
}

function selectTipe(tipe, label, el) {
    currentTipe = tipe;
    document.querySelectorAll('.tipe-item').forEach(e => e.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('badge-panel-title').textContent = label;
    renderBadge(applyFilters());
}

function filterStatus(val, el) {
    currentStatus = val;
    document.querySelectorAll('.filter-chips .chip').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    renderBadge(applyFilters());
}

function searchBadge(q) {
    currentSearch = q;
    renderBadge(applyFilters());
}

// ── Render ─────────────────────────────────────────────
const TIPE_META = {
    belajar:  { label:'📚 Belajar',  cls:'tipe-belajar'  },
    prestasi: { label:'🏆 Prestasi', cls:'tipe-prestasi' },
    streak:   { label:'🔥 Streak',   cls:'tipe-streak'   },
    sosial:   { label:'👥 Sosial',   cls:'tipe-sosial'   },
    khusus:   { label:'🌟 Khusus',   cls:'tipe-khusus'   },
};

function tipePill(tipe) {
    const m = TIPE_META[tipe] ?? { label: tipe, cls:'tipe-belajar' };
    return `<span class="tipe-pill-badge ${m.cls}">${m.label}</span>`;
}

function escHtml(str) {
    return String(str ?? '')
        .replace(/&/g,'&amp;').replace(/</g,'&lt;')
        .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function renderBadge(data) {
    document.getElementById('badge-panel-count').textContent =
        data.length ? `${data.length} badge` : '';

    if (!data.length) {
        document.getElementById('badge-content').innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon">🏅</div>
                <h3>Belum ada badge</h3>
                <p>Klik "Badge Baru" untuk menambahkan badge pertama</p>
            </div>`;
        return;
    }

    if (currentView === 'grid') {
        const cards = data.map(b => {
            const display = (b.gambar)
                ? `<img src="/storage/${escHtml(b.gambar)}" style="width:44px;height:44px;object-fit:contain;display:block;margin:0 auto 10px;filter:drop-shadow(0 2px 8px rgba(0,0,0,.4))">`
                : `<span class="bc-emoji">${escHtml(b.icon ?? '🏅')}</span>`;
            return `
            <div class="badge-card" data-tipe="${escHtml(b.tipe_badge)}">
                <div class="badge-card-actions">
                    <button class="icon-btn edit" onclick="editBadge(${b.id})">✏️</button>
                    <button class="icon-btn del"  onclick="confirmDelete(${b.id}, '${escHtml(b.nama_badge)}')">🗑️</button>
                </div>
                ${display}
                <div class="bc-name">${escHtml(b.nama_badge)}</div>
                <div class="bc-desc">${escHtml(b.deskripsi ?? '')}</div>
                <div class="bc-meta">
                    ${tipePill(b.tipe_badge)}
                    <span class="xp-chip">⭐ ${b.xp_reward ?? 0}</span>
                    <span class="pill pill-${b.status}">${b.status}</span>
                </div>
            </div>`;
        }).join('');
        document.getElementById('badge-content').innerHTML =
            `<div class="badge-grid">${cards}</div>`;

    } else {
        const rows = data.map(b => {
            const iconCell = (b.gambar)
                ? `<img src="/storage/${escHtml(b.gambar)}" style="width:36px;height:36px;object-fit:contain;border-radius:8px">`
                : `<div class="badge-icon-cell">${escHtml(b.icon ?? '🏅')}</div>`;
            return `
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:12px">
                        ${iconCell}
                        <div>
                            <div style="font-weight:600;font-size:13.5px">${escHtml(b.nama_badge)}</div>
                            <div style="font-size:11.5px;color:var(--text2);margin-top:2px">${escHtml(b.deskripsi ?? '')}</div>
                        </div>
                    </div>
                </td>
                <td>${tipePill(b.tipe_badge)}</td>
                <td style="font-size:12.5px;color:var(--text2);max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    ${escHtml(b.syarat ?? '—')}
                </td>
                <td><span class="xp-chip">⭐ ${b.xp_reward ?? 0}</span></td>
                <td><span class="pill pill-${b.status}">${b.status}</span></td>
                <td>
                    <div style="display:flex;gap:6px">
                        <button class="icon-btn edit" onclick="editBadge(${b.id})">✏️</button>
                        <button class="icon-btn del"  onclick="confirmDelete(${b.id}, '${escHtml(b.nama_badge)}')">🗑️</button>
                    </div>
                </td>
            </tr>`;
        }).join('');

        document.getElementById('badge-content').innerHTML = `
            <table class="badge-table">
                <thead>
                    <tr>
                        <th>Badge</th>
                        <th>Tipe</th>
                        <th>Syarat</th>
                        <th>XP Reward</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>`;
    }
}

// ── Badge Modal ────────────────────────────────────────
function openModalBadge() {
    document.getElementById('modal-badge-title').textContent = '🏅 Tambah Badge';
    document.getElementById('badge-id-edit').value    = '';
    document.getElementById('badge-nama-badge').value = '';
    document.getElementById('badge-deskripsi').value  = '';
    document.getElementById('badge-syarat').value     = '';
    document.getElementById('badge-xp-reward').value  = '50';
    document.getElementById('badge-status').value     = 'aktif';
    document.getElementById('badge-gambar').value     = '';
    document.getElementById('badge-gambar-existing').value = '';
    document.getElementById('badge-icon').value       = '🏅';
    document.getElementById('emoji-preview').textContent = '🏅';

    // Reset preview gambar
    document.getElementById('gambar-preview-wrap').style.display = 'none';
    document.getElementById('gambar-preview').src = '';

    setTipeBadge('belajar');
    openModal('modal-badge');
}

function editBadge(id) {
    fetch(`/admin/kelola-badge/${id}/json`)
        .then(r => r.json())
        .then(b => {
            document.getElementById('modal-badge-title').textContent = '✏️ Edit Badge';
            document.getElementById('badge-id-edit').value    = b.id;
            document.getElementById('badge-nama-badge').value = b.nama_badge;
            document.getElementById('badge-deskripsi').value  = b.deskripsi ?? '';
            document.getElementById('badge-syarat').value     = b.syarat ?? '';
            document.getElementById('badge-xp-reward').value  = b.xp_reward ?? 0;
            document.getElementById('badge-status').value     = b.status;

            const icon = b.icon ?? '🏅';
            document.getElementById('badge-icon').value          = icon;
            document.getElementById('emoji-preview').textContent = icon;

            // Reset file input
            document.getElementById('badge-gambar').value = '';
            document.getElementById('badge-gambar-existing').value = b.gambar ?? '';

            // Tampilkan preview gambar existing
            const previewWrap = document.getElementById('gambar-preview-wrap');
            const previewImg  = document.getElementById('gambar-preview');
            if (b.gambar) {
                previewImg.src = '/storage/' + b.gambar;
                previewWrap.style.display = 'block';
            } else {
                previewWrap.style.display = 'none';
            }

            setTipeBadge(b.tipe_badge ?? 'belajar');
            openModal('modal-badge');
        });
}

function saveBadge() {
    const id   = document.getElementById('badge-id-edit').value;
    const nama = document.getElementById('badge-nama-badge').value.trim();

    if (!nama) { showToast('❌ Nama badge wajib diisi!', '#ff6b6b'); return; }

    // Pakai FormData karena ada file upload
    const formData = new FormData();
    formData.append('nama_badge', nama);
    formData.append('deskripsi',  document.getElementById('badge-deskripsi').value.trim());
    formData.append('icon',       document.getElementById('badge-icon').value);
    formData.append('tipe_badge', document.getElementById('badge-tipe-badge').value);
    formData.append('syarat',     document.getElementById('badge-syarat').value.trim());
    formData.append('xp_reward',  document.getElementById('badge-xp-reward').value);
    formData.append('status',     document.getElementById('badge-status').value);

    const fileInput = document.getElementById('badge-gambar');
    if (fileInput.files[0]) {
        formData.append('gambar', fileInput.files[0]);
    }

    const isEdit = id !== '';
    const url    = isEdit ? `/admin/kelola-badge/update/${id}` : `/admin/kelola-badge/store`;

    // PUT tidak support FormData langsung, pakai _method spoofing
    if (isEdit) formData.append('_method', 'PUT');

    fetch(url, {
        method: isEdit ? 'POST' : 'POST', // selalu POST, _method handle PUT-nya
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
            // JANGAN tambah Content-Type, biarkan browser set otomatis untuk FormData
        },
        body: formData
    })
    .then(async r => {
        const text = await r.text();
        try { return JSON.parse(text); } catch { throw new Error(text); }
    })
    .then(d => {
        if (d.success) {
            closeModal('modal-badge');
            showToast(isEdit ? '✅ Badge diperbarui!' : '✅ Badge ditambahkan!');
            loadBadge();
        } else {
            showToast('❌ ' + (d.message ?? 'Gagal menyimpan!'), '#ff6b6b');
        }
    })
    .catch(err => { console.error(err); showToast('❌ Error server!', '#ff6b6b'); });
}

// ── Delete ─────────────────────────────────────────────
function confirmDelete(id, nama) {
    deleteId = id;
    document.getElementById('confirm-msg').textContent =
        `Hapus badge "${nama}" secara permanen? Data siswa yang memiliki badge ini juga akan terhapus.`;
    openModal('modal-confirm');
}

function doDelete() {
    fetch(`/admin/kelola-badge/${deleteId}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
    })
    .then(r => r.json())
    .then(d => {
        closeModal('modal-confirm');
        if (d.success) {
            showToast('🗑️ Badge berhasil dihapus!');
            loadBadge();
        } else {
            showToast('❌ Gagal menghapus!', '#ff6b6b');
        }
    });
}

// ── Toast ──────────────────────────────────────────────
let toastTimer;
function showToast(msg, color = '#00d4aa') {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.style.borderColor = color;
    t.style.color = color;
    t.style.transform = 'translateY(0)';
    t.style.opacity   = '1';
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        t.style.transform = 'translateY(80px)';
        t.style.opacity   = '0';
    }, 2800);
}
// ── Preview Gambar ─────────────────────────────────────
function previewGambar(input) {
    const wrap = document.getElementById('gambar-preview-wrap');
    const img  = document.getElementById('gambar-preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            wrap.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        wrap.style.display = 'none';
    }
}
// ── Init ───────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', loadBadge);
</script>
@endsection