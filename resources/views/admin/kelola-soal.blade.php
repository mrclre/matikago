@extends('layouts.admin')

@section('title', 'Kelola Soal')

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
        --text: #e8eaf6;
        --text2: #9196b5;
        --text3: #5c6280;
        --pill-r: 12px;
        --radius: 16px;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: var(--bg);
        color: var(--text);
    }

    .ks-wrap {
        padding: 28px 32px;
        max-width: 1400px;
    }

    /* ── Header ── */
    .ks-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 32px;
        gap: 16px;
    }
    .ks-header-left h1 {
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.5px;
        color: var(--text);
    }
    .ks-header-left p {
        font-size: 13.5px;
        color: var(--text2);
        margin-top: 4px;
    }
    .ks-breadcrumb {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: var(--text3);
        margin-bottom: 6px;
    }
    .ks-breadcrumb span { color: var(--accent); }

    /* ── Stats ── */
    .ks-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }
    .ks-stat {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px 22px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: transform .2s, border-color .2s;
    }
    .ks-stat:hover { transform: translateY(-2px); border-color: var(--accent); }
    .ks-stat-icon {
        width: 44px; height: 44px;
        border-radius: 12px;
        display: grid; place-items: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .ks-stat-icon.purple { background: rgba(108,99,255,.15); }
    .ks-stat-icon.teal   { background: rgba(0,212,170,.15); }
    .ks-stat-icon.red    { background: rgba(255,107,107,.15); }
    .ks-stat-icon.orange { background: rgba(255,179,71,.15); }
    .ks-stat-val { font-size: 26px; font-weight: 800; line-height: 1; }
    .ks-stat-lbl { font-size: 12px; color: var(--text2); margin-top: 3px; }

    /* ── Layout ── */
    .ks-layout {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 20px;
        align-items: start;
    }

    /* ── Panel base ── */
    .ks-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .ks-panel-head {
        padding: 18px 20px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .ks-panel-title {
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ks-panel-title .dot {
        width: 8px; height: 8px;
        border-radius: 50%;
    }
    .dot-purple { background: var(--accent); }
    .dot-teal   { background: var(--accent2); }

    /* ── Paket List ── */
    .paket-list { max-height: 520px; overflow-y: auto; }
    .paket-list::-webkit-scrollbar { width: 4px; }
    .paket-list::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

    .paket-item {
        padding: 14px 20px;
        border-bottom: 1px solid var(--border);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: background .15s;
        position: relative;
    }
    .paket-item:last-child { border-bottom: none; }
    .paket-item:hover { background: var(--surface2); }
    .paket-item.active { background: rgba(108,99,255,.08); }
    .paket-item.active::before {
        content: '';
        position: absolute;
        left: 0; top: 0; bottom: 0;
        width: 3px;
        background: var(--accent);
        border-radius: 0 3px 3px 0;
    }
    .paket-item-icon {
        width: 38px; height: 38px;
        background: var(--surface2);
        border-radius: 10px;
        display: grid; place-items: center;
        font-size: 16px;
        flex-shrink: 0;
    }
    .paket-item-info { flex: 1; min-width: 0; }
    .paket-item-name {
        font-size: 13.5px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .paket-item-meta {
        font-size: 11.5px;
        color: var(--text2);
        margin-top: 2px;
    }
    .paket-item-actions {
        display: flex;
        gap: 4px;
        opacity: 0;
        transition: opacity .15s;
    }
    .paket-item:hover .paket-item-actions { opacity: 1; }
    .icon-btn {
        width: 28px; height: 28px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: grid; place-items: center;
        font-size: 13px;
        transition: background .15s;
    }
    .icon-btn.edit { background: rgba(108,99,255,.15); color: var(--accent); }
    .icon-btn.edit:hover { background: rgba(108,99,255,.3); }
    .icon-btn.del  { background: rgba(255,107,107,.1); color: var(--accent3); }
    .icon-btn.del:hover  { background: rgba(255,107,107,.25); }

    /* ── Badge ── */
    .badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.6;
    }
    .badge-aktif    { background: rgba(0,212,170,.12); color: var(--accent2); }
    .badge-nonaktif { background: rgba(255,107,107,.12); color: var(--accent3); }
    .badge-pilgan   { background: rgba(108,99,255,.12); color: var(--accent); }
    .badge-isian    { background: rgba(255,179,71,.12); color: var(--accent4); }

    /* ── Button ── */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 10px;
        border: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s;
        line-height: 1;
    }
    .btn-primary {
        background: var(--accent);
        color: #fff;
    }
    .btn-primary:hover { background: #7b73ff; transform: translateY(-1px); box-shadow: 0 4px 16px rgba(108,99,255,.35); }
    .btn-secondary {
        background: var(--surface2);
        color: var(--text);
        border: 1px solid var(--border);
    }
    .btn-secondary:hover { background: var(--surface3); }
    .btn-danger { background: rgba(255,107,107,.12); color: var(--accent3); border: 1px solid rgba(255,107,107,.2); }
    .btn-danger:hover { background: rgba(255,107,107,.22); }
    .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 8px; }

    /* ── Soal Table Panel ── */
    .soal-panel { display: flex; flex-direction: column; gap: 0; }
    .soal-toolbar {
        padding: 14px 20px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius) var(--radius) 0 0;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .soal-toolbar-title {
        font-size: 15px;
        font-weight: 700;
        flex: 1;
    }
    .soal-toolbar-title small {
        font-size: 12px;
        font-weight: 400;
        color: var(--text2);
        margin-left: 8px;
    }
    .search-box {
        display: flex;
        align-items: center;
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 0 12px;
        gap: 8px;
    }
    .search-box input {
        background: none;
        border: none;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        color: var(--text);
        padding: 8px 0;
        width: 200px;
    }
    .search-box input::placeholder { color: var(--text3); }
    .search-box svg { color: var(--text3); flex-shrink: 0; }

    /* ── Table ── */
    .soal-table-wrap {
        background: var(--surface);
        border: 1px solid var(--border);
        border-top: none;
        border-radius: 0 0 var(--radius) var(--radius);
        overflow: hidden;
    }
    .soal-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .soal-table th {
        padding: 11px 18px;
        text-align: left;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .6px;
        color: var(--text3);
        background: var(--surface2);
        border-bottom: 1px solid var(--border);
    }
    .soal-table td {
        padding: 13px 18px;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }
    .soal-table tr:last-child td { border-bottom: none; }
    .soal-table tbody tr { transition: background .15s; }
    .soal-table tbody tr:hover { background: var(--surface2); }

    .soal-num {
        width: 28px; height: 28px;
        background: var(--surface3);
        border-radius: 8px;
        display: inline-grid; place-items: center;
        font-size: 12px;
        font-weight: 700;
        font-family: 'JetBrains Mono', monospace;
        color: var(--text2);
    }
    .pertanyaan-text {
        max-width: 320px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-weight: 500;
    }
    .jawaban-benar {
        font-family: 'JetBrains Mono', monospace;
        font-size: 12.5px;
        background: rgba(0,212,170,.08);
        color: var(--accent2);
        padding: 3px 10px;
        border-radius: 6px;
        display: inline-block;
    }
    .bobot-badge {
        font-size: 12px;
        font-weight: 700;
        font-family: 'JetBrains Mono', monospace;
        color: var(--accent4);
    }

    /* ── Empty State ── */
    .empty-state {
        padding: 60px 20px;
        text-align: center;
    }
    .empty-state-icon { font-size: 48px; margin-bottom: 16px; }
    .empty-state h3 { font-size: 16px; font-weight: 700; margin-bottom: 6px; }
    .empty-state p { font-size: 13px; color: var(--text2); }

    /* ── Modal ── */
    .modal-overlay {
        position: fixed; inset: 0;
        background: rgba(0,0,0,.6);
        backdrop-filter: blur(4px);
        z-index: 1000;
        display: grid; place-items: center;
        opacity: 0;
        pointer-events: none;
        transition: opacity .2s;
    }
    .modal-overlay.open { opacity: 1; pointer-events: all; }

    .modal {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 20px;
        width: 560px;
        max-width: 95vw;
        max-height: 90vh;
        overflow-y: auto;
        transform: scale(.95) translateY(12px);
        transition: transform .25s cubic-bezier(.34,1.56,.64,1);
        scrollbar-width: thin;
    }
    .modal-overlay.open .modal { transform: scale(1) translateY(0); }

    .modal-head {
        padding: 22px 24px 18px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky; top: 0;
        background: var(--surface);
        z-index: 1;
    }
    .modal-head h2 { font-size: 16px; font-weight: 700; }
    .modal-close {
        width: 32px; height: 32px;
        border-radius: 10px;
        border: none;
        background: var(--surface2);
        color: var(--text2);
        cursor: pointer;
        font-size: 16px;
        display: grid; place-items: center;
    }
    .modal-close:hover { background: var(--surface3); color: var(--text); }

    .modal-body { padding: 22px 24px; }
    .modal-foot {
        padding: 16px 24px;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    /* ── Form ── */
    .form-group { margin-bottom: 18px; }
    .form-group:last-child { margin-bottom: 0; }
    .form-label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--text2);
        margin-bottom: 7px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }
    .form-control {
        width: 100%;
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 10px 14px;
        font-family: inherit;
        font-size: 13.5px;
        color: var(--text);
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }
    .form-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(108,99,255,.15);
    }
    .form-control::placeholder { color: var(--text3); }
    textarea.form-control { resize: vertical; min-height: 80px; line-height: 1.5; }
    select.form-control { cursor: pointer; }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }

    .pilihan-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 4px;
    }
    .pilihan-item {
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 8px 12px;
    }
    .pilihan-label {
        width: 24px; height: 24px;
        border-radius: 7px;
        background: var(--surface3);
        display: grid; place-items: center;
        font-size: 12px;
        font-weight: 700;
        color: var(--text2);
        flex-shrink: 0;
        font-family: 'JetBrains Mono', monospace;
    }
    .pilihan-input {
        flex: 1;
        background: none;
        border: none;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        color: var(--text);
    }
    .pilihan-input::placeholder { color: var(--text3); }

    /* ── Tipe Toggle ── */
    .tipe-toggle {
        display: flex;
        gap: 8px;
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 11px;
        padding: 4px;
    }
    .tipe-btn {
        flex: 1;
        padding: 8px;
        border: none;
        border-radius: 8px;
        background: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        color: var(--text2);
        cursor: pointer;
        transition: all .2s;
    }
    .tipe-btn.active {
        background: var(--accent);
        color: #fff;
        box-shadow: 0 2px 8px rgba(108,99,255,.3);
    }

    /* ── Drag handle ── */
    .drag-handle {
        cursor: grab;
        color: var(--text3);
        font-size: 14px;
        padding: 4px;
    }
    .drag-handle:active { cursor: grabbing; }

    /* ── Confirm Modal ── */
    .confirm-icon { font-size: 40px; text-align: center; margin-bottom: 12px; }
    .confirm-msg { font-size: 14px; color: var(--text2); text-align: center; line-height: 1.6; }

    /* ── Filter chips ── */
    .filter-chips { display: flex; gap: 6px; align-items: center; }
    .chip {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid var(--border);
        background: var(--surface2);
        color: var(--text2);
        cursor: pointer;
        transition: all .15s;
    }
    .chip.active { background: rgba(108,99,255,.15); border-color: var(--accent); color: var(--accent); }
    .chip:hover:not(.active) { background: var(--surface3); color: var(--text); }

    /* ── XP chip ── */
    .xp-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: rgba(255,179,71,.1);
        color: var(--accent4);
        padding: 3px 9px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 700;
    }

    /* ── Responsive ── */
    @media (max-width: 1100px) {
        .ks-layout { grid-template-columns: 280px 1fr; }
        .ks-stats { grid-template-columns: repeat(2,1fr); }
    }
    @media (max-width: 800px) {
        .ks-layout { grid-template-columns: 1fr; }
        .ks-wrap { padding: 16px; }
    }
