{{-- ========================================
     resources/views/components/floating-ui.blade.php
     Otomatis ikut --bar-h dari layout navbar
     ======================================== --}}

<style>
  #floating-ui {
    position: fixed;
    /* Pakai --bar-h yang sudah didefinisikan di navbar layout (64px) */
    top: calc(var(--bar-h, 64px) + 14px);
    right: 18px;
    z-index: 99997; /* di bawah navbar (z-index:200) tapi di atas konten */
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 10px;
    pointer-events: none;
  }

  .fui-item {
    display: flex;
    align-items: center;
    gap: 8px;
    pointer-events: none;
  }

  /* Label muncul ke kiri saat hover */
  .fui-label {
    opacity: 0;
    transform: translateX(6px);
    background: rgba(0, 0, 0, 0.65);
    color: #FFD700;
    font-family: 'Fredoka One', cursive;
    font-size: 0.8rem;
    letter-spacing: 0.5px;
    padding: 4px 12px;
    border-radius: 50px;
    border: 1.5px solid rgba(255, 215, 0, 0.28);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    white-space: nowrap;
    pointer-events: none;
    transition: opacity 0.22s ease, transform 0.22s ease;
    user-select: none;
  }
  .fui-item:hover .fui-label {
    opacity: 1;
    transform: translateX(0);
  }

  /* Tombol bulat */
  .fui-btn {
    pointer-events: auto;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    border: 1.5px solid rgba(255, 255, 255, 0.12);
    font-size: 1.2rem;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.18s ease, filter 0.18s ease, box-shadow 0.18s ease;
  }
  .fui-btn:hover  { transform: translateY(-3px); filter: brightness(1.18); }
  .fui-btn:active { transform: translateY(2px) !important; filter: brightness(0.95) !important; }

  .fui-btn-event {
    background: linear-gradient(135deg, #C2185B 0%, #880E4F 100%);
    box-shadow: 0 4px 0 #4a0020, 0 6px 18px rgba(194,24,91,0.45);
  }
  .fui-btn-event:active {
    box-shadow: 0 2px 0 #4a0020, 0 3px 10px rgba(194,24,91,0.35) !important;
  }

  .fui-btn-settings {
    background: linear-gradient(135deg, #37474F 0%, #1C2B34 100%);
    box-shadow: 0 4px 0 #0d1317, 0 6px 18px rgba(0,0,0,0.45);
  }
  .fui-btn-settings:active {
    box-shadow: 0 2px 0 #0d1317, 0 3px 10px rgba(0,0,0,0.35) !important;
  }

  /* Sembunyikan label di mobile biar tidak sesak */
  @media (max-width: 640px) {
    #floating-ui { right: 12px; gap: 8px; }
    .fui-label   { display: none; }
    .fui-btn     { width: 40px; height: 40px; font-size: 1.05rem; }
  }
</style>

<!-- 🌟 FLOATING BUTTONS -->
<div id="floating-ui">

    <!-- 🎉 EVENT -->
    <div class="fui-item">
        <span class="fui-label">Event</span>
        <a href="/Siswa/event" class="fui-btn fui-btn-event">🎉</a>
    </div>

    <!-- ⚙️ SETTINGS -->
    <div class="fui-item">
        <span class="fui-label">Settings</span>
        <a href="#" class="fui-btn fui-btn-settings"
           onclick="SP.open(); return false;">⚙️</a>
    </div>

</div>

{{-- Settings Popup --}}
<x-settings-popup />