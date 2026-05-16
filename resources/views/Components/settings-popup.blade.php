{{-- =============================================================
     resources/views/components/settings-popup.blade.php
     Usage : <x-settings-popup />
     ============================================================= --}}

@php
  $vol      = session('pref_volume',   70);
  $music    = session('pref_music',    50);
  $notif    = session('pref_notif',    true);
  $tooltips = session('pref_tooltips', false);
@endphp

{{-- ── Overlay ─────────────────────────────────────────────────── --}}
<div id="sp-overlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="sp-title"
     onclick="if(event.target===this) SP.close()">

  {{-- ── Modal ───────────────────────────────────────────────────── --}}
  <div id="sp-modal">

    {{-- Header --}}
    <div class="sp-header">
      <div class="sp-header-left">
        <div class="sp-icon-box">⚙️</div>
        <span id="sp-title" class="sp-title">Pengaturan</span>
      </div>
      <button class="sp-close-btn" onclick="SP.close()" aria-label="Tutup">✕</button>
    </div>

    {{-- ── Section: Audio ─────────────────────────────────────────── --}}
    <div class="sp-section">
      <p class="sp-section-label">🎵 Audio</p>

      {{-- Volume (SFX) --}}
      <div class="sp-row">
        <span class="sp-row-icon">🔊</span>
        <span class="sp-row-name">Volume SFX</span>
        <input type="range" id="sp-vol" class="sp-slider"
               min="0" max="100" step="1" value="{{ (int)$vol }}"
               oninput="SP.slider(this,'sp-vol-out'); SP.applyVolume(this.value)">
        <span id="sp-vol-out" class="sp-slider-val">{{ (int)$vol }}%</span>
      </div>

      {{-- Musik Background --}}
      <div class="sp-row" style="margin-bottom:0">
        <span class="sp-row-icon">🎵</span>
        <span class="sp-row-name">Musik</span>
        <input type="range" id="sp-music" class="sp-slider"
               min="0" max="100" step="1" value="{{ (int)$music }}"
               oninput="SP.slider(this,'sp-music-out'); SP.applyMusic(this.value)">
        <span id="sp-music-out" class="sp-slider-val">{{ (int)$music }}%</span>
      </div>
    </div>

    {{-- ── Section: Preferensi ────────────────────────────────────── --}}
    <div class="sp-section">
      <p class="sp-section-label">✨ Preferensi</p>

      {{-- Notifikasi --}}
      <div class="sp-toggle-row">
        <div class="sp-toggle-info">
          <span class="sp-row-icon">🔔</span>
          <div>
            <p class="sp-toggle-name">Notifikasi</p>
            <p class="sp-toggle-desc">Pengumuman &amp; tugas baru</p>
          </div>
        </div>
        <label class="sp-toggle">
          <input type="checkbox" id="sp-notif"
                 @checked($notif)
                 onchange="SP.toggle(this,'notif')">
          <span class="sp-track"><span class="sp-thumb"></span></span>
        </label>
      </div>

      {{-- Tooltip --}}
      <div class="sp-toggle-row" style="margin-bottom:0">
        <div class="sp-toggle-info">
          <span class="sp-row-icon">💡</span>
          <div>
            <p class="sp-toggle-name">Tips &amp; Bantuan</p>
            <p class="sp-toggle-desc">Tampilkan tooltip di setiap fitur</p>
          </div>
        </div>
        <label class="sp-toggle">
          <input type="checkbox" id="sp-tooltips"
                 @checked($tooltips)
                 onchange="SP.toggle(this,'tooltips')">
          <span class="sp-track"><span class="sp-thumb"></span></span>
        </label>
      </div>
    </div>

    {{-- Footer --}}
    <div class="sp-footer">
      <button class="sp-btn-cancel" onclick="SP.close()">Batal</button>
      <button class="sp-btn-save"   onclick="SP.save()">Simpan ✓</button>
    </div>

  </div>{{-- /sp-modal --}}
</div>{{-- /sp-overlay --}}


<style>
#sp-overlay {
  display: none;
  position: fixed;
  inset: 0;
  z-index: 99998;
  background: rgba(0, 0, 0, 0.50);
  backdrop-filter: blur(4px);
  -webkit-backdrop-filter: blur(4px);
  align-items: center;
  justify-content: center;
}

#sp-modal {
  background: #1a1a2e;
  border: 1.5px solid rgba(255, 255, 255, 0.08);
  border-radius: 20px;
  width: 100%;
  max-width: 420px;
  margin: 0 16px;
  overflow: hidden;
  transform: scale(0.92) translateY(14px);
  opacity: 0;
  transition: transform 0.28s cubic-bezier(.34,1.56,.64,1),
              opacity   0.22s ease;
  box-shadow: 0 28px 64px rgba(0, 0, 0, 0.55);
}

