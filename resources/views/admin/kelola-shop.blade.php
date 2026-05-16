@extends('layouts.admin')

@section('title', 'Kelola Shop')

@push('styles')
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
        --radius: 18px;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: var(--bg);
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--text);
    }

    .ks-wrap {
        padding: 28px;
    }

    /* HEADER */

    .ks-header {
        display: flex;
        justify-content: space-between;
        align-items: end;
        margin-bottom: 28px;
        gap: 20px;
    }

    .ks-breadcrumb {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        color: var(--text3);
        margin-bottom: 8px;
    }

    .ks-breadcrumb span {
        color: var(--accent);
    }

    .ks-header h1 {
        font-size: 30px;
        font-weight: 800;
    }

    .ks-header p {
        margin-top: 6px;
        color: var(--text2);
        font-size: 13px;
    }

    /* BUTTON */

    .btn {
        border: none;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: inherit;
    }

    .btn-primary {
        background: var(--accent);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(108,99,255,.35);
    }

    .btn-secondary {
        background: var(--surface2);
        color: var(--text);
        border: 1px solid var(--border);
    }

    .btn-secondary:hover {
        background: var(--surface3);
    }

    .badge-common{
        background: rgba(255,255,255,.08);
        color: #ddd;
    }

    .badge-rare{
        background: rgba(0,180,255,.15);
        color: #59cfff;
    }

    .badge-epic{
        background: rgba(180,0,255,.15);
        color: #d36dff;
    }

    .badge-legendary{
        background: rgba(255,179,71,.15);
        color: #ffb347;
    }

    /* STATS */

    .ks-stats {
        display: grid;
        grid-template-columns: repeat(4,1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .ks-stat {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 22px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: .2s;
    }

    .ks-stat:hover {
        transform: translateY(-2px);
        border-color: var(--accent);
    }

    .ks-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: grid;
        place-items: center;
        font-size: 22px;
    }

    .purple { background: rgba(108,99,255,.15); }
    .teal { background: rgba(0,212,170,.15); }
    .orange { background: rgba(255,179,71,.15); }
    .red { background: rgba(255,107,107,.15); }

    .ks-stat-val {
        font-size: 28px;
        font-weight: 800;
    }

    .ks-stat-lbl {
        font-size: 12px;
        color: var(--text2);
    }

    /* TABLE */

    .shop-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow-x: auto;
    }

    .shop-toolbar {
        padding: 18px 20px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .shop-toolbar-title {
        font-size: 15px;
        font-weight: 700;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 10px;
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 0 14px;
    }

    .search-box input {
        background: transparent;
        border: none;
        outline: none;
        color: var(--text);
        padding: 11px 0;
        width: 220px;
        font-family: inherit;
    }

    .search-box input::placeholder {
        color: var(--text3);
    }

    .soal-table {
        width: 100%;
        border-collapse: collapse;
    }

    .soal-table th {
        background: var(--surface2);
        color: var(--text3);
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: .7px;
        padding: 14px 18px;
        text-align: left;
        border-bottom: 1px solid var(--border);
    }

    .soal-table td {
        padding: 16px 18px;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }

    .soal-table tbody tr {
        transition: .15s;
    }

    .soal-table tbody tr:hover {
        background: var(--surface2);
    }

    /* BADGE */

    .badge {
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
    }

    .badge-avatar {
        background: rgba(108,99,255,.15);
        color: #9f99ff;
    }

    .badge-booster {
        background: rgba(0,212,170,.12);
        color: var(--accent2);
    }

    .badge-theme {
        background: rgba(255,179,71,.12);
        color: var(--accent4);
    }

    .badge-special {
        background: rgba(255,107,107,.12);
        color: var(--accent3);
    }
    .badge-hint {
        background: rgba(0,180,255,.12);
        color: #52c7ff;
    }

    .badge-ticket {
        background: rgba(255,255,255,.08);
        color: #d7d7d7;
    }

    .badge-aktif {
        background: rgba(0,212,170,.12);
        color: var(--accent2);
    }

    .badge-nonaktif {
        background: rgba(255,107,107,.12);
        color: var(--accent3);
    }

    .xp-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 999px;
        background: rgba(255,179,71,.12);
        color: var(--accent4);
        font-size: 11px;
        font-weight: 700;
    }

    /* ACTION */

    .icon-btn {
        width: 34px;
        height: 34px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: .2s;
        font-size: 14px;
    }

    .icon-btn.edit {
        background: rgba(108,99,255,.15);
        color: var(--accent);
    }

    .icon-btn.edit:hover {
        background: rgba(108,99,255,.3);
    }

    .icon-btn.del {
        background: rgba(255,107,107,.12);
        color: var(--accent3);
    }

    .icon-btn.del:hover {
        background: rgba(255,107,107,.25);
    }
    /* =========================
MODAL FIX FINAL
========================= */

