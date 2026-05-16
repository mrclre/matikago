@extends('layouts.admin')

@section('title', 'Kelola Materi')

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

    .km-wrap { padding: 28px 32px; max-width: 1400px; }

    /* Header */
    .km-header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 32px; gap: 16px; }
    .km-header-left h1 { font-size: 28px; font-weight: 800; letter-spacing: -.5px; }
    .km-header-left p  { font-size: 13.5px; color: var(--text2); margin-top: 4px; }
    .km-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--text3); margin-bottom: 6px; }
    .km-breadcrumb span { color: var(--accent); }

    /* Stats */
    .km-stats { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-bottom: 28px; }
    .km-stat { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 20px 22px; display: flex; align-items: center; gap: 16px; transition: transform .2s, border-color .2s; }
    .km-stat:hover { transform: translateY(-2px); border-color: var(--accent); }
    .km-stat-icon { width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center; font-size: 20px; flex-shrink: 0; }
    .km-stat-icon.purple { background: rgba(108,99,255,.15); }
    .km-stat-icon.teal   { background: rgba(0,212,170,.15); }
    .km-stat-icon.orange { background: rgba(255,179,71,.15); }
    .km-stat-val { font-size: 26px; font-weight: 800; line-height: 1; }
    .km-stat-lbl { font-size: 12px; color: var(--text2); margin-top: 3px; }

    /* Layout */
    .km-layout { display: grid; grid-template-columns: 300px 1fr; gap: 20px; align-items: start; }

    /* Panel base */
    .km-panel { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; }
    .km-panel-head { padding: 18px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
    .km-panel-title { font-size: 14px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
    .dot { width: 8px; height: 8px; border-radius: 50%; }
    .dot-purple { background: var(--accent); }
    .dot-teal   { background: var(--accent2); }

    /* Materi List */
    .materi-list { max-height: 560px; overflow-y: auto; }
    .materi-list::-webkit-scrollbar { width: 4px; }
    .materi-list::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

    .materi-item { padding: 14px 20px; border-bottom: 1px solid var(--border); cursor: pointer; display: flex; align-items: center; gap: 12px; transition: background .15s; position: relative; }
    .materi-item:last-child { border-bottom: none; }
    .materi-item:hover { background: var(--surface2); }
    .materi-item.active { background: rgba(108,99,255,.08); }
    .materi-item.active::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: var(--accent); border-radius: 0 3px 3px 0; }
    .materi-item-icon { width: 40px; height: 40px; background: var(--surface2); border-radius: 10px; display: grid; place-items: center; font-size: 18px; flex-shrink: 0; }
    .materi-item-info { flex: 1; min-width: 0; }
    .materi-item-name { font-size: 13.5px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .materi-item-meta { font-size: 11.5px; color: var(--text2); margin-top: 3px; display: flex; align-items: center; gap: 6px; }
    .materi-item-actions { display: flex; gap: 4px; opacity: 0; transition: opacity .15s; }
    .materi-item:hover .materi-item-actions { opacity: 1; }

    /* Icon button */
    .icon-btn { width: 28px; height: 28px; border-radius: 8px; border: none; cursor: pointer; display: grid; place-items: center; font-size: 13px; transition: background .15s; }
    .icon-btn.edit { background: rgba(108,99,255,.15); color: var(--accent); }
    .icon-btn.edit:hover { background: rgba(108,99,255,.3); }
    .icon-btn.del  { background: rgba(255,107,107,.1); color: var(--accent3); }
    .icon-btn.del:hover  { background: rgba(255,107,107,.25); }

    /* Badge */
    .badge { display: inline-flex; align-items: center; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 600; line-height: 1.6; }
    .badge-aktif    { background: rgba(0,212,170,.12); color: var(--accent2); }
    .badge-nonaktif { background: rgba(255,107,107,.12); color: var(--accent3); }

    /* XP chip */
    .xp-chip { display: inline-flex; align-items: center; gap: 4px; background: rgba(255,179,71,.1); color: var(--accent4); padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 700; }

    /* Right panel */
    .sub-panel { display: flex; flex-direction: column; }
    .sub-toolbar { padding: 14px 20px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius) var(--radius) 0 0; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .sub-toolbar-title { font-size: 15px; font-weight: 700; flex: 1; }
    .sub-toolbar-title small { font-size: 12px; font-weight: 400; color: var(--text2); margin-left: 8px; }
    .sub-table-wrap { background: var(--surface); border: 1px solid var(--border); border-top: none; border-radius: 0 0 var(--radius) var(--radius); overflow: hidden; }

    /* Sub table */
    .sub-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .sub-table th { padding: 11px 18px; text-align: left; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--text3); background: var(--surface2); border-bottom: 1px solid var(--border); }
    .sub-table td { padding: 13px 18px; border-bottom: 1px solid var(--border); vertical-align: middle; }
    .sub-table tr:last-child td { border-bottom: none; }
    .sub-table tbody tr { transition: background .15s; }
    .sub-table tbody tr:hover { background: var(--surface2); }

    .sub-img { width: 56px; height: 36px; object-fit: cover; border-radius: 8px; }
    .sub-img-empty { width: 56px; height: 36px; background: var(--surface3); border-radius: 8px; display: grid; place-items: center; font-size: 10px; color: var(--text3); }
    .sub-judul { font-weight: 600; max-width: 220px; }
    .sub-deskripsi { font-size: 12.5px; color: var(--text2); max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    /* Search */
    .search-box { display: flex; align-items: center; background: var(--surface2); border: 1px solid var(--border); border-radius: 10px; padding: 0 12px; gap: 8px; }
    .search-box input { background: none; border: none; outline: none; font-family: inherit; font-size: 13px; color: var(--text); padding: 8px 0; width: 180px; }
    .search-box input::placeholder { color: var(--text3); }
    .search-box svg { color: var(--text3); flex-shrink: 0; }

    /* Button */
    .btn { display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: 10px; border: none; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s; line-height: 1; }
    .btn-primary { background: var(--accent); color: #fff; }
    .btn-primary:hover { background: #7b73ff; transform: translateY(-1px); box-shadow: 0 4px 16px rgba(108,99,255,.35); }
    .btn-secondary { background: var(--surface2); color: var(--text); border: 1px solid var(--border); }
    .btn-secondary:hover { background: var(--surface3); }
    .btn-danger { background: rgba(255,107,107,.12); color: var(--accent3); border: 1px solid rgba(255,107,107,.2); }
    .btn-danger:hover { background: rgba(255,107,107,.22); }
    .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 8px; }
    .btn-teal { background: rgba(0,212,170,.12); color: var(--accent2); border: 1px solid rgba(0,212,170,.2); }
    .btn-teal:hover { background: rgba(0,212,170,.22); }

    /* Empty state */
    .empty-state { padding: 60px 20px; text-align: center; }
    .empty-state-icon { font-size: 48px; margin-bottom: 16px; }
    .empty-state h3 { font-size: 16px; font-weight: 700; margin-bottom: 6px; }
    .empty-state p  { font-size: 13px; color: var(--text2); }

    /* Modal */
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.6); backdrop-filter: blur(4px); z-index: 1000; display: grid; place-items: center; opacity: 0; pointer-events: none; transition: opacity .2s; }
    .modal-overlay.open { opacity: 1; pointer-events: all; }
    .modal { background: var(--surface); border: 1px solid var(--border); border-radius: 20px; width: 520px; max-width: 95vw; max-height: 90vh; overflow-y: auto; transform: scale(.95) translateY(12px); transition: transform .25s cubic-bezier(.34,1.56,.64,1); scrollbar-width: thin; }
    .modal-overlay.open .modal { transform: scale(1) translateY(0); }
    .modal-head { padding: 22px 24px 18px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; background: var(--surface); z-index: 1; }
    .modal-head h2 { font-size: 16px; font-weight: 700; }
    .modal-close { width: 32px; height: 32px; border-radius: 10px; border: none; background: var(--surface2); color: var(--text2); cursor: pointer; font-size: 16px; display: grid; place-items: center; }
    .modal-close:hover { background: var(--surface3); color: var(--text); }
    .modal-body { padding: 22px 24px; }
    .modal-foot { padding: 16px 24px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 10px; }

    /* Form */
    .form-group { margin-bottom: 18px; }
    .form-group:last-child { margin-bottom: 0; }
    .form-label { display: block; font-size: 12.5px; font-weight: 600; color: var(--text2); margin-bottom: 7px; text-transform: uppercase; letter-spacing: .5px; }
    .form-control { width: 100%; background: var(--surface2); border: 1px solid var(--border); border-radius: 10px; padding: 10px 14px; font-family: inherit; font-size: 13.5px; color: var(--text); outline: none; transition: border-color .2s, box-shadow .2s; }
    .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(108,99,255,.15); }
    .form-control::placeholder { color: var(--text3); }
    textarea.form-control { resize: vertical; min-height: 80px; line-height: 1.5; }
    select.form-control { cursor: pointer; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* Image preview */
    .img-preview { width: 100%; height: 140px; object-fit: cover; border-radius: 10px; margin-top: 8px; }
    .img-preview.hidden { display: none; }

    /* Confirm */
    .confirm-icon { font-size: 40px; text-align: center; margin-bottom: 12px; }
    .confirm-msg  { font-size: 14px; color: var(--text2); text-align: center; line-height: 1.6; }

    @media (max-width: 1000px) { .km-layout { grid-template-columns: 1fr; } }
    @media (max-width: 700px)  { .km-wrap { padding: 16px; } .km-stats { grid-template-columns: 1fr 1fr; } }
</style>

@php
    $totalMateri   = count($materials ?? []);
    $totalSub      = collect($materials ?? [])->pluck('subMateri')->flatten()->count();
    $materiAktif   = collect($materials ?? [])->where('status','aktif')->count();
@endphp

<div class="km-wrap">

    {{-- Header --}}
    <div class="km-header">
        <div class="km-header-left">
            <div class="km-breadcrumb">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Dashboard
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="9 18 15 12 9 6"/></svg>
                <span>Kelola Materi</span>
            </div>
            <h1>📚 Kelola Materi</h1>
            <p>Buat dan atur materi beserta sub materi pembelajaran</p>
        </div>
        <div style="display:flex;gap:10px">
            <button class="btn btn-teal" onclick="openModalMateri()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Materi Baru
            </button>
            <button class="btn btn-primary" id="btn-tambah-sub" onclick="openModalSub()" disabled>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Sub Materi
            </button>
        </div>
    </div>

    {{-- Stats --}}
    <div class="km-stats">
        <div class="km-stat">
            <div class="km-stat-icon purple">📚</div>
            <div>
                <div class="km-stat-val">{{ $totalMateri }}</div>
                <div class="km-stat-lbl">Total Materi</div>
            </div>
        </div>
        <div class="km-stat">
            <div class="km-stat-icon teal">📖</div>
            <div>
                <div class="km-stat-val">{{ $totalSub }}</div>
                <div class="km-stat-lbl">Total Sub Materi</div>
            </div>
        </div>
        <div class="km-stat">
            <div class="km-stat-icon orange">✅</div>
            <div>
                <div class="km-stat-val">{{ $materiAktif }}</div>
                <div class="km-stat-lbl">Materi Aktif</div>
            </div>
        </div>
    </div>

    {{-- Layout --}}
    <div class="km-layout">

        {{-- Left: Materi List --}}
        <div>
            <div class="km-panel">
                <div class="km-panel-head">
                    <div class="km-panel-title">
                        <span class="dot dot-teal"></span>
                        Daftar Materi
                    </div>
                    <span class="badge badge-aktif">{{ $totalMateri }} materi</span>
                </div>
                <div class="materi-list">
                    @forelse($materials ?? [] as $materi)
                    <div class="materi-item {{ $loop->first ? 'active' : '' }}"
                         onclick="selectMateri({{ $materi->id }}, '{{ addslashes($materi->judul) }}')"
                         data-materi-id="{{ $materi->id }}">
                        <div class="materi-item-icon">📚</div>
                        <div class="materi-item-info">
                            <div class="materi-item-name">{{ $materi->judul }}</div>
                            <div class="materi-item-meta">
                                <span>{{ $materi->subMateri->count() }} sub materi</span>
                                &nbsp;·&nbsp;
                                <span class="badge badge-{{ $materi->status }}">{{ $materi->status }}</span>
                            </div>
                        </div>
                        <div class="materi-item-actions">
                            <button class="icon-btn edit" title="Edit Materi"
                                onclick="event.stopPropagation(); editMateri({{ $materi->id }}, '{{ addslashes($materi->judul) }}', '{{ addslashes($materi->deskripsi) }}', '{{ $materi->status }}')">✏️</button>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state">
                        <div class="empty-state-icon">📚</div>
                        <h3>Belum ada materi</h3>
                        <p>Klik "Materi Baru" untuk mulai</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right: Sub Materi Table --}}
        <div class="sub-panel">
            <div class="sub-toolbar">
                <div class="sub-toolbar-title">
                    <span id="sub-panel-title">Pilih Materi</span>
                    <small id="sub-panel-count"></small>
                </div>
                <div class="search-box">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" placeholder="Cari sub materi…" oninput="searchSub(this.value)">
                </div>
            </div>
            <div class="sub-table-wrap">
                <div id="sub-content">
                    <div class="empty-state">
                        <div class="empty-state-icon">👈</div>
                        <h3>Pilih materi terlebih dahulu</h3>
                        <p>Klik salah satu materi di sebelah kiri</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ═══ MODAL: MATERI ═══ --}}
