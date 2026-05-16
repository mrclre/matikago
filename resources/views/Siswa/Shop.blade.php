@extends('Components.Navbar')

@section('title', 'Shop')

@section('content')
<style>
:root {
  --gold:    #FFD700;
  --gold-dk: #B8860B;
  --sky:     #00C6FF;
  --purple:  #7B2FBE;
  --green:   #00E676;
  --red:     #FF1744;
  --navy:    #060B1A;
  --pink:    #FF6EB4;
  --amber:   #FFA000;
}

*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
html, body { width: 100%; min-height: 100%; overflow-x: hidden; }

body {
  font-family: 'Fredoka One', cursive;
  background: var(--navy);
  color: #fff;
  min-height: 100vh;
  user-select: none;
}

/* ══ AURORA ══ */
.aurora {
  position: fixed; border-radius: 50%;
  filter: blur(90px); opacity: 0.18;
  pointer-events: none; z-index: 0;
}
.aurora-1 { width: 700px; height: 400px; background: #1a0050; top: -100px; left: -150px; animation: drift1 12s ease-in-out infinite; }
.aurora-2 { width: 600px; height: 350px; background: #003060; bottom: -80px; right: -120px; animation: drift2 15s ease-in-out infinite; }
.aurora-3 { width: 400px; height: 300px; background: #1a0030; top: 30%; left: 30%; animation: drift3 10s ease-in-out infinite; }

@keyframes drift1 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(60px,40px) scale(1.1);} }
@keyframes drift2 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(-50px,-30px) scale(1.08);} }
@keyframes drift3 { 0%,100%{transform:translate(0,0);} 50%{transform:translate(30px,-50px);} }

.ground-glow {
  position: fixed; bottom: 0; left: 0; right: 0; height: 200px;
  background: linear-gradient(to top, rgba(0,180,255,0.06) 0%, transparent 100%);
  pointer-events: none; z-index: 0;
}

.shop-title{
  text-align:center;
  font-size:2rem;
  color:#FFD700;
    transform: translateY(-12px);
  text-shadow:
    0 0 12px rgba(255,215,0,0.6),
    0 0 28px rgba(255,215,0,0.35),
    0 3px 0 #7a5200;
  margin-bottom: 20px;
  letter-spacing:1.5px;
  font-family:'Fredoka One', cursive;
  animation: shopGlow 2.5s ease-in-out infinite;
}

@keyframes shopGlow{
  0%,100%{
    transform:translateY(0);
    filter:brightness(1);
  }
  50%{
    transform:translateY(-2px);
    filter:brightness(1.15);
  }
}

/* ══ FLOATING SYMBOLS ══ */
.floater {
  position: fixed; font-family: 'Fredoka One', cursive;
  color: rgba(255,255,255,0.04); pointer-events: none; z-index: 1;
  animation: floatDrift linear infinite;
}
.f1 { font-size:5rem; top:8%;    left:4%;   animation-duration:9s;  }
.f2 { font-size:3rem; top:20%;   right:6%;  animation-duration:11s; animation-delay:2s; }
.f3 { font-size:6rem; bottom:12%;left:7%;   animation-duration:13s; animation-delay:1s; }
.f4 { font-size:4rem; bottom:25%;right:5%;  animation-duration:10s; animation-delay:3s; }
.f5 { font-size:3.5rem;top:50%;  left:2%;   animation-duration:12s; animation-delay:1.5s; }
.f6 { font-size:4.5rem;top:60%;  right:3%;  animation-duration:8s;  animation-delay:0.5s; }

@keyframes floatDrift {
  0%   { transform: translateY(0px)   rotate(-8deg); }
  25%  { transform: translateY(-18px) rotate(4deg); }
  50%  { transform: translateY(-8px)  rotate(10deg); }
  75%  { transform: translateY(-24px) rotate(-4deg); }
  100% { transform: translateY(0px)   rotate(-8deg); }
}

