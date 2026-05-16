@extends('layouts.admin')

@section('title', 'Kelola Quest')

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
        --radius: 16px;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); }

    .kq-wrap { padding: 28px 32px; max-width: 1300px; }

    .kq-header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 32px; gap: 16px; }
    .kq-header-left h1 { font-size: 28px; font-weight: 800; letter-spacing: -.5px; }
    .kq-header-left p  { font-size: 13.5px; color: var(--text2); margin-top: 4px; }
    .kq-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--text3); margin-bottom: 6px; }
    .kq-breadcrumb span { color: var(--accent); }

    .kq-stats { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-bottom: 28px; }
    .kq-stat  { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 20px 22px; display: flex; align-items: center; gap: 16px; transition: transform .2s, border-color .2s; }
    .kq-stat:hover { transform: translateY(-2px); border-color: var(--accent); }
    .kq-stat-icon { width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center; font-size: 20px; flex-shrink: 0; }
    .kq-stat-icon.purple { background: rgba(108,99,255,.15); }
    .kq-stat-icon.teal   { background: rgba(0,212,170,.15); }
    .kq-stat-icon.orange { background: rgba(255,179,71,.15); }
    .kq-stat-val { font-size: 26px; font-weight: 800; line-height: 1; }
    .kq-stat-lbl { font-size: 12px; color: var(--text2); margin-top: 3px; }

    .kq-panel { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; }
    .kq-panel-head { padding: 18px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
    .kq-panel-title { font-size: 14px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
    .dot { width: 8px; height: 8px; border-radius: 50%; }
    .dot-purple { background: var(--accent); }

    .kq-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .kq-table th { padding: 11px 18px; text-align: left; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--text3); background: var(--surface2); border-bottom: 1px solid var(--border); }
    .kq-table td { padding: 14px 18px; border-bottom: 1px solid var(--border); vertical-align: middle; }
    .kq-table tr:last-child td { border-bottom: none; }
    .kq-table tbody tr { transition: background .15s; }
    .kq-table tbody tr:hover { background: var(--surface2); }

    .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 600; }
    .badge-aktif   { background: rgba(0,212,170,.12);  color: var(--accent2); }
    .badge-selesai { background: rgba(108,99,255,.12); color: var(--accent);  }
    .badge-gagal   { background: rgba(255,107,107,.12);color: var(--accent3); }

    .xp-chip { display: inline-flex; align-items: center; gap: 4px; background: rgba(255,179,71,.1); color: var(--accent4); padding: 3px 9px; border-radius: 20px; font-size: 11.5px; font-weight: 700; }
    .date-chip { font-family: 'JetBrains Mono', monospace; font-size: 12px; color: var(--text2); }

    .btn { display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: 10px; border: none; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s; line-height: 1; }
    .btn-primary   { background: var(--accent); color: #fff; }
    .btn-primary:hover { background: #7b73ff; transform: translateY(-1px); box-shadow: 0 4px 16px rgba(108,99,255,.35); }
    .btn-secondary { background: var(--surface2); color: var(--text); border: 1px solid var(--border); }
    .btn-secondary:hover { background: var(--surface3); }
    .btn-danger { background: rgba(255,107,107,.12); color: var(--accent3); border: 1px solid rgba(255,107,107,.2); }
    .btn-danger:hover { background: rgba(255,107,107,.22); }

    .icon-btn { width: 30px; height: 30px; border-radius: 8px; border: none; cursor: pointer; display: grid; place-items: center; font-size: 14px; transition: background .15s; }
    .icon-btn.edit { background: rgba(108,99,255,.15); color: var(--accent); }
    .icon-btn.edit:hover { background: rgba(108,99,255,.3); }
    .icon-btn.del  { background: rgba(255,107,107,.1);  color: var(--accent3); }
    .icon-btn.del:hover  { background: rgba(255,107,107,.25); }

    .empty-state { padding: 60px 20px; text-align: center; }
    .empty-state-icon { font-size: 48px; margin-bottom: 16px; }
    .empty-state h3 { font-size: 16px; font-weight: 700; margin-bottom: 6px; }
    .empty-state p  { font-size: 13px; color: var(--text2); }

    .search-box { display: flex; align-items: center; background: var(--surface2); border: 1px solid var(--border); border-radius: 10px; padding: 0 12px; gap: 8px; }
    .search-box input { background: none; border: none; outline: none; font-family: inherit; font-size: 13px; color: var(--text); padding: 8px 0; width: 220px; }
    .search-box input::placeholder { color: var(--text3); }
    .search-box svg { color: var(--text3); flex-shrink: 0; }

    .filter-chips { display: flex; gap: 6px; align-items: center; }
    .chip { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; border: 1px solid var(--border); background: var(--surface2); color: var(--text2); cursor: pointer; transition: all .15s; }
    .chip.active { background: rgba(108,99,255,.15); border-color: var(--accent); color: var(--accent); }
    .chip:hover:not(.active) { background: var(--surface3); color: var(--text); }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.6); backdrop-filter: blur(4px); z-index: 1000; display: grid; place-items: center; opacity: 0; pointer-events: none; transition: opacity .2s; }
    .modal-overlay.open { opacity: 1; pointer-events: all; }
    .modal { background: var(--surface); border: 1px solid var(--border); border-radius: 20px; width: 560px; max-width: 95vw; max-height: 90vh; overflow-y: auto; transform: scale(.95) translateY(12px); transition: transform .25s cubic-bezier(.34,1.56,.64,1); scrollbar-width: thin; }
    .modal-overlay.open .modal { transform: scale(1) translateY(0); }
    .modal-head { padding: 22px 24px 18px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; background: var(--surface); z-index: 1; }
    .modal-head h2 { font-size: 16px; font-weight: 700; }
    .modal-close { width: 32px; height: 32px; border-radius: 10px; border: none; background: var(--surface2); color: var(--text2); cursor: pointer; font-size: 16px; display: grid; place-items: center; }
    .modal-close:hover { background: var(--surface3); color: var(--text); }
    .modal-body { padding: 22px 24px; }
    .modal-foot { padding: 16px 24px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 10px; }

    .form-group { margin-bottom: 18px; }
    .form-group:last-child { margin-bottom: 0; }
    .form-label { display: block; font-size: 12.5px; font-weight: 600; color: var(--text2); margin-bottom: 7px; text-transform: uppercase; letter-spacing: .5px; }
    .form-control { width: 100%; background: var(--surface2); border: 1px solid var(--border); border-radius: 10px; padding: 10px 14px; font-family: inherit; font-size: 13.5px; color: var(--text); outline: none; transition: border-color .2s, box-shadow .2s; }
    .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(108,99,255,.15); }
    .form-control::placeholder { color: var(--text3); }
    textarea.form-control { resize: vertical; min-height: 90px; line-height: 1.5; }
    select.form-control { cursor: pointer; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* Sub-label hint di bawah dropdown ref */
    .ref-hint { font-size: 11.5px; color: var(--text3); margin-top: 5px; }

    .confirm-icon { font-size: 40px; text-align: center; margin-bottom: 12px; }
    .confirm-msg  { font-size: 14px; color: var(--text2); text-align: center; line-height: 1.6; }

    .kq-toolbar { padding: 14px 20px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; border-bottom: 1px solid var(--border); }

    @media (max-width: 900px) {
        .kq-stats { grid-template-columns: 1fr 1fr; }
        .kq-wrap  { padding: 16px; }
    }
</style>

<div class="kq-wrap">

    {{-- Header --}}
    <div class="kq-header">
        <div class="kq-header-left">
            <div class="kq-breadcrumb">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Dashboard
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="9 18 15 12 9 6"/></svg>
                <span>Kelola Quest</span>
            </div>
            <h1>🎯 Kelola Quest</h1>
            <p>Buat dan atur quest untuk mendorong semangat belajar siswa</p>
        </div>
        <button class="btn btn-primary" onclick="openModalQuest()">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Quest Baru
        </button>
    </div>

    {{-- Stats --}}
    <div class="kq-stats">
        <div class="kq-stat">
            <div class="kq-stat-icon purple">🎯</div>
            <div>
                <div class="kq-stat-val">{{ $totalQuest }}</div>
                <div class="kq-stat-lbl">Total Quest</div>
            </div>
        </div>
        <div class="kq-stat">
            <div class="kq-stat-icon teal">✅</div>
            <div>
                <div class="kq-stat-val">{{ $questAktif }}</div>
                <div class="kq-stat-lbl">Quest Aktif</div>
            </div>
        </div>
        <div class="kq-stat">
            <div class="kq-stat-icon orange">🏆</div>
            <div>
                <div class="kq-stat-val">{{ $questSelesai }}</div>
                <div class="kq-stat-lbl">Quest Selesai</div>
            </div>
        </div>
    </div>

    {{-- Table Panel --}}
    <div class="kq-panel">
        <div class="kq-toolbar">
            <div class="kq-panel-title" style="flex:1">
                <span class="dot dot-purple"></span>
                Daftar Quest
                <span class="badge badge-aktif" id="quest-count">{{ $totalQuest }} quest</span>
            </div>
            <div class="filter-chips">
                <span class="chip active" onclick="filterQuest('semua', this)">Semua</span>
                <span class="chip" onclick="filterQuest('aktif', this)">Aktif</span>
                <span class="chip" onclick="filterQuest('selesai', this)">Selesai</span>
                <span class="chip" onclick="filterQuest('gagal', this)">Gagal</span>
            </div>
            <div class="search-box">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="search-input" placeholder="Cari quest…" oninput="searchQuest(this.value)">
            </div>
        </div>

        <div id="quest-table-wrap">
            @if($quests->count())
            <table class="kq-table" id="quest-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul Quest</th>
                        <th>Deskripsi</th>
                        <th>XP</th>
                        <th>Koin</th>
                        <th>Batas Waktu</th>
                        <th>Status</th>
                        <th>Type</th>
                        <th>Target</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="quest-tbody">
                    @foreach($quests as $i => $quest)
                    <tr data-status="{{ $quest->status }}" data-judul="{{ strtolower($quest->judul_quest) }}">
                        <td style="font-family:'JetBrains Mono',monospace;font-size:12px;color:var(--text3)">{{ $i + 1 }}</td>
                        <td style="font-weight:600;max-width:200px">{{ $quest->judul_quest }}</td>
                        <td style="color:var(--text2);font-size:13px;max-width:260px">
                            <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:260px" title="{{ $quest->deskripsi }}">
                                {{ $quest->deskripsi }}
                            </div>
                        </td>
                        <td><span class="xp-chip">⭐ {{ $quest->xp }} XP</span></td>
                        <td><span class="xp-chip">🪙 {{ $quest->koin_reward ?? 0 }} Koin</span></td>
                        <td>
                            @if($quest->batas_waktu)
                                <span class="date-chip">📅 {{ \Carbon\Carbon::parse($quest->batas_waktu)->format('d M Y') }}</span>
                            @else
                                <span style="color:var(--text3);font-size:12px">—</span>
                            @endif
                        </td>
                        <td><span class="badge badge-{{ $quest->status }}">{{ ucfirst($quest->status) }}</span></td>
                        <td><span class="badge badge-aktif">{{ $quest->quest_type ?? '-' }}</span></td>
                        <td>🎯 {{ $quest->target }}</td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <button class="icon-btn edit" onclick="editQuest({{ $quest->id }})">✏️</button>
                                <button class="icon-btn del"  onclick="confirmDelete({{ $quest->id }}, '{{ addslashes($quest->judul_quest) }}')">🗑️</button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <div class="empty-state-icon">🎯</div>
                <h3>Belum ada quest</h3>
                <p>Klik tombol "Quest Baru" untuk mulai membuat quest</p>
            </div>
            @endif
        </div>
    </div>

</div>

{{-- ═══ MODAL: QUEST ═══ --}}
<div class="modal-overlay" id="modal-quest">
    <div class="modal">
        <div class="modal-head">
            <h2 id="modal-quest-title">🎯 Tambah Quest</h2>
            <button class="modal-close" onclick="closeModal('modal-quest')">✕</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="quest-id-edit">

            <div class="form-group">
                <label class="form-label">Judul Quest</label>
                <input type="text" class="form-control" id="quest-judul" placeholder="Contoh: Selesaikan 5 Soal Hari Ini">
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" id="quest-deskripsi" rows="3" placeholder="Jelaskan tujuan quest ini…"></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">XP Reward</label>
                    <input type="number" class="form-control" id="quest-xp" value="50" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Koin Reward</label>
                    <input type="number" class="form-control" id="quest-koin" value="10" min="0">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Quest Type</label>
                    <select class="form-control" id="quest-type" onchange="onTypeChange(this.value)">
                        <option value="complete_submateri">📚 Complete Submateri</option>
                        <option value="correct_answer">✅ Correct Answer</option>
                        <option value="streak">🔥 Combo Streak</option>
                        <option value="finish_game">🎮 Finish Game</option>
                        <option value="play_game">🕹️ Play Game</option>
                        <option value="total_fragment">🪙 Total Fragment</option>
                        <option value="complete_quest">🏆 Complete Quest</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Target</label>
                    <input type="number" class="form-control" id="quest-target" value="1" min="1">
                </div>
            </div>

            {{-- Tahap 1: pilih submateri (untuk complete_submateri) --}}
            <div class="form-group" id="ref-submateri-group" style="display:none">
                <label class="form-label">Submateri Spesifik <span style="color:var(--text3);font-weight:400">(opsional)</span></label>
                <select class="form-control" id="quest-target-ref-submateri">
                    <option value="">— Semua Submateri —</option>
                    @foreach($submateriList as $s)
                        <option value="{{ $s->id }}">{{ $s->judul }}</option>
                    @endforeach
                </select>
                <p class="ref-hint">Kosongkan jika quest berlaku untuk semua submateri</p>
            </div>

            {{-- Tahap 1: pilih game type (untuk finish_game / play_game) --}}
            <div class="form-group" id="ref-game-type-group" style="display:none">
                <label class="form-label">Tipe Game</label>
                <select class="form-control" id="quest-game-type" onchange="onGameTypeChange(this.value)">
                    <option value="">— Semua Game —</option>
                    <option value="fruit_basket">🍎 Fruit Basket</option>
                    <option value="pizza_level">🍕 Pizza</option>
                </select>
                <p class="ref-hint">Pilih tipe game untuk menyaring level di bawah</p>
            </div>

            {{-- Tahap 2: pilih level spesifik (muncul setelah game type dipilih) --}}
            <div class="form-group" id="ref-level-group" style="display:none">
                <label class="form-label">Level Spesifik <span style="color:var(--text3);font-weight:400">(opsional)</span></label>
                <select class="form-control" id="quest-target-ref-level">
                    <option value="">— Semua Level —</option>
                </select>
                <p class="ref-hint">Kosongkan jika quest berlaku untuk semua level game ini</p>
            </div>

            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-control" id="quest-status">
                    <option value="aktif">✅ Aktif</option>
                    <option value="selesai">🏆 Selesai</option>
                    <option value="gagal">❌ Gagal</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Batas Waktu <span style="color:var(--text3);font-weight:400">(opsional)</span></label>
                <input type="date" class="form-control" id="quest-batas">
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-quest')">Batal</button>
            <button class="btn btn-primary" onclick="saveQuest()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Simpan Quest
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
            <p class="confirm-msg" id="confirm-msg">Apakah kamu yakin ingin menghapus quest ini?</p>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-confirm')">Batal</button>
            <button class="btn btn-danger" onclick="doDelete()">Hapus</button>
        </div>
    </div>
</div>

{{-- Toast --}}
<div id="toast" style="position:fixed;bottom:28px;right:28px;background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:12px 20px;font-size:13.5px;font-weight:600;display:flex;align-items:center;gap:10px;transform:translateY(80px);opacity:0;transition:all .3s cubic-bezier(.34,1.56,.64,1);z-index:2000;box-shadow:0 8px 32px rgba(0,0,0,.3)"></div>

<script>
let deleteTargetId = null;
let currentFilter  = 'semua';
let currentSearch  = '';

// ── Data level dari Laravel ──
const fruitLevels = @json(
    $fruitLevelList->map(function($l) {
        return [
            'id'       => $l->id,
            'label'    => ($l->game->name ?? 'Game') . ' — Level ' . $l->level_order . ': ' . $l->nama_level,
            'ref_type' => 'fruit_basket'
        ];
    })->values()
);

const pizzaLevels = @json(
    $pizzaLevelList->map(function($l) {
        return [
            'id'       => $l->id,
            'label'    => ($l->game->name ?? 'Game') . ' — Level ' . $l->level_order . ': ' . $l->nama_level,
            'ref_type' => 'pizza_level'
        ];
    })->values()
);

// ── Tampilkan/sembunyikan grup ref sesuai quest type ──
function onTypeChange(type) {
    document.getElementById('ref-submateri-group').style.display  = 'none';
    document.getElementById('ref-game-type-group').style.display  = 'none';
    document.getElementById('ref-level-group').style.display      = 'none';

    // Reset semua nilai ref
    document.getElementById('quest-target-ref-submateri').value = '';
    document.getElementById('quest-game-type').value            = '';
    document.getElementById('quest-target-ref-level').innerHTML = '<option value="">— Semua Level —</option>';

    if (type === 'complete_submateri') {
        document.getElementById('ref-submateri-group').style.display = '';
    } else if (type === 'finish_game' || type === 'play_game') {
        document.getElementById('ref-game-type-group').style.display = '';
    }
}

// ── Saat game type dipilih, isi dropdown level ──
function onGameTypeChange(gameType) {
    const levelSelect = document.getElementById('quest-target-ref-level');
    levelSelect.innerHTML = '<option value="">— Semua Level —</option>';

    if (!gameType) {
        document.getElementById('ref-level-group').style.display = 'none';
        return;
    }

    const levels = gameType === 'fruit_basket' ? fruitLevels : pizzaLevels;
    levels.forEach(l => {
        const opt = document.createElement('option');
        opt.value       = l.id;
        opt.textContent = l.label;
        levelSelect.appendChild(opt);
    });

    document.getElementById('ref-level-group').style.display = '';
}

// ── Modal helpers ──
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

function toggleExtraFields() {

    const tipe =
        document.querySelector('[name="tipe"]').value;

    const booster =
        document.getElementById('booster-fields');

    const hint =
        document.getElementById('hint-fields');

    booster.style.display = 'none';
    hint.style.display = 'none';

    if(tipe === 'booster') {
        booster.style.display = 'block';
    }

    if(tipe === 'hint') {
        hint.style.display = 'block';
    }

}

document
.querySelector('[name="tipe"]')
.addEventListener('change', toggleExtraFields);

document.querySelectorAll('.modal-overlay').forEach(el => {
    el.addEventListener('click', e => { if (e.target === el) closeModal(el.id); });
});

// ── Reset modal ke state awal ──
function resetModal() {
    document.getElementById('quest-id-edit').value   = '';
    document.getElementById('quest-judul').value     = '';
    document.getElementById('quest-deskripsi').value = '';
    document.getElementById('quest-xp').value        = '50';
    document.getElementById('quest-koin').value      = '10';
    document.getElementById('quest-status').value    = 'aktif';
    document.getElementById('quest-target').value    = '1';
    document.getElementById('quest-batas').value     = '';
    document.getElementById('quest-type').value      = 'complete_submateri';
    onTypeChange('complete_submateri');
}

function openModalQuest() {
    document.getElementById('modal-quest-title').textContent = '🎯 Tambah Quest';
    resetModal();
    openModal('modal-quest');
}

// ── Edit: restore state dari data quest ──
function editQuest(id) {
    fetch(`/admin/quest/${id}/json`)
        .then(r => r.json())
        .then(d => {
            document.getElementById('modal-quest-title').textContent = '✏️ Edit Quest';
            document.getElementById('quest-id-edit').value   = d.id;
            document.getElementById('quest-judul').value     = d.judul_quest;
            document.getElementById('quest-deskripsi').value = d.deskripsi;
            document.getElementById('quest-xp').value        = d.xp;
            document.getElementById('quest-koin').value      = d.koin_reward ?? 0;
            document.getElementById('quest-status').value    = d.status;
            document.getElementById('quest-type').value      = d.quest_type;
            document.getElementById('quest-target').value    = d.target;
            document.getElementById('quest-batas').value     = d.batas_waktu ? d.batas_waktu.substring(0, 10) : '';

            // Restore ref dropdown sesuai data tersimpan
            onTypeChange(d.quest_type);

            if (d.quest_type === 'complete_submateri' && d.target_ref) {
                document.getElementById('quest-target-ref-submateri').value = d.target_ref;
            }

            if ((d.quest_type === 'finish_game' || d.quest_type === 'play_game') && d.target_ref_type) {
                document.getElementById('quest-game-type').value = d.target_ref_type;
                onGameTypeChange(d.target_ref_type);

                if (d.target_ref) {
                    document.getElementById('quest-target-ref-level').value = d.target_ref;
                }
            }

            openModal('modal-quest');
        })
        .catch(() => showToast('❌ Gagal memuat data!', '#ff6b6b'));
}

// ── Save: kumpulkan target_ref dan target_ref_type dari state aktif ──
function saveQuest() {
    const id        = document.getElementById('quest-id-edit').value;
    const judul     = document.getElementById('quest-judul').value.trim();
    const desk      = document.getElementById('quest-deskripsi').value.trim();
    const xp        = document.getElementById('quest-xp').value;
    const koin      = document.getElementById('quest-koin').value;
    const status    = document.getElementById('quest-status').value;
    const questType = document.getElementById('quest-type').value;
    const target    = document.getElementById('quest-target').value;
    const batas     = document.getElementById('quest-batas').value;

    if (!judul) { showToast('❌ Judul quest wajib diisi!', '#ff6b6b'); return; }
    if (!desk)  { showToast('❌ Deskripsi wajib diisi!',  '#ff6b6b'); return; }

    // Kumpulkan target_ref dan target_ref_type berdasarkan type aktif
    let targetRef     = null;
    let targetRefType = null;

    if (questType === 'complete_submateri') {
        targetRef = document.getElementById('quest-target-ref-submateri').value || null;
        // submateri tidak perlu ref_type
    } else if (questType === 'finish_game' || questType === 'play_game') {
        const gameType = document.getElementById('quest-game-type').value;
        const levelId  = document.getElementById('quest-target-ref-level').value;
        if (gameType) {
            targetRefType = gameType;                    // 'fruit_basket' atau 'pizza_level'
            targetRef     = levelId ? parseInt(levelId) : null;
        }
    }

    const isEdit = id !== '';
    const url    = isEdit ? `/admin/quest/update/${id}` : `/admin/quest/store`;
    const method = isEdit ? 'PUT' : 'POST';

    fetch(url, {
        method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
        },
        body: JSON.stringify({
            judul_quest:     judul,
            deskripsi:       desk,
            xp,
            koin_reward:     koin,
            status,
            quest_type:      questType,
            target,
            target_ref:      targetRef,
            target_ref_type: targetRefType,
            batas_waktu:     batas || null,
        })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            closeModal('modal-quest');
            showToast(isEdit ? '✅ Quest diperbarui!' : '✅ Quest ditambahkan!');
            setTimeout(() => location.reload(), 800);
        } else {
            showToast('❌ Gagal menyimpan!', '#ff6b6b');
        }
    })
    .catch(() => showToast('❌ Error server!', '#ff6b6b'));
}