<div class="modal-overlay" id="modal-materi">
    <div class="modal">
        <div class="modal-head">
            <h2 id="modal-materi-title">📚 Tambah Materi</h2>
            <button class="modal-close" onclick="closeModal('modal-materi')">✕</button>
        </div>
        <form id="form-materi" method="POST" action="/admin/materi/store" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" id="materi-id-hidden">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Judul Materi</label>
                    <input type="text" name="judul" id="m-judul" class="form-control" placeholder="Contoh: Bilangan Pecahan" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="m-deskripsi" class="form-control" placeholder="Deskripsi materi…" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Gambar <span style="color:var(--text3);font-weight:400">(opsional)</span></label>
                    <input type="file" name="gambar" id="m-gambar" class="form-control" accept="image/*">
                    <img id="m-preview" class="img-preview hidden">
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" id="m-status" class="form-control">
                        <option value="aktif">✅ Aktif</option>
                        <option value="nonaktif">❌ Non-aktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-materi')">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Simpan Materi
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ═══ MODAL: SUB MATERI ═══ --}}
<div class="modal-overlay" id="modal-sub">
    <div class="modal">
        <div class="modal-head">
            <h2 id="modal-sub-title">📖 Tambah Sub Materi</h2>
            <button class="modal-close" onclick="closeModal('modal-sub')">✕</button>
        </div>
        <form id="form-sub" method="POST" action="/admin/sub-materi/store" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" id="sub-id-hidden">
            <input type="hidden" name="materi_id" id="sub-materi-id-hidden">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Materi Induk</label>
                    <select name="materi_id" id="sub-materi-select" class="form-control" required>
                        <option value="">— Pilih Materi —</option>
                        @foreach($materials ?? [] as $m)
                        <option value="{{ $m->id }}">{{ $m->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Judul Sub Materi</label>
                    <input type="text" name="judul" id="sub-judul" class="form-control" placeholder="Contoh: Pengenalan Pecahan" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="sub-deskripsi" class="form-control" placeholder="Deskripsi sub materi…" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Gambar <span style="color:var(--text3);font-weight:400">(opsional)</span></label>
                    <input type="file" name="gambar" id="sub-gambar" class="form-control" accept="image/*">
                    <img id="sub-preview" class="img-preview hidden">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">XP Reward</label>
                        <input type="number" name="xp" id="sub-xp" class="form-control" placeholder="50" min="0" value="50" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" id="sub-status" class="form-control">
                            <option value="aktif">✅ Aktif</option>
                            <option value="nonaktif">❌ Non-aktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-sub')">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Simpan Sub Materi
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ═══ MODAL: KONFIRMASI HAPUS ═══ --}}
<div class="modal-overlay" id="modal-confirm">
    <div class="modal" style="width:400px">
        <div class="modal-body" style="padding-top:32px;padding-bottom:8px">
            <div class="confirm-icon">🗑️</div>
            <h3 style="text-align:center;margin-bottom:8px">Konfirmasi Hapus</h3>
            <p class="confirm-msg" id="confirm-msg">Apakah kamu yakin ingin menghapus item ini?</p>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-confirm')">Batal</button>
            <button class="btn btn-danger" onclick="doDelete()">Hapus</button>
        </div>
    </div>