</style>

<div class="ks-wrap">

    {{-- Header --}}
    <div class="ks-header">
        <div class="ks-header-left">
            <div class="ks-breadcrumb">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Dashboard
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="9 18 15 12 9 6"/></svg>
                <span>Kelola Soal</span>
            </div>
            <h1>📝 Kelola Soal</h1>
            <p>Buat dan atur paket soal beserta pertanyaan untuk setiap sub materi</p>
        </div>
        <button class="btn btn-primary" onclick="openModalPaket()">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Paket Soal Baru
        </button>
    </div>

    {{-- Stats --}}
    <div class="ks-stats">
        <div class="ks-stat">
            <div class="ks-stat-icon purple">📦</div>
            <div>
                <div class="ks-stat-val" id="stat-paket">{{ $totalPaket ?? 0 }}</div>
                <div class="ks-stat-lbl">Total Paket Soal</div>
            </div>
        </div>
        <div class="ks-stat">
            <div class="ks-stat-icon teal">✏️</div>
            <div>
                <div class="ks-stat-val" id="stat-soal">{{ $totalSoal ?? 0 }}</div>
                <div class="ks-stat-lbl">Total Soal</div>
            </div>
        </div>
        <div class="ks-stat">
            <div class="ks-stat-icon orange">⭐</div>
            <div>
                <div class="ks-stat-val" id="stat-aktif">{{ $paketAktif ?? 0 }}</div>
                <div class="ks-stat-lbl">Paket Aktif</div>
            </div>
        </div>
        <div class="ks-stat">
            <div class="ks-stat-icon red">🎯</div>
            <div>
                <div class="ks-stat-val" id="stat-avg">{{ $avgSoal ?? 0 }}</div>
                <div class="ks-stat-lbl">Rata-rata Soal/Paket</div>
            </div>
        </div>
    </div>

    {{-- Main Layout --}}
    <div class="ks-layout">

        {{-- Left: Paket List --}}
        <div>
            <div class="ks-panel">
                <div class="ks-panel-head">
                    <div class="ks-panel-title">
                        <span class="dot dot-purple"></span>
                        Paket Soal
                    </div>
                    <span class="badge badge-aktif" id="paket-count">{{ count($paketSoal ?? []) }} paket</span>
                </div>
                <div class="paket-list" id="paket-list">
                    @forelse($paketSoal ?? [] as $paket)
                    <div class="paket-item {{ $loop->first ? 'active' : '' }}"
                         onclick="selectPaket({{ $paket->id_paket_soal }}, '{{ addslashes($paket->nama_paket_soal) }}')"
                         data-paket-id="{{ $paket->id_paket_soal }}">
                        <div class="paket-item-icon">📦</div>
                        <div class="paket-item-info">
                            <div class="paket-item-name">{{ $paket->nama_paket_soal }}</div>
                            <div class="paket-item-meta">
                                {{ $paket->soal_count ?? 0 }} soal
                                &nbsp;·&nbsp;
                                <span class="badge badge-{{ $paket->status }}">{{ $paket->status }}</span>
                                &nbsp;·&nbsp;
                                <span class="xp-chip">⭐ {{ $paket->xp }} XP</span>
                            </div>
                        </div>
                        <div class="paket-item-actions">
                            <button class="icon-btn edit" title="Edit" onclick="event.stopPropagation(); editPaket({{ $paket->id_paket_soal }})">✏️</button>
                            <button class="icon-btn del"  title="Hapus" onclick="event.stopPropagation(); confirmDelete('paket', {{ $paket->id_paket_soal }})">🗑️</button>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state">
                        <div class="empty-state-icon">📦</div>
                        <h3>Belum ada paket soal</h3>
                        <p>Klik tombol "Paket Soal Baru" untuk mulai</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right: Soal Table --}}
        <div class="soal-panel">
            <div class="soal-toolbar">
                <div class="soal-toolbar-title">
                    <span id="soal-panel-title">Pilih Paket Soal</span>
                    <small id="soal-panel-count"></small>
                </div>
                <div class="filter-chips">
                    <span class="chip active" onclick="filterSoal('semua', this)">Semua</span>
                    <span class="chip" onclick="filterSoal('pilgan', this)">Pilgan</span>
                    <span class="chip" onclick="filterSoal('isian', this)">Isian</span>
                </div>
                <div class="search-box">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" placeholder="Cari soal…" oninput="searchSoal(this.value)">
                </div>
                <button class="btn btn-primary btn-sm" id="btn-tambah-soal" onclick="openModalSoal()" disabled>
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Soal
                </button>
            </div>
            <div class="soal-table-wrap">
                <div id="soal-content">
                    <div class="empty-state">
                        <div class="empty-state-icon">👈</div>
                        <h3>Pilih paket soal terlebih dahulu</h3>
                        <p>Klik salah satu paket soal di sebelah kiri untuk melihat daftar soalnya</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ═══════════════════════════════════════════
     MODAL: PAKET SOAL