.modal-overlay{
    position: fixed;
    inset: 0;
    z-index: 9999;

    background: rgba(0,0,0,.72);
    backdrop-filter: blur(8px);

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 24px;

    opacity: 0;
    pointer-events: none;
    transition: .25s;

    overflow-y: auto;
}

.modal-overlay.open{
    opacity: 1;
    pointer-events: all;
}
.modal{
    width: 650px;
    max-width: 100%;

    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 28px;

    display: flex;
    flex-direction: column;

    height: 90vh;
    max-height: 90vh;

    overflow: hidden;
}
#shopForm{
    display:flex;
    flex-direction:column;
    flex:1;
    min-height:0;
}
.modal-body{
    flex:1;
    min-height:0;

    padding:24px;

    overflow-y:auto;
    overflow-x:hidden;
}
.modal-foot{
    flex-shrink:0;

    padding:20px 24px;

    border-top:1px solid var(--border);

    display:flex;
    justify-content:flex-end;
    gap:12px;

    background:var(--surface);

    position: sticky;
    bottom: 0;
    z-index: 5;
}
.modal-overlay.open .modal{
    transform: translateY(0) scale(1);
}

.modal-head{
    padding: 22px 24px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    border-bottom: 1px solid var(--border);

    flex-shrink: 0;
}

/* SCROLLBAR */

.modal-body::-webkit-scrollbar{
    width: 7px;
}

.modal-body::-webkit-scrollbar-thumb{
    background: var(--surface3);
    border-radius: 999px;
}

/* MOBILE */

@media(max-width:640px){

    .modal-overlay{
        padding: 0;
        align-items: flex-end;
    }

    .modal{
        width: 100%;
        max-height: 95vh;

        border-radius: 24px 24px 0 0;
    }

    .modal-head,
    .modal-body,
    .modal-foot{
        padding-left: 18px;
        padding-right: 18px;
    }

    .modal-foot{
        flex-direction: column;
    }

    .modal-foot .btn{
        width: 100%;
        justify-content: center;
    }
}

    /* FORM */

    .form-group {
        margin-bottom: 18px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 12px;
        font-weight: 700;
        color: var(--text2);
        text-transform: uppercase;
    }

    .form-control {
        width: 100%;
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 12px 14px;
        color: var(--text);
        font-family: inherit;
        outline: none;
    }

    .form-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(108,99,255,.15);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 90px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    /* EMPTY */

    .empty-state {
        padding: 70px 20px;
        text-align: center;
    }

    .empty-state-icon {
        font-size: 50px;
        margin-bottom: 16px;
    }

    .empty-state h3 {
        margin-bottom: 6px;
    }

    .empty-state p {
        color: var(--text2);
        font-size: 13px;
    }

    @media(max-width:900px) {

        .ks-stats {
            grid-template-columns: repeat(2,1fr);
        }

        .form-row {
            grid-template-columns: 1fr;
        }

    }

    @media(max-width:600px) {

        .ks-stats {
            grid-template-columns: 1fr;
        }

    }
</style>
@endpush