// ── Delete ──
function confirmDelete(id, nama) {
    deleteTargetId = id;
    document.getElementById('confirm-msg').textContent = `Hapus quest "${nama}" secara permanen?`;
    openModal('modal-confirm');
}

function doDelete() {
    fetch(`/admin/quest/delete/${deleteTargetId}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
    })
    .then(r => r.json())
    .then(d => {
        closeModal('modal-confirm');
        if (d.success) {
            showToast('🗑️ Quest berhasil dihapus!');
            setTimeout(() => location.reload(), 800);
        } else {
            showToast('❌ Gagal menghapus!', '#ff6b6b');
        }
    })
    .catch(() => showToast('❌ Error server!', '#ff6b6b'));
}

// ── Filter & Search ──
function filterQuest(status, el) {
    currentFilter = status;
    document.querySelectorAll('.filter-chips .chip').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    applyFilterSearch();
}

function searchQuest(q) {
    currentSearch = q.toLowerCase();
    applyFilterSearch();
}

function applyFilterSearch() {
    const rows = document.querySelectorAll('#quest-tbody tr');
    let visible = 0;
    rows.forEach(row => {
        const matchFilter = currentFilter === 'semua' || row.dataset.status === currentFilter;
        const matchSearch = row.dataset.judul.includes(currentSearch);
        const show = matchFilter && matchSearch;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('quest-count').textContent = `${visible} quest`;
}

// ── Toast ──
let toastTimer;
function showToast(msg, color = '#00d4aa') {
    const t = document.getElementById('toast');
    t.textContent       = msg;
    t.style.borderColor = color;
    t.style.color       = color;
    t.style.transform   = 'translateY(0)';
    t.style.opacity     = '1';
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        t.style.transform = 'translateY(80px)';
        t.style.opacity   = '0';
    }, 2800);
}
</script>
@endsection