════════════════════════════════════════════ --}}
<div class="modal-overlay" id="modal-paket">
    <div class="modal">
        <div class="modal-head">
            <h2 id="modal-paket-title">📦 Tambah Paket Soal</h2>
            <button class="modal-close" onclick="closeModal('modal-paket')">✕</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="paket-id-edit">

            <div class="form-group">
                <label class="form-label">Nama Paket Soal</label>
                <input type="text" class="form-control" id="paket-nama" placeholder="Contoh: Soal BAB 1 - Pengantar Algoritma">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select class="form-control" id="paket-status">
                        <option value="aktif">✅ Aktif</option>
                        <option value="nonaktif">❌ Non-aktif</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">XP Reward</label>
                    <input type="number" class="form-control" id="paket-xp" placeholder="50" min="0" value="50">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Sub Materi</label>
                    <select class="form-control" id="paket-sub-materi">
                        <option value="">— Pilih Sub Materi —</option>
                        @foreach($subMateri ?? [] as $sub)
                        <option value="{{ $sub->id }}">{{ $sub->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Passing Score (%)</label>
                    <input type="number" class="form-control" id="paket-passing" placeholder="70" min="0" max="100" value="70">
                </div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-paket')">Batal</button>
            <button class="btn btn-primary" onclick="savePaket()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Simpan Paket
            </button>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════
     MODAL: SOAL
════════════════════════════════════════════ --}}
<div class="modal-overlay" id="modal-soal">
    <div class="modal" style="width:620px">
        <div class="modal-head">
            <h2 id="modal-soal-title">✏️ Tambah Soal</h2>
            <button class="modal-close" onclick="closeModal('modal-soal')">✕</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="soal-id-edit">

            <div class="form-group">
                <label class="form-label">Tipe Soal</label>
                <div class="tipe-toggle">
                    <button class="tipe-btn active" id="tipe-pilgan" onclick="setTipe('pilgan')">🔵 Pilihan Ganda</button>
                    <button class="tipe-btn" id="tipe-isian" onclick="setTipe('isian')">📝 Isian</button>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Pertanyaan</label>
                <textarea class="form-control" id="soal-pertanyaan" placeholder="Ketik pertanyaan di sini…" rows="3"></textarea>
            </div>

            {{-- Pilgan Options --}}
            <div id="pilihan-section">
                <div class="form-group">
                    <label class="form-label">Pilihan Jawaban</label>
                    <div class="pilihan-grid">
                        <div class="pilihan-item">
                            <div class="pilihan-label">A</div>
                            <input type="text" class="pilihan-input" id="pilihan-a" placeholder="Opsi A…">
                        </div>
                        <div class="pilihan-item">
                            <div class="pilihan-label">B</div>
                            <input type="text" class="pilihan-input" id="pilihan-b" placeholder="Opsi B…">
                        </div>
                        <div class="pilihan-item">
                            <div class="pilihan-label">C</div>
                            <input type="text" class="pilihan-input" id="pilihan-c" placeholder="Opsi C…">
                        </div>
                        <div class="pilihan-item">
                            <div class="pilihan-label">D</div>
                            <input type="text" class="pilihan-input" id="pilihan-d" placeholder="Opsi D…">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Jawaban Benar</label>
                    <select class="form-control" id="jawaban-pilgan">
                        <option value="a">A</option>
                        <option value="b">B</option>
                        <option value="c">C</option>
                        <option value="d">D</option>
                    </select>
                </div>
            </div>

            {{-- Isian --}}
            <div id="isian-section" style="display:none">
                <div class="form-group">
                    <label class="form-label">Jawaban Benar (Isian)</label>
                    <input type="text" class="form-control" id="jawaban-isian" placeholder="Ketik jawaban yang benar…">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Bobot Nilai</label>
                    <input type="number" class="form-control" id="soal-bobot" value="10" min="1" max="100">
                </div>
                <div class="form-group">
                    <label class="form-label">Urutan</label>
                    <input type="number" class="form-control" id="soal-urutan" value="1" min="1">
                </div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-soal')">Batal</button>
            <button class="btn btn-primary" onclick="saveSoal()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Simpan Soal
            </button>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════
     MODAL: KONFIRMASI HAPUS