@section('content')
<div class="ks-wrap">

    {{-- HEADER --}}
    <div class="ks-header">

        <div>

            <div class="ks-breadcrumb">
                Dashboard /
                <span>Kelola Shop</span>
            </div>

            <h1>🛒 Kelola Shop</h1>

            <p>
                Atur item game, booster, reward, theme,
                dan item spesial lainnya
            </p>

        </div>

        <button class="btn btn-primary" onclick="openModal()">
            ➕ Tambah Item
        </button>

    </div>

    {{-- STATS --}}
    <div class="ks-stats">

        <div class="ks-stat">
            <div class="ks-stat-icon purple">🛒</div>

            <div>
                <div class="ks-stat-val">
                    {{ $totalItem ?? 0 }}
                </div>

                <div class="ks-stat-lbl">
                    Total Item
                </div>
            </div>
        </div>

        <div class="ks-stat">
            <div class="ks-stat-icon teal">✅</div>

            <div>
                <div class="ks-stat-val">
                    {{ $itemAktif ?? 0 }}
                </div>

                <div class="ks-stat-lbl">
                    Item Aktif
                </div>
            </div>
        </div>

        <div class="ks-stat">
            <div class="ks-stat-icon orange">🔥</div>

            <div>
                <div class="ks-stat-val">
                    {{ $rareItem ?? 0 }}
                </div>

                <div class="ks-stat-lbl">
                    Rare Item
                </div>
            </div>
        </div>

        <div class="ks-stat">
            <div class="ks-stat-icon red">💰</div>

            <div>
                <div class="ks-stat-val">
                    {{ number_format($avgHarga ?? 0) }}
                </div>

                <div class="ks-stat-lbl">
                    Avg Harga
                </div>
            </div>
        </div>

    </div>

    {{-- TABLE --}}
    <div class="shop-panel">

        <div class="shop-toolbar">

            <div class="shop-toolbar-title">
                📦 Daftar Item Shop
            </div>

            <div class="search-box">
                🔍
                <input
                    type="text"
                    placeholder="Cari item...">
            </div>

        </div>

        <table class="soal-table">

            <thead>
                <tr>
                    <th>Item</th>
                    <th>Tipe</th>
                    <th>Harga</th>
                    <th>Rarity</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($shops as $item)

                <tr>

                    <td>
                        <div style="display:flex;align-items:center;gap:14px">

                            <div style="
                                width:48px;
                                height:48px;
                                border-radius:14px;
                                background:var(--surface2);
                                display:grid;
                                place-items:center;
                                font-size:24px;
                            ">
                                {{ $item->icon ?? '🎁' }}
                            </div>

                            <div>
                                <div style="font-weight:700">
                                    {{ $item->nama_item }}
                                </div>

                                <div style="
                                    color:var(--text2);
                                    font-size:12px;
                                    margin-top:3px;
                                    max-width:240px;
                                    overflow:hidden;
                                    text-overflow:ellipsis;
                                    white-space:nowrap;
                                ">
                                    {{ $item->deskripsi ?? '-' }}
                                </div>
                            </div>

                        </div>
                    </td>

                    <td>
                        <span class="badge badge-{{ $item->tipe }}">
                            {{ ucfirst($item->tipe) }}
                        </span>
                    </td>

                    <td>
                        <span class="xp-chip">
                            💰 {{ number_format($item->harga) }}
                        </span>
                    </td>

                    <td>
                        <span class="badge badge-{{ $item->rarity }}">
                            {{ ucfirst($item->rarity) }}
                        </span>
                    </td>

                    <td>
                        {{ $item->stok ?? '∞' }}
                    </td>

                    <td>
                        <span class="badge badge-{{ $item->status }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>

                    <td>

                        <div style="display:flex;gap:8px">

                            <button
                                class="icon-btn edit"
                                onclick="editItem({{ $item->id_shop }})">
                                ✏️
                            </button>

                            <button
                                class="icon-btn del"
                                onclick="deleteItem({{ $item->id_shop }})">
                                🗑️
                            </button>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7">

                        <div class="empty-state">

                            <div class="empty-state-icon">
                                🛒
                            </div>

                            <h3>
                                Belum ada item shop
                            </h3>

                            <p>
                                Klik tombol "Tambah Item"
                            </p>

                        </div>

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- MODAL --}}
<div class="modal-overlay" id="modal-item">

    <div class="modal">

        <div class="modal-head">

            <h2>
                🛒 Tambah Item Shop
            </h2>

            <button
                class="modal-close"
                onclick="closeModal()">
                ✕
            </button>

        </div>

        <form id="shopForm" action="{{ route('admin.shop.store') }}" method="POST">

            @csrf

            <div class="modal-body">

                <div class="form-group">
                    <label class="form-label">
                        Nama Item
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="nama_item"
                        required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Deskripsi
                    </label>

                    <textarea
                        class="form-control"
                        name="deskripsi"></textarea>
                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label class="form-label">
                            Tipe
                        </label>

                        <select
                            class="form-control"
                            name="tipe">

                            <option value="avatar">Avatar</option>
                            <option value="booster">Booster</option>
                            <option value="hint">Hint</option>
                            <option value="ticket">Ticket</option>
                            <option value="theme">Theme</option>
                            <option value="special">Special</option>

                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Harga
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            name="harga"
                            required>
                    </div>

                </div>

                {{-- =========================
                    BOOSTER DETAIL
                ========================= --}}
                <div
                    id="booster-fields"
                    style="display:none;
                    margin-top:20px;
                    padding:18px;
                    border-radius:16px;
                    background:var(--surface2);
                    border:1px solid var(--border);">

                    <h3 style="margin-bottom:18px">
                        ⚡ Detail Booster
                    </h3>

                    <div class="form-row">

                        <div class="form-group">
                            <label class="form-label">
                                Effect Type
                            </label>

                            <select
                                class="form-control"
                                name="effect_type">

                                <option value="xp_multiplier">
                                    XP Multiplier
                                </option>

                                <option value="coin_multiplier">
                                    Coin Multiplier
                                </option>

                                <option value="freeze_timer">
                                    Freeze Timer
                                </option>

                                <option value="extra_life">
                                    Extra Life
                                </option>

                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Effect Value
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                name="effect_value"
                                placeholder="2">
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label class="form-label">
                                Duration (Minutes)
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                name="duration_minutes"
                                placeholder="30">
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Stackable
                            </label>

                            <select
                                class="form-control"
                                name="stackable">

                                <option value="1">
                                    Ya
                                </option>

                                <option value="0">
                                    Tidak
                                </option>

                            </select>
                        </div>

                    </div>

                </div>

                {{-- =========================
                    HINT DETAIL
                ========================= --}}
                <div
                    id="hint-fields"
                    style="display:none;
                    margin-top:20px;
                    padding:18px;
                    border-radius:16px;
                    background:var(--surface2);
                    border:1px solid var(--border);">

                    <h3 style="margin-bottom:18px">
                        💡 Detail Hint
                    </h3>

                    <div class="form-row">

                        <div class="form-group">
                            <label class="form-label">
                                Game Mode
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="game_mode"
                                placeholder="penjumlahan">
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Level ID
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                name="level_id"
                                placeholder="1">
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label class="form-label">
                                Paket Soal ID
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                name="paket_soal_id">
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Nomor Soal
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                name="nomor_soal">
                        </div>

                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Isi Hint
                        </label>

                        <textarea
                            class="form-control"
                            name="hint_text"
                            placeholder="Hint untuk soal ini..."></textarea>
                    </div>

                </div>
