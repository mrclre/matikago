<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MatikaGo</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@600;700;800&display=swap');

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:#060B1A;
            overflow:hidden;
            font-family:'Fredoka One',cursive;
            color:white;
            transition:1s;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .opening{
            width:100%;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            position:relative;
            overflow:hidden;
            padding:20px;
        }

        .opening::before{
            content:'';
            position:absolute;
            width:700px;
            height:700px;
            background:radial-gradient(circle, rgba(123,47,190,0.3), transparent 70%);
            animation:pulse 5s infinite;
        }

        .stars{
            position:absolute;
            inset:0;
        }

        .star{
            position:absolute;
            width:3px;
            height:3px;
            background:white;
            border-radius:50%;
            opacity:0.5;
            animation:blink 2s infinite alternate;
        }

        .story-container{
            position:relative;
            z-index:2;
            text-align:center;
            width:100%;
            height:100vh;
        }

    .line{
        opacity:0;
        position:absolute;

        top:50%;
        left:50%;

        transform:
            translate(-50%, -50%)
            translateY(20px);

        transition:
            opacity 1.8s ease,
            transform 1.8s ease;

        width:min(900px,90%);

        text-align:center;

        font-size:2rem;
        line-height:1.7;

        text-shadow:
            0 0 20px rgba(255,255,255,0.15);
    }

        .line.show{
            opacity:1;

            transform:
                translate(-50%, -50%)
                translateY(0);
        }

        .solver{
            font-size:3.5rem;
            color:#FFD700;
            text-shadow:
                0 0 25px rgba(255,215,0,0.7),
                0 4px 0 #7a5200;
        }

        .final-screen{
            position:absolute;

            top:50%;
            left:50%;

            transform:translate(-50%, -50%);

            text-align:center;

            opacity:0;
            pointer-events:none;

            transition:1s;

            z-index:5;

            width:min(800px,90%);
        }

        .final-screen.show{
            opacity:1;
            pointer-events:auto;
        }
        .final-title{
            font-size:3rem;
            line-height:1.5;

            color:#fff;

            margin-bottom:35px;

            text-shadow:
                0 0 30px rgba(255,255,255,0.25);
        }

        .start-btn{
            border:none;
            padding:16px 34px;
            border-radius:999px;
            background:linear-gradient(135deg,#7B2FBE,#4527A0);
            color:#FFD700;
            font-family:'Fredoka One',cursive;
            font-size:1rem;
            cursor:pointer;
            transition:0.3s;
            box-shadow:0 0 20px rgba(123,47,190,0.5);
        }

        .start-btn:hover{
            transform:scale(1.08);
        }

        @keyframes pulse{
            0%{transform:scale(1)}
            50%{transform:scale(1.08)}
            100%{transform:scale(1)}
        }

        @keyframes blink{
            from{opacity:0.2}
            to{opacity:1}
        }
    </style>
</head>
<body>
<audio id="bgm" autoplay loop>
    <source src="{{ asset('audio/opening-music.mp3') }}" type="audio/mpeg">
</audio>
<div class="opening">

    <div class="stars">
        @for($i=0; $i<70; $i++)
            <div class="star"
                style="
                    top: {{ rand(0,100) }}%;
                    left: {{ rand(0,100) }}%;
                    animation-delay: {{ rand(0,5) }}s;
                ">
            </div>
        @endfor
    </div>

    <div class="story-container">

        <div class="line">Dunia Matika sedang kacau…</div>

        <div class="line">angka-angka kehilangan keseimbangannya.</div>

        <div class="line">
            Banyak wilayah runtuh karena logika matematika mulai menghilang dari dunia.
        </div>

        <div class="line solver">Kamu adalah The Solver</div>

        <div class="line">
            satu-satunya penjelajah yang mampu mengembalikan keseimbangan angka dan memulihkan kekuatan MatikaGo.
        </div>

        <div class="line">
            Pecahkan tantangan, kumpulkan fragmen pengetahuan, dan selamatkan dunia matematika sebelum semuanya lenyap.
        </div>

    </div>

    <div class="final-screen" id="finalScreen">
        <div class="final-title">
            Apakah kamu siap menyelamatkan dunia MatikaGo?
        </div>

        <button class="start-btn" onclick="startAdventure()">
            Saya Siap
        </button>
    </div>

</div>

<script>
    const bgm = document.getElementById('bgm');

    document.addEventListener('click', () => {
        bgm.play();
    }, { once:true });

    const lines = document.querySelectorAll('.line');
    const finalScreen = document.getElementById('finalScreen');

    const durations = [
        3000,
        3000,
        4000,
        3000,
        5000,
        4000
    ];

    let current = 0;

    function showNextLine(){

        if(current > 0){
            lines[current - 1].classList.remove('show');
        }

        if(current >= lines.length){
            setTimeout(() => {
                finalScreen.classList.add('show');
            }, 500);

            return;
        }

        setTimeout(() => {
            lines[current].classList.add('show');

            setTimeout(() => {
                current++;
                showNextLine();
            }, durations[current]);

        }, 500);
    }
    setTimeout(() => {
        showNextLine();
    }, 2000);

    function startAdventure(){

        document.body.style.opacity = '0';

        let volume = bgm.volume;

        const fadeAudio = setInterval(() => {

            if(volume > 0.05){

                volume -= 0.05;
                bgm.volume = volume;

            }else{

                bgm.pause();
                clearInterval(fadeAudio);

            }

        }, 80);

        setTimeout(() => {
            window.location.href = '/auth/login';
        }, 1500);
    }
</script>

</body>
</html>