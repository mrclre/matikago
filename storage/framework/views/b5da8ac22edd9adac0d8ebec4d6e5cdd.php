<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome to MatikaGo</title>
  <link rel="icon" type="image/png" href="<?php echo e(asset('images/logo/logo.webp')); ?>">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
  <!-- <link rel="preconnect" href="https://fonts.googleapis.com"> -->
  <!-- <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> -->
  <style>
    :root {
      --gold:    #FFD700;
      --gold-dk: #B8860B;
      --sky:     #00C6FF;
      --sky-dk:  #0288D1;
      --orange:  #FF7043;
      --orange2: #FF8A65;
      --green:   #00C853;
      --green-dk:#007B33;
      --purple:  #7C4DFF;
      --navy:    #060B1A;
      --navy-md: #0D1B3E;
      --navy-lt: #111E40;
    }

    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    html { scroll-behavior: smooth; }

    body {
      font-family: 'Nunito', sans-serif;
      background: var(--navy);
      color: #fff;
      overflow-x: hidden;
    }

    /* ── CANVAS & AURORA ── */
    #bg-canvas {
      position: fixed; inset: 0;
      z-index: 0; pointer-events: none;
    }
    .aurora {
      position: fixed; border-radius: 50%;
      filter: blur(90px); opacity: 0.15;
      pointer-events: none; z-index: 0;
    }
    .a1 { width:700px;height:420px;background:#1a0050;top:-100px;left:-140px;animation:d1 13s ease-in-out infinite; }
    .a2 { width:600px;height:380px;background:#003060;bottom:-80px;right:-120px;animation:d2 16s ease-in-out infinite; }
    .a3 { width:400px;height:300px;background:#002b10;top:35%;left:30%;animation:d3 11s ease-in-out infinite; }
    @keyframes d1{0%,100%{transform:translate(0,0)}50%{transform:translate(55px,35px)}}
    @keyframes d2{0%,100%{transform:translate(0,0)}50%{transform:translate(-45px,-28px)}}
    @keyframes d3{0%,100%{transform:translate(0,0)}50%{transform:translate(28px,-45px)}}

    /* curtain */
    /* #curtain {
      position: fixed; inset: 0;
      background: var(--navy); z-index: 999;
      pointer-events: none;
      transition: opacity 0.65s 0.1s;
    }
    #curtain.gone { opacity: 0; } */

    /* ── FLOATING MATH ── */
    .floater {
      position: fixed;
      font-family: 'Fredoka One', cursive;
      color: rgba(255,255,255,0.055);
      pointer-events: none; z-index: 1;
      animation: floatDrift ease-in-out infinite;
    }
    .fl1{font-size:5rem;top:8%;left:3%;animation-duration:9s;animation-delay:0s}
    .fl2{font-size:3.5rem;top:15%;right:5%;animation-duration:11s;animation-delay:2s}
    .fl3{font-size:6rem;bottom:12%;left:5%;animation-duration:13s;animation-delay:1s}
    .fl4{font-size:4rem;bottom:22%;right:4%;animation-duration:10s;animation-delay:3s}
    .fl5{font-size:3rem;top:50%;left:1%;animation-duration:12s;animation-delay:1.5s}
    .fl6{font-size:4.5rem;top:60%;right:2%;animation-duration:8s;animation-delay:0.5s}
    @keyframes floatDrift{0%,100%{transform:translateY(0) rotate(-8deg)}50%{transform:translateY(-20px) rotate(8deg)}}

    /* ── NAVBAR ── */
    .navbar {
      position: fixed; top:0; left:0; width:100%;
      z-index: 100; height: 64px;
      display: flex; align-items: center;
      justify-content: space-between;
      padding: 0 36px;
      background: rgba(6,11,26,0.7);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border-bottom: 1.5px solid rgba(0,198,255,0.12);
      box-shadow: 0 4px 32px rgba(0,0,0,0.5);
      transition: background 0.3s;
    }
    .navbar.scrolled { background: rgba(6,11,26,0.92); }
    .navbar::after {
      content:'';
      position:absolute; bottom:-1px; left:8%; right:8%;
      height:1px;
      background:linear-gradient(90deg,transparent,var(--sky),transparent);
      opacity:0.35;
    }
    .navbar > * { position: relative; z-index: 1; }

    .nav-logo { display:flex; align-items:center; gap:10px; text-decoration:none; }
    .nav-logo img {
      width: 44px;
      filter: drop-shadow(0 0 8px rgba(255,215,0,0.5));
      transition: filter 0.25s, transform 0.2s;
    }
    .nav-logo:hover img { filter: drop-shadow(0 0 14px rgba(255,215,0,0.85)); transform: scale(1.07); }
    .nav-logo-text {
      font-family:'Fredoka One',cursive;
      font-size:1.4rem;
      color:var(--gold);
      text-shadow:0 0 12px rgba(255,215,0,0.5),0 2px 0 #7a5200;
      letter-spacing:1px;
    }
    .nav-logo-text span { color:var(--sky); text-shadow:0 0 12px rgba(0,198,255,0.5); }

    .btn-login {
      font-family:'Fredoka One',cursive;
      font-size:0.95rem;
      padding:10px 26px;
      border-radius:50px;
      text-decoration:none;
      color:#fff;
      background: linear-gradient(135deg,var(--orange),#C62828);
      box-shadow:0 4px 16px rgba(255,112,67,0.4), 0 4px 0 #7a1500;
      border:1.5px solid rgba(255,255,255,0.15);
      transition:all 0.2s;
      letter-spacing:0.5px;
    }
    .btn-login:hover {
      transform:translateY(-2px);
      box-shadow:0 8px 22px rgba(255,112,67,0.5), 0 4px 0 #7a1500;
      filter:brightness(1.1);
    }
    .btn-login:active { transform:translateY(2px); box-shadow:0 2px 0 #7a1500; }

    /* ── HERO ── */
    .hero {
      min-height: 100vh;
      padding: 110px 40px 80px;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      position: relative; overflow: hidden;
    }

    .hero-inner {
      position: relative; z-index: 2;
      text-align: center; max-width: 780px;
      animation: heroIn 0.9s cubic-bezier(.22,1,.36,1) 0.3s both;
    }
    @keyframes heroIn { from{opacity:0;transform:translateY(40px)} to{opacity:1;transform:translateY(0)} }

    /* badge */
    .hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(0,198,255,0.1);
      border: 1.5px solid rgba(0,198,255,0.3);
      color: var(--sky);
      font-size: 0.8rem; font-weight: 800;
      padding: 6px 18px; border-radius: 50px;
      margin-bottom: 24px;
      letter-spacing: 0.08em; text-transform: uppercase;
    }
    .hero-badge::before {
      content:''; width:7px; height:7px; border-radius:50%;
      background:var(--sky); animation:blink 2s infinite;
    }
    @keyframes blink{0%,100%{opacity:1;transform:scale(1)}50%{opacity:0.4;transform:scale(1.5)}}

    .hero h1 {
      font-family:'Fredoka One',cursive;
      font-size: clamp(2.8rem,6vw,4.8rem);
      line-height: 1.12;
      margin-bottom: 22px;
      letter-spacing: 1px;
    }
    .hero h1 .c-gold   { color:var(--gold);   text-shadow:0 0 20px rgba(255,215,0,0.5); }
    .hero h1 .c-orange { color:var(--orange);  text-shadow:0 0 20px rgba(255,112,67,0.4); }
    .hero h1 .c-sky    { color:var(--sky);     text-shadow:0 0 20px rgba(0,198,255,0.4); }

    .hero-desc {
      font-size: 1.05rem; line-height: 1.75;
      color: rgba(255,255,255,0.55);
      max-width: 560px; margin: 0 auto 36px;
    }

    .hero-cta { display:flex; gap:14px; justify-content:center; flex-wrap:wrap; }

    .btn-primary {
      display:inline-flex; align-items:center; gap:9px;
      font-family:'Fredoka One',cursive;
      font-size:1.05rem; letter-spacing:0.8px;
      padding:14px 38px; border-radius:50px;
      text-decoration:none; color:#fff;
      background:linear-gradient(135deg,var(--green),#00897B);
      box-shadow:0 6px 0 var(--green-dk),0 10px 26px rgba(0,200,83,0.4),inset 0 1px 0 rgba(255,255,255,0.2);
      border:1.5px solid rgba(255,255,255,0.15);
      transition:all 0.18s; position:relative; overflow:hidden;
    }
    .btn-primary::before {
      content:''; position:absolute;
      top:-50%;left:-80%; width:55%;height:200%;
      background:linear-gradient(105deg,transparent,rgba(255,255,255,0.2),transparent);
      transform:skewX(-20deg); transition:left 0.35s;
    }
    .btn-primary:hover::before { left:130%; }
    .btn-primary::after {
      content:''; position:absolute; inset:-3px; border-radius:52px;
      border:2px solid rgba(0,230,118,0.4); opacity:0;
      animation:pRing 2.5s ease-out infinite 1s;
    }
    @keyframes pRing{0%{opacity:0.7;transform:scale(0.98)}100%{opacity:0;transform:scale(1.06)}}
    .btn-primary:hover { transform:translateY(-3px); filter:brightness(1.1); box-shadow:0 8px 0 var(--green-dk),0 14px 30px rgba(0,200,83,0.5),inset 0 1px 0 rgba(255,255,255,0.2); }
    .btn-primary:active { transform:translateY(4px); box-shadow:0 2px 0 var(--green-dk),0 4px 12px rgba(0,200,83,0.3); }

    .btn-outline {
      font-family:'Fredoka One',cursive;
      font-size:1rem; letter-spacing:0.5px;
      padding:13px 34px; border-radius:50px;
      text-decoration:none; color:rgba(255,255,255,0.7);
      background:rgba(255,255,255,0.05);
      border:1.5px solid rgba(255,255,255,0.15);
      transition:all 0.18s;
    }
    .btn-outline:hover { background:rgba(255,255,255,0.1); color:#fff; border-color:rgba(0,198,255,0.4); transform:translateY(-2px); }

    /* ── ILLUSTRATION CARD ── */
    .hero-illus {
      margin-top: 64px; position:relative;
      display:flex; justify-content:center;
      animation: heroIn 0.9s cubic-bezier(.22,1,.36,1) 0.5s both;
    }

    .illus-card {
      background: linear-gradient(160deg, #111E40 0%, #0A1228 100%);
      border: 1.5px solid rgba(0,198,255,0.2);
      border-radius: 28px; padding: 28px 36px;
      display:flex; gap:20px; align-items:center;
      max-width: 520px; width:100%;
      box-shadow:0 0 0 1px rgba(255,255,255,0.04) inset, 0 24px 60px rgba(0,0,0,0.6);
      position:relative;
    }
    .illus-card::before {
      content:''; position:absolute; top:0;left:10%;right:10%;
      height:2px;
      background:linear-gradient(90deg,transparent,var(--sky),transparent);
      opacity:0.5; border-radius:2px;
    }

    .illus-icon {
      flex-shrink:0; width:68px;height:68px;
      border-radius:20px;
      background:linear-gradient(135deg,#00C6FF,#0288D1);
      display:flex;align-items:center;justify-content:center;
      font-size:2rem;
      box-shadow:0 8px 20px rgba(2,136,209,0.4);
    }
    .illus-text h3 {
      font-family:'Fredoka One',cursive;
      font-size:1rem; color:#fff; margin-bottom:5px;
    }
    .illus-text p { font-size:0.83rem; color:rgba(255,255,255,0.45); line-height:1.6; }
    .illus-chip {
      display:inline-block; margin-top:10px;
      background:rgba(255,215,0,0.1);
      border:1.5px solid rgba(255,215,0,0.25);
      color:var(--gold);
      font-size:0.78rem; font-weight:800;
      padding:4px 14px; border-radius:50px;
    }

    /* floating mini-cards */
    .mini-card {
      position:absolute;
      background: linear-gradient(160deg,#111E40,#0A1228);
      border:1.5px solid rgba(0,198,255,0.2);
      border-radius:14px; padding:11px 15px;
      font-size:0.78rem; font-weight:800; color:#fff;
      white-space:nowrap;
      box-shadow:0 8px 24px rgba(0,0,0,0.4);
      animation:mcFloat 4s ease-in-out infinite;
    }
    .mc-icon { font-size:1.1rem; display:block; margin-bottom:2px; }
    .mc1 { top:-22px;  left:-50px;  animation-delay:0s; }
    .mc2 { bottom:-18px; right: -20px; animation-delay:1.2s; }
    .mc3 { top:50%; left:-78px; animation:mcFloat3 4s ease-in-out infinite 2s; }
    @keyframes mcFloat { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
    @keyframes mcFloat3{ 0%,100%{transform:translateY(-50%) translateY(0)} 50%{transform:translateY(-50%) translateY(-8px)} }

    /* ── STATS BAR ── */
    .stats-bar {
      margin: 0 40px;
      background: linear-gradient(160deg,#111E40,#0A1228);
      border: 1.5px solid rgba(0,198,255,0.15);
      border-radius: 24px; padding: 28px 48px;
      display: grid; grid-template-columns:repeat(3,1fr); gap:24px;
      box-shadow:0 4px 24px rgba(0,0,0,0.4);
      position:relative; z-index:3; margin-top:-8px;
    }
    .stat-item { text-align:center; }
    .stat-num {
      font-family:'Fredoka One',cursive;
      font-size:2rem; color:var(--gold);
      text-shadow:0 0 14px rgba(255,215,0,0.4);
      line-height:1;
    }
    .stat-lbl { font-size:0.8rem; color:rgba(255,255,255,0.35); margin-top:5px; font-weight:700; }
    .stat-sep { width:1px; background:rgba(0,198,255,0.1); }

    /* ── SECTION BASE ── */
    .section { max-width:1100px; margin:0 auto; padding:80px 40px; }

    .sec-tag {
      display:inline-block;
      background:rgba(255,112,67,0.12);
      border:1px solid rgba(255,112,67,0.25);
      color:var(--orange);
      font-size:0.76rem; font-weight:800;
      padding:5px 14px; border-radius:50px;
      text-transform:uppercase; letter-spacing:0.08em;
      margin-bottom:12px;
    }
    .sec-title {
      font-family:'Fredoka One',cursive;
      font-size:clamp(1.8rem,4vw,2.7rem);
      line-height:1.2; margin-bottom:14px;
    }
    .sec-title span { color:var(--sky); text-shadow:0 0 14px rgba(0,198,255,0.3); }
    .sec-sub { font-size:0.95rem; color:rgba(255,255,255,0.4); max-width:500px; line-height:1.75; }

    /* ── FEATURES GRID ── */
    .feat-grid {
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(270px,1fr));
      gap:22px; margin-top:48px;
    }

    .feat-card {
      background:linear-gradient(160deg,#111E40,#0A1228);
      border:1.5px solid rgba(0,198,255,0.12);
      border-radius:24px; padding:30px 26px;
      transition:transform 0.25s,box-shadow 0.25s;
      position:relative; overflow:hidden;
    }
    .feat-card::before {
      content:''; position:absolute;
      top:0;left:0;right:0;height:3px;border-radius:24px 24px 0 0;
    }
    .fc-sky::before    { background:linear-gradient(90deg,var(--sky),var(--sky-dk)); }
    .fc-orange::before { background:linear-gradient(90deg,var(--orange2),var(--orange)); }
    .fc-gold::before   { background:linear-gradient(90deg,#FFD54F,var(--gold)); }
    .fc-purple::before { background:linear-gradient(90deg,#B39DDB,var(--purple)); }
    .feat-card:hover { transform:translateY(-6px); box-shadow:0 20px 50px rgba(0,0,0,0.5),0 0 30px rgba(0,198,255,0.08); }

    .feat-icon {
      width:54px;height:54px; border-radius:16px;
      display:flex;align-items:center;justify-content:center;
      font-size:1.6rem; margin-bottom:18px;
    }
    .fi-sky    { background:rgba(0,198,255,0.12); }
    .fi-orange { background:rgba(255,112,67,0.12); }
    .fi-gold   { background:rgba(255,215,0,0.1); }
    .fi-purple { background:rgba(124,77,255,0.1); }

    .feat-card h3 {
      font-family:'Fredoka One',cursive;
      font-size:1.05rem; color:#fff; margin-bottom:10px;
    }
    .feat-card p { font-size:0.85rem; color:rgba(255,255,255,0.4); line-height:1.65; }

    /* ── HOW IT WORKS ── */
    .how-section {
      background:linear-gradient(135deg,#0D1B3E 0%,#060B1A 100%);
      border-top:1px solid rgba(0,198,255,0.08);
      border-bottom:1px solid rgba(0,198,255,0.08);
      padding:80px 40px;
    }
    .how-inner { max-width:1100px; margin:0 auto; }

    .steps-grid {
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
      gap:32px; margin-top:48px;
    }
    .step-item { text-align:center; }
    .step-emoji { font-size:2rem; display:block; margin-bottom:12px; }
    .step-num {
      width:54px;height:54px; border-radius:50%;
      background:rgba(0,198,255,0.08);
      border:2px solid rgba(0,198,255,0.3);
      display:flex;align-items:center;justify-content:center;
      font-family:'Fredoka One',cursive;
      font-size:1.3rem; color:var(--sky);
      margin:0 auto 16px;
      box-shadow:0 4px 16px rgba(0,198,255,0.15);
      transition:all 0.2s;
    }
    .step-item:hover .step-num {
      background:var(--sky); color:var(--navy);
      box-shadow:0 0 20px rgba(0,198,255,0.5);
      transform:scale(1.1);
    }
    .step-item h3 { font-family:'Fredoka One',cursive; font-size:1rem; color:#fff; margin-bottom:8px; }
    .step-item p  { font-size:0.83rem; color:rgba(255,255,255,0.38); line-height:1.65; }

    /* ── CTA BANNER ── */
    .cta-banner {
      margin:80px 40px 0;
      background:linear-gradient(135deg,#0D1B3E 0%,#060B1A 100%);
      border:1.5px solid rgba(0,198,255,0.2);
      border-radius:32px; padding:64px 48px;
      text-align:center; position:relative; overflow:hidden;
      box-shadow:0 0 60px rgba(0,198,255,0.06);
    }
    .cta-banner::before {
      content:''; position:absolute;
      top:-80px;right:-80px; width:320px;height:320px;
      border-radius:50%; background:rgba(0,198,255,0.04);
    }
    .cta-banner::after {
      content:''; position:absolute;
      bottom:-60px;left:-60px; width:260px;height:260px;
      border-radius:50%; background:rgba(0,198,255,0.04);
    }
    .cta-glow {
      position:absolute; inset:0;
      background:radial-gradient(ellipse at 50% 0%, rgba(0,198,255,0.08) 0%, transparent 70%);
    }
    .cta-banner h2 {
      font-family:'Fredoka One',cursive;
      font-size:2rem; color:#fff; margin-bottom:12px;
      text-shadow:0 0 30px rgba(0,198,255,0.2);
      position:relative; z-index:1;
    }
    .cta-banner p {
      color:rgba(255,255,255,0.45); font-size:1rem;
      margin-bottom:32px; position:relative; z-index:1;
    }
    .btn-cta {
      position:relative; z-index:1;
      display:inline-flex; align-items:center; gap:8px;
      font-family:'Fredoka One',cursive;
      font-size:1.05rem; letter-spacing:0.6px;
      padding:14px 40px; border-radius:50px;
      text-decoration:none; color:var(--navy);
      background:var(--gold);
      box-shadow:0 6px 0 var(--gold-dk),0 10px 28px rgba(255,215,0,0.35),inset 0 1px 0 rgba(255,255,255,0.3);
      border:1.5px solid rgba(255,255,255,0.2);
      transition:all 0.18s;
    }
    .btn-cta:hover { transform:translateY(-3px); filter:brightness(1.08); box-shadow:0 8px 0 var(--gold-dk),0 14px 32px rgba(255,215,0,0.45); }
    .btn-cta:active { transform:translateY(3px); box-shadow:0 2px 0 var(--gold-dk); }

    /* ── FOOTER ── */
    footer {
      margin:40px 40px;
      background:linear-gradient(160deg,#111E40,#0A1228);
      border:1.5px solid rgba(0,198,255,0.12);
      border-radius:24px; padding:36px 44px;
    }
    .footer-top {
      display:flex; align-items:center;
      justify-content:space-between;
      margin-bottom:24px; flex-wrap:wrap; gap:16px;
    }
    .footer-logo { display:flex; align-items:center; gap:10px; }
    .footer-logo img { width:40px; filter:drop-shadow(0 0 6px rgba(255,215,0,0.4)); }
    .footer-logo-text {
      font-family:'Fredoka One',cursive;
      font-size:1.25rem; color:var(--gold);
      text-shadow:0 0 10px rgba(255,215,0,0.4);
    }
    .footer-logo-text span { color:var(--sky); }
    .footer-links { display:flex; gap:22px; flex-wrap:wrap; }
    .footer-links a {
      font-size:0.85rem; font-weight:700;
      color:rgba(255,255,255,0.3); text-decoration:none;
      transition:color 0.2s;
    }
    .footer-links a:hover { color:var(--sky); }
    .footer-bottom {
      border-top:1px solid rgba(0,198,255,0.08);
      padding-top:18px; text-align:center;
      font-size:0.78rem; color:rgba(255,255,255,0.2);
    }
    .footer-bottom span { color:var(--orange); }

    /* ── SCROLL REVEAL ── */
    .reveal {
      opacity:0; transform:translateY(28px);
      transition:opacity 0.6s ease,transform 0.6s ease;
    }
    .reveal.visible { opacity:1; transform:translateY(0); }
    .rd1{transition-delay:0.1s} .rd2{transition-delay:0.2s}
    .rd3{transition-delay:0.3s} .rd4{transition-delay:0.4s}

    /* ── AUDIO BTN ── */
    .audio-btn {
      position:fixed; bottom:22px; right:22px;
      width:46px;height:46px; border-radius:50%;
      background:rgba(13,27,62,0.85);
      border:1.5px solid rgba(0,198,255,0.3);
      display:flex;align-items:center;justify-content:center;
      cursor:pointer; font-size:1.15rem;
      box-shadow:0 4px 16px rgba(0,0,0,0.4);
      transition:transform 0.2s,background 0.2s;
      z-index:200;
    }
    .audio-btn:hover { transform:scale(1.1); background:rgba(0,198,255,0.15); }

    /* ── RESPONSIVE ── */
    @media(max-width:768px){
      .navbar { padding:0 16px; }
      .hero { padding:90px 20px 60px; }
      .stats-bar { margin:0 16px; padding:22px 20px; grid-template-columns:1fr; }
      .stat-sep { display:none; }
      .section,.how-section,.cta-banner { padding:60px 20px; }
      .cta-banner { margin:60px 16px 0; }
      footer { margin:30px 16px; padding:26px 22px; }
      .footer-top { flex-direction:column; align-items:flex-start; }
      .mc1,.mc2,.mc3 { display:none; }
    }
    /* overlay fade keluar */
#curtain {
  position: fixed;
  inset: 0;
  background: var(--navy);
  z-index: 9999;
  pointer-events: none;
  opacity: 1;
  transition: opacity 0.6s ease;
}

#curtain.hide {
  opacity: 0;
}
  </style>
</head>
<body>

<div id="curtain"></div>
<canvas id="bg-canvas"></canvas>
<div class="aurora a1"></div>
<div class="aurora a2"></div>
<div class="aurora a3"></div>
<div class="floater fl1">π</div>
<div class="floater fl2">∑</div>
<div class="floater fl3">÷</div>
<div class="floater fl4">∞</div>
<div class="floater fl5">√</div>
<div class="floater fl6">×</div>

<!-- ── NAVBAR ── -->
<nav class="navbar" id="navbar">
  <a href="/" class="nav-logo">
    <img src="<?php echo e(asset('images/logo/logo.webp')); ?>" alt="MatikaGo">
    <span class="nav-logo-text">Matika<span>Go</span></span>
  </a>
  <a href="/auth/login" class="btn-login">Masuk Sekarang</a>
</nav>

<!-- ── HERO ── -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-badge">Platform Edukasi Matematika No.1</div>

    <h1>
      Belajar <span class="c-gold">Matematika</span><br>
      Jadi <span class="c-orange">Seru</span> &amp;
      <span class="c-sky">Menyenangkan!</span>
    </h1>

    <p class="hero-desc">
      Petualangan angka yang seru dengan misi harian, tantangan interaktif,
      dan sistem reward yang bikin kamu semangat belajar setiap hari.
    </p>

    <div class="hero-cta">
      <a href="/opening" class="btn-primary">🚀 Mulai Petualangan</a>
      <a href="#features" class="btn-outline">Lihat Fitur ↓</a>
    </div>

    <div class="hero-illus">
      <div class="illus-card">
        <div class="mini-card mc1"><span class="mc-icon">⭐</span>+50 Poin!</div>
        <div class="mini-card mc2"><span class="mc-icon">🏆</span>Rank #1</div>
        <div class="mini-card mc3"><span class="mc-icon">🔥</span>7 Hari Streak</div>
        <div class="illus-icon">🧮</div>
        <div class="illus-text">
          <h3>Misi Hari Ini Siap!</h3>
          <p>Selesaikan materi dan dapatkan badge spesial kamu hari ini.</p>
          <div class="illus-chip">🎯 3 Misi Tersedia</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── STATS ── -->
<div class="stats-bar reveal">
  <div class="stat-item">
    <div class="stat-num">10K+</div>
    <div class="stat-lbl">Siswa Aktif</div>
  </div>
  <div class="stat-sep"></div>
  <div class="stat-item">
    <div class="stat-num">500+</div>
    <div class="stat-lbl">Soal Interaktif</div>
  </div>
  <div class="stat-sep"></div>
  <div class="stat-item">
    <div class="stat-num">98%</div>
    <div class="stat-lbl">Siswa Puas</div>
  </div>
</div>

<!-- ── FEATURES ── -->
<section class="section" id="features">
  <div class="reveal">
    <div class="sec-tag">Fitur Unggulan</div>
    <h2 class="sec-title">Kenapa Pilih <span>MatikaGo?</span></h2>
    <p class="sec-sub">Dirancang khusus agar belajar matematika terasa seperti bermain game yang seru dan adiktif.</p>
  </div>

  <div class="feat-grid">
    <div class="feat-card fc-sky reveal rd1">
      <div class="feat-icon fi-sky">🎯</div>
      <h3>Misi Harian</h3>
      <p>Kerjakan quest seru setiap hari, tingkatkan skill matematika kamu secara konsisten dan terstruktur.</p>
    </div>
    <div class="feat-card fc-gold reveal rd2">
      <div class="feat-icon fi-gold">⭐</div>
      <h3>Sistem Reward</h3>
      <p>Kumpulkan poin dan badge keren tiap menyelesaikan tantangan. Makin banyak belajar, makin banyak hadiahnya!</p>
    </div>
    <div class="feat-card fc-purple reveal rd3">
      <div class="feat-icon fi-purple">🏆</div>
      <h3>Papan Peringkat</h3>
      <p>Bersaing dengan teman di leaderboard dan buktikan siapa yang paling jago matematika!</p>
    </div>
  </div>
</section>

<!-- ── HOW IT WORKS ── -->
<div class="how-section">
  <div class="how-inner">
    <div class="reveal" style="text-align:center">
      <div class="sec-tag">Cara Kerja</div>
      <h2 class="sec-title">Mulai dalam <span>3 Langkah Mudah</span></h2>
    </div>
    <div class="steps-grid">
      <div class="step-item reveal rd1">
        <span class="step-emoji">🔑</span>
        <div class="step-num">1</div>
        <h3>Masuk Akun</h3>
        <p>Masuk ke dalam akunmu. Cukup email dan password, langsung bisa mulai petualangan!</p>
      </div>
      <div class="step-item reveal rd2">
        <span class="step-emoji">🗺️</span>
        <div class="step-num">2</div>
        <h3>Pilih Materi</h3>
        <p>Jelajahi berbagai topik matematika dari yang mudah hingga yang menantang sesuai levelmu.</p>
      </div>
      <div class="step-item reveal rd3">
        <span class="step-emoji">🚀</span>
        <div class="step-num">3</div>
        <h3>Belajar &amp; Naik Level</h3>
        <p>Kerjakan misi, kumpulkan poin, dan saksikan skill matematikamu berkembang pesat!</p>
      </div>
    </div>
  </div>
</div>

<!-- ── CTA BANNER ── -->
<div class="cta-banner reveal">
  <div class="cta-glow"></div>
  <h2>Siap Mulai Petualangan Angkamu? 🚀</h2>
  <p>Belajar dan bermain bersama teman dan tingkatkan pemahaman matematika mu!</p>
  <a href="/auth/login" class="btn-cta">⚔️ Mulai Sekarang</a>
</div>

<!-- ── FOOTER ── -->
<footer>
  <div class="footer-top">
    <div class="footer-logo">
      <img src="<?php echo e(asset('images/logo/logo-matika.png')); ?>" alt="MatikaGo">
      <span class="footer-logo-text">Matika<span>Go</span></span>
    </div>
    <nav class="footer-links">
      <a href="/">Beranda</a>
      <a href="#features">Fitur</a>
      <a href="#">Tentang</a>
      <a href="#">Kontak</a>
    </nav>
  </div>
  <div class="footer-bottom">
    © 2026 <span>MatikaGo</span>. Dibuat dengan ❤️ untuk generasi matematika Indonesia.
  </div>
</footer>

<!-- AUDIO -->
<button class="audio-btn" id="audioBtn" onclick="toggleAudio()" title="Toggle musik">🔇</button>
<audio id="bgAudio" loop>
  <source src="<?php echo e(asset('audio/bg-music.mp3')); ?>" type="audio/mpeg">
</audio>

<script>
  // Curtain
  window.addEventListener('load', () => {
    const curtain = document.getElementById('curtain');

    setTimeout(() => {
      curtain.classList.add('hide');
    }, 100);
  });

  // Stars
  const canvas = document.getElementById('bg-canvas');
  const ctx    = canvas.getContext('2d');
  let stars    = [];

  function resizeCanvas() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
  resizeCanvas();
  window.addEventListener('resize', () => { resizeCanvas(); initStars(); });

  function initStars() {
    stars = [];
    const n = Math.floor((canvas.width * canvas.height) / 5200);
    for (let i = 0; i < n; i++)
      stars.push({ x:Math.random()*canvas.width, y:Math.random()*canvas.height, r:Math.random()*1.4+0.3, phase:Math.random()*Math.PI*2, speed:Math.random()*0.007+0.003 });
  }
  initStars();

  let t = 0;
  (function drawStars() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    t += 0.012;
    for (const s of stars) {
      const a = 0.3 + 0.7*Math.abs(Math.sin(s.phase + t*s.speed*40));
      ctx.beginPath();
      ctx.arc(s.x, s.y, s.r, 0, Math.PI*2);
      ctx.fillStyle = `rgba(255,255,255,${a*0.75})`;
      ctx.fill();
    }
    requestAnimationFrame(drawStars);
  })();

  // Navbar scroll
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => navbar.classList.toggle('scrolled', window.scrollY > 10));

  // Scroll reveal
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  // Audio
  const audio    = document.getElementById('bgAudio');
  const audioBtn = document.getElementById('audioBtn');
  let playing    = false;

  function startAudio() {
    audio.volume = 0;
    audio.play().then(() => {
      audioBtn.textContent = '🔊'; playing = true;
      let v = 0;
      const fi = setInterval(() => { if(v<0.4){ v+=0.04; audio.volume=v; } else clearInterval(fi); }, 200);
    }).catch(()=>{});
    ['click','scroll','touchstart'].forEach(e => window.removeEventListener(e, startAudio));
  }
  ['click','scroll','touchstart'].forEach(e => window.addEventListener(e, startAudio));

  function toggleAudio() {
    if (playing) { audio.pause(); audioBtn.textContent='🔇'; playing=false; }
    else { audio.play(); audioBtn.textContent='🔊'; playing=true; }
  }
  document.querySelectorAll('a[href]').forEach(link => {
  link.addEventListener('click', function(e) {

    const href = this.getAttribute('href');

    // ignore anchor / external / new tab
    if (
      !href ||
      href.startsWith('#') ||
      href.startsWith('http') ||
      this.target === '_blank'
    ) return;

    e.preventDefault();

const curtain = document.getElementById('curtain');

    document.querySelectorAll('a[href]').forEach(link => {
      link.addEventListener('click', function (e) {

        const href = this.getAttribute('href');

        if (!href || href.startsWith('#') || href.startsWith('http')) return;

        e.preventDefault();

        curtain.classList.remove('hide'); // tampilkan curtain (fade in gelap)

        setTimeout(() => {
          window.location.href = href;
        }, 500);
      });
    });
  });
});
document.addEventListener('click', function(e){

    // ambil audio
    const sound = document.getElementById('click-sound');

    // reset biar bisa spam click
    sound.currentTime = 0;

    // play
    sound.play();

});
</script>
</body>
</html><?php /**PATH D:\MatikaGo\MatikaGo_Web\resources\views/Landingpage.blade.php ENDPATH**/ ?>