<div class="form-row">

    <div class="form-group">
        <label class="form-label">
            Icon
        </label>

        <input
            type="text"
            class="form-control"
            name="icon"
            placeholder="🎁">
    </div>

    <div class="form-group">
        <label class="form-label">
            Rarity
        </label>

        <select
            class="form-control"
            name="rarity">

            <option value="common">Common</option>
            <option value="rare">Rare</option>
            <option value="epic">Epic</option>
            <option value="legendary">Legendary</option>

        </select>
    </div>

</div>

    <div class="form-group">
        <label class="form-label">
            Status
        </label>

        <select
            class="form-control"
            name="status">

            <option value="aktif">
                Aktif
            </option>

            <option value="nonaktif">
                Nonaktif
            </option>

        </select>
    </div>

            </div>

            <div class="modal-foot">

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal()">
                    Batal
                </button>

                <button
                    type="submit"
                    class="btn btn-primary">

                    💾 Simpan Item

                </button>

            </div>

        </form>

    </div>

</div>

<script>

const modal = document.getElementById('modal-item');
const form = document.getElementById('shopForm');

/* =========================
   OPEN MODAL
========================= */

function openModal(){

    form.reset();

    form.action =
        "{{ route('admin.shop.store') }}";

    // hapus method PUT lama
    const oldMethod =
        document.getElementById('method-put');

    if(oldMethod){
        oldMethod.remove();
    }

    document.querySelector('.modal-head h2')
        .innerHTML = '🛒 Tambah Item Shop';

    modal.classList.add('open');
    document.querySelector('.modal-body').scrollTop = 0;

    document.body.style.overflow = 'hidden';

    hideAllExtraFields();

    toggleExtraFields();
}

/* =========================
   CLOSE MODAL
========================= */

