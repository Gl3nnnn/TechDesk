<?php
require_once 'config.php';
require_once 'session.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }
logout();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="2.5; url=index.php">
    <title>Logging out…</title>
    <style>
        html,body{height:100%;margin:0;overflow:hidden;font-family:Poppins,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;background:radial-gradient(1200px 800px at 70% -20%, rgba(255,255,255,0.25), rgba(255,255,255,0) 60%), linear-gradient(180deg,#022b5c 0%,#034e8a 50%,#0566ad 100%);display:flex;align-items:center;justify-content:center;color:#eaf6ff}
        .scene{position:relative;width:400px;height:400px;perspective:1000px}
        .ring{position:absolute;inset:0;border-radius:50%;box-shadow:inset 0 0 0 4px rgba(255,255,255,.4), inset 0 0 60px rgba(0,150,255,.3), 0 0 40px rgba(255,255,255,.2);animation:spin 2.5s linear infinite}
        .ring:nth-child(1){transform:rotateX(0deg);animation-duration:3s;opacity:1}
        .ring:nth-child(2){transform:rotateX(70deg);animation-duration:4.5s;opacity:.85;box-shadow:inset 0 0 0 3px rgba(255,255,255,.3), inset 0 0 50px rgba(0,180,255,.25), 0 0 35px rgba(255,255,255,.15)}
        .ring:nth-child(3){transform:rotateY(70deg);animation-duration:6s;opacity:.7;box-shadow:inset 0 0 0 2px rgba(255,255,255,.25), inset 0 0 40px rgba(100,200,255,.2), 0 0 30px rgba(255,255,255,.1)}
        @keyframes spin{to{transform:rotateZ(360deg)}}
        .splash{position:absolute;bottom:-40px;left:50%;transform:translateX(-50%);width:160%;height:200px;background-repeat:repeat-x;background-size:1200px 200px;animation:drift 15s linear infinite;opacity:.6;filter:blur(1px)}
        @keyframes drift{to{background-position-x:-1200px}}
        .splash{background-image:url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 200"><path fill="%23047cc0" d="M0 100c80 0 180-40 300-40s220 40 340 40 200-40 320-40 160 40 240 40v100H0z"/></svg>')}
        .bubbles{position:absolute;inset:0;pointer-events:none}
        .bubble{position:absolute;bottom:-30px;width:20px;height:20px;background:rgba(255,255,255,.4);border-radius:50%;filter:blur(2px);animation:rise 12s linear infinite}
        @keyframes rise{to{transform:translateY(-120vh) scale(1.5);opacity:0}}
        .text{position:absolute;bottom:60px;left:50%;transform:translateX(-50%);letter-spacing:1px;font-weight:700;text-shadow:0 4px 16px rgba(0,0,0,.5), 0 0 20px rgba(255,255,255,.4);font-size:18px;animation:glow 2s ease-in-out infinite alternate}
        @keyframes glow{from{text-shadow:0 4px 16px rgba(0,0,0,.5), 0 0 20px rgba(255,255,255,.4);}to{text-shadow:0 4px 20px rgba(0,0,0,.6), 0 0 30px rgba(255,255,255,.6);}}
        .icon{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%) scale(1);font-size:80px;animation:float 3s ease-in-out infinite;filter:drop-shadow(0 8px 24px rgba(0,0,0,.4))}
        @keyframes float{0%,100%{transform:translate(-50%,-50%) translateY(0) scale(1);}50%{transform:translate(-50%,-50%) translateY(-20px) scale(1.1);}}
        .particles{position:absolute;inset:0;pointer-events:none}
        .particle{position:absolute;width:4px;height:4px;background:rgba(255,255,255,.7);border-radius:50%;animation:particle-float 8s linear infinite}
        @keyframes particle-float{0%{transform:translateY(0) rotate(0deg);opacity:1}100%{transform:translateY(-400px) rotate(360deg);opacity:0}}
    </style>
</head>
<body>
    <div class="scene">
        <div class="ring"></div>
        <div class="ring"></div>
        <div class="ring"></div>
        <div class="icon">🚢</div>
        <div class="bubbles" id="bubbles"></div>
        <div class="particles" id="particles"></div>
        <div class="splash"></div>
        <div class="text">Signing you out…</div>
    </div>
    <script>
        const bubblesContainer = document.getElementById('bubbles');
        for (let i = 0; i < 35; i++) {
            const b = document.createElement('div'); b.className = 'bubble';
            const size = 8 + Math.random() * 18; b.style.width = b.style.height = size + 'px';
            b.style.left = Math.random() * 100 + '%';
            b.style.animationDuration = 10 + Math.random() * 10 + 's';
            b.style.animationDelay = Math.random() * 5 + 's';
            b.style.opacity = .2 + Math.random() * .4;
            bubblesContainer.appendChild(b);
        }
        const particlesContainer = document.getElementById('particles');
        for (let i = 0; i < 20; i++) {
            const p = document.createElement('div'); p.className = 'particle';
            p.style.left = Math.random() * 100 + '%';
            p.style.top = 60 + Math.random() * 30 + '%';
            p.style.animationDuration = 6 + Math.random() * 6 + 's';
            p.style.animationDelay = Math.random() * 4 + 's';
            p.style.width = p.style.height = 3 + Math.random() * 5 + 'px';
            particlesContainer.appendChild(p);
        }
    </script>
</body>
</html>