════════════════════════════════════════════ --}}
<div class="modal-overlay" id="modal-confirm">
    <div class="modal" style="width:400px">
        <div class="modal-body" style="padding-top:32px;padding-bottom:8px">
            <div class="confirm-icon">🗑️</div>
            <h3 style="text-align:center;margin-bottom:8px">Konfirmasi Hapus</h3>
            <p class="confirm-msg" id="confirm-msg">Apakah kamu yakin ingin menghapus item ini?</p>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-confirm')">Batal</button>
            <button class="btn btn-danger" id="confirm-ok-btn" onclick="doDelete()">
                Hapus
            </button>
        </div>
    </div>
</div>

{{-- Toast --}}
<div id="toast" style="
    position:fixed; bottom:28px; right:28px;
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:12px;
    padding:12px 20px;
    font-size:13.5px;
    font-weight:600;
    display:flex; align-items:center; gap:10px;
    transform:translateY(80px);
    opacity:0;
    transition:all .3s cubic-bezier(.34,1.56,.64,1);
    z-index:2000;
    box-shadow:0 8px 32px rgba(0,0,0,.3);
"></div>

<script>
// ══════════════════════════════════════
// State
// ══════════════════════════════════════
let currentPaketId   = null;
let currentPaketName = '';
let allSoal          = [];
let currentFilter    = 'semua';
let deleteTarget     = { type: null, id: null };
let currentTipe      = 'pilgan';

