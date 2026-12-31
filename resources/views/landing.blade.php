<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Universitas Nurul Huda — Event & Berita Kampus</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --plum: #0f3d2e;
            --green: #1faa59;
            --green-deep: #0f7a3d;
            --blush: #f0faf4;
            --rose: #d3f0de;
            --peach: #f2c14e;
            --lilac: #7fd9c9;
            --muted: #4f7a62;
            /* Easing untuk Slow in & Slow out */
            --ease: cubic-bezier(.45, .05, .25, 1);
            /* Easing memantul: Follow through / Squash & stretch */
            --spring: cubic-bezier(.34, 1.56, .64, 1);
            /* Easing dengan ancang-ancang: bergerak mundur sedikit dulu (Anticipation), lalu melompat dan melewati titik akhir */
            --anticip: cubic-bezier(.5, -.55, .3, 1.5);
            --bs-body-font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            --bs-body-color: var(--plum);
            --bs-body-bg: var(--blush);
        }
        html { scroll-behavior: smooth; }
        [hidden] { display: none !important; }
        .no-scroll { overflow: hidden; }
        h1, h2, h3, h4, .brand { font-family: 'Fraunces', serif; letter-spacing: -.01em; }
        .text-muted-plum { color: var(--muted); }

        /* ===== Transisi halaman (View Transition API) ===== */
        @view-transition { navigation: auto; }
        ::view-transition-old(root), ::view-transition-new(root) { animation-duration: .3s; animation-timing-function: var(--ease); }
        /* Slide / push: halaman detail masuk dari kanan, kembali ke kiri (hierarki maju-mundur) */
        html.vt-push::view-transition-old(root), html.vt-push::view-transition-new(root),
        html.vt-back::view-transition-old(root), html.vt-back::view-transition-new(root) { animation-duration: .45s; mix-blend-mode: normal; }
        html.vt-push::view-transition-old(root) { animation-name: slide-out-left; }
        html.vt-push::view-transition-new(root) { animation-name: slide-in-right; }
        html.vt-back::view-transition-old(root) { animation-name: slide-out-right; }
        html.vt-back::view-transition-new(root) { animation-name: slide-in-left; }
        @keyframes slide-out-left { to { transform: translateX(-28%); opacity: 0; } }
        @keyframes slide-in-right { from { transform: translateX(100%); } }
        @keyframes slide-out-right { to { transform: translateX(100%); } }
        @keyframes slide-in-left { from { transform: translateX(-28%); opacity: 0; } }
        /* Shared element: sampul event "terbang" dari daftar ke halaman detail */
        ::view-transition-group(cover) { animation-duration: .5s; animation-timing-function: var(--ease); }

        /* Navbar */
        .navbar { background: rgba(240, 250, 244, .85); backdrop-filter: blur(12px); }
        .brand { font-weight: 800; font-size: 1.25rem; color: var(--plum); display: flex; align-items: center; gap: .6rem; text-decoration: none; }
        .brand .logo { width: 42px; height: 42px; overflow: hidden; border-radius: 12px; background: var(--green); color: #fff; display: grid; place-items: center; font-size: 1.1rem; }
        .brand .logo.has-logo { background: #fff; }
        .brand .logo img { width: 100%; height: 100%; object-fit: contain; }
        .nav-link { font-weight: 500; color: var(--plum); }
        .nav-link:hover { color: var(--green-deep); }

        /* Microinteraction: hamburger berubah jadi X */
        .navbar-toggler i { display: inline-block; transition: transform .35s var(--spring); }
        .navbar-toggler[aria-expanded="true"] i { transform: rotate(90deg); }

        /* Tombol: Squash & stretch + Anticipation */
        .btn-green { background: var(--green); color: #fff; border: 0; border-radius: 999px; padding: .7rem 1.6rem; font-weight: 600; transition: transform .35s var(--spring), box-shadow .25s var(--ease), background-color .2s var(--ease); }
        .btn-green:hover { background: var(--green-deep); color: #fff; transform: translateY(-2px); box-shadow: 0 12px 26px rgba(31, 170, 89, .4); }
        /* Ditekan: tubuh tombol gepeng (squash), dilepas memantul memanjang (stretch) */
        .btn-green:active:not(:disabled) { transform: scale(1.06, .88); transition-duration: .08s; }
        .btn-green:disabled { background: var(--green-deep); color: #fff; opacity: 1; }
        .btn-outline-plum { border: 2px solid var(--plum); color: var(--plum); border-radius: 999px; padding: .65rem 1.6rem; font-weight: 600; transition: transform .35s var(--spring), background-color .2s var(--ease), color .2s var(--ease); }
        .btn-outline-plum:hover { background: var(--plum); color: #fff; }
        .btn-outline-plum:active { transform: scale(1.05, .9); transition-duration: .08s; }

        /* Hero */
        .hero { position: relative; overflow: hidden; padding: 9rem 0 6.5rem; }
        .blob { position: absolute; border-radius: 50%; filter: blur(80px); z-index: 0; }
        .blob.b1 { width: 460px; height: 460px; background: var(--green); top: -140px; right: -120px; opacity: .35; animation: arc 16s var(--ease) infinite alternate; }
        .blob.b2 { width: 340px; height: 340px; background: var(--peach); bottom: -100px; left: -90px; opacity: .5; animation: arc 13s var(--ease) infinite alternate-reverse; }
        .blob.b3 { width: 240px; height: 240px; background: var(--lilac); top: 35%; left: 42%; opacity: .35; animation: arc 18s var(--ease) infinite alternate; }
        /* Arc: blob bergerak melengkung (naik lalu turun), bukan garis lurus */
        @keyframes arc {
            0%   { transform: translate(0, 0); }
            50%  { transform: translate(60px, -45px); }
            100% { transform: translate(120px, 0); }
        }
        #sparks { position: absolute; inset: 0; width: 100%; height: 100%; z-index: 0; pointer-events: none; }
        .hero .container { position: relative; z-index: 1; }
        .hero h1 { font-size: clamp(2.6rem, 6.3vw, 5rem); font-weight: 800; line-height: 1.02; }
        .hero h1 em { color: var(--green-deep); font-style: italic; }
        .pill { display: inline-flex; align-items: center; gap: .5rem; background: #fff; border: 1px solid var(--rose); border-radius: 999px; padding: .4rem 1rem; font-size: .9rem; font-weight: 500; }
        .pill .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--green); box-shadow: 0 0 0 4px rgba(31, 170, 89, .25); animation: pulse 1.8s var(--ease) infinite; }
        @keyframes pulse { 50% { box-shadow: 0 0 0 8px rgba(31, 170, 89, 0); } }

        .countdown-card { position: relative; background: var(--plum); color: #fff; border-radius: 30px; padding: 2rem; transform: rotate(2deg); box-shadow: 0 30px 60px rgba(15, 61, 46, .3); }
        .countdown-card .tag { background: var(--green); border-radius: 999px; padding: .25rem .85rem; font-size: .8rem; font-weight: 600; }
        .cd-box { background: rgba(255, 255, 255, .09); border-radius: 16px; padding: .8rem .3rem; text-align: center; }
        .cd-box b { display: block; font-family: 'Fraunces', serif; font-size: 2rem; line-height: 1; }
        .cd-box small { color: #cdeedb; font-size: .75rem; }
        /* Angka detik berdenyut tiap berganti (secondary action) */
        .cd-box b.tick { animation: tickpop .35s var(--spring); }
        @keyframes tickpop { 0% { transform: scale(1.18, .86); } 100% { transform: scale(1); } }

        /* ===== Maskot "Huda" (Appeal) ===== */
        .mascot { cursor: pointer; user-select: none; -webkit-tap-highlight-color: transparent; }
        .mascot-svg { width: 100%; height: auto; overflow: visible; display: block; }
        .hero-mascot { position: absolute; top: -96px; right: 22px; width: 108px; z-index: 3; }
        /* Squash & stretch terus-menerus: napas maskot */
        .m-body { transform-box: view-box; transform-origin: 80px 180px; animation: mbounce 2.4s var(--ease) infinite; }
        @keyframes mbounce { 0%, 100% { transform: scale(1.05, .95); } 50% { transform: scale(.96, 1.05) translateY(-5px); } }
        .m-arm { transform-box: view-box; transform-origin: 136px 92px; animation: mwave 1.6s var(--ease) infinite; }
        @keyframes mwave { 0%, 100% { transform: rotate(-6deg); } 50% { transform: rotate(30deg); } }
        .m-sad .m-arm { animation: none; }
        .m-eyes { transform-box: view-box; transform-origin: 80px 104px; animation: mblink 4.5s infinite; }
        @keyframes mblink { 0%, 92%, 100% { transform: scaleY(1); } 95% { transform: scaleY(.1); } }
        .m-shadow { transform-box: view-box; transform-origin: 80px 180px; animation: mshadow 2.4s var(--ease) infinite; }
        @keyframes mshadow { 0%, 100% { transform: scale(1.05); } 50% { transform: scale(.85); opacity: .1; } }
        .pupil { transition: transform .08s linear; }
        /* Klik maskot: ancang-ancang (jongkok), lompat melengkung, mendarat gepeng */
        .mascot.jump { animation: mjump .95s var(--ease); }
        @keyframes mjump {
            0%   { transform: translateY(0) scale(1); }
            16%  { transform: translateY(8px) scale(1.14, .82); }
            46%  { transform: translateY(-52px) scale(.9, 1.14); }
            76%  { transform: translateY(0) scale(1.12, .86); }
            90%  { transform: translateY(0) scale(.97, 1.03); }
            100% { transform: translateY(0) scale(1); }
        }
        .bubble { position: relative; background: #fff; border: 2px solid var(--rose); border-radius: 22px; padding: 1rem 1.3rem; max-width: 26rem; text-align: left; box-shadow: 0 8px 24px rgba(31, 170, 89, .1); }
        .bubble::before { content: ""; position: absolute; left: -12px; top: 50%; width: 20px; height: 20px; background: #fff; border-left: 2px solid var(--rose); border-bottom: 2px solid var(--rose); transform: translateY(-50%) rotate(45deg); }
        .empty { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 2rem 1rem; }
        .empty .mascot { width: 130px; }

        /* Stats */
        .stats { background: #fff; border-radius: 28px; box-shadow: 0 12px 40px rgba(31, 170, 89, .12); margin-top: -3rem; position: relative; z-index: 2; }
        .stats h3 { font-size: 2.3rem; font-weight: 800; color: var(--green-deep); margin: 0; }

        section { padding: 5rem 0; }
        .section-title { font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; }

        /* Filter */
        .filter-btn { border: 0; background: #fff; border-radius: 999px; padding: .5rem 1.2rem; font-weight: 500; color: var(--plum); transition: transform .35s var(--spring), background-color .2s var(--ease), color .2s var(--ease); }
        .filter-btn.active, .filter-btn:hover { background: var(--green); color: #fff; }
        .filter-btn:active { transform: scale(1.07, .88); transition-duration: .08s; }

        /* Microinteraction: switch on/off berubah warna */
        .switch-wrap { display: inline-flex; align-items: center; gap: .6rem; cursor: pointer; font-weight: 500; user-select: none; }
        .switch-wrap input { position: absolute; opacity: 0; width: 0; height: 0; }
        .switch-track { position: relative; width: 50px; height: 28px; border-radius: 999px; background: #bcd9c8; transition: background-color .3s var(--ease); flex: 0 0 auto; }
        .switch-track::after { content: ""; position: absolute; top: 3px; left: 3px; width: 22px; height: 22px; border-radius: 50%; background: #fff; box-shadow: 0 2px 6px rgba(15, 61, 46, .3); transition: transform .35s var(--spring), width .15s var(--ease); }
        .switch-wrap input:checked + .switch-track { background: var(--green); }
        .switch-wrap input:checked + .switch-track::after { transform: translateX(22px); }
        .switch-wrap input:active + .switch-track::after { width: 30px; }
        .switch-wrap input:checked:active + .switch-track::after { transform: translateX(14px); }
        .switch-wrap input:focus-visible + .switch-track { outline: 3px solid var(--peach); outline-offset: 2px; }

        /* Event */
        .event-card { background: #fff; border: 0; border-radius: 24px; overflow: hidden; height: 100%; transition: transform .5s var(--anticip), box-shadow .3s var(--ease); }
        .event-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(31, 170, 89, .18); }
        /* Anticipation: ditekan sedikit sebelum dibuka */
        .event-card:active { transform: translateY(0) scale(.98); transition-duration: .1s; }
        .event-cover { position: relative; height: 170px; display: flex; align-items: flex-end; justify-content: space-between; padding: 1.1rem; color: #fff; cursor: pointer; }
        .event-card h4 { cursor: pointer; }
        .event-card h4:hover { color: var(--green-deep); }
        .event-cover > i { font-size: 3.6rem; opacity: .9; transition: transform .6s var(--spring) .12s; text-shadow: 0 2px 12px rgba(0, 0, 0, .3); }
        /* Follow through & overlapping action: ikon menyusul bergoyang SETELAH kartu naik (delay .12s) */
        .event-card:hover .event-cover > i { transform: rotate(-12deg) scale(1.12); }
        .c1 { background: linear-gradient(135deg, #1faa59, #6fd39a); }
        .c2 { background: linear-gradient(135deg, #0f3d2e, #2a7a55); }
        .c3 { background: linear-gradient(135deg, #e8a317, #f2c14e); }
        .c4 { background: linear-gradient(135deg, #2bb5a0, #7fd9c9); }
        .c5 { background: linear-gradient(135deg, #0f7a3d, #1faa59); }
        .c6 { background: linear-gradient(135deg, #b7e4c7, #d3f0de); color: var(--plum); }
        .date-chip { background: #fff; color: var(--plum); border-radius: 14px; padding: .35rem .8rem; text-align: center; line-height: 1.1; }
        .date-chip b { display: block; font-family: 'Fraunces', serif; font-size: 1.4rem; }
        .date-chip small { font-size: .72rem; font-weight: 600; }
        .meta { font-size: .88rem; color: var(--muted); }
        .badge-cat { background: var(--rose); color: var(--green-deep); font-weight: 600; border-radius: 999px; padding: .35rem .8rem; font-size: .8rem; }

        /* Microinteraction: tombol simpan (like) yang memantul */
        .like { position: absolute; top: .8rem; right: .8rem; width: 38px; height: 38px; border: 0; border-radius: 50%; background: rgba(255, 255, 255, .92); color: var(--plum); display: grid; place-items: center; font-size: 1.1rem; transition: transform .3s var(--spring); z-index: 3; }
        .like:hover { transform: scale(1.12); }
        .like.on { color: var(--green-deep); }
        .like.pop i { animation: heartpop .55s var(--spring); }
        @keyframes heartpop {
            0%   { transform: scale(1); }
            20%  { transform: scale(.7); }          /* anticipation: mengecil dulu */
            45%  { transform: scale(1.45, .72); }   /* squash */
            70%  { transform: scale(.85, 1.28); }   /* stretch */
            100% { transform: scale(1); }
        }
        .map-link { font-weight: 600; font-size: .85rem; color: var(--green-deep); text-decoration: none; margin-left: .35rem; white-space: nowrap; }
        .map-link:hover { text-decoration: underline; }

        /* Berita */
        .news-wrap { background: #fff; border-radius: 40px; padding: 3rem; box-shadow: 0 12px 40px rgba(31, 170, 89, .1); }
        .news-feature { border-radius: 28px; min-height: 100%; padding: 2rem; color: #fff; display: flex; flex-direction: column; justify-content: flex-end; position: relative; overflow: hidden; background: linear-gradient(150deg, #1faa59 0%, #0f7a3d 55%, #0f3d2e 140%); }
        .news-feature .big-icon { position: absolute; right: -10px; top: -10px; font-size: 9rem; opacity: .18; }
        .news-feature h3 { font-size: 1.8rem; font-weight: 800; }
        .news-feature .badge-cat { background: #fff; align-self: flex-start; }
        .news-item { display: flex; gap: 1rem; padding: 1.1rem 0; border-bottom: 1px solid var(--rose); }
        .news-item:last-child { border-bottom: 0; }
        .news-thumb { flex: 0 0 74px; height: 74px; border-radius: 20px; display: grid; place-items: center; font-size: 1.8rem; color: #fff; }
        .news-item h4 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.02rem; font-weight: 600; margin: .4rem 0 .3rem; line-height: 1.35; }
        .news-item a { color: inherit; text-decoration: none; }
        .news-item a:hover { color: var(--green-deep); }

        .news-wrap .filter-btn { border: 1.5px solid var(--rose); }
        .news-wrap .filter-btn.active { border-color: var(--green); }
        .refresh-btn { border: 1.5px solid var(--green); background: #fff; color: var(--green-deep); border-radius: 999px; padding: .5rem 1.1rem; font-weight: 600; transition: transform .35s var(--spring), background-color .2s var(--ease); }
        .refresh-btn:hover { background: var(--rose); }
        .refresh-btn:active { transform: scale(1.06, .88); transition-duration: .08s; }
        .refresh-btn i { display: inline-block; }
        .refresh-btn.busy i { animation: spin .8s linear infinite; }
        .cat-tile { width: 100%; border: 0; border-radius: 22px; padding: 1.1rem 1.2rem; text-align: left; color: #fff; display: flex; align-items: center; gap: .9rem; transition: transform .35s var(--spring), box-shadow .25s var(--ease); }
        .cat-tile:hover { transform: translateY(-4px); box-shadow: 0 14px 28px rgba(31, 170, 89, .25); }
        .cat-tile:active { transform: scale(.97); transition-duration: .1s; }
        .cat-tile i { font-size: 1.7rem; }
        .cat-tile b { display: block; font-family: 'Fraunces', serif; font-size: 1.1rem; }
        .cat-tile small { opacity: .9; }

        /* Lokasi / peta */
        .map-card { background: #fff; border-radius: 32px; padding: 1rem; box-shadow: 0 12px 40px rgba(31, 170, 89, .12); }
        .map-frame { border: 0; width: 100%; height: 100%; min-height: 340px; border-radius: 22px; }
        .map-info { padding: 1.5rem; }
        .pin { width: 56px; height: 56px; border-radius: 18px; background: var(--green); color: #fff; display: grid; place-items: center; font-size: 1.5rem; }
        .map-placeholder { background: linear-gradient(135deg, var(--rose), #f7fcf9); }

        /* Steps */
        .step-icon { width: 64px; height: 64px; border-radius: 22px; display: grid; place-items: center; font-size: 1.6rem; color: #fff; }

        /* Progress bar (proses lebih dari 10 detik): persentase + estimasi waktu */
        .dl-box { max-width: 30rem; margin: 0 auto; }
        .progress-track { height: 14px; border-radius: 999px; background: var(--rose); overflow: hidden; }
        .progress-fill { height: 100%; width: 0; border-radius: 999px; background: linear-gradient(90deg, var(--green), #6fd39a); }

        /* CTA */
        .cta { background: var(--plum); color: #fff; border-radius: 36px; position: relative; overflow: hidden; }
        .cta::after { content: ""; position: absolute; width: 360px; height: 360px; border-radius: 50%; background: var(--green); filter: blur(80px); opacity: .55; right: -90px; top: -110px; }
        .cta > * { position: relative; z-index: 1; }
        .cta .form-control { border-radius: 999px; padding: .8rem 1.3rem; border: 0; }
        #subBtn { min-width: 160px; }
        #formMsg { color: #d3f0de; min-height: 1.4em; }

        /* Exaggeration: form bergetar keras saat email salah */
        .shake { animation: shake .55s var(--ease); }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            15% { transform: translateX(-12px); }
            30% { transform: translateX(11px); }
            45% { transform: translateX(-9px); }
            60% { transform: translateX(7px); }
            75% { transform: translateX(-4px); }
            90% { transform: translateX(2px); }
        }
        .check-pop { display: inline-block; animation: heartpop .55s var(--spring); }

        footer { padding: 2.5rem 0; color: var(--muted); font-size: .92rem; }

        /* ===== Animasi loading: skeleton screen dengan efek shimmer ===== */
        .is-loading .event-card, .is-loading .news-item { position: relative; pointer-events: none; }
        .is-loading .event-card > *, .is-loading .news-item > * { visibility: hidden; }
        .is-loading .event-card::after, .is-loading .news-item::after {
            content: ""; position: absolute; inset: 0; border-radius: inherit;
            background: linear-gradient(100deg, #dcefe3 30%, #f7fcf9 50%, #dcefe3 70%);
            background-size: 200% 100%; animation: shimmer 1.2s linear infinite;
        }
        .is-loading .news-item::after { inset: .9rem 0; border-radius: 16px; }
        @keyframes shimmer { from { background-position: 200% 0; } to { background-position: -200% 0; } }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Pull-to-refresh: ikon berputar mengikuti tarikan */
        #ptr { position: fixed; top: 0; left: 50%; width: 46px; height: 46px; border-radius: 50%; background: #fff; color: var(--green-deep); display: grid; place-items: center; font-size: 1.35rem; box-shadow: 0 8px 24px rgba(15, 61, 46, .25); z-index: 1600; transform: translate(-50%, -70px); transition: transform .35s var(--spring); pointer-events: none; }
        #ptr.dragging { transition: none; }
        #ptr i { display: block; }
        #ptr.spin i { animation: spin .8s linear infinite; }

        /* Transisi konten */
        .fade-in { animation: fadein .4s var(--ease) both; }
        @keyframes fadein { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
        .reveal { opacity: 0; transform: translateY(28px); transition: opacity .6s var(--ease), transform .6s var(--ease); }
        .reveal.in { opacity: 1; transform: none; }

        /* ===== Halaman detail event (slide / push + shared element) ===== */
        .detail { position: fixed; inset: 0; z-index: 1500; background: var(--blush); overflow-y: auto; padding: 1.5rem 0 3rem; }
        .detail.slide-in { animation: slide-in-right .45s var(--ease); }
        .detail-cover { position: relative; height: 340px; border-radius: 32px; display: flex; align-items: flex-end; justify-content: space-between; padding: 1.5rem; color: #fff; box-shadow: 0 20px 50px rgba(31, 170, 89, .2); }
        .detail-cover > i { font-size: 6rem; opacity: .9; text-shadow: 0 2px 12px rgba(0, 0, 0, .3); }

        a:focus-visible, button:focus-visible, input:focus-visible { outline: 3px solid var(--peach); outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } html { scroll-behavior: auto; } }
        @media (max-width: 991px) { .hero { padding-top: 7rem; } .countdown-card { transform: none; margin-top: 5rem; } .news-wrap { padding: 1.5rem; border-radius: 28px; } .news-feature { min-height: 260px; } .detail-cover { height: 240px; } }
    </style>
</head>
<body>

    <!-- Indikator pull-to-refresh -->
    <div id="ptr" aria-hidden="true"><i class="bi bi-arrow-clockwise"></i></div>

    <!-- NAVBAR -->
    <nav class="navbar fixed-top py-3">
        <div class="container">
            <a class="navbar-brand brand" href="#">
                <span class="logo"><img src="logo-unuha.png" alt="Logo Universitas Nurul Huda" onload="this.parentNode.classList.add('has-logo')" onerror="this.outerHTML='<i class=&quot;bi bi-mortarboard-fill&quot;></i>'"></span>
                <span>Universitas Nurul Huda</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Buka menu" aria-expanded="false">
                <i class="bi bi-list fs-2"></i>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav mx-auto gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="#event">Event</a></li>
                    <li class="nav-item"><a class="nav-link" href="#berita">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="#cara">Cara Daftar</a></li>
                    <li class="nav-item"><a class="nav-link" href="#lokasi">Lokasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>
                <a href="#event" class="btn btn-green">Lihat Event</a>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <header class="hero" id="hero">
        <div class="blob b1"></div><div class="blob b2"></div><div class="blob b3"></div>
        <canvas id="sparks" aria-hidden="true"></canvas>
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="pill mb-4"><span class="dot"></span> Pendaftaran event Desember 2026 dibuka</span>
                    <h1 class="mb-4">Semua kabar dan <em>event</em> Nurul Huda, di satu tempat.</h1>
                    <p class="fs-5 text-muted-plum mb-4" style="max-width: 34rem;">
                        Ikuti seminar, lomba, dan workshop kampus, lalu baca berita terbaru seputar Universitas Nurul Huda. Daftar dalam semenit dan dapatkan sertifikat.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#event" class="btn btn-green btn-lg">Cari event</a>
                        <a href="#berita" class="btn btn-outline-plum btn-lg">Baca berita</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="countdown-card">
                        <div class="mascot hero-mascot" data-mascot title="Klik aku!"></div>
                        <span class="tag">Event terdekat</span>
                        <h3 class="mt-3 mb-1 fs-2">Seminar Nasional Nurul Huda 2026</h3>
                        <p class="mb-4" style="color:#cdeedb;"><i class="bi bi-geo-alt me-1"></i> Aula Utama &middot; 12 Des 2026</p>
                        <div class="row g-2 mb-4">
                            <div class="col-3"><div class="cd-box"><b id="cd-d">00</b><small>Hari</small></div></div>
                            <div class="col-3"><div class="cd-box"><b id="cd-h">00</b><small>Jam</small></div></div>
                            <div class="col-3"><div class="cd-box"><b id="cd-m">00</b><small>Menit</small></div></div>
                            <div class="col-3"><div class="cd-box"><b id="cd-s">00</b><small>Detik</small></div></div>
                        </div>
                        <a href="#kontak" class="btn btn-light w-100 rounded-pill fw-semibold py-2">Amankan kursi</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- STATS -->
    <div class="container">
        <div class="stats p-4 p-md-5">
            <div class="row text-center g-4">
                <div class="col-6 col-md-3"><h3>50+</h3><span class="text-muted-plum">Event per tahun</span></div>
                <div class="col-6 col-md-3"><h3>5.000+</h3><span class="text-muted-plum">Peserta terdaftar</span></div>
                <div class="col-6 col-md-3"><h3>30</h3><span class="text-muted-plum">Organisasi mahasiswa</span></div>
                <div class="col-6 col-md-3"><h3>100%</h3><span class="text-muted-plum">Bersertifikat</span></div>
            </div>
        </div>
    </div>

    <!-- EVENT -->
    <section id="event">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <h2 class="section-title mb-2">Event yang akan datang</h2>
                    <p class="text-muted-plum mb-0">Pilih kategori, ketuk hati untuk menyimpan, atau klik kartu untuk melihat detail.</p>
                </div>
                <div class="d-flex flex-column align-items-lg-end gap-3">
                    <div class="d-flex flex-wrap gap-2" data-group="event">
                        <button class="filter-btn active" data-filter="all">Semua</button>
                        <button class="filter-btn" data-filter="seminar">Seminar</button>
                        <button class="filter-btn" data-filter="lomba">Lomba</button>
                        <button class="filter-btn" data-filter="workshop">Workshop</button>
                        <button class="filter-btn" data-filter="hiburan">Hiburan</button>
                    </div>
                    <label class="switch-wrap">
                        <input type="checkbox" id="savedOnly" role="switch">
                        <span class="switch-track"></span>
                        <span>Hanya event yang disimpan</span>
                    </label>
                </div>
            </div>

            <div class="row g-4" id="eventList">
                <div class="col-md-6 col-lg-4" data-cat="seminar">
                    <div class="card event-card">
                        <div class="event-cover c1"><div class="date-chip"><b>12</b><small>DES</small></div><i class="bi bi-mic"></i></div>
                        <div class="card-body p-4">
                            <span class="badge-cat">Seminar</span>
                            <h4 class="mt-3 fs-5">Seminar Nasional Nurul Huda 2026</h4>
                            <p class="meta mb-3"><i class="bi bi-geo-alt"></i> Aula Utama &nbsp; <i class="bi bi-clock"></i> 08.00 WIB</p>
                            <a href="#kontak" class="btn btn-green btn-sm w-100">Daftar gratis</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-cat="lomba">
                    <div class="card event-card">
                        <div class="event-cover c2"><div class="date-chip"><b>15</b><small>DES</small></div><i class="bi bi-trophy"></i></div>
                        <div class="card-body p-4">
                            <span class="badge-cat">Lomba</span>
                            <h4 class="mt-3 fs-5">Lomba Karya Tulis Ilmiah Mahasiswa</h4>
                            <p class="meta mb-3"><i class="bi bi-geo-alt"></i> Gedung Rektorat &nbsp; <i class="bi bi-clock"></i> 09.00 WIB</p>
                            <a href="#kontak" class="btn btn-green btn-sm w-100">Daftar tim</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-cat="workshop">
                    <div class="card event-card">
                        <div class="event-cover c3"><div class="date-chip"><b>18</b><small>DES</small></div><i class="bi bi-palette"></i></div>
                        <div class="card-body p-4">
                            <span class="badge-cat">Workshop</span>
                            <h4 class="mt-3 fs-5">Workshop Desain Grafis untuk Pemula</h4>
                            <p class="meta mb-3"><i class="bi bi-geo-alt"></i> Lab Multimedia &nbsp; <i class="bi bi-clock"></i> 13.00 WIB</p>
                            <a href="#kontak" class="btn btn-green btn-sm w-100">Daftar gratis</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-cat="hiburan">
                    <div class="card event-card">
                        <div class="event-cover c4"><div class="date-chip"><b>20</b><small>DES</small></div><i class="bi bi-music-note-beamed"></i></div>
                        <div class="card-body p-4">
                            <span class="badge-cat">Hiburan</span>
                            <h4 class="mt-3 fs-5">Malam Pentas Seni Mahasiswa</h4>
                            <p class="meta mb-3"><i class="bi bi-geo-alt"></i> Lapangan Utama &nbsp; <i class="bi bi-clock"></i> 19.00 WIB</p>
                            <a href="#kontak" class="btn btn-green btn-sm w-100">Ambil tiket</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-cat="seminar">
                    <div class="card event-card">
                        <div class="event-cover c5"><div class="date-chip"><b>22</b><small>DES</small></div><i class="bi bi-rocket-takeoff"></i></div>
                        <div class="card-body p-4">
                            <span class="badge-cat">Seminar</span>
                            <h4 class="mt-3 fs-5">Talkshow Kewirausahaan Muda</h4>
                            <p class="meta mb-3"><i class="bi bi-geo-alt"></i> Auditorium &nbsp; <i class="bi bi-clock"></i> 10.00 WIB</p>
                            <a href="#kontak" class="btn btn-green btn-sm w-100">Daftar gratis</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-cat="lomba">
                    <div class="card event-card">
                        <div class="event-cover c6"><div class="date-chip"><b>27</b><small>DES</small></div><i class="bi bi-camera"></i></div>
                        <div class="card-body p-4">
                            <span class="badge-cat">Lomba</span>
                            <h4 class="mt-3 fs-5">Lomba Fotografi Kampus</h4>
                            <p class="meta mb-3"><i class="bi bi-geo-alt"></i> Seluruh area kampus &nbsp; <i class="bi bi-clock"></i> 07.00 WIB</p>
                            <a href="#kontak" class="btn btn-green btn-sm w-100">Daftar sekarang</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Halaman kosong: maskot sedih (Appeal) -->
            <div id="eventEmpty" class="empty" hidden>
                <div class="mascot m-sad" data-mascot="sad"></div>
                <h4 class="mt-3">Belum ada event yang cocok</h4>
                <p class="text-muted-plum mb-0">Ketuk ikon hati di kartu event untuk menyimpannya, atau matikan saklar di atas.</p>
            </div>
        </div>
    </section>

    <!-- BERITA -->
    <section id="berita" class="pt-0">
        <div class="container">
            <div class="news-wrap">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                    <div>
                        <h2 class="section-title mb-2">Berita kampus</h2>
                        <p class="text-muted-plum mb-0">Kabar terbaru dari Universitas Nurul Huda. Di HP, tarik halaman ke bawah untuk menyegarkan.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <button type="button" id="refreshBtn" class="refresh-btn"><i class="bi bi-arrow-clockwise"></i> Segarkan</button>
                        <div class="d-flex flex-wrap gap-2" data-group="news">
                            <button class="filter-btn active" data-filter="all" style="background: var(--blush);">Semua</button>
                            <button class="filter-btn" data-filter="akademik" style="background: var(--blush);">Akademik</button>
                            <button class="filter-btn" data-filter="prestasi" style="background: var(--blush);">Prestasi</button>
                            <button class="filter-btn" data-filter="kegiatan" style="background: var(--blush);">Kegiatan</button>
                            <button class="filter-btn" data-filter="pengumuman" style="background: var(--blush);">Pengumuman</button>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3"><button type="button" class="cat-tile c2" data-tile="akademik"><i class="bi bi-book"></i><span><b>Akademik</b><small>2 berita</small></span></button></div>
                    <div class="col-6 col-md-3"><button type="button" class="cat-tile c5" data-tile="prestasi"><i class="bi bi-trophy"></i><span><b>Prestasi</b><small>1 berita</small></span></button></div>
                    <div class="col-6 col-md-3"><button type="button" class="cat-tile c3" data-tile="kegiatan"><i class="bi bi-people"></i><span><b>Kegiatan</b><small>2 berita</small></span></button></div>
                    <div class="col-6 col-md-3"><button type="button" class="cat-tile c4" data-tile="pengumuman"><i class="bi bi-megaphone"></i><span><b>Pengumuman</b><small>1 berita</small></span></button></div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-5">
                        <article class="news-feature">
                            <i class="bi bi-award big-icon"></i>
                            <span class="badge-cat mb-3">Prestasi</span>
                            <h3 class="mb-2">Mahasiswa Nurul Huda Raih Juara 1 Lomba Karya Tulis Tingkat Nasional</h3>
                            <p class="mb-3" style="color:#e3f7eb;">Tim mahasiswa berhasil mengharumkan nama kampus setelah menyisihkan puluhan perguruan tinggi lain.</p>
                            <small><i class="bi bi-calendar3 me-1"></i> 28 November 2026</small>
                        </article>
                    </div>
                    <div class="col-lg-7">
                        <div id="newsList">
                            <div class="news-item" data-cat="akademik">
                                <div class="news-thumb c2"><i class="bi bi-book"></i></div>
                                <div>
                                    <span class="badge-cat">Akademik</span>
                                    <h4><a href="#">Jadwal Ujian Akhir Semester Ganjil 2026/2027 Resmi Dirilis</a></h4>
                                    <small class="text-muted-plum"><i class="bi bi-calendar3 me-1"></i> 26 November 2026</small>
                                </div>
                            </div>
                            <div class="news-item" data-cat="kegiatan">
                                <div class="news-thumb c3"><i class="bi bi-people"></i></div>
                                <div>
                                    <span class="badge-cat">Kegiatan</span>
                                    <h4><a href="#">Bakti Sosial Mahasiswa di Desa Binaan Berjalan Meriah</a></h4>
                                    <small class="text-muted-plum"><i class="bi bi-calendar3 me-1"></i> 24 November 2026</small>
                                </div>
                            </div>
                            <div class="news-item" data-cat="pengumuman">
                                <div class="news-thumb c4"><i class="bi bi-megaphone"></i></div>
                                <div>
                                    <span class="badge-cat">Pengumuman</span>
                                    <h4><a href="#">Pendaftaran Beasiswa Prestasi Dibuka sampai 20 Desember</a></h4>
                                    <small class="text-muted-plum"><i class="bi bi-calendar3 me-1"></i> 22 November 2026</small>
                                </div>
                            </div>
                            <div class="news-item" data-cat="prestasi">
                                <div class="news-thumb c5"><i class="bi bi-trophy"></i></div>
                                <div>
                                    <span class="badge-cat">Prestasi</span>
                                    <h4><a href="#">Tim Futsal Putri Nurul Huda Lolos ke Babak Final Liga Mahasiswa</a></h4>
                                    <small class="text-muted-plum"><i class="bi bi-calendar3 me-1"></i> 20 November 2026</small>
                                </div>
                            </div>
                            <div class="news-item" data-cat="akademik">
                                <div class="news-thumb c1"><i class="bi bi-mortarboard"></i></div>
                                <div>
                                    <span class="badge-cat">Akademik</span>
                                    <h4><a href="#">Kuliah Tamu Bersama Praktisi Industri untuk Semua Program Studi</a></h4>
                                    <small class="text-muted-plum"><i class="bi bi-calendar3 me-1"></i> 18 November 2026</small>
                                </div>
                            </div>
                            <div class="news-item" data-cat="kegiatan">
                                <div class="news-thumb c6" style="color: var(--plum);"><i class="bi bi-stars"></i></div>
                                <div>
                                    <span class="badge-cat">Kegiatan</span>
                                    <h4><a href="#">Dies Natalis Universitas Nurul Huda Dirayakan dengan Jalan Sehat</a></h4>
                                    <small class="text-muted-plum"><i class="bi bi-calendar3 me-1"></i> 15 November 2026</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CARA DAFTAR (onboarding) -->
    <section id="cara" class="pt-0">
        <div class="container">
            <h2 class="section-title text-center mb-4">Daftar event dalam 3 langkah</h2>

            <!-- Onboarding: maskot menyapa (Appeal) -->
            <div class="onboard d-flex flex-wrap align-items-center justify-content-center gap-4 mb-5">
                <div class="mascot" data-mascot style="width: 120px;" title="Klik aku!"></div>
                <div class="bubble">
                    <b>Halo, aku Tessa!</b> Daftar event di kampus kita cuma butuh tiga langkah. Ikuti, ya, nanti aku temani sampai dapat sertifikat.
                </div>
            </div>

            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="step-icon mx-auto mb-3" style="background: var(--green);"><i class="bi bi-search"></i></div>
                    <h4 class="fs-5">Pilih event</h4>
                    <p class="text-muted-plum">Telusuri event sesuai minat dan jadwalmu.</p>
                </div>
                <div class="col-md-4">
                    <div class="step-icon mx-auto mb-3" style="background: var(--plum);"><i class="bi bi-pencil-square"></i></div>
                    <h4 class="fs-5">Isi data diri</h4>
                    <p class="text-muted-plum">Cukup nama, NIM, dan email kampus.</p>
                </div>
                <div class="col-md-4">
                    <div class="step-icon mx-auto mb-3" style="background: var(--lilac);"><i class="bi bi-qr-code"></i></div>
                    <h4 class="fs-5">Datang dan check-in</h4>
                    <p class="text-muted-plum">Tunjukkan kode QR, lalu ambil sertifikatmu.</p>
                </div>
            </div>

            <!-- Progress bar untuk proses yang lama -->
            <div class="dl-box text-center mt-5">
                <button type="button" id="dlBtn" class="btn btn-green"><i class="bi bi-download me-1"></i> Unduh panduan event</button>
                <div id="dlBox" class="mt-3" hidden>
                    <div id="dlTrack" class="progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="Kemajuan unduhan"><div id="dlFill" class="progress-fill"></div></div>
                    <small id="dlText" class="text-muted-plum d-block mt-2" role="status" aria-live="polite">0%</small>
                </div>
                <small class="text-muted-plum d-block mt-2">Demo: unduhan disimulasikan 12 detik untuk memperlihatkan progress bar.</small>
            </div>
        </div>
    </section>
<section id="video" class="py-5">
    <div class="container text-center">
        <h2 class="section-title mb-4">Kenalan sama Nurul Huda</h2>
        <video src="{{ asset('video-unuha.mp4') }}" controls playsinline style="width:100%;max-width:960px;border-radius:28px"></video>
    </div>
</section>
    <!-- LOKASI -->
    <section id="lokasi" class="pt-0">
        <div class="container">
            <h2 class="section-title text-center mb-5">Lokasi kampus</h2>
            <div class="map-card">
                <div class="row g-3 align-items-stretch">
                    <div class="col-lg-5">
                        <div class="map-info h-100 d-flex flex-column justify-content-center">
                            <div class="pin mb-3"><i class="bi bi-geo-alt-fill"></i></div>
                            <h3 class="fs-3 mb-2">Universitas Nurul Huda</h3>
                            <p class="text-muted-plum mb-4">Jl. Kotabaru, Desa Sukaraja, Buay Madang, Kabupaten OKU Timur, Sumatera Selatan.</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=Universitas+Nurul+Huda+Sukaraja+OKU+Timur" target="_blank" rel="noopener" class="btn btn-green align-self-start"><i class="bi bi-map me-1"></i> Buka di Google Maps</a>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div id="mapBox" class="map-frame map-placeholder d-flex flex-column align-items-center justify-content-center text-center p-4">
                            <div class="pin mb-3"><i class="bi bi-map-fill"></i></div>
                            <p class="mb-3 text-muted-plum">Lihat peta lokasi kampus langsung di halaman ini.</p>
                            <div class="d-flex flex-wrap gap-2 justify-content-center">
                                <button type="button" id="showMap" class="btn btn-green">Tampilkan peta</button>
                                <a href="https://www.google.com/maps/search/?api=1&query=Universitas+Nurul+Huda+Sukaraja+OKU+Timur" target="_blank" rel="noopener" class="btn btn-outline-plum">Buka di Google Maps</a>
                            </div>
                            <small class="text-muted-plum mt-3">Kalau peta tidak muncul, buka halaman ini di Chrome atau pakai tombol Google Maps.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KONTAK / CTA -->
    <section id="kontak" class="pt-0">
        <div class="container">
            <div class="cta p-4 p-md-5 text-center">
                <h2 class="section-title mb-3">Jangan sampai ketinggalan info kampus</h2>
                <p class="mb-4" style="color:#d6f0e0;">Masukkan email kampusmu. Kami kabari tiap ada event dan berita baru.</p>
                <form id="subForm" class="row g-2 justify-content-center" novalidate>
                    <div class="col-md-5">
                        <input type="email" id="emailInput" class="form-control" placeholder="nama@nurulhuda.ac.id" aria-label="Email kampus" aria-describedby="formMsg">
                    </div>
                    <div class="col-md-auto">
                        <button type="submit" id="subBtn" class="btn btn-green w-100">Kabari saya</button>
                    </div>
                    <div class="col-12"><p id="formMsg" class="small mb-0" role="status" aria-live="polite"></p></div>
                </form>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <span class="fw-semibold text-dark"><i class="bi bi-mortarboard-fill" style="color: var(--green);"></i> Universitas Nurul Huda</span>
            <span>&copy; 2026 Universitas Nurul Huda. Dibuat oleh mahasiswa, untuk mahasiswa.</span>
        </div>
    </footer>

    <!-- DETAIL EVENT (slide / push + shared element) -->
    <div id="detail" class="detail" hidden role="dialog" aria-modal="true" aria-label="Detail event">
        <div class="container">
            <button type="button" id="detailBack" class="btn btn-outline-plum mb-4"><i class="bi bi-arrow-left me-1"></i> Kembali</button>
            <div class="row g-4">
                <div class="col-lg-7"><div id="detailCover" class="detail-cover"></div></div>
                <div class="col-lg-5">
                    <span class="badge-cat" id="detailCat"></span>
                    <h2 class="section-title mt-3" id="detailTitle"></h2>
                    <p class="meta fs-6" id="detailMeta"></p>
                    <p class="text-muted-plum mb-4" id="detailDesc"></p>
                    <div class="d-flex flex-wrap gap-2">
                        <a id="detailReg" href="#kontak" class="btn btn-green">Daftar sekarang</a>
                        <a href="https://www.google.com/maps/search/?api=1&query=Universitas+Nurul+Huda+Sukaraja+OKU+Timur" target="_blank" rel="noopener" class="btn btn-outline-plum"><i class="bi bi-geo-alt me-1"></i> Lokasi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var html = document.documentElement;

        // ===== Ilustrasi bawaan (SVG tertanam, tidak butuh internet) =====
        function art(inner, a, b) {
            return 'data:image/svg+xml;utf8,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 450"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' + a + '"/><stop offset="1" stop-color="' + b + '"/></linearGradient></defs><rect width="800" height="450" fill="url(#g)"/><circle cx="90" cy="70" r="120" fill="#fff" opacity=".08"/><circle cx="730" cy="400" r="170" fill="#fff" opacity=".08"/><circle cx="700" cy="60" r="40" fill="#fff" opacity=".1"/>' + inner + '</svg>');
        }
        var G = '#1faa59', GD = '#0f7a3d', GK = '#0f3d2e', GOLD = '#f2c14e', MINT = '#7fd9c9';
        var ART = {
            seminar: function () {
                var s = '<rect x="230" y="60" width="340" height="190" rx="18" fill="#fff" opacity=".95"/><rect x="270" y="88" width="150" height="14" rx="7" fill="' + GK + '" opacity=".6"/>';
                [[290, 170, 44, 56], [350, 140, 44, 86], [410, 108, 44, 118], [470, 150, 44, 76]].forEach(function (b) { s += '<rect x="' + b[0] + '" y="' + b[1] + '" width="' + b[2] + '" height="' + b[3] + '" rx="8" fill="' + G + '"/>'; });
                s += '<circle cx="640" cy="200" r="30" fill="' + GOLD + '"/><rect x="606" y="236" width="68" height="120" rx="30" fill="#fff"/>';
                for (var i = 0; i < 8; i++) { var x = 80 + i * 92; s += '<circle cx="' + x + '" cy="385" r="24" fill="' + GK + '" opacity=".7"/><ellipse cx="' + x + '" cy="450" rx="44" ry="42" fill="' + GK + '" opacity=".7"/>'; }
                return s;
            },
            menulis: function () {
                var s = '<g transform="rotate(-6 400 220)"><rect x="270" y="50" width="260" height="330" rx="18" fill="#fff"/>';
                for (var i = 0; i < 7; i++) s += '<rect x="300" y="' + (95 + i * 36) + '" width="' + (i % 3 === 2 ? 110 : 200) + '" height="10" rx="5" fill="' + GK + '" opacity=".35"/>';
                s += '<rect x="300" y="76" width="120" height="14" rx="7" fill="' + G + '"/></g>';
                s += '<polygon points="560,150 600,130 700,330 670,345" fill="' + GOLD + '"/><polygon points="670,345 700,330 690,375" fill="' + GK + '"/>';
                s += '<rect x="90" y="330" width="170" height="30" rx="8" fill="' + GK + '"/><rect x="100" y="360" width="150" height="30" rx="8" fill="' + GD + '"/><rect x="85" y="390" width="180" height="30" rx="8" fill="' + GOLD + '"/>';
                return s;
            },
            desain: function () {
                var s = '<rect x="210" y="80" width="380" height="250" rx="20" fill="' + GK + '"/><rect x="228" y="98" width="344" height="214" rx="10" fill="#fff"/>';
                s += '<circle cx="305" cy="205" r="44" fill="' + G + '"/><rect x="365" y="158" width="96" height="96" rx="16" fill="' + GOLD + '"/><polygon points="485,260 525,170 565,260" fill="' + MINT + '"/>';
                s += '<rect x="170" y="330" width="460" height="24" rx="12" fill="#cdeedb"/>';
                [[660, 110, G], [700, 170, GOLD], [660, 230, GK], [720, 250, '#fff']].forEach(function (c) { s += '<circle cx="' + c[0] + '" cy="' + c[1] + '" r="26" fill="' + c[2] + '"/>'; });
                return s;
            },
            pentas: function () {
                var s = '<polygon points="360,0 440,0 580,380 220,380" fill="#fff" opacity=".18"/>';
                s += '<path d="M0 0 H190 Q130 200 150 400 H0 Z" fill="' + GK + '"/><path d="M800 0 H610 Q670 200 650 400 H800 Z" fill="' + GK + '"/>';
                s += '<rect y="380" width="800" height="70" fill="' + GK + '" opacity=".85"/><ellipse cx="400" cy="385" rx="170" ry="18" fill="' + GOLD + '" opacity=".8"/>';
                s += '<circle cx="400" cy="250" r="34" fill="#fff"/><rect x="368" y="288" width="64" height="92" rx="30" fill="#fff"/>';
                [[250, 200], [540, 170]].forEach(function (n) { s += '<circle cx="' + n[0] + '" cy="' + (n[1] + 50) + '" r="16" fill="' + GOLD + '"/><rect x="' + (n[0] + 12) + '" y="' + n[1] + '" width="7" height="55" fill="' + GOLD + '"/><path d="M' + (n[0] + 19) + ' ' + n[1] + ' q28 8 26 40" stroke="' + GOLD + '" stroke-width="7" fill="none"/>'; });
                return s;
            },
            usaha: function () {
                var s = '';
                [[110, 280, 60], [200, 240, 100], [290, 200, 140], [380, 150, 190]].forEach(function (b, i) { s += '<rect x="' + (b[0] + 330) + '" y="' + (b[1] + 100) + '" width="60" height="' + b[2] + '" rx="10" fill="#fff" opacity="' + (0.35 + i * 0.15) + '"/>'; });
                s += '<polyline points="90,360 190,300 280,320 380,230 470,250" fill="none" stroke="' + GOLD + '" stroke-width="12" stroke-linecap="round" stroke-linejoin="round"/>';
                s += '<g transform="rotate(35 400 225)"><polygon points="355,270 300,340 365,320" fill="' + GOLD + '"/><polygon points="445,270 500,340 435,320" fill="' + GOLD + '"/><ellipse cx="400" cy="215" rx="48" ry="115" fill="#fff"/><circle cx="400" cy="185" r="22" fill="' + MINT + '"/><polygon points="375,325 425,325 400,390" fill="' + GOLD + '"/></g>';
                s += '<circle cx="150" cy="120" r="34" fill="' + GOLD + '"/><circle cx="150" cy="120" r="22" fill="none" stroke="#fff" stroke-width="5"/>';
                return s;
            },
            foto: function () {
                return '<rect x="220" y="130" width="360" height="230" rx="36" fill="' + GK + '"/><rect x="330" y="98" width="140" height="50" rx="14" fill="' + GK + '"/><circle cx="400" cy="245" r="88" fill="#fff"/><circle cx="400" cy="245" r="64" fill="' + G + '"/><circle cx="400" cy="245" r="34" fill="' + GK + '"/><circle cx="378" cy="224" r="11" fill="#fff"/><rect x="510" y="152" width="40" height="20" rx="8" fill="' + GOLD + '"/><circle cx="250" cy="170" r="9" fill="' + GOLD + '"/>';
            },
            akademik: function () {
                return '<polygon points="400,120 620,215 400,310 180,215" fill="#fff"/><path d="M290 255 V330 Q400 385 510 330 V255 L400 305 Z" fill="' + GOLD + '"/><line x1="590" y1="228" x2="590" y2="340" stroke="' + GOLD + '" stroke-width="9"/><circle cx="590" cy="350" r="16" fill="' + GOLD + '"/>';
            },
            kegiatan: function () {
                var s = '';
                [[270, GOLD, 70], [400, '#fff', 90], [530, MINT, 70]].forEach(function (p) { s += '<circle cx="' + p[0] + '" cy="' + (200 - (p[2] - 70) * 0.5) + '" r="' + (p[2] * 0.42) + '" fill="' + p[1] + '"/><rect x="' + (p[0] - p[2] * 0.62) + '" y="' + (230 - (p[2] - 70) * 0.5) + '" width="' + (p[2] * 1.24) + '" height="150" rx="' + (p[2] * 0.6) + '" fill="' + p[1] + '"/>'; });
                s += '<path d="M400 90 c-26 -34 -76 4 -40 38 l40 36 40 -36 c36 -34 -14 -72 -40 -38z" fill="' + GD + '" opacity=".9"/>';
                return s;
            },
            pengumuman: function () {
                return '<polygon points="250,195 520,100 520,350 250,255" fill="#fff"/><rect x="200" y="190" width="70" height="70" rx="16" fill="' + GOLD + '"/><rect x="270" y="262" width="46" height="90" rx="14" fill="' + GK + '"/><path d="M560 160 q50 65 0 130" stroke="#fff" stroke-width="12" fill="none" stroke-linecap="round"/><path d="M610 120 q82 105 0 210" stroke="#fff" stroke-width="12" fill="none" stroke-linecap="round" opacity=".7"/>';
            },
            prestasi: function () {
                return '<polygon points="300,90 500,90 480,230 320,230" fill="' + GOLD + '"/><path d="M300 110 q-70 10 -40 70 q20 30 60 35" stroke="' + GOLD + '" stroke-width="16" fill="none"/><path d="M500 110 q70 10 40 70 q-20 30 -60 35" stroke="' + GOLD + '" stroke-width="16" fill="none"/><rect x="385" y="230" width="30" height="70" fill="' + GOLD + '"/><rect x="330" y="298" width="140" height="40" rx="10" fill="#fff"/><polygon points="400,120 413,155 450,157 421,180 431,215 400,194 369,215 379,180 350,157 387,155" fill="#fff"/>';
            }
        };
        function setArt(host, key, a, b) {
            host.style.backgroundImage = 'url("' + art(ART[key](), a, b) + '")';
            host.style.backgroundSize = 'cover';
            host.style.backgroundPosition = 'center';
            host.classList.add('has-art');
        }
        var eventArt = [['seminar', G, GD], ['menulis', GK, '#2a7a55'], ['desain', MINT, '#2bb5a0'], ['pentas', GD, GK], ['usaha', G, '#6fd39a'], ['foto', '#6fd39a', '#b7e4c7']];
        document.querySelectorAll('.event-cover').forEach(function (c, i) { var e = eventArt[i % eventArt.length]; setArt(c, e[0], e[1], e[2]); });
        var newsArt = { akademik: ['akademik', GK, '#2a7a55'], kegiatan: ['kegiatan', '#e8a317', GOLD], pengumuman: ['pengumuman', '#2bb5a0', MINT], prestasi: ['prestasi', GD, G] };
        document.querySelectorAll('.news-item').forEach(function (n) { var e = newsArt[n.dataset.cat]; setArt(n.querySelector('.news-thumb'), e[0], e[1], e[2]); });
        setArt(document.querySelector('.news-feature'), 'akademik', G, GK);
        document.querySelector('.news-feature').querySelector('.big-icon').style.display = 'none';
        document.querySelectorAll('.news-thumb > i').forEach(function (i) { i.style.display = 'none'; });

        // ===== Transisi: fade through saat konten berganti (View Transition API, ada fallback) =====
        function swap(update) {
            if (document.startViewTransition && !reduced) {
                document.startViewTransition(update);
            } else {
                update();
            }
        }

        // ===== Filter event (kategori + saklar "hanya yang disimpan") =====
        var evState = { cat: 'all', saved: false };
        var eventList = document.getElementById('eventList');
        var newsList = document.getElementById('newsList');
        function renderEvents() {
            var any = false;
            document.querySelectorAll('#eventList > div').forEach(function (el) {
                var catOk = evState.cat === 'all' || el.dataset.cat === evState.cat;
                var savedOk = !evState.saved || !!el.querySelector('.like.on');
                var show = catOk && savedOk;
                el.style.display = show ? '' : 'none';
                if (show) {
                    any = true;
                    if (!document.startViewTransition || reduced) { el.classList.remove('fade-in'); void el.offsetWidth; el.classList.add('fade-in'); }
                }
            });
            document.getElementById('eventEmpty').hidden = any;
        }

        document.querySelectorAll('[data-group]').forEach(function (group) {
            var isEvent = group.dataset.group === 'event';
            group.querySelectorAll('.filter-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    group.querySelectorAll('.filter-btn').forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    var f = btn.dataset.filter;
                    if (isEvent) {
                        evState.cat = f;
                        swap(renderEvents);
                    } else {
                        swap(function () {
                            document.querySelectorAll('#newsList > .news-item').forEach(function (el) {
                                var show = (f === 'all' || el.dataset.cat === f);
                                el.style.display = show ? '' : 'none';
                                if (show && (!document.startViewTransition || reduced)) { el.classList.remove('fade-in'); void el.offsetWidth; el.classList.add('fade-in'); }
                            });
                        });
                    }
                });
            });
        });
        document.getElementById('savedOnly').addEventListener('change', function (e) {
            evState.saved = e.target.checked;
            swap(renderEvents);
        });

        // Kartu kategori berita memicu filter
        document.querySelectorAll('[data-tile]').forEach(function (tile) {
            tile.addEventListener('click', function () {
                var btn = document.querySelector('[data-group="news"] [data-filter="' + tile.dataset.tile + '"]');
                if (btn) btn.click();
            });
        });

        // ===== Microinteraction: hamburger berubah jadi X =====
        var menu = document.getElementById('menu');
        var toggleIcon = document.querySelector('.navbar-toggler i');
        menu.addEventListener('show.bs.collapse', function () { toggleIcon.classList.replace('bi-list', 'bi-x-lg'); });
        menu.addEventListener('hide.bs.collapse', function () { toggleIcon.classList.replace('bi-x-lg', 'bi-list'); });

        // ===== Microinteraction: tombol simpan (like) memantul =====
        document.querySelectorAll('.event-cover').forEach(function (cover) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'like';
            b.setAttribute('aria-label', 'Simpan event');
            b.setAttribute('aria-pressed', 'false');
            b.innerHTML = '<i class="bi bi-heart"></i>';
            b.addEventListener('click', function (e) {
                e.stopPropagation();
                var on = b.classList.toggle('on');
                b.setAttribute('aria-pressed', on);
                b.firstChild.className = on ? 'bi bi-heart-fill' : 'bi bi-heart';
                b.classList.remove('pop'); void b.offsetWidth; b.classList.add('pop');
                if (evState.saved) swap(renderEvents);
            });
            cover.appendChild(b);
        });

        // ===== Secondary action + Arc: konfeti melengkung (naik lalu jatuh) =====
        function confetti(origin, n) {
            if (reduced) return;
            var r = origin.getBoundingClientRect();
            var colors = ['#1faa59', '#f2c14e', '#7fd9c9', '#d3f0de', '#ffffff'];
            for (var i = 0; i < (n || 28); i++) {
                var p = document.createElement('div');
                p.style.cssText = 'position:fixed;z-index:2000;pointer-events:none;width:8px;height:12px;border-radius:2px;left:' + (r.left + r.width / 2) + 'px;top:' + (r.top + r.height / 2) + 'px;background:' + colors[i % colors.length];
                document.body.appendChild(p);
                var x = (Math.random() - .5) * 300, up = 90 + Math.random() * 90, down = 140 + Math.random() * 120, rot = (Math.random() - .5) * 720;
                var anim = p.animate([
                    { transform: 'translate(0,0) rotate(0deg)', opacity: 1, easing: 'cubic-bezier(.2,.7,.4,1)' },
                    { transform: 'translate(' + x * .55 + 'px,' + (-up) + 'px) rotate(' + rot / 2 + 'deg)', opacity: 1, offset: .4, easing: 'cubic-bezier(.5,0,.9,.6)' },
                    { transform: 'translate(' + x + 'px,' + down + 'px) rotate(' + rot + 'deg)', opacity: 0 }
                ], { duration: 1100 + Math.random() * 500, fill: 'forwards' });
                anim.onfinish = (function (el) { return function () { el.remove(); }; })(p);
            }
        }

        // ===== Maskot Huda (Appeal): SVG + mata mengikuti kursor + lompat saat diklik =====
        function mascotSVG(sad) {
            var mouth = sad ? '<path d="M68 138 q12 -10 24 0" stroke="#0f3d2e" stroke-width="4" fill="none" stroke-linecap="round"/>'
                            : '<path d="M68 128 q12 12 24 0" stroke="#0f3d2e" stroke-width="4" fill="none" stroke-linecap="round"/>';
            return '<svg class="mascot-svg" viewBox="0 0 160 190" role="img" aria-label="Maskot Huda">' +
                '<ellipse class="m-shadow" cx="80" cy="182" rx="46" ry="8" fill="#0f3d2e" opacity=".18"/>' +
                '<g class="m-body">' +
                '<ellipse cx="56" cy="174" rx="18" ry="9" fill="#0f7a3d"/><ellipse cx="104" cy="174" rx="18" ry="9" fill="#0f7a3d"/>' +
                '<ellipse cx="80" cy="115" rx="56" ry="58" fill="#1faa59"/>' +
                '<ellipse cx="62" cy="88" rx="26" ry="14" fill="#fff" opacity=".16"/>' +
                '<ellipse cx="80" cy="134" rx="34" ry="30" fill="#d3f0de"/>' +
                '<ellipse cx="26" cy="124" rx="12" ry="24" fill="#0f7a3d" transform="rotate(18 26 124)"/>' +
                '<g class="m-arm"><ellipse cx="136" cy="112" rx="12" ry="26" fill="#0f7a3d"/></g>' +
                '<g class="m-eyes"><circle cx="64" cy="104" r="13" fill="#fff"/><circle cx="96" cy="104" r="13" fill="#fff"/>' +
                '<circle class="pupil" cx="64" cy="106" r="6" fill="#0f3d2e"/><circle class="pupil" cx="96" cy="106" r="6" fill="#0f3d2e"/></g>' +
                '<circle cx="46" cy="124" r="7" fill="#f2c14e" opacity=".55"/><circle cx="114" cy="124" r="7" fill="#f2c14e" opacity=".55"/>' +
                mouth +
                '<polygon points="80,36 130,56 80,76 30,56" fill="#0f3d2e"/><path d="M54 66 V84 Q80 96 106 84 V66 L80 78 Z" fill="#0f3d2e"/>' +
                '<line x1="122" y1="60" x2="128" y2="92" stroke="#f2c14e" stroke-width="3"/><circle cx="128" cy="96" r="5" fill="#f2c14e"/>' +
                '</g></svg>';
        }
        document.querySelectorAll('[data-mascot]').forEach(function (el) {
            el.innerHTML = mascotSVG(el.dataset.mascot === 'sad');
            el.addEventListener('click', function () {
                el.classList.remove('jump'); void el.offsetWidth; el.classList.add('jump');
                setTimeout(function () { confetti(el, 14); }, 420);
            });
        });
        var pupilTick = false;
        document.addEventListener('mousemove', function (e) {
            if (reduced || pupilTick) return;
            pupilTick = true;
            requestAnimationFrame(function () {
                document.querySelectorAll('.mascot-svg').forEach(function (svg) {
                    var r = svg.getBoundingClientRect();
                    if (r.bottom < 0 || r.top > window.innerHeight) return;
                    var dx = e.clientX - (r.left + r.width / 2), dy = e.clientY - (r.top + r.height * .55);
                    var d = Math.sqrt(dx * dx + dy * dy) || 1, k = Math.min(1, d / 120) * 4;
                    svg.querySelectorAll('.pupil').forEach(function (p) { p.style.transform = 'translate(' + (dx / d * k) + 'px,' + (dy / d * k) + 'px)'; });
                });
                pupilTick = false;
            });
        });

        // ===== Straight ahead action: percikan hero dihitung frame demi frame =====
        (function () {
            var cv = document.getElementById('sparks'), hero = document.getElementById('hero');
            if (!cv || reduced) return;
            var ctx = cv.getContext('2d'), P = [], w = 0, h = 0;
            function size() { w = cv.width = hero.offsetWidth; h = cv.height = hero.offsetHeight; }
            size();
            window.addEventListener('resize', size);
            for (var i = 0; i < 28; i++) {
                P.push({ x: Math.random() * w, y: Math.random() * h, r: 2 + Math.random() * 4, vx: (Math.random() - .5) * .3, vy: -.15 - Math.random() * .35, ph: Math.random() * 6.28, gold: Math.random() < .3 });
            }
            function frame() {
                ctx.clearRect(0, 0, w, h);
                P.forEach(function (p) {
                    p.ph += .03;
                    p.x += p.vx + Math.sin(p.ph) * .4;
                    p.y += p.vy;
                    if (p.y < -10) { p.y = h + 10; p.x = Math.random() * w; }
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, 6.283);
                    ctx.fillStyle = p.gold ? 'rgba(242,193,78,.55)' : 'rgba(31,170,89,.35)';
                    ctx.fill();
                });
                requestAnimationFrame(frame);
            }
            frame();
        })();

        // ===== Form: validasi (Exaggeration), loading spinner, centang (Microinteraction) =====
        var form = document.getElementById('subForm');
        var input = document.getElementById('emailInput');
        var btn = document.getElementById('subBtn');
        var msg = document.getElementById('formMsg');
        var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        input.addEventListener('input', function () { msg.textContent = ''; });
        input.addEventListener('animationend', function () { input.classList.remove('shake'); });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!emailRe.test(input.value.trim())) {
                input.classList.remove('shake'); void input.offsetWidth; input.classList.add('shake');
                msg.textContent = 'Format email belum benar. Contoh: nama@nurulhuda.ac.id';
                input.focus();
                return;
            }
            msg.textContent = '';
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Mengirim...';
            setTimeout(function () {
                btn.innerHTML = '<i class="bi bi-check-lg check-pop me-1"></i>Terdaftar!';
                msg.textContent = 'Terima kasih! Kamu sudah terdaftar.';
                input.value = '';
                confetti(btn);
                setTimeout(function () { btn.disabled = false; btn.textContent = 'Kabari saya'; }, 3000);
            }, 1400);
        });

        // ===== Animasi loading: skeleton screen sampai halaman selesai dimuat =====
        var lists = [eventList, newsList];
        function showSkeleton() { if (!reduced) lists.forEach(function (l) { l.classList.add('is-loading'); }); }
        function hideSkeleton() {
            lists.forEach(function (l) {
                l.classList.remove('is-loading');
                Array.prototype.forEach.call(l.children, function (c) { c.classList.remove('fade-in'); void c.offsetWidth; c.classList.add('fade-in'); });
            });
        }
        if (!reduced) {
            showSkeleton();
            var minWait = new Promise(function (res) { setTimeout(res, 900); });
            var loaded = new Promise(function (res) {
                if (document.readyState === 'complete') res(); else window.addEventListener('load', res);
            });
            Promise.all([minWait, loaded]).then(hideSkeleton);
        }

        // ===== Pull-to-refresh (tarik ke bawah di HP) + tombol Segarkan =====
        var ptr = document.getElementById('ptr'), rbtn = document.getElementById('refreshBtn');
        var refreshing = false, startY = null, pull = 0;
        function refreshContent() {
            if (refreshing) return;
            refreshing = true;
            ptr.classList.remove('dragging');
            ptr.classList.add('spin');
            ptr.style.transform = 'translate(-50%, 84px)';
            rbtn.classList.add('busy');
            showSkeleton();
            setTimeout(function () {
                hideSkeleton();
                ptr.classList.remove('spin');
                ptr.style.transform = '';
                rbtn.classList.remove('busy');
                refreshing = false;
            }, 1400);
        }
        rbtn.addEventListener('click', refreshContent);
        function pullStart(y, target) {
            if (refreshing || !document.getElementById('detail').hidden) return;
            if (window.scrollY > 0) return;
            if (target && target.closest && target.closest('a,button,input,label,iframe,.like,.mascot')) return;
            startY = y; pull = 0;
        }
        function pullMove(y) {
            if (startY === null) return;
            pull = Math.max(0, Math.min(110, (y - startY) * .5));
            if (pull > 0) {
                ptr.classList.add('dragging');
                ptr.style.transform = 'translate(-50%, ' + (pull - 60) + 'px)';
                ptr.firstChild.nextSibling && (ptr.querySelector('i').style.transform = 'rotate(' + (pull * 3.2) + 'deg)');
            }
        }
        function pullEnd() {
            if (startY === null) return;
            var go = pull >= 60;
            startY = null;
            ptr.classList.remove('dragging');
            ptr.querySelector('i').style.transform = '';
            if (go) refreshContent(); else ptr.style.transform = '';
            pull = 0;
        }
        document.addEventListener('touchstart', function (e) { pullStart(e.touches[0].clientY, e.target); }, { passive: true });
        document.addEventListener('touchmove', function (e) { pullMove(e.touches[0].clientY); }, { passive: true });
        document.addEventListener('touchend', pullEnd);
        document.addEventListener('mousedown', function (e) { if (e.button === 0) pullStart(e.clientY, e.target); });
        document.addEventListener('mousemove', function (e) { pullMove(e.clientY); });
        document.addEventListener('mouseup', pullEnd);

        // ===== Progress bar: proses lama dengan persentase dan estimasi waktu =====
        var dlBtn = document.getElementById('dlBtn'), dlBox = document.getElementById('dlBox'), dlFill = document.getElementById('dlFill'), dlText = document.getElementById('dlText'), dlTrack = document.getElementById('dlTrack');
        var dlRunning = false;
        dlBtn.addEventListener('click', function () {
            if (dlRunning) return;
            dlRunning = true;
            dlBtn.disabled = true;
            dlBox.hidden = false;
            var total = 12000, t0 = performance.now();
            function step(now) {
                var p = Math.min(1, (now - t0) / total);
                var pct = Math.round(p * 100);
                dlFill.style.width = pct + '%';
                dlTrack.setAttribute('aria-valuenow', pct);
                dlText.textContent = pct + '% · sisa sekitar ' + Math.ceil((1 - p) * total / 1000) + ' detik';
                if (p < 1) { requestAnimationFrame(step); } else { finish(); }
            }
            function finish() {
                dlText.textContent = 'Selesai! Panduan tersimpan di perangkatmu.';
                var txt = 'Panduan Event Universitas Nurul Huda\n\n1. Pilih event di halaman Event.\n2. Isi data diri: nama, NIM, dan email kampus.\n3. Datang dan tunjukkan kode QR untuk check-in.\n4. Ambil sertifikatmu.\n';
                var a = document.createElement('a');
                a.href = URL.createObjectURL(new Blob([txt], { type: 'text/plain' }));
                a.download = 'panduan-event-nurul-huda.txt';
                document.body.appendChild(a); a.click(); a.remove();
                confetti(dlBtn);
                setTimeout(function () { dlBox.hidden = true; dlFill.style.width = '0'; dlBtn.disabled = false; dlRunning = false; }, 3000);
            }
            requestAnimationFrame(step);
        });

        // ===== Halaman detail event: slide / push + shared element =====
        var detail = document.getElementById('detail'), detailCover = document.getElementById('detailCover');
        var descs = [
            'Seminar tingkat nasional bersama pembicara dari kampus dan industri. Peserta mendapat materi dan sertifikat.',
            'Lomba menulis karya ilmiah untuk mahasiswa semua program studi. Pendaftaran dilakukan secara berkelompok.',
            'Belajar dasar desain grafis dari nol: warna, tata letak, sampai membuat poster sederhana.',
            'Malam pentas musik, tari, dan teater dari unit kegiatan mahasiswa. Ambil tiketmu lebih awal.',
            'Talkshow bersama pengusaha muda tentang memulai usaha dari kampus, lengkap dengan sesi tanya jawab.',
            'Lomba memotret sudut-sudut kampus. Karya terbaik mendapat penghargaan dan sertifikat.'
        ];
        var currentCover = null;
        function openDetail(card) {
            var cover = card.querySelector('.event-cover');
            var idx = Array.prototype.indexOf.call(eventList.children, card.closest('#eventList > div'));
            document.getElementById('detailCat').textContent = card.querySelector('.badge-cat').textContent;
            document.getElementById('detailTitle').textContent = card.querySelector('h4').textContent;
            document.getElementById('detailMeta').innerHTML = card.querySelector('.meta').innerHTML.replace(/<a[^>]*map-link[^>]*>.*?<\/a>/, '');
            document.getElementById('detailDesc').textContent = descs[idx] || '';
            detailCover.className = 'detail-cover ' + (cover.className.match(/\bc\d\b/) || [''])[0];
            detailCover.style.backgroundImage = cover.style.backgroundImage;
            detailCover.style.backgroundSize = 'cover';
            detailCover.style.backgroundPosition = 'center';
            detailCover.innerHTML = cover.querySelector('.date-chip').outerHTML + cover.querySelector(':scope > i').outerHTML;
            currentCover = cover;
            function update() {
                cover.style.removeProperty('view-transition-name');
                detailCover.style.setProperty('view-transition-name', 'cover');
                detail.hidden = false;
                detail.scrollTop = 0;
                document.body.classList.add('no-scroll');
            }
            if (document.startViewTransition && !reduced) {
                cover.style.setProperty('view-transition-name', 'cover');
                html.classList.add('vt-push');
                var t = document.startViewTransition(update);
                t.finished.finally(function () { html.classList.remove('vt-push'); detailCover.style.removeProperty('view-transition-name'); });
            } else {
                update();
                detailCover.style.removeProperty('view-transition-name');
                detail.classList.remove('slide-in'); void detail.offsetWidth; detail.classList.add('slide-in');
            }
        }
        function closeDetail(after) {
            var cover = currentCover;
            function update() {
                detailCover.style.removeProperty('view-transition-name');
                if (cover) cover.style.setProperty('view-transition-name', 'cover');
                detail.hidden = true;
                document.body.classList.remove('no-scroll');
            }
            if (document.startViewTransition && !reduced) {
                detailCover.style.setProperty('view-transition-name', 'cover');
                html.classList.add('vt-back');
                var t = document.startViewTransition(update);
                t.finished.finally(function () { html.classList.remove('vt-back'); if (cover) cover.style.removeProperty('view-transition-name'); if (after) after(); });
            } else {
                update();
                if (after) after();
            }
        }
        document.querySelectorAll('.event-card').forEach(function (card) {
            var cover = card.querySelector('.event-cover');
            cover.tabIndex = 0;
            cover.setAttribute('role', 'button');
            cover.setAttribute('aria-label', 'Lihat detail ' + card.querySelector('h4').textContent);
            cover.addEventListener('click', function () { openDetail(card); });
            cover.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openDetail(card); } });
            card.querySelector('h4').addEventListener('click', function () { openDetail(card); });
        });
        document.getElementById('detailBack').addEventListener('click', function () { closeDetail(); });
        document.getElementById('detailReg').addEventListener('click', function (e) {
            e.preventDefault();
            closeDetail(function () { document.getElementById('kontak').scrollIntoView({ behavior: reduced ? 'auto' : 'smooth' }); });
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !detail.hidden) closeDetail(); });

        // ===== Peta: iframe dimuat saat tombol diklik =====
        document.getElementById('showMap').addEventListener('click', function () {
            var f = document.createElement('iframe');
            f.className = 'map-frame';
            f.title = 'Peta Universitas Nurul Huda';
            f.allowFullscreen = true;
            f.src = 'https://maps.google.com/maps?q=Universitas%20Nurul%20Huda%20Sukaraja%20OKU%20Timur&z=15&output=embed';
            document.getElementById('mapBox').replaceWith(f);
        });

        // Tautan "Lihat peta" di tiap kartu event
        document.querySelectorAll('.event-card .meta').forEach(function (m) {
            var a = document.createElement('a');
            a.href = '#lokasi';
            a.className = 'map-link';
            a.textContent = 'Lihat peta';
            m.appendChild(a);
        });

        // ===== Transisi konten: bagian halaman meluncur masuk saat di-scroll =====
        var revealEls = document.querySelectorAll('.stats, #event .container > .d-flex, .news-wrap, #cara h2, #cara .onboard, #cara .col-md-4, #cara .dl-box, #lokasi .map-card, .cta');
        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
                });
            }, { threshold: .12 });
            revealEls.forEach(function (el, i) {
                el.classList.add('reveal');
                el.style.transitionDelay = (el.matches('#cara .col-md-4') ? (i % 3) * 0.1 : 0) + 's';
                io.observe(el);
            });
        }

        // Hitung mundur event terdekat
        var targetDate = new Date('2026-12-12T08:00:00').getTime();
        var lastSec = null;
        function tick() {
            var diff = Math.max(0, targetDate - Date.now());
            var pad = function (n) { return String(n).padStart(2, '0'); };
            document.getElementById('cd-d').textContent = pad(Math.floor(diff / 86400000));
            document.getElementById('cd-h').textContent = pad(Math.floor(diff % 86400000 / 3600000));
            document.getElementById('cd-m').textContent = pad(Math.floor(diff % 3600000 / 60000));
            var s = document.getElementById('cd-s');
            var sv = pad(Math.floor(diff % 60000 / 1000));
            if (sv !== lastSec) {
                s.textContent = sv;
                s.classList.remove('tick'); void s.offsetWidth; s.classList.add('tick');
                lastSec = sv;
            }
        }
        tick();
        setInterval(tick, 1000);
    </script>
</body>
</html>