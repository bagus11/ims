<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>IMS - Pralon</title>
    <link rel="icon" href="{{ asset('icon.jpg') }}">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { min-height: 100%; margin: 0; }
        body {
            font-family: 'Poppins', Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #1c2b33;
            background: #eef2f4;
            -webkit-font-smoothing: antialiased;
        }
        button { font-family: inherit; }

        .login-page {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(0, 400px);
            align-items: center;
            gap: 72px;
            max-width: 1120px;
            min-height: 100vh;
            margin: 0 auto;
            padding: 40px 32px;
        }

        /* ---------- kiri: rak gudang dan slip permintaan ---------- */
        .rack { position: relative; padding: 6px 26px 0; }
        .rack::before, .rack::after {
            content: '';
            position: absolute;
            top: 0;
            bottom: 26px;
            width: 8px;
            border-radius: 3px;
            background: #b3c2c9;
        }
        .rack::before { left: 0; }
        .rack::after { right: 0; }
        .rack-row {
            position: relative;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }
        .rack-row::before {
            content: '';
            position: absolute;
            left: -26px;
            right: -26px;
            top: 84px;
            height: 10px;
            border-radius: 2px;
            background: #8fa3ad;
            box-shadow: 0 4px 0 #74899333;
        }
        .slot { display: flex; flex-direction: column; min-width: 0; }
        .box {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 84px;
            padding: 16px 0 0;
            border: 1px solid #b89461;
            border-radius: 6px 6px 2px 2px;
            background: #dcbc8e;
            color: #6a4f2c;
            font-size: 24px;
            cursor: pointer;
            transition: transform .16s ease, box-shadow .16s ease;
        }
        .box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 16px;
            border-bottom: 1px solid #b89461;
            border-radius: 5px 5px 0 0;
            background: #cfab78;
        }
        .box::after {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            width: 18px;
            height: 26px;
            margin-left: -9px;
            background: rgba(255, 255, 255, .5);
        }
        .box--blue { border-color: #557d90; background: #86a8b8; color: #1f4050; }
        .box--blue::before { border-color: #557d90; background: #7499ab; }
        .box--white { border-color: #c2cdd3; background: #fdfdfe; color: #2f5d73; }
        .box--white::before { border-color: #2a5367; background: #2f5d73; }
        .box--white::after { background: rgba(255, 255, 255, .28); }
        .box:hover, .box:focus-visible {
            outline: none;
            transform: translateY(-6px);
            box-shadow: 0 14px 16px -12px rgba(28, 43, 51, .55);
        }
        .box:active { transform: translateY(-2px); }
        .box.is-taken { animation: take .22s ease; }
        @keyframes take { 40% { transform: translateY(-12px) scale(.96); } }
        .slot.is-out .box {
            border: 1px dashed #b3c2c9;
            background: transparent;
            color: transparent;
            box-shadow: none;
            transform: none;
            cursor: default;
        }
        .slot.is-out .box::before, .slot.is-out .box::after { display: none; }
        .tag {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            margin-top: 24px;
            font-size: 12px;
        }
        .tag-name { overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
        .qty {
            flex: none;
            min-width: 26px;
            padding: 1px 7px;
            border: 1px solid #d0dadf;
            border-radius: 20px;
            background: #fff;
            font-size: 11px;
            font-weight: 500;
            text-align: center;
        }
        .slot.is-low .qty { border-color: #ecd08a; background: #fff4d6; color: #7a5600; }
        .slot.is-out .qty { border-color: #f1b8b3; background: #fde3e1; color: #a3261c; }

        .slip {
            margin: 8px 26px 0;
            padding: 16px 18px 18px;
            border: 1px solid #dfe6ea;
            border-radius: 12px;
            background: #fff;
        }
        .slip-head { display: flex; justify-content: space-between; align-items: baseline; }
        .slip-title { font-size: 13px; font-weight: 600; }
        .slip-count { font-size: 12px; color: #6b7f88; }
        .slip-list { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; min-height: 34px; margin-top: 10px; }
        .slip-empty { font-size: 12px; color: #8a9aa2; }
        .chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 6px 5px 12px;
            border: 0;
            border-radius: 6px;
            background: #eef2f4;
            color: #1c2b33;
            font-size: 12px;
            cursor: pointer;
            animation: chip-in .18s ease;
        }
        .chip b { font-weight: 600; }
        .chip i { padding: 4px; font-size: 10px; color: #6b7f88; }
        .chip:hover i, .chip:focus-visible i { color: #c0392b; }
        .chip:focus-visible { outline: 2px solid #86a8b8; outline-offset: 1px; }
        @keyframes chip-in { from { transform: scale(.85); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        .flow { display: flex; align-items: flex-start; margin: 16px 0 0; padding: 16px 0 0; border-top: 1px dashed #d0dadf; list-style: none; }
        .flow li { position: relative; flex: 1; font-size: 11px; color: #8a9aa2; transition: color .25s ease; }
        .flow li::before {
            content: '';
            position: relative;
            z-index: 1;
            display: block;
            width: 12px;
            height: 12px;
            margin-bottom: 8px;
            border: 2px solid #b3c2c9;
            border-radius: 50%;
            background: #fff;
            transition: background-color .25s ease, border-color .25s ease;
        }
        .flow li::after {
            content: '';
            position: absolute;
            top: 5px;
            left: 12px;
            right: 0;
            height: 2px;
            background: #dfe6ea;
            transition: background-color .25s ease;
        }
        .flow li:last-child { flex: 0 0 auto; }
        .flow li:last-child::after { display: none; }
        .flow li.is-done { color: #1c2b33; font-weight: 500; }
        .flow li.is-done::before { background: #2f5d73; border-color: #2f5d73; }
        .flow li.is-done::after { background: #2f5d73; }

        /* ---------- kanan: form ---------- */
        .signin {
            padding: 36px 32px 30px;
            border: 1px solid #dfe6ea;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 24px 40px -28px rgba(28, 43, 51, .45);
        }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 28px; }
        .brand img { width: 44px; height: 44px; border: 1px solid #e6ecef; border-radius: 10px; background: #fff; object-fit: contain; }
        .brand-name { font-size: 18px; font-weight: 600; line-height: 1.2; }
        .brand-sub { font-size: 12px; color: #6b7f88; }
        .field { margin-bottom: 16px; }
        .field label { display: block; margin-bottom: 6px; font-size: 12px; font-weight: 500; }
        .control { position: relative; }
        .control input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1px solid #c9d3d8;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            color: #1c2b33;
            background: #fff;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        .control input:focus { outline: none; border-color: #2f5d73; box-shadow: 0 0 0 3px rgba(134, 168, 184, .35); }
        .control input.is-invalid { border-color: #c0392b; }
        .control.has-toggle input { padding-right: 48px; }
        .toggle {
            position: absolute;
            top: 0;
            right: 0;
            width: 46px;
            height: 46px;
            border: 0;
            background: none;
            color: #6b7f88;
            cursor: pointer;
        }
        .toggle:hover, .toggle:focus-visible { color: #1c2b33; outline: none; }
        .hint { margin-top: 6px; font-size: 12px; color: #7a5600; }
        .hint[hidden] { display: none; }
        .alert {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
            padding: 10px 12px;
            border-radius: 10px;
            background: #fde3e1;
            color: #8f2a1f;
            font-size: 12px;
        }
        .alert[hidden] { display: none; }
        .alert i { margin-top: 2px; }
        .remember { display: flex; align-items: center; gap: 8px; margin-bottom: 22px; font-size: 12px; cursor: pointer; }
        .remember input { width: 16px; height: 16px; accent-color: #2f5d73; }
        .submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 46px;
            border: 0;
            border-radius: 10px;
            background: #2f5d73;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color .15s ease;
        }
        .submit:hover { background: #264c5e; }
        .submit:focus-visible { outline: 3px solid rgba(134, 168, 184, .6); outline-offset: 2px; }
        .submit:disabled { background: #6b7f88; cursor: default; }
        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, .4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }
        .spinner[hidden] { display: none; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .manual {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 22px;
            font-size: 12px;
            color: #2f5d73;
            text-decoration: none;
        }
        .manual:hover, .manual:focus-visible { text-decoration: underline; outline: none; }

        /* ---------- transisi setelah login ---------- */
        .enter {
            position: fixed;
            inset: 0;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #2f5d73;
            color: #fff;
            clip-path: inset(0 0 0 100%);
            transition: clip-path .5s cubic-bezier(.7, 0, .2, 1);
            pointer-events: none;
        }
        .enter.is-on { clip-path: inset(0 0 0 0); pointer-events: auto; }
        .enter-inner { display: flex; align-items: center; gap: 14px; opacity: 0; transform: translateY(8px); transition: opacity .3s ease .35s, transform .3s ease .35s; }
        .enter.is-on .enter-inner { opacity: 1; transform: none; }
        .enter img { width: 48px; height: 48px; border-radius: 10px; background: #fff; object-fit: contain; }
        .enter-name { font-size: 20px; font-weight: 600; line-height: 1.2; }
        .enter-sub { font-size: 12px; color: #c9dbe3; }

        /* ---------- splash saat halaman login dibuka (sekali per sesi tab) ---------- */
        .splash {
            position: fixed;
            inset: 0;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #2f5d73;
            color: #fff;
            animation: splash-out .55s cubic-bezier(.7, 0, .2, 1) 1.25s forwards;
        }
        .no-splash .splash { display: none; }
        .splash-inner { animation: splash-in .45s ease both; }
        .splash-brand { display: flex; align-items: center; gap: 14px; }
        .splash-brand img { width: 52px; height: 52px; border-radius: 12px; background: #fff; object-fit: contain; }
        .splash-name { font-size: 22px; font-weight: 600; line-height: 1.2; }
        .splash-sub { font-size: 12px; color: #c9dbe3; }
        .splash-bar { height: 3px; margin-top: 22px; border-radius: 3px; background: rgba(255, 255, 255, .22); overflow: hidden; }
        .splash-bar::before {
            content: '';
            display: block;
            height: 100%;
            border-radius: 3px;
            background: #fff;
            transform-origin: left;
            animation: splash-load 1.1s ease-out .1s both;
        }
        @keyframes splash-in { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
        @keyframes splash-load { from { transform: scaleX(0); } to { transform: scaleX(1); } }
        @keyframes splash-out {
            from { clip-path: inset(0 0 0 0); visibility: visible; }
            to { clip-path: inset(0 100% 0 0); visibility: hidden; }
        }

        @media (max-width: 960px) {
            .login-page { grid-template-columns: minmax(0, 400px); justify-content: center; gap: 0; padding: 24px 16px; }
            .stock { display: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; transition-delay: 0s !important; }
        }
    </style>
    <script>
        // splash hanya untuk kunjungan pertama di tab ini, bukan setiap kali halaman login dimuat ulang
        try {
            if (sessionStorage.getItem('ims_splash')) { document.documentElement.className += ' no-splash'; }
            sessionStorage.setItem('ims_splash', '1');
        } catch (e) {}
    </script>
</head>
<body>
<div class="splash" aria-hidden="true">
    <div class="splash-inner">
        <div class="splash-brand">
            <img src="{{ asset('icon.png') }}" alt="">
            <div>
                <div class="splash-name">IMS</div>
                <div class="splash-sub">Item Management System</div>
            </div>
        </div>
        <div class="splash-bar"></div>
    </div>
</div>
<div class="login-page">
    <section class="stock">
        <div class="rack" id="shelf">
            <div class="rack-row">
                <div class="slot" data-name="Kertas A4" data-qty="5">
                    <button type="button" class="box box--white" aria-label="Kertas A4"><i class="fa-regular fa-file-lines"></i></button>
                    <div class="tag"><span class="tag-name">Kertas A4</span><span class="qty">5</span></div>
                </div>
                <div class="slot" data-name="Pulpen" data-qty="12">
                    <button type="button" class="box" aria-label="Pulpen"><i class="fa-solid fa-pen"></i></button>
                    <div class="tag"><span class="tag-name">Pulpen</span><span class="qty">12</span></div>
                </div>
                <div class="slot" data-name="Materai" data-qty="3">
                    <button type="button" class="box box--blue" aria-label="Materai"><i class="fa-solid fa-stamp"></i></button>
                    <div class="tag"><span class="tag-name">Materai</span><span class="qty">3</span></div>
                </div>
                <div class="slot" data-name="Tinta Printer" data-qty="2">
                    <button type="button" class="box" aria-label="Tinta Printer"><i class="fa-solid fa-fill-drip"></i></button>
                    <div class="tag"><span class="tag-name">Tinta Printer</span><span class="qty">2</span></div>
                </div>
            </div>
            <div class="rack-row">
                <div class="slot" data-name="Amplop" data-qty="8">
                    <button type="button" class="box" aria-label="Amplop"><i class="fa-regular fa-envelope"></i></button>
                    <div class="tag"><span class="tag-name">Amplop</span><span class="qty">8</span></div>
                </div>
                <div class="slot" data-name="Map Folder" data-qty="6">
                    <button type="button" class="box box--blue" aria-label="Map Folder"><i class="fa-regular fa-folder"></i></button>
                    <div class="tag"><span class="tag-name">Map Folder</span><span class="qty">6</span></div>
                </div>
                <div class="slot" data-name="Stapler" data-qty="3">
                    <button type="button" class="box" aria-label="Stapler"><i class="fa-solid fa-stapler"></i></button>
                    <div class="tag"><span class="tag-name">Stapler</span><span class="qty">3</span></div>
                </div>
                <div class="slot" data-name="Gunting" data-qty="4">
                    <button type="button" class="box box--white" aria-label="Gunting"><i class="fa-solid fa-scissors"></i></button>
                    <div class="tag"><span class="tag-name">Gunting</span><span class="qty">4</span></div>
                </div>
            </div>
        </div>

        <div class="slip">
            <div class="slip-head">
                <span class="slip-title">Request</span>
                <span class="slip-count" id="slip_count">0 items</span>
            </div>
            <div class="slip-list" id="tray" aria-live="polite">
                <span class="slip-empty">No items</span>
            </div>
            <ol class="flow" id="flow">
                <li>Request</li>
                <li>Approval</li>
                <li>Finalize</li>
                <li>Done</li>
            </ol>
        </div>
    </section>

    <section class="signin">
        <div class="brand">
            <img src="{{ asset('icon.png') }}" alt="">
            <div>
                <div class="brand-name">IMS</div>
                <div class="brand-sub">Item Management System</div>
            </div>
        </div>

            <div class="alert" id="alert" role="alert" {{ $errors->any() ? '' : 'hidden' }}>
                <i class="fa-solid fa-circle-exclamation"></i>
                <span id="alert_text">{{ $errors->first() }}</span>
            </div>

            <form method="POST" action="{{ route('login') }}" id="login_form" novalidate>
                @csrf
                <div class="field">
                    <label for="nik">NIK</label>
                    <div class="control">
                        <input id="nik" type="text" name="nik" value="{{ old('nik') }}" class="@error('nik') is-invalid @enderror" required autocomplete="username" autofocus>
                    </div>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <div class="control has-toggle">
                        <input id="password" type="password" name="password" class="@error('password') is-invalid @enderror" required autocomplete="current-password">
                        <button type="button" class="toggle" id="toggle_password" aria-label="Show password" aria-pressed="false">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    <div class="hint" id="caps_hint" hidden><i class="fa-solid fa-arrow-up-from-bracket"></i> Caps Lock is on</div>
                </div>
                <label class="remember">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Remember me
                </label>
                <button type="submit" class="submit" id="submit_btn">
                    <span class="spinner" id="submit_spinner" hidden></span>
                    <span id="submit_text">Log in</span>
                </button>
            </form>

            <a class="manual" target="_blank" rel="noopener" href="{{ asset('storage/manualBook/DokumentasiAlurSistemUser.pdf') }}">
                <i class="fa-solid fa-book"></i> Manual book
            </a>
    </section>
</div>

<div class="enter" id="enter" aria-hidden="true">
    <div class="enter-inner">
        <img src="{{ asset('icon.png') }}" alt="">
        <div>
            <div class="enter-name">IMS</div>
            <div class="enter-sub" id="enter_sub">Item Management System</div>
        </div>
    </div>
</div>

<script>
(function () {
    var shelf = document.getElementById('shelf');
    var tray = document.getElementById('tray');
    var slipCount = document.getElementById('slip_count');
    var flowSteps = document.querySelectorAll('#flow li');
    var slots = {};
    var picked = {};
    var LOW = 2;

    shelf.querySelectorAll('.slot').forEach(function (slot) {
        slots[slot.dataset.name] = { el: slot, stock: parseInt(slot.dataset.qty, 10) };
    });

    function setFlow(count) {
        flowSteps.forEach(function (step, index) {
            step.classList.toggle('is-done', index < count);
        });
    }
    function renderSlot(name) {
        var slot = slots[name];
        slot.el.querySelector('.qty').textContent = slot.stock;
        slot.el.classList.toggle('is-low', slot.stock > 0 && slot.stock <= LOW);
        slot.el.classList.toggle('is-out', slot.stock === 0);
        slot.el.querySelector('.box').disabled = slot.stock === 0;
    }
    function renderTray() {
        var names = Object.keys(picked);
        var total = 0;
        tray.innerHTML = '';
        if (names.length === 0) {
            var empty = document.createElement('span');
            empty.className = 'slip-empty';
            empty.textContent = 'No items';
            tray.appendChild(empty);
        }
        names.forEach(function (name) {
            total += picked[name];
            var chip = document.createElement('button');
            chip.type = 'button';
            chip.className = 'chip';
            chip.setAttribute('aria-label', 'Remove ' + name);
            chip.dataset.name = name;
            var label = document.createElement('span');
            label.textContent = name;
            var qty = document.createElement('b');
            qty.textContent = '\u00d7' + picked[name];
            var icon = document.createElement('i');
            icon.className = 'fa-solid fa-xmark';
            chip.appendChild(label);
            chip.appendChild(qty);
            chip.appendChild(icon);
            tray.appendChild(chip);
        });
        slipCount.textContent = total + (total === 1 ? ' item' : ' items');
        setFlow(names.length > 0 ? 1 : 0);
    }
    // Klik kotak: stok di rak berkurang satu dan barangnya masuk ke slip permintaan.
    shelf.addEventListener('click', function (event) {
        var box = event.target.closest('.box');
        if (!box) return;
        var name = box.parentNode.dataset.name;
        if (slots[name].stock === 0) return;
        slots[name].stock--;
        picked[name] = (picked[name] || 0) + 1;
        box.classList.remove('is-taken');
        void box.offsetWidth;
        box.classList.add('is-taken');
        renderSlot(name);
        renderTray();
    });
    tray.addEventListener('click', function (event) {
        var chip = event.target.closest('.chip');
        if (!chip) return;
        var name = chip.dataset.name;
        slots[name].stock += picked[name];
        delete picked[name];
        renderSlot(name);
        renderTray();
    });
    Object.keys(slots).forEach(renderSlot);

    // ---------- form ----------
    var form = document.getElementById('login_form');
    var nik = document.getElementById('nik');
    var password = document.getElementById('password');
    var toggle = document.getElementById('toggle_password');
    var capsHint = document.getElementById('caps_hint');
    var alertBox = document.getElementById('alert');
    var alertText = document.getElementById('alert_text');
    var submitBtn = document.getElementById('submit_btn');
    var submitText = document.getElementById('submit_text');
    var spinner = document.getElementById('submit_spinner');
    var enter = document.getElementById('enter');
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (nik.value !== '') { password.focus(); }

    toggle.addEventListener('click', function () {
        var show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        toggle.querySelector('i').className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        password.focus();
    });
    function capsCheck(event) {
        if (event.getModifierState) {
            capsHint.hidden = !event.getModifierState('CapsLock');
        }
    }
    password.addEventListener('keydown', capsCheck);
    password.addEventListener('keyup', capsCheck);
    password.addEventListener('blur', function () { capsHint.hidden = true; });

    function showError(message) {
        alertText.textContent = message;
        alertBox.hidden = false;
    }
    function setBusy(busy) {
        submitBtn.disabled = busy;
        spinner.hidden = !busy;
        submitText.textContent = busy ? 'Logging in' : 'Log in';
    }
    function wait(ms) {
        return new Promise(function (resolve) { setTimeout(resolve, reduceMotion ? 0 : ms); });
    }
    // Setelah login berhasil: alur Request - Approval - Finalize - Done terisi, lalu layar berganti ke dashboard.
    function enterDashboard(url) {
        submitText.textContent = 'Logged in';
        spinner.hidden = true;
        var step = 0;
        function next() {
            step++;
            setFlow(step);
            if (step < flowSteps.length) {
                return wait(170).then(next);
            }
            return wait(220);
        }
        return next().then(function () {
            enter.classList.add('is-on');
            return wait(900);
        }).then(function () {
            window.location.href = url;
        });
    }

    var nativeSubmit = false;
    form.addEventListener('submit', function (event) {
        if (nativeSubmit) return;
        event.preventDefault();
        alertBox.hidden = true;
        nik.classList.remove('is-invalid');
        password.classList.remove('is-invalid');

        if (nik.value.trim() === '') {
            nik.classList.add('is-invalid');
            showError('NIK is required.');
            nik.focus();
            return;
        }
        if (password.value === '') {
            password.classList.add('is-invalid');
            showError('Password is required.');
            password.focus();
            return;
        }
        // dibuka lewat alamat lain (mis. IP kantor) sementara form mengarah ke domain utama: kirim dengan cara biasa
        var sameOrigin = true;
        try { sameOrigin = new URL(form.action, window.location.href).origin === window.location.origin; } catch (e) {}
        if (!window.fetch || !sameOrigin) {
            nativeSubmit = true;
            form.submit();
            return;
        }

        setBusy(true);
        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function (response) {
            var path = '';
            try { path = new URL(response.url).pathname; } catch (e) {}
            var backToLogin = /\/login\/?$/.test(path);

            if (response.status === 204 || (response.ok && response.redirected && !backToLogin)) {
                return enterDashboard(response.redirected ? response.url : 'home');
            }
            if (response.status === 422 || response.status === 429) {
                return response.json().then(function (body) {
                    var message = body.message || 'Login failed.';
                    if (body.errors) {
                        var first = Object.keys(body.errors)[0];
                        if (first && body.errors[first][0]) message = body.errors[first][0];
                    }
                    setBusy(false);
                    showError(message);
                    password.value = '';
                    password.classList.add('is-invalid');
                    password.focus();
                });
            }
            if (response.status === 419) {
                // token halaman sudah kedaluwarsa: muat ulang supaya dapat token baru
                window.location.reload();
                return;
            }
            // jawaban di luar dugaan: kirim form dengan cara biasa
            nativeSubmit = true;
            form.submit();
        }).catch(function () {
            setBusy(false);
            showError('Cannot reach the server. Check your connection and try again.');
        });
    });
})();
</script>
</body>
</html>