.sp-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 18px 20px 14px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.07);
}
.sp-header-left { display: flex; align-items: center; gap: 10px; }
.sp-icon-box {
  width: 32px; height: 32px;
  background: linear-gradient(135deg, #37474f, #1c2b34);
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 16px;
}
.sp-title {
  font-family: 'Fredoka One', 'Fredoka', cursive;
  font-size: 1.1rem;
  color: #FFD700;
  letter-spacing: 0.5px;
}
.sp-close-btn {
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(255, 255, 255, 0.10);
  border-radius: 50%;
  width: 30px; height: 30px;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer;
  color: rgba(255, 255, 255, 0.55);
  font-size: 13px;
  transition: background 0.18s, color 0.18s;
  flex-shrink: 0;
}
.sp-close-btn:hover {
  background: rgba(255, 255, 255, 0.13);
  color: rgba(255, 255, 255, 0.9);
}

.sp-section {
  padding: 18px 20px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.07);
}
.sp-section-label {
  font-size: 10px;
  font-weight: 600;
  letter-spacing: 1.2px;
  text-transform: uppercase;
  color: rgba(255, 255, 255, 0.35);
  margin: 0 0 16px;
}

.sp-row {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 16px;
}
.sp-row-icon { font-size: 18px; width: 22px; text-align: center; flex-shrink: 0; }
.sp-row-name { font-size: 13px; color: rgba(255, 255, 255, 0.75); min-width: 72px; flex-shrink: 0; }
.sp-slider   { flex: 1; accent-color: #FFD700; cursor: pointer; height: 4px; }
.sp-slider-val {
  font-size: 12px; color: #FFD700; font-weight: 600;
  min-width: 38px; text-align: right; flex-shrink: 0;
}

.sp-toggle-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 16px;
}
.sp-toggle-info { display: flex; align-items: center; gap: 10px; }
.sp-toggle-name { margin: 0; font-size: 13px; color: rgba(255, 255, 255, 0.85); }
.sp-toggle-desc { margin: 0; font-size: 11px; color: rgba(255, 255, 255, 0.38); }

.sp-toggle {
  position: relative;
  display: inline-flex;
  align-items: center;
  cursor: pointer;
  flex-shrink: 0;
}
.sp-toggle input { opacity: 0; width: 0; height: 0; position: absolute; }
.sp-track {
  display: block;
  width: 42px; height: 24px;
  background: rgba(255, 255, 255, 0.12);
  border-radius: 50px;
  border: 1px solid rgba(255, 255, 255, 0.10);
  transition: background 0.25s, border-color 0.25s;
  position: relative;
}
.sp-toggle input:checked + .sp-track { background: #FFD700; border-color: #FFD700; }
.sp-thumb {
  position: absolute;
  top: 3px; left: 3px;
  width: 16px; height: 16px;
  background: #fff;
  border-radius: 50%;
  transition: left 0.25s cubic-bezier(.34,1.56,.64,1);
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.30);
}
.sp-toggle input:checked + .sp-track .sp-thumb { left: 21px; }