// ══════════════════════════════════════
// Modal
// ══════════════════════════════════════
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

// Close on overlay click
document.querySelectorAll('.modal-overlay').forEach(el => {
    el.addEventListener('click', e => { if (e.target === el) closeModal(el.id); });
});

// ══════════════════════════════════════
// Paket Soal
// ══════════════════════════════════════
function openModalPaket() {
    document.getElementById('modal-paket-title').textContent = '📦 Tambah Paket Soal';
    document.getElementById('paket-id-edit').value   = '';
    document.getElementById('paket-nama').value      = '';
    document.getElementById('paket-status').value    = 'aktif';
    document.getElementById('paket-xp').value        = '50';
    document.getElementById('paket-passing').value   = '70';
    document.getElementById('paket-sub-materi').value = '';
    openModal('modal-paket');
}

function editPaket(id) {
    fetch(`/admin/paket-soal/${id}/json`)
        .then(r => r.json())
        .then(d => {
            document.getElementById('modal-paket-title').textContent = '✏️ Edit Paket Soal';
            document.getElementById('paket-id-edit').value    = d.id_paket_soal;
            document.getElementById('paket-nama').value       = d.nama_paket_soal;
            document.getElementById('paket-status').value     = d.status;
            document.getElementById('paket-xp').value         = d.xp;
            document.getElementById('paket-passing').value    = d.passing_score ?? 70;
            document.getElementById('paket-sub-materi').value = d.sub_materi_id ?? '';
            openModal('modal-paket');
        });
}

