@extends('Components.Navbar')

@section('title', 'Quest')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@700;800&display=swap');
*{box-sizing:border-box;margin:0;padding:0}
#qroot{
  font-family:'Fredoka One',cursive;
  background:#060B1A;
  min-height:500px;
  padding:20px;
padding-top:20px;
  position:relative;
  overflow:hidden;
}
#qroot::before{content:'';position:absolute;width:500px;height:300px;background:radial-gradient(ellipse,rgba(123,47,190,0.18) 0%,transparent 70%);top:-80px;left:-100px;pointer-events:none;}
#qroot::after{content:'';position:absolute;width:400px;height:280px;background:radial-gradient(ellipse,rgba(0,150,255,0.12) 0%,transparent 70%);bottom:-60px;right:-80px;pointer-events:none;}

.q-title{text-align:center;font-size:1.9rem;color:#FFD700;text-shadow:0 0 20px rgba(255,215,0,0.5),0 3px 0 #7a5200;margin-bottom:20px;letter-spacing:1px;}
.card{background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:20px;padding:20px;}
.card-title{font-family:'Nunito',sans-serif;font-weight:800;font-size:0.72rem;color:rgba(255,255,255,0.4);letter-spacing:2px;text-transform:uppercase;margin-bottom:16px;}

.q-row{display:flex;align-items:center;gap:14px;padding:14px 16px;border-radius:16px;margin-bottom:10px;border:1px solid transparent;transition:transform 0.15s;}
.q-row:hover{transform:translateX(4px);}
.q-row.active-quest{background:linear-gradient(90deg,rgba(0,230,118,0.08),rgba(0,230,118,0.02));border-color:rgba(0,230,118,0.2);}
.q-row.ready-claim {background:linear-gradient(90deg,rgba(255,215,0,0.10),rgba(255,215,0,0.02));border-color:rgba(255,215,0,0.35);}
.q-row.done        {background:rgba(255,255,255,0.02);border-color:rgba(255,255,255,0.06);}

.q-icon{font-size:1.6rem;flex-shrink:0;width:36px;text-align:center;}
.q-body{flex:1;min-width:0;}
.q-name{font-size:0.95rem;color:#fff;margin-bottom:3px;}
.q-name.green{color:#00E676;}
.q-name.gold {color:#FFD700;}
.q-name.muted{color:rgba(255,255,255,0.35);}
.q-sub{font-family:'Nunito',sans-serif;font-weight:700;font-size:0.7rem;color:rgba(255,255,255,0.35);margin-bottom:6px;}
.q-progress-txt{font-family:'Nunito',sans-serif;font-weight:700;font-size:0.68rem;color:rgba(255,255,255,0.3);margin-bottom:4px;}
.q-bar{height:5px;background:rgba(255,255,255,0.08);border-radius:4px;overflow:hidden;}
.q-fill{height:100%;border-radius:4px;}
.q-fill.green{background:linear-gradient(90deg,#00E676,#00B050);}
.q-fill.gold {background:linear-gradient(90deg,#FFD700,#FFA000);}

.q-right{display:flex;flex-direction:column;align-items:flex-end;gap:6px;flex-shrink:0;}
.q-reward{font-size:0.85rem;color:#FFD700;text-align:right;line-height:1.6;}

.q-btn{font-family:'Fredoka One',cursive;font-size:0.72rem;padding:5px 14px;border-radius:50px;border:none;cursor:pointer;letter-spacing:0.5px;transition:all 0.2s;}
.q-btn.claim     {background:linear-gradient(135deg,#FFD700,#FFA000);color:#1a0a00;}
.q-btn.claim:hover{transform:scale(1.08);box-shadow:0 0 14px rgba(255,215,0,0.4);}
.q-btn.go        {background:linear-gradient(135deg,#7B2FBE,#4527A0);color:#FFD700;}
.q-btn.go:hover  {transform:scale(1.08);box-shadow:0 0 14px rgba(123,47,190,0.4);}
.q-btn.done-btn  {background:rgba(0,230,118,0.12);color:rgba(0,230,118,0.5);border:1px solid rgba(0,230,118,0.2);cursor:default;}

/* Toast */
#toast{position:fixed;bottom:28px;left:50%;transform:translateX(-50%) translateY(80px);background:#1a1d27;border:1px solid #2e3350;border-radius:12px;padding:12px 24px;font-size:14px;font-weight:600;opacity:0;transition:all .3s cubic-bezier(.34,1.56,.64,1);z-index:9999;}
#toast.show{transform:translateX(-50%) translateY(0);opacity:1;}
</style>

<div id="qroot">
  <h1 class="q-title">⚔️ Quest</h1>

  <div class="card">
    <div class="card-title">Daftar Quest</div>

    @foreach($quests as $quest)
    @php
        $userQuest  = $progress[$quest->id] ?? null;
        $status     = $userQuest->status     ?? 'pending';
        $isClaimed  = $userQuest->is_claimed ?? false;
        $progNow    = $userQuest->progress   ?? 0;
        $target     = $quest->target ?? 1;
        $pct        = $target > 0 ? min(100, round($progNow / $target * 100)) : 0;

        // selesai & sudah claimed
        $isDone = $status === 'selesai' && $isClaimed;
        // selesai tapi belum claimed → bisa klaim reward
        $readyClaim  = $status === 'selesai' && !$isClaimed;
        // masih jalan
        $isActive    = $status === 'pending';

        $rowClass    = $isDone ? 'done' : ($readyClaim ? 'ready-claim' : 'active-quest');
        $nameClass   = $isDone ? 'muted' : ($readyClaim ? 'gold' : 'green');
        $fillClass   = $readyClaim ? 'gold' : 'green';
    @endphp

    <div class="q-row {{ $rowClass }}" id="qrow-{{ $quest->id }}">
        <div class="q-icon">{{ $isDone ? '✅' : ($readyClaim ? '🏆' : '🎯') }}</div>

        <div class="q-body">
            <div class="q-name {{ $nameClass }}">{{ $quest->judul_quest }}</div>
            <div class="q-sub">{{ $quest->deskripsi }}</div>

            @if(!$isDone)
            <div class="q-progress-txt">
                {{ $progNow }} / {{ $target }}
            </div>
            <div class="q-bar">
                <div class="q-fill {{ $fillClass }}" style="width:{{ $pct }}%"></div>
            </div>
            @endif
        </div>

        <div class="q-right">
            <div class="q-reward">
                ⭐ {{ $quest->xp }} XP<br>
                🧩 {{ $quest->koin_reward ?? 0 }} Fragment
            </div>

            @if($isDone)
                {{-- sudah klaim, selesai --}}
                <button class="q-btn done-btn">✔ Selesai</button>

            @elseif($readyClaim)
                {{-- quest selesai, reward belum diambil --}}
                <button class="q-btn claim" onclick="claimReward({{ $quest->id }}, this)">
                    🎁 Klaim!
                </button>

            @else
                {{-- masih dalam progress --}}
                <button class="q-btn go" disabled style="cursor:default;opacity:0.6">
                    {{ $pct }}%
                </button>
            @endif
        </div>
    </div>
    @endforeach

  </div>
</div>

<div id="toast"></div>

<script>
function claimReward(questId, btn) {
    btn.disabled = true;
    btn.textContent = '⏳';

    fetch(`/Siswa/quest/${questId}/claim`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
        }
    })
    .then(async r => {
        const d = await r.json();

        if (!d.success) {
            showToast('❌ ' + (d.message ?? 'Gagal klaim'), '#ff6b6b');
            btn.disabled = false;
            btn.textContent = '🎁 Klaim!';
            return;
        }

        showToast(`🎉 +${d.reward_xp} XP & 🧩 +${d.reward_koin} Fragment`, '#FFD700');

        const row = document.getElementById(`qrow-${questId}`);
        row.className = 'q-row done';

        row.querySelector('.q-icon').textContent = '✅';
        row.querySelector('.q-name').className = 'q-name muted';

        const bar = row.querySelector('.q-bar');
        const pTxt = row.querySelector('.q-progress-txt');
        if (bar) bar.remove();
        if (pTxt) pTxt.remove();

        const row = document.getElementById(`qrow-${questId}`);
        row.classList.remove('ready-claim');
        row.classList.add('done');

        const btnNew = row.querySelector('.q-btn');
        btnNew.className = 'q-btn done-btn';
        btnNew.textContent = '✔ Selesai';
        btnNew.disabled = true;
    })
    .catch(() => {
        showToast('❌ Error server', '#ff6b6b');
        btn.disabled = false;
        btn.textContent = '🎁 Klaim!';
    });
}

function showToast(msg, color = '#00E676') {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.style.color = color;
    t.style.borderColor = color;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3000);
}
</script>
@endsection