function closeModal(){

    modal.classList.remove('open');

    document.body.style.overflow = '';

    form.reset();

    hideAllExtraFields();
}

/* =========================
   CLICK OUTSIDE
========================= */

modal.addEventListener('click', e => {

    if(e.target === modal){
        closeModal();
    }

});

/* =========================
   ESC CLOSE
========================= */

document.addEventListener('keydown', e => {

    if(e.key === 'Escape'){
        closeModal();
    }

});

/* =========================
   EXTRA FIELD
========================= */

function hideAllExtraFields(){

    document.getElementById('booster-fields')
        .style.display = 'none';

    document.getElementById('hint-fields')
        .style.display = 'none';
}

function toggleExtraFields(){

    hideAllExtraFields();

    const tipe =
        document.querySelector('[name="tipe"]').value;

    if(tipe === 'booster'){

        document.getElementById('booster-fields')
            .style.display = 'block';

    }

    if(tipe === 'hint'){

        document.getElementById('hint-fields')
            .style.display = 'block';

    }
}

document
.querySelector('[name="tipe"]')
.addEventListener('change', toggleExtraFields);

/* =========================
   EDIT ITEM
========================= */

async function editItem(id){

    try{

        form.reset();

        hideAllExtraFields();

        const response =
            await fetch(`/admin/shop/${id}/json`);

        if(!response.ok){
            throw new Error('Fetch gagal');
        }

        const item =
            await response.json();

        modal.classList.add('open');

        document.querySelector('.modal-body').scrollTop = 0;

        document.body.style.overflow = 'hidden';

        document.querySelector('.modal-head h2')
            .innerHTML = '✏️ Edit Item Shop';

        form.action =
            `/admin/shop/update/${id}`;

       
        /* =========================
           BASIC FIELD
        ========================= */

        setValue('nama_item', item.nama_item);
        setValue('deskripsi', item.deskripsi);
        setValue('tipe', item.tipe);
        setValue('harga', item.harga);
        setValue('icon', item.icon);
        setValue('rarity', item.rarity);
        setValue('status', item.status);

        toggleExtraFields();

        /* =========================
           BOOSTER
        ========================= */

        if(item.booster){

            setValue(
                'effect_type',
                item.booster.effect_type
            );

            setValue(
                'effect_value',
                item.booster.effect_value
            );

            setValue(
                'duration_minutes',
                item.booster.duration_minutes
            );

            setValue(
                'stackable',
                item.booster.stackable ? 1 : 0
            );
        }

        /* =========================
           HINT
        ========================= */

        if(item.hint){

            setValue(
                'game_mode',
                item.hint.game_mode
            );

            setValue(
                'level_id',
                item.hint.level_id
            );

            setValue(
                'paket_soal_id',
                item.hint.paket_soal_id
            );

            setValue(
                'nomor_soal',
                item.hint.nomor_soal
            );

            setValue(
                'hint_text',
                item.hint.hint_text
            );
        }

    }catch(err){

        console.error(err);

        alert('❌ Gagal mengambil data item');

    }

}

/* =========================
   HELPER
========================= */

function setValue(name, value){

    const field =
        document.querySelector(`[name="${name}"]`);

    if(field){
        field.value = value ?? '';
    }
}

/* =========================
   DELETE ITEM
========================= */

function deleteItem(id){

    const confirmDelete =
        confirm('Hapus item ini?');

    if(!confirmDelete) return;

    const formDelete =
        document.createElement('form');

    formDelete.method = 'POST';

    formDelete.action =
        `/admin/shop/${id}`;

    // csrf
    const csrf =
        document.createElement('input');

    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = '{{ csrf_token() }}';

    // method delete
    const method =
        document.createElement('input');

    method.type = 'hidden';
    method.name = '_method';
    method.value = 'DELETE';

    formDelete.appendChild(csrf);
    formDelete.appendChild(method);

    document.body.appendChild(formDelete);

    formDelete.submit();
}

/* =========================
   SEARCH
========================= */

const searchInput =
    document.querySelector('.search-box input');

searchInput.addEventListener('keyup', function(){

    const keyword =
        this.value.toLowerCase();

    const rows =
        document.querySelectorAll('.soal-table tbody tr');

    rows.forEach(row => {

        const text =
            row.innerText.toLowerCase();

        row.style.display =
            text.includes(keyword)
            ? ''
            : 'none';
    });
});

</script>
@endsection