/* ══ MAIN WRAP ══ */
.shop-wrap {
  position: relative; z-index: 10;
  padding-top: 30px;
  max-width: 1100px; margin: 0 auto;
}

/* ══ FILTER TABS ══ */
.filter-tabs {
  display: flex; gap: 10px; flex-wrap: wrap;
  margin-bottom: 32px; justify-content: center;
}
.filter-tab {
  font-family: 'Fredoka One', cursive; font-size: 0.85rem;
  padding: 7px 20px; border-radius: 50px; cursor: pointer;
  border: 1.5px solid rgba(255,255,255,0.12);
  background: rgba(255,255,255,0.05);
  color: rgba(255,255,255,0.5);
  transition: all 0.2s;
}
.filter-tab:hover { background: rgba(255,255,255,0.1); color: #fff; }
.filter-tab.active {
  background: rgba(255,215,0,0.15);
  border-color: rgba(255,215,0,0.4);
  color: var(--gold);
}

/* ══ SECTION ══ */
.shop-section { margin-bottom: 48px; animation: wrapIn 0.8s cubic-bezier(.22,1,.36,1) both; }
.shop-section:nth-child(2) { animation-delay: 0.1s; }
.shop-section:nth-child(3) { animation-delay: 0.2s; }

@keyframes wrapIn { from{opacity:0;transform:translateY(40px);} to{opacity:1;transform:translateY(0);} }

.section-header {
  display: flex; align-items: center; gap: 14px; margin-bottom: 22px;
}
.section-line { flex: 1; height: 1px; background: rgba(255,255,255,0.06); }
.section-label {
  font-size: 1rem; letter-spacing: 2px; text-transform: uppercase;
  padding: 5px 18px; border-radius: 50px;
  border: 1.5px solid; white-space: nowrap;
}
.label-green  { color: var(--green);  border-color: rgba(0,230,118,0.35);  background: rgba(0,230,118,0.08);  }
.label-gold   { color: var(--gold);   border-color: rgba(255,215,0,0.35);  background: rgba(255,215,0,0.08);  }
.label-sky    { color: var(--sky);    border-color: rgba(0,198,255,0.35);  background: rgba(0,198,255,0.08);  }
.label-purple { color: #C084FC;       border-color: rgba(123,47,190,0.35); background: rgba(123,47,190,0.08); }
.label-red    { color: #FF6B8A;       border-color: rgba(255,23,68,0.35);  background: rgba(255,23,68,0.08);  }

/* ══ ITEM GRID ══ */
.items-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 16px;
}

/* ══ ITEM CARD ══ */
.item-card {
  position: relative;
  background: rgba(255,255,255,0.04);
  border-radius: 20px;
  border: 1.5px solid rgba(255,255,255,0.08);
  padding: 22px 18px 18px;
  display: flex; flex-direction: column; align-items: center; gap: 10px;
  cursor: pointer;
  transition: transform 0.28s cubic-bezier(.22,1,.36,1), border-color 0.28s, background 0.28s, box-shadow 0.28s;
  text-align: center;
}
.item-card:hover {
  transform: translateY(-8px) scale(1.02);
  background: rgba(255,255,255,0.07);
}
.item-card.rarity-common:hover  { border-color: rgba(255,255,255,0.3);     box-shadow: 0 12px 36px rgba(255,255,255,0.08); }
.item-card.rarity-rare:hover    { border-color: rgba(0,180,255,0.5);       box-shadow: 0 12px 36px rgba(0,180,255,0.18); }
.item-card.rarity-epic:hover    { border-color: rgba(180,0,255,0.5);       box-shadow: 0 12px 36px rgba(180,0,255,0.18); }
.item-card.rarity-legendary:hover { border-color: rgba(255,215,0,0.5);     box-shadow: 0 12px 36px rgba(255,215,0,0.22); }

/* Rarity border accent */
.item-card.rarity-legendary { border-color: rgba(255,215,0,0.2); }
.item-card.rarity-epic      { border-color: rgba(180,0,255,0.2); }
.item-card.rarity-rare      { border-color: rgba(0,180,255,0.2); }

/* Badge */
.item-badge {
  position: absolute; top: -10px; right: 14px;
  font-size: 0.65rem; letter-spacing: 1px;
  padding: 3px 10px; border-radius: 50px;
  font-family: 'Fredoka One', cursive;
}
.badge-legendary { background: rgba(255,215,0,0.18);  color: var(--gold);  border: 1px solid rgba(255,215,0,0.4); }
.badge-epic      { background: rgba(180,0,255,0.18);  color: #C084FC;      border: 1px solid rgba(180,0,255,0.4); }
.badge-rare      { background: rgba(0,180,255,0.18);  color: #59cfff;      border: 1px solid rgba(0,180,255,0.4); }

/* Sold out overlay */
.item-card.sold-out { opacity: 0.5; cursor: not-allowed; }
.item-card.sold-out:hover { transform: none; }
.sold-out-badge {
  position: absolute; top: -10px; left: 14px;
  font-size: 0.65rem; letter-spacing: 1px;
  padding: 3px 10px; border-radius: 50px;
  font-family: 'Fredoka One', cursive;
  background: rgba(255,23,68,0.2); color: #FF6B8A;
  border: 1px solid rgba(255,23,68,0.4);
}

/* Icon area */
.item-icon-wrap {
  width: 68px; height: 68px; border-radius: 18px;
  display: flex; align-items: center; justify-content: center;
  font-size: 2.2rem;
  background: rgba(255,255,255,0.06);
  border: 1.5px solid rgba(255,255,255,0.08);
  transition: transform 0.3s;
}
.item-card:not(.sold-out):hover .item-icon-wrap { transform: scale(1.12) rotate(-4deg); }

.item-name { font-size: 1rem; color: #fff; letter-spacing: 0.5px; }
.item-desc { font-family: 'Nunito', sans-serif; font-size: 0.75rem; font-weight: 700; color: rgba(255,255,255,0.4); line-height: 1.4; }

.item-price {
  display: flex; align-items: center; gap: 6px;
  font-size: 0.9rem;
  background: rgba(255,215,0,0.1);
  border: 1px solid rgba(255,215,0,0.25);
  border-radius: 50px; padding: 4px 14px;
  color: var(--gold); margin-top: 4px;
}

/* ══ EMPTY STATE ══ */
.empty-section {
  text-align: center; padding: 60px 20px;
  color: rgba(255,255,255,0.25);
  font-family: 'Nunito', sans-serif; font-size: 0.9rem;
}
.empty-section .empty-icon { font-size: 3rem; margin-bottom: 12px; }

/* ══ MODAL ══ */
.modal-overlay {
  position: fixed; inset: 0; z-index: 500;
  background: rgba(6,11,26,0.82);
  backdrop-filter: blur(8px);
  display: flex; align-items: center; justify-content: center;
  opacity: 0; pointer-events: none;
  transition: opacity 0.3s;
}
.modal-overlay.show { opacity: 1; pointer-events: all; }

.modal-card {
  background: linear-gradient(160deg, #0d1432 0%, #060B1A 100%);
  border: 1.5px solid rgba(255,215,0,0.2);
  border-radius: 28px;
  padding: 36px 32px;
  max-width: 400px; width: 92%;
  text-align: center;
  display: flex; flex-direction: column; align-items: center; gap: 14px;
  box-shadow: 0 24px 64px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.05);
  transform: scale(0.9); transition: transform 0.3s cubic-bezier(.22,1,.36,1);
}
.modal-overlay.show .modal-card { transform: scale(1); }

.modal-icon-wrap {
  width: 90px; height: 90px; border-radius: 24px;
  display: flex; align-items: center; justify-content: center;
  font-size: 3rem;
  background: rgba(255,255,255,0.06);
  border: 1.5px solid rgba(255,215,0,0.2);
  animation: iconBob 3s ease-in-out infinite;
}
@keyframes iconBob { 0%,100%{transform:translateY(0);} 50%{transform:translateY(-6px);} }

.modal-name  { font-size: 1.5rem; color: #fff; letter-spacing: 1px; }
.modal-desc  { font-family: 'Nunito', sans-serif; font-weight: 700; font-size: 0.88rem; color: rgba(255,255,255,0.5); line-height: 1.5; max-width: 300px; }
.modal-stock { font-family: 'Nunito', sans-serif; font-size: 0.8rem; color: rgba(255,255,255,0.3); }

.modal-price {
  display: flex; align-items: center; gap: 8px;
  font-size: 1.2rem; color: var(--gold);
  background: rgba(255,215,0,0.1);
  border: 1.5px solid rgba(255,215,0,0.3);
  border-radius: 50px; padding: 7px 24px;
}

.modal-btns { display: flex; gap: 12px; margin-top: 6px; width: 100%; }

.btn-modal {
  flex: 1; font-family: 'Fredoka One', cursive;
  font-size: 1rem; padding: 12px 0;
  border-radius: 50px; border: none; cursor: pointer;
  transition: transform 0.2s, box-shadow 0.2s;
  letter-spacing: 0.5px;
}
.btn-modal:hover { transform: translateY(-3px); }
.btn-close { background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.5); border: 1.5px solid rgba(255,255,255,0.1); }
.btn-close:hover { background: rgba(255,255,255,0.12); color: #fff; }
.btn-buy {
  background: linear-gradient(135deg, #FFD700, #FFA000);
  color: #3a1f00;
  box-shadow: 0 8px 24px rgba(255,160,0,0.35);
}
.btn-buy:hover  { box-shadow: 0 12px 32px rgba(255,160,0,0.5); }
.btn-buy:disabled {
  background: rgba(255,255,255,0.08) !important;
  background-image: none !important;
  color: rgba(255,255,255,0.35) !important;
  border: 1.5px solid rgba(255,255,255,0.08);
  box-shadow: none !important;
  opacity: 1;
  cursor: not-allowed;
  transform: none;
}
.btn-buy:disabled:hover {
  transform: none;
  box-shadow: none !important;
  background: rgba(255,255,255,0.08) !important;
}

/* ══ TOAST ══ */
#toast {
  position: fixed; bottom: 28px; left: 50%;
  transform: translateX(-50%) translateY(80px);
  font-family: 'Fredoka One', cursive; font-size: 0.95rem;
  padding: 12px 28px; border-radius: 50px;
  z-index: 9999; opacity: 0;
  transition: all 0.35s cubic-bezier(.22,1,.36,1);
  white-space: nowrap; pointer-events: none;
  box-shadow: 0 8px 24px rgba(0,0,0,0.4);
}
#toast.show {
  transform: translateX(-50%) translateY(0);
  opacity: 1;
}
#toast.success { background: var(--gold); color: #3a1f00; }
#toast.error   { background: #c62828;     color: #fff; }

/* ══ CURTAIN ══ */
#curtain {
  position: fixed; inset: 0; background: #060B1A;
  z-index: 999; pointer-events: none;
  transition: opacity 0.6s 0.2s;
}
#curtain.gone { opacity: 0; }

@media (max-width: 600px) {
  .items-grid { grid-template-columns: 1fr 1fr; }
  .shop-wrap  { padding: 100px 14px 90px; }
}
</style>

<!-- Curtain -->
<div id="curtain"></div>

<!-- Aurora BG -->
<div class="aurora aurora-1"></div>
<div class="aurora aurora-2"></div>
<div class="aurora aurora-3"></div>
<div class="ground-glow"></div>
<canvas id="bg-canvas" style="position:fixed;inset:0;z-index:0;pointer-events:none;"></canvas>

<!-- Floating symbols -->
<div class="floater f1">🪙</div>
<div class="floater f2">✦</div>
<div class="floater f3">💫</div>
<div class="floater f4">⭐</div>
<div class="floater f5">✨</div>
<div class="floater f6">💎</div>

<!-- ══ MAIN ══ -->
<div class="shop-wrap">

<h1 class="shop-title">🛒 Shop</h1>

    {{-- Filter Tabs --}}
    <div class="filter-tabs">
        <div class="filter-tab active" onclick="filterItems('semua', this)">🛒 Semua</div>
        <div class="filter-tab" onclick="filterItems('avatar',   this)">👤 Avatar</div>
        <div class="filter-tab" onclick="filterItems('booster',  this)">⚡ Booster</div>
        <div class="filter-tab" onclick="filterItems('hint',     this)">💡 Hint</div>
        <div class="filter-tab" onclick="filterItems('ticket',   this)">🎫 Ticket</div>
        <div class="filter-tab" onclick="filterItems('theme',    this)">🎨 Theme</div>
        <div class="filter-tab" onclick="filterItems('special',  this)">🌟 Special</div>
    </div>

    {{-- Group by rarity --}}
    @php
        $grouped = $items->groupBy('rarity');
        $rarityOrder = ['legendary', 'epic', 'rare', 'common'];
        $rarityLabel = [
            'legendary' => '✦ Legendary',
            'epic'      => '💜 Epic',
            'rare'      => '💙 Rare',
            'common'    => '🛒 Item Biasa',
        ];
        $rarityClass = [
            'legendary' => 'label-gold',
            'epic'      => 'label-purple',
            'rare'      => 'label-sky',
            'common'    => 'label-green',
        ];
    @endphp

    @forelse($rarityOrder as $rarity)
        @if($grouped->has($rarity))
        <div class="shop-section" data-section="{{ $rarity }}">
            <div class="section-header">
                <div class="section-line"></div>
                <div class="section-label {{ $rarityClass[$rarity] }}">{{ $rarityLabel[$rarity] }}</div>
                <div class="section-line"></div>
            </div>
            <div class="items-grid">
                @foreach($grouped[$rarity] as $item)
                @php
                    $soldOut = $item->stok !== null && $item->stok <= 0;
                @endphp
                <div class="item-card rarity-{{ $item->rarity }} {{ $soldOut ? 'sold-out' : '' }}"
                     data-tipe="{{ $item->tipe }}"
                     onclick="{{ $soldOut ? '' : "openModal({$item->id_shop})" }}">

                    {{-- Sold out badge --}}
                    @if($soldOut)
                        <div class="sold-out-badge">HABIS</div>
                    @endif

                    {{-- Rarity badge (hanya rare ke atas) --}}
                    @if(in_array($item->rarity, ['legendary','epic','rare']) && !$soldOut)
                        <div class="item-badge badge-{{ $item->rarity }}">
                            {{ strtoupper($item->rarity) }}
                        </div>
                    @endif

                    <div class="item-icon-wrap">{{ $item->icon ?? '🎁' }}</div>
                    <div class="item-name">{{ $item->nama_item }}</div>
                    <div class="item-desc">{{ $item->deskripsi ?? '-' }}</div>
                    <div class="item-price">
                        <span>🧩</span>
                        {{ number_format($item->harga) }}
                    </div>

                    @if($item->stok !== null && !$soldOut)
                        <div style="font-family:'Nunito',sans-serif;font-size:0.7rem;color:rgba(255,255,255,0.3)">
                            Sisa {{ $item->stok }} stok
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    @empty
        <div class="empty-section">
            <div class="empty-icon">🛒</div>
            <p>Belum ada item tersedia di shop</p>
        </div>
    @endforelse

</div>

{{-- ══ MODAL ══ --}}
<div class="modal-overlay" id="itemModal" onclick="handleOverlayClick(event)">
    <div class="modal-card">
        <div class="modal-icon-wrap" id="modalIcon">🎁</div>
        <div class="modal-name"  id="modalTitle">Item</div>
        <div class="modal-desc"  id="modalDesc">Deskripsi</div>
        <div class="modal-stock" id="modalStock"></div>
        <div class="modal-price">
            <span>🧩</span>
            <span id="modalPrice">0</span> Fragment
        </div>
        <div class="modal-btns">
            <button class="btn-modal btn-close" onclick="closeModal()">Tutup</button>
            <button class="btn-modal btn-buy" id="btnBuy" onclick="buyItem()">🛒 Beli Sekarang</button>
        </div>
    </div>
</div>

{{-- ══ TOAST ══ --}}
<div id="toast"></div>

<script>
const ITEMS = @json($items->keyBy('id_shop'));
let userKoin = {{ (int) auth()->user()->koin_user }};

let currentItemId = null;

/* =========================================
   AUTO GET CSRF TOKEN
========================================= */
function getCsrfToken() {

    const metaToken =
        document.querySelector('meta[name="csrf-token"]');

    if (metaToken) {
        return metaToken.getAttribute('content');
    }

    return '{{ csrf_token() }}';
}

/* =========================================
   CURTAIN
========================================= */
window.addEventListener('load', () => {

    setTimeout(() => {

        document
            .getElementById('curtain')
            ?.classList.add('gone');

    }, 100);
});

/* =========================================
   STAR BACKGROUND
========================================= */
const canvas =
    document.getElementById('bg-canvas');

if (canvas) {

    const ctx = canvas.getContext('2d');

    let stars = [];

    function resizeCanvas() {

        canvas.width =
            window.innerWidth;

        canvas.height =
            window.innerHeight;
    }

    resizeCanvas();

    window.addEventListener('resize', () => {

        resizeCanvas();
        initStars();
    });

    function initStars() {

        stars = [];

        const count = Math.floor(
            (canvas.width * canvas.height) / 5000
        );

        for (let i = 0; i < count; i++) {

            stars.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                r: Math.random() * 1.4 + 0.3,
                speed: Math.random() * 0.008 + 0.003,
                phase: Math.random() * Math.PI * 2,
            });
        }
    }

    initStars();

    let t = 0;

    function drawStars() {

        ctx.clearRect(
            0,
            0,
            canvas.width,
            canvas.height
        );

        t += 0.012;

        for (const s of stars) {

            const a =
                0.3 +
                0.7 *
                Math.abs(
                    Math.sin(
                        s.phase +
                        t * s.speed * 40
                    )
                );

            ctx.beginPath();

            ctx.arc(
                s.x,
                s.y,
                s.r,
                0,
                Math.PI * 2
            );

            ctx.fillStyle =
                `rgba(255,255,255,${a * 0.85})`;

            ctx.fill();
        }

        requestAnimationFrame(drawStars);
    }

    drawStars();
}

/* =========================================
   FILTER ITEMS
========================================= */
function filterItems(tipe, el) {

    document
        .querySelectorAll('.filter-tab')
        .forEach(tab =>
            tab.classList.remove('active')
        );

    el.classList.add('active');

    document
        .querySelectorAll('.item-card')
        .forEach(card => {

            const cardType =
                (card.dataset.tipe || '')
                .toLowerCase()
                .trim();

            const filterType =
                tipe.toLowerCase().trim();

            if (
                filterType === 'semua' ||
                cardType === filterType
            ) {

                card.style.display = 'flex';

            } else {

                card.style.display = 'none';
            }
        });

    document
        .querySelectorAll('.shop-section')
        .forEach(section => {

            const visibleCards =
                [...section.querySelectorAll('.item-card')]
                .filter(card =>
                    card.style.display !== 'none'
                );

            section.style.display =
                visibleCards.length > 0
                    ? 'block'
                    : 'none';
        });
}

/* =========================================
   OPEN MODAL
========================================= */
function openModal(id) {

    const item = ITEMS[id];

    if (!item) return;

    currentItemId = id;

    document.getElementById('modalIcon').textContent =
        item.icon ?? '🎁';

    document.getElementById('modalTitle').textContent =
        item.nama_item;

    document.getElementById('modalDesc').textContent =
        item.deskripsi ?? '-';

    document.getElementById('modalPrice').textContent =
        Number(item.harga)
        .toLocaleString('id-ID');

    const stockEl =
        document.getElementById('modalStock');

    if (item.stok !== null) {

        stockEl.textContent =
            `Sisa stok: ${item.stok}`;

    } else {

        stockEl.textContent = '';
    }

    const btnBuy =
        document.getElementById('btnBuy');

    btnBuy.disabled = false;

    if (
        Number(userKoin) <
        Number(item.harga)
    ) {

        btnBuy.disabled = true;

        btnBuy.textContent =
            '🧩 Fragment Kurang';

    } else {

        btnBuy.textContent =
            '🛒 Beli Sekarang';
    }

    document
        .getElementById('itemModal')
        .classList.add('show');
}

/* =========================================
   CLOSE MODAL
========================================= */
function closeModal() {

    document
        .getElementById('itemModal')
        .classList.remove('show');

    currentItemId = null;
}

/* =========================================
   OVERLAY CLICK
========================================= */
function handleOverlayClick(e) {

    const modal =
        document.getElementById('itemModal');

    if (e.target === modal) {

        closeModal();
    }
}

/* =========================================
   BUY ITEM
========================================= */
async function buyItem() {

    if (!currentItemId) return;

    const btnBuy =
        document.getElementById('btnBuy');

    btnBuy.disabled = true;

    btnBuy.textContent =
        '⏳ Memproses...';

    try {

        const response = await fetch(
            `/Siswa/shop/buy/${currentItemId}`,
            {
                method: 'POST',

                credentials: 'same-origin',

                headers: {
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },

                body: JSON.stringify({})
            }
        );

        const contentType =
            response.headers.get('content-type');

        let data = {};

        if (
            contentType &&
            contentType.includes('application/json')
        ) {

            data = await response.json();

        } else {

            const html =
                await response.text();

            console.error(html);

            throw new Error(
                'Server tidak mengembalikan JSON'
            );
        }

        if (!response.ok) {

            throw new Error(
                data.message ||
                `HTTP ${response.status}`
            );
        }

        if (data.success) {

            userKoin =
                Number(data.koin_sisa || 0);

            closeModal();

            showToast(
                data.message ||
                'Berhasil membeli item!',
                'success'
            );

            setTimeout(() => {

                window.location.reload();

            }, 1000);

        } else {

            throw new Error(
                data.message ||
                'Gagal membeli item'
            );
        }

    } catch (error) {

        console.error(
            'BUY ERROR:',
            error
        );

        showToast(
            error.message ||
            'Terjadi kesalahan',
            'error'
        );

        btnBuy.disabled = false;

        btnBuy.textContent =
            '🛒 Beli Sekarang';
    }
}

/* =========================================
   TOAST
========================================= */
let toastTimer;

function showToast(
    msg,
    type = 'success'
) {

    const toast =
        document.getElementById('toast');

    toast.textContent = msg;

    toast.className =
        `show ${type}`;

    clearTimeout(toastTimer);

    toastTimer = setTimeout(() => {

        toast.className = '';

    }, 2800);
}

/* =========================================
   ESC CLOSE MODAL
========================================= */
document.addEventListener('keydown', e => {

    if (
        e.key === 'Escape' &&
        document
            .getElementById('itemModal')
            .classList.contains('show')
    ) {

        closeModal();
    }
});
</script>
@endsection