</div>

{{-- Toast --}}
<div id="toast" style="position:fixed;bottom:28px;right:28px;background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:12px 20px;font-size:13.5px;font-weight:600;display:flex;align-items:center;gap:10px;transform:translateY(80px);opacity:0;transition:all .3s cubic-bezier(.34,1.56,.64,1);z-index:2000;box-shadow:0 8px 32px rgba(0,0,0,.3)"></div>

{{-- Data semua sub materi di-embed sebagai JSON --}}
<script>
const ALL_DATA = {
    @foreach($materials ?? [] as $materi)
    {{ $materi->id }}: [
        @foreach($materi->subMateri as $sub)
        {
            id: {{ $sub->id }},
            judul: @json($sub->judul),
            deskripsi: @json($sub->deskripsi ?? ''),
            xp: {{ $sub->xp }},
            status: "{{ $sub->status }}",
            gambar: @json($sub->gambar),
            materi_id: {{ $sub->materi_id }},
        },
        @endforeach
    ],
    @endforeach
};

let currentMateriId   = null;
let currentMateriName = '';
let allSub            = [];
let deleteTarget      = { type: null, id: null };

// ── Modal ──
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('.modal-overlay').forEach(el => {
    el.addEventListener('click', e => { if (e.target === el) closeModal(el.id); });
});

