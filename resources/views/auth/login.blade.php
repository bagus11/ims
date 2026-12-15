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
        html, body { height: 100%; margin: 0; }
        body {
            font-family: 'Poppins', Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #1f2d33;
            background: #fff;
            -webkit-font-smoothing: antialiased;
        }
        button { font-family: inherit; }

        .login-page { display: flex; min-height: 100%; }

        /* ---------- sisi kiri: rak barang dan daftar permintaan ---------- */
        .stock {
            flex: 1 1 58%;
            display: flex;
            flex-direction: column;
            padding: 36px 48px;
            background: #34505d;
            color: #fff;
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand img { width: 40px; height: 40px; border-radius: 8px; background: #fff; object-fit: contain; }
        .brand-name { font-size: 18px; font-weight: 600; line-height: 1.2; }
        .brand-sub { font-size: 12px; color: #c3d3da; }

        .stock-body { margin: auto 0; padding: 32px 0; max-width: 620px; width: 100%; align-self: center; }
        .section-label {
            margin: 0 0 10px;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #c3d3da;
        }
        .shelf { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        .item {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 14px;
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 8px;
            background: rgba(255, 255, 255, .06);
            color: #fff;
            font-size: 12px;
            text-align: left;
            cursor: pointer;
            transition: transform .15s ease, background-color .15s ease, border-color .15s ease;
        }
        .item i { font-size: 18px; color: #c3d3da; transition: color .15s ease; }
        .item:hover, .item:focus-visible { background: rgba(255, 255, 255, .14); border-color: rgba(255, 255, 255, .45); transform: translateY(-2px); outline: none; }
        .item:active { transform: translateY(0); }
        .item.is-picked { background: #fff; border-color: #fff; color: #1f2d33; }
        .item.is-picked i { color: #34505d; }

        .tray { margin-top: 26px; }
        .tray-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            min-height: 46px;
            padding: 8px;
            border: 1px dashed rgba(255, 255, 255, .3);
            border-radius: 8px;
        }
        .tray-empty { align-self: center; padding: 0 6px; font-size: 12px; color: #9fb5be; }
        .chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 6px 5px 12px;
            border: 0;
            border-radius: 6px;
            background: #fff;
            color: #1f2d33;
            font-size: 12px;
            cursor: pointer;
            animation: chip-in .18s ease;
        }
        .chip b { font-weight: 600; }
        .chip i { padding: 4px; font-size: 10px; color: #6b7f88; }
        .chip:hover i, .chip:focus-visible i { color: #c0392b; }
        @keyframes chip-in { from { transform: scale(.85); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        .flow { display: flex; align-items: flex-start; margin: 30px 0 0; padding: 0; list-style: none; }
        .flow li { position: relative; flex: 1; font-size: 11px; color: #9fb5be; transition: color .25s ease; }
        .flow li::before {
            content: '';
            display: block;
            width: 12px;
            height: 12px;
            margin-bottom: 8px;
            border: 2px solid #9fb5be;
            border-radius: 50%;
            background: #34505d;
            position: relative;
            z-index: 1;
            transition: background-color .25s ease, border-color .25s ease;
        }
        .flow li::after {
            content: '';
            position: absolute;
            top: 5px;
            left: 12px;
            right: 0;
            height: 2px;
            background: rgba(255, 255, 255, .22);
        }
        .flow li:last-child { flex: 0 0 auto; }
        .flow li:last-child::after { display: none; }
        .flow li.is-done { color: #fff; }
        .flow li.is-done::before { background: #fff; border-color: #fff; }
        .flow li.is-done::after { background: linear-gradient(#fff, #fff) no-repeat left / 100% 100%, rgba(255, 255, 255, .22); animation: line-in .28s ease; }
        @keyframes line-in { from { background-size: 0 100%, auto; } to { background-size: 100% 100%, auto; } }

        /* ---------- sisi kanan: form ---------- */
        .signin {
            flex: 1 1 42%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 36px 32px;
        }
        .signin-box { width: 100%; max-width: 340px; margin: 0 auto; }
        .signin h1 { margin: 0 0 24px; font-size: 22px; font-weight: 600; }
        .field { margin-bottom: 16px; }
        .field label { display: block; margin-bottom: 6px; font-size: 12px; font-weight: 500; }
        .control { position: relative; }
        .control input {
            width: 100%;
            height: 44px;
            padding: 0 14px;
            border: 1px solid #c9d3d8;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            color: #1f2d33;
            background: #fff;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        .control input:focus { outline: none; border-color: #34505d; box-shadow: 0 0 0 3px rgba(107, 146, 164, .3); }
        .control input.is-invalid { border-color: #c0392b; }
        .control.has-toggle input { padding-right: 46px; }
        .toggle {
            position: absolute;
            top: 0;
            right: 0;
            width: 44px;
            height: 44px;
            border: 0;
            background: none;
            color: #6b7f88;
            cursor: pointer;
        }
        .toggle:hover, .toggle:focus-visible { color: #1f2d33; outline: none; }
        .hint { margin-top: 6px; font-size: 12px; color: #9a6700; }
        .hint[hidden] { display: none; }
        .alert {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
            padding: 10px 12px;
            border-radius: 8px;
            background: #fdecea;
            color: #8f2a1f;
            font-size: 12px;
        }
        .alert[hidden] { display: none; }
        .alert i { margin-top: 2px; }
        .remember { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; font-size: 12px; cursor: pointer; }
        .remember input { width: 16px; height: 16px; accent-color: #34505d; }
        .submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 44px;
            border: 0;
            border-radius: 8px;
            background: #34505d;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color .15s ease;
        }
        .submit:hover { background: #2a414c; }
        .submit:focus-visible { outline: 3px solid rgba(107, 146, 164, .55); outline-offset: 2px; }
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
            margin-top: 24px;
            font-size: 12px;
            color: #34505d;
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
            background: #34505d;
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
        .enter-sub { font-size: 12px; color: #c3d3da; }

        @media (max-width: 900px) {
            .login-page { flex-direction: column; }
            .stock { flex: 0 0 auto; padding: 20px; }
            .stock-body { display: none; }
            .signin { flex: 1 1 auto; justify-content: flex-start; padding: 32px 20px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; transition-delay: 0s !important; }
        }
    </style>
</head>
<body>
<div class="login-page">
    <section class="stock">
        <div class="brand">
            <img src="{{ asset('icon.png') }}" alt="">
            <div>
                <div class="brand-name">IMS</div>
                <div class="brand-sub">Item Management System</div>
            </div>
        </div>

        <div class="stock-body">
            <p class="section-label">Stock</p>
            <div class="shelf" id="shelf">
                <button type="button" class="item" data-name="Pulpen"><i class="fa-solid fa-pen"></i>Pulpen</button>
                <button type="button" class="item" data-name="Kertas A4"><i class="fa-regular fa-file-lines"></i>Kertas A4</button>
                <button type="button" class="item" data-name="Materai"><i class="fa-solid fa-stamp"></i>Materai</button>
                <button type="button" class="item" data-name="Tinta Printer"><i class="fa-solid fa-fill-drip"></i>Tinta Printer</button>
                <button type="button" class="item" data-name="Amplop"><i class="fa-regular fa-envelope"></i>Amplop</button>
                <button type="button" class="item" data-name="Map Folder"><i class="fa-regular fa-folder"></i>Map Folder</button>
                <button type="button" class="item" data-name="Stapler"><i class="fa-solid fa-stapler"></i>Stapler</button>
                <button type="button" class="item" data-name="Gunting"><i class="fa-solid fa-scissors"></i>Gunting</button>
            </div>

            <div class="tray">
                <p class="section-label">Request</p>
                <div class="tray-list" id="tray" aria-live="polite">
                    <span class="tray-empty">No items</span>
                </div>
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
        <div class="signin-box">
            <h1>Log in</h1>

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
        </div>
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
    var flowSteps = document.querySelectorAll('#flow li');
    var picked = {};

    function setFlow(count) {
        flowSteps.forEach(function (step, index) {
            step.classList.toggle('is-done', index < count);
        });
    }
    function renderTray() {
        var names = Object.keys(picked);
        tray.innerHTML = '';
        if (names.length === 0) {
            var empty = document.createElement('span');
            empty.className = 'tray-empty';
            empty.textContent = 'No items';
            tray.appendChild(empty);
        }
        names.forEach(function (name) {
            var chip = document.createElement('button');
            chip.type = 'button';
            chip.className = 'chip';
            chip.setAttribute('aria-label', 'Remove ' + name);
            chip.dataset.name = name;
            var label = document.createElement('span');
            label.textContent = name;
            var qty = document.createElement('b');
            qty.textContent = '×' + picked[name];
            var icon = document.createElement('i');
            icon.className = 'fa-solid fa-xmark';
            chip.appendChild(label);
            chip.appendChild(qty);
            chip.appendChild(icon);
            tray.appendChild(chip);
        });
        shelf.querySelectorAll('.item').forEach(function (item) {
            item.classList.toggle('is-picked', !!picked[item.dataset.name]);
        });
        setFlow(names.length > 0 ? 1 : 0);
    }
    shelf.addEventListener('click', function (event) {
        var item = event.target.closest('.item');
        if (!item) return;
        picked[item.dataset.name] = (picked[item.dataset.name] || 0) + 1;
        renderTray();
    });
    tray.addEventListener('click', function (event) {
        var chip = event.target.closest('.chip');
        if (!chip) return;
        delete picked[chip.dataset.name];
        renderTray();
    });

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