function savePaket() {
      fetch("/admin/paket-soal", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name=csrf-token]').content
        },
        body: JSON.stringify({
            id_paket_soal: document.getElementById('paket-id-edit').value,
            nama_paket_soal: document.getElementById('paket-nama').value,
            status: document.getElementById('paket-status').value,
            xp: document.getElementById('paket-xp').value,
            passing_score: document.getElementById('paket-passing').value,
            sub_materi_id: document.getElementById('paket-sub-materi').value || null
        })
    })
    .then(async res => {
        const data = await res.json(); // ✅ cukup sekali

        console.log("RESPONSE:", data);

        if (!res.ok) {
            showToast('❌ ' + (data.message || 'Error validasi'), '#ff6b6b');
            return;
        }

        if (data.success) {
            showToast('✅ Paket berhasil disimpan!');
            closeModal('modal-paket');
            setTimeout(() => location.reload(), 800);
        }
    })
    .catch(err => {
        console.error(err);
        showToast('❌ Error server!', '#ff6b6b');
    });
}   

// ══════════════════════════════════════
// Select Paket → Load Soal
// ══════════════════════════════════════
function selectPaket(id, name) {
    currentPaketId   = id;
    currentPaketName = name;

    // Highlight
    document.querySelectorAll('.paket-item').forEach(el => el.classList.remove('active'));
    document.querySelector(`[data-paket-id="${id}"]`)?.classList.add('active');

    // Enable tambah
    document.getElementById('btn-tambah-soal').disabled = false;

    document.getElementById('soal-panel-title').textContent = name;
    document.getElementById('soal-content').innerHTML = `
        <div class="empty-state"><div class="empty-state-icon">⏳</div><h3>Memuat soal…</h3></div>`;

    fetch(`/admin/paket-soal/${id}/soal`)
        .then(r => r.json())
        .then(data => {
            console.log("DATA SOAL:", data);
            allSoal = data;
            renderSoal(data);
        });
}