// ── Select Materi ──
function selectMateri(id, name) {
    currentMateriId   = id;
    currentMateriName = name;

    document.querySelectorAll('.materi-item').forEach(el => el.classList.remove('active'));
    document.querySelector(`[data-materi-id="${id}"]`)?.classList.add('active');

    document.getElementById('btn-tambah-sub').disabled = false;
    document.getElementById('sub-panel-title').textContent = name;

    allSub = ALL_DATA[id] || [];
    renderSub(allSub);
}

function renderSub(data) {
    document.getElementById('sub-panel-count').textContent = data.length ? `${data.length} sub materi` : '';

    if (!data.length) {
        document.getElementById('sub-content').innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon">📖</div>
                <h3>Belum ada sub materi</h3>
                <p>Klik "Sub Materi" untuk menambahkan</p>
            </div>`;
        return;
    }

    const rows = data.map((s, i) => `
        <tr>
            <td style="font-family:'JetBrains Mono',monospace;font-size:12px;color:var(--text3)">${i + 1}</td>
            <td>
                ${s.gambar
                    ? `<img src="/storage/${s.gambar}" class="sub-img" onerror="this.style.display='none'">`
                    : `<div class="sub-img-empty">No Img</div>`}
            </td>
            <td>
                <div class="sub-judul">${esc(s.judul)}</div>
                <span class="xp-chip">⭐ ${s.xp} XP</span>
            </td>
            <td>
                <div class="sub-deskripsi" title="${esc(s.deskripsi)}">${esc(s.deskripsi) || '—'}</div>
            </td>
            <td><span class="badge badge-${s.status}">${s.status}</span></td>
            <td>
                <div style="display:flex;gap:6px">
                    <button class="icon-btn edit" onclick="editSub(${JSON.stringify(s).replace(/"/g, '&quot;')})">✏️</button>
                    <button class="icon-btn del"  onclick="confirmDeleteSub(${s.id}, '${esc(s.judul)}')">🗑️</button>
                </div>
            </td>
        </tr>
    `).join('');

    document.getElementById('sub-content').innerHTML = `
        <table class="sub-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Sub Materi</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>${rows}</tbody>
        </table>`;
}

function esc(str) {
    return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── Search ──
function searchSub(q) {
    const filtered = allSub.filter(s => s.judul.toLowerCase().includes(q.toLowerCase()));
    renderSub(filtered);
}

// ── Modal Materi ──
function openModalMateri() {
    document.getElementById('modal-materi-title').textContent = '📚 Tambah Materi';
    document.getElementById('materi-id-hidden').value = '';
    document.getElementById('m-judul').value    = '';
    document.getElementById('m-deskripsi').value= '';
    document.getElementById('m-status').value   = 'aktif';
    document.getElementById('m-preview').classList.add('hidden');
    document.getElementById('form-materi').action = '/admin/materi/store';
    // remove _method if exists
    const m = document.getElementById('form-materi').querySelector('input[name="_method"]');
    if (m) m.remove();
    openModal('modal-materi');
}

function editMateri(id, judul, deskripsi, status) {
    document.getElementById('modal-materi-title').textContent = '✏️ Edit Materi';
    document.getElementById('materi-id-hidden').value = id;
    document.getElementById('m-judul').value    = judul;
    document.getElementById('m-deskripsi').value= deskripsi;
    document.getElementById('m-status').value   = status;
    document.getElementById('m-preview').classList.add('hidden');
    const form = document.getElementById('form-materi');
    form.action = '/admin/materi/update/' + id;
    if (!form.querySelector('input[name="_method"]')) {
        const mi = document.createElement('input');
        mi.type = 'hidden'; mi.name = '_method'; mi.value = 'PUT';
        form.appendChild(mi);
    }
    openModal('modal-materi');
}

// ── Modal Sub Materi ──
function openModalSub() {
    if (!currentMateriId) return;
    document.getElementById('modal-sub-title').textContent = '📖 Tambah Sub Materi';
    document.getElementById('sub-id-hidden').value     = '';
    document.getElementById('sub-judul').value         = '';
    document.getElementById('sub-deskripsi').value     = '';
    document.getElementById('sub-xp').value            = '50';
    document.getElementById('sub-status').value        = 'aktif';
    document.getElementById('sub-materi-select').value = currentMateriId;
    document.getElementById('sub-preview').classList.add('hidden');
    const form = document.getElementById('form-sub');
    form.action = '/admin/sub-materi/store';
    const m = form.querySelector('input[name="_method"]');
    if (m) m.remove();
    openModal('modal-sub');
}

function editSub(s) {
    if (typeof s === 'string') s = JSON.parse(s);
    document.getElementById('modal-sub-title').textContent = '✏️ Edit Sub Materi';
    document.getElementById('sub-id-hidden').value         = s.id;
    document.getElementById('sub-judul').value             = s.judul;
    document.getElementById('sub-deskripsi').value         = s.deskripsi ?? '';
    document.getElementById('sub-xp').value                = s.xp;
    document.getElementById('sub-status').value            = s.status;
    document.getElementById('sub-materi-select').value     = s.materi_id;
    const prev = document.getElementById('sub-preview');
    if (s.gambar) { prev.src = '/storage/' + s.gambar; prev.classList.remove('hidden'); }
    else { prev.classList.add('hidden'); }
    const form = document.getElementById('form-sub');
    form.action = '/admin/sub-materi/update/' + s.id;
    if (!form.querySelector('input[name="_method"]')) {
        const mi = document.createElement('input');
        mi.type = 'hidden'; mi.name = '_method'; mi.value = 'PUT';
        form.appendChild(mi);
    }
    openModal('modal-sub');
}

// ── Delete ──
function confirmDeleteSub(id, nama) {
    deleteTarget = { type: 'sub', id };
    document.getElementById('confirm-msg').textContent = `Hapus sub materi "${nama}" secara permanen?`;
    openModal('modal-confirm');
}

function doDelete() {
    fetch(`/admin/sub-materi/delete/${deleteTarget.id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ _method: 'DELETE' })
    })
    .then(r => {
        closeModal('modal-confirm');
        showToast('🗑️ Sub materi berhasil dihapus!');
        setTimeout(() => location.reload(), 800);
    })
    .catch(() => showToast('❌ Gagal menghapus!', '#ff6b6b'));
}

// ── Image Preview ──
document.getElementById('m-gambar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) { const p = document.getElementById('m-preview'); p.src = URL.createObjectURL(file); p.classList.remove('hidden'); }
});
document.getElementById('sub-gambar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) { const p = document.getElementById('sub-preview'); p.src = URL.createObjectURL(file); p.classList.remove('hidden'); }
});

// ── Toast ──
let toastTimer;
function showToast(msg, color = '#00d4aa') {
    const t = document.getElementById('toast');
    t.textContent = msg; t.style.borderColor = color; t.style.color = color;
    t.style.transform = 'translateY(0)'; t.style.opacity = '1';
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { t.style.transform = 'translateY(80px)'; t.style.opacity = '0'; }, 2800);
}

// ── Auto-select first on load ──
document.addEventListener('DOMContentLoaded', () => {
    const first = document.querySelector('.materi-item[data-materi-id]');
    if (first) selectMateri(+first.dataset.materiId, first.querySelector('.materi-item-name').textContent.trim());
});
</script>
@endsection