.sp-footer {
  padding: 14px 20px;
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}
.sp-btn-cancel {
  padding: 8px 18px; font-size: 13px;
  background: transparent;
  border: 1px solid rgba(255, 255, 255, 0.15);
  border-radius: 50px;
  color: rgba(255, 255, 255, 0.50);
  cursor: pointer; font-family: inherit;
  transition: border-color 0.2s, color 0.2s;
}
.sp-btn-cancel:hover { border-color: rgba(255, 255, 255, 0.32); color: rgba(255, 255, 255, 0.85); }
.sp-btn-save {
  padding: 8px 22px; font-size: 13px;
  background: linear-gradient(135deg, #FFD700, #FFA000);
  border: none; border-radius: 50px;
  color: #1a1a2e; font-weight: 700;
  font-family: inherit; cursor: pointer;
  box-shadow: 0 4px 14px rgba(255, 215, 0, 0.30);
  transition: transform 0.18s, box-shadow 0.18s;
}
.sp-btn-save:hover  { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(255, 215, 0, 0.48); }
.sp-btn-save:active { transform: translateY(0); }

body.sp-tooltips [data-tooltip] { position: relative; }
body.sp-tooltips [data-tooltip]::after {
  content: attr(data-tooltip);
  position: absolute;
  bottom: calc(100% + 6px);
  left: 50%; transform: translateX(-50%);
  background: rgba(0, 0, 0, 0.85);
  color: #FFD700; font-size: 11px;
  white-space: nowrap; padding: 4px 10px;
  border-radius: 6px; pointer-events: none;
  opacity: 0; transition: opacity 0.2s; z-index: 99999;
}
body.sp-tooltips [data-tooltip]:hover::after { opacity: 1; }
</style>


<script>
(function () {
  'use strict';

  const $ = id => document.getElementById(id);

  function showToast(msg, isError = false) {
    const t = document.createElement('div');
    t.textContent = msg;
    Object.assign(t.style, {
      position: 'fixed', bottom: '24px', left: '50%',
      transform: 'translateX(-50%)',
      background: isError ? '#c62828' : '#FFD700',
      color: isError ? '#fff' : '#1a1a2e',
      fontWeight: '700', fontSize: '13px',
      padding: '10px 22px', borderRadius: '50px',
      zIndex: '999999', boxShadow: '0 4px 20px rgba(0,0,0,0.3)',
      transition: 'opacity 0.4s', whiteSpace: 'nowrap',
    });
    document.body.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; setTimeout(() => t.remove(), 400); }, 2500);
  }

  window.SP = {

    open() {
      const overlay = $('sp-overlay');
      const modal   = $('sp-modal');
      overlay.style.display = 'flex';
      requestAnimationFrame(() => requestAnimationFrame(() => {
        modal.style.transform = 'scale(1) translateY(0)';
        modal.style.opacity   = '1';
      }));
    },

    close() {
      const overlay = $('sp-overlay');
      const modal   = $('sp-modal');
      modal.style.transform = 'scale(0.92) translateY(14px)';
      modal.style.opacity   = '0';
      setTimeout(() => { overlay.style.display = 'none'; }, 240);
    },

    slider(input, outId) {
      $(outId).textContent = input.value + '%';
    },

    // ── Terapkan volume SFX ke semua elemen <audio> di halaman ──
    applyVolume(val) {
      const volume = val / 100;
      document.querySelectorAll('audio.sfx').forEach(el => {
        el.volume = volume;
      });
      // Simpan ke window supaya dipakai saat audio baru dimainkan
      window._sfxVolume = volume;
    },

    // ── Terapkan volume musik ke background music ──
    applyMusic(val) {
      const volume = val / 100;
      const bgm = document.getElementById('bg-music');
      if (!bgm) return;

      bgm.volume = volume;

      if (volume === 0) {
        bgm.pause();
      } else if (bgm.paused) {
        // Resume music — browser butuh user gesture, jadi pakai catch
        bgm.play().catch(() => {});
      }

      window._musicVolume = volume;
    },

    toggle(checkbox, key) {
      if (key === 'tooltips') {
        document.body.classList.toggle('sp-tooltips', checkbox.checked);
      }
    },

    save() {
      const payload = {
        volume  : $('sp-vol').value,
        music   : $('sp-music').value,
        notif   : $('sp-notif').checked    ? 1 : 0,
        tooltips: $('sp-tooltips').checked ? 1 : 0,
      };

      fetch('/Siswa/settings/save', {
        method : 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
        body: JSON.stringify(payload),
      })
      .then(res => {
        if (!res.ok) throw new Error(res.statusText);
        return res.json();
      })
      .then(json => {
        if (json.success) {
          SP.close();
          showToast('Pengaturan disimpan ✓');
        } else {
          showToast(json.message ?? 'Gagal menyimpan', true);
        }
      })
      .catch(() => showToast('Gagal menyimpan', true));
    },
  };

  window.openSettings  = SP.open.bind(SP);
  window.closeSettings = SP.close.bind(SP);

  // ── Terapkan tooltip saat load ──
  @if($tooltips)
  document.body.classList.add('sp-tooltips');
  @endif

  // ── Terapkan volume dari session saat halaman pertama load ──
  document.addEventListener('DOMContentLoaded', () => {
    const savedVol   = {{ (int)$vol   }} / 100;
    const savedMusic = {{ (int)$music }} / 100;

    // Simpan ke window supaya bisa diakses dari klik SFX
    window._sfxVolume   = savedVol;
    window._musicVolume = savedMusic;

    // Terapkan ke semua SFX audio
    document.querySelectorAll('audio.sfx').forEach(el => {
      el.volume = savedVol;
    });

    // Terapkan ke background music
    const bgm = document.getElementById('bg-music');
    if (bgm) {
      bgm.volume = savedMusic;

      if (savedMusic > 0) {
        // Autoplay musik saat pertama masuk — butuh interaksi user
        // Jadi kita daftarkan listener sekali di interaksi pertama
        const startMusic = () => {
          bgm.play().catch(() => {});
          document.removeEventListener('click', startMusic);
          document.removeEventListener('keydown', startMusic);
        };
        document.addEventListener('click',   startMusic, { once: true });
        document.addEventListener('keydown', startMusic, { once: true });
      }
    }
  });

})();
</script>