function renderSoal(data) {
    document.getElementById('soal-panel-count').textContent =
        data.length ? `${data.length} soal` : '';

    if (!data.length) {
        document.getElementById('soal-content').innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon">✏️</div>
                <h3>Belum ada soal</h3>
                <p>Klik "Tambah Soal" untuk menambahkan soal ke paket ini</p>
            </div>`;
        return;
    }

    const rows = data.map(s => `
        <tr data-tipe="${s.tipe}">
            <td><span class="soal-num">${s.urutan}</span></td>
            <td>
                <div class="pertanyaan-text" title="${escHtml(s.pertanyaan)}">${escHtml(s.pertanyaan)}</div>
            </td>
            <td><span class="badge badge-${s.tipe}">${s.tipe}</span></td>
            <td><span class="jawaban-benar">${escHtml(s.jawaban_benar)}</span></td>
            <td><span class="bobot-badge">+${s.bobot}</span></td>
            <td>
                <div style="display:flex;gap:6px">
                    <button class="icon-btn edit" onclick="editSoal(${s.id_soal})">✏️</button>
                    <button class="icon-btn del" onclick="confirmDelete('soal', ${s.id_soal})">🗑️</button>
                </div>
            </td>
        </tr>
    `).join('');

    document.getElementById('soal-content').innerHTML = `
        <table class="soal-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pertanyaan</th>
                    <th>Tipe</th>
                    <th>Jawaban Benar</th>
                    <th>Bobot</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>${rows}</tbody>
        </table>`;
}

function escHtml(str) {
    return String(str ?? '')
        .replace(/&/g,'&amp;').replace(/</g,'&lt;')
        .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ══════════════════════════════════════
// Filter & Search
// ══════════════════════════════════════
function filterSoal(type, el) {
    currentFilter = type;
    document.querySelectorAll('.filter-chips .chip').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    applyFilter();
}

function searchSoal(q) {
    const filtered = allSoal.filter(s =>
        s.pertanyaan.toLowerCase().includes(q.toLowerCase())
    );
    renderSoal(currentFilter === 'semua' ? filtered : filtered.filter(s => s.tipe === currentFilter));
}

function applyFilter() {
    const filtered = currentFilter === 'semua'
        ? allSoal
        : allSoal.filter(s => s.tipe === currentFilter);
    renderSoal(filtered);
}

// ══════════════════════════════════════
// Soal Modal
// ══════════════════════════════════════
function openModalSoal() {
    if (!currentPaketId) return;
    document.getElementById('modal-soal-title').textContent = '✏️ Tambah Soal';
    document.getElementById('soal-id-edit').value    = '';
    document.getElementById('soal-pertanyaan').value = '';
    document.getElementById('pilihan-a').value       = '';
    document.getElementById('pilihan-b').value       = '';
    document.getElementById('pilihan-c').value       = '';
    document.getElementById('pilihan-d').value       = '';
    document.getElementById('jawaban-pilgan').value  = 'a';
    document.getElementById('jawaban-isian').value   = '';
    document.getElementById('soal-bobot').value      = '10';
    document.getElementById('soal-urutan').value     = String(allSoal.length + 1);
    setTipe('pilgan');
    openModal('modal-soal');
}

function editSoal(id) {
    fetch(`/admin/soal/${id}/json`)
        .then(r => r.json())
        .then(s => {
            document.getElementById('modal-soal-title').textContent = '✏️ Edit Soal';
            document.getElementById('soal-id-edit').value    = s.id_soal;
            document.getElementById('soal-pertanyaan').value = s.pertanyaan;
            document.getElementById('pilihan-a').value       = s.pilihan_a ?? '';
            document.getElementById('pilihan-b').value       = s.pilihan_b ?? '';
            document.getElementById('pilihan-c').value       = s.pilihan_c ?? '';
            document.getElementById('pilihan-d').value       = s.pilihan_d ?? '';
            document.getElementById('soal-bobot').value      = s.bobot;
            document.getElementById('soal-urutan').value     = s.urutan;
            setTipe(s.tipe);
            if (s.tipe === 'pilgan') {
                document.getElementById('jawaban-pilgan').value = s.jawaban_benar;
            } else {
                document.getElementById('jawaban-isian').value  = s.jawaban_benar;
            }
            openModal('modal-soal');
        });
}

function setTipe(tipe) {
    currentTipe = tipe;
    document.getElementById('tipe-pilgan').classList.toggle('active', tipe === 'pilgan');
    document.getElementById('tipe-isian').classList.toggle('active', tipe === 'isian');
    document.getElementById('pilihan-section').style.display = tipe === 'pilgan' ? '' : 'none';
    document.getElementById('isian-section').style.display   = tipe === 'isian'  ? '' : 'none';
}

function saveSoal() {
    if (!currentPaketId) {
        showToast('❌ Pilih paket soal dulu!', '#ff6b6b');
        return;
    }

    const id         = document.getElementById('soal-id-edit').value;
    const pertanyaan = document.getElementById('soal-pertanyaan').value.trim();
    const bobot      = document.getElementById('soal-bobot').value;
    const urutan     = document.getElementById('soal-urutan').value;

    if (!pertanyaan) {
        showToast('❌ Pertanyaan wajib diisi!', '#ff6b6b');
        return;
    }

    let payload = {
        pertanyaan,
        tipe: currentTipe,
        bobot,
        urutan,
        id_paket_soal: currentPaketId
    };

    if (currentTipe === 'pilgan') {
        payload.pilihan_a = document.getElementById('pilihan-a').value;
        payload.pilihan_b = document.getElementById('pilihan-b').value;
        payload.pilihan_c = document.getElementById('pilihan-c').value;
        payload.pilihan_d = document.getElementById('pilihan-d').value;
        payload.jawaban_benar = document.getElementById('jawaban-pilgan').value;
    } else {
        payload.jawaban_benar = document.getElementById('jawaban-isian').value.trim();
    }
    const isEdit = id !== '';
const url    = isEdit ? `/admin/soal/update/${id}` : `/admin/soal/store`;
const method = isEdit ? 'PUT' : 'POST';

fetch(url, {
    method,
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
    },
    body: JSON.stringify(payload)
})
.then(async r => {
    const text = await r.text();
    try { return JSON.parse(text); }
    catch { throw new Error(text); }
})
.then(d => {
    if (d.success) {
        closeModal('modal-soal');
        showToast(isEdit ? '✅ Soal diperbarui!' : '✅ Soal ditambahkan!');
        selectPaket(currentPaketId, currentPaketName);
    } else {
        showToast('❌ Gagal menyimpan!', '#ff6b6b');
    }
})
.catch(err => {
    console.error(err);
    showToast('❌ Error server!', '#ff6b6b');
});
}

// ══════════════════════════════════════
// Delete
// ══════════════════════════════════════
function confirmDelete(type, id) {
    deleteTarget = { type, id };
    document.getElementById('confirm-msg').textContent =
        type === 'paket'
            ? 'Hapus paket soal ini? Semua soal di dalamnya juga akan terhapus.'
            : 'Hapus soal ini secara permanen?';
    openModal('modal-confirm');
}

function doDelete() {
    const { type, id } = deleteTarget;
    const url = type === 'paket'
        ? `/admin/paket-soal/${id}`
        : `/admin/soal/delete/${id}`;

    fetch(url, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
    })
    .then(r => r.json())
    .then(d => {
        closeModal('modal-confirm');
        if (d.success) {
            showToast('🗑️ Berhasil dihapus!');
            if (type === 'paket') {
                setTimeout(() => location.reload(), 800);
            } else {
                selectPaket(currentPaketId, currentPaketName);
            }
        } else {
            showToast('❌ Gagal menghapus!', '#ff6b6b');
        }
    });
}

// ══════════════════════════════════════
// Toast
// ══════════════════════════════════════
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

// ══════════════════════════════════════
// Auto-select first paket on load
// ══════════════════════════════════════
document.addEventListener('DOMContentLoaded', () => {
    const first = document.querySelector('.paket-item[data-paket-id]');
    if (first) {
        const id   = first.dataset.paketId;
        const name = first.querySelector('.paket-item-name').textContent.trim();
        selectPaket(id, name);
    }
});
</script>
@endsection