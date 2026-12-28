<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <script>
        (function () {
            try {
                const saved = localStorage.getItem('oxdes-theme');
                document.documentElement.dataset.theme =
                    saved === 'dark' ? 'dark' : 'light';
            } catch (_) {
                document.documentElement.dataset.theme = 'light';
            }
        })();
    </script>
    <title>OxDes | Deployment Manager</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; color: #e8eef8;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, sans-serif;
            background:
                radial-gradient(ellipse at 15% 10%, rgba(37,99,235,.19), transparent 38%),
                radial-gradient(ellipse at 90% 85%, rgba(14,165,233,.12), transparent 35%),
                #0b1220;
            display: flex; flex-direction: column;
        }
        .topbar {
            height: 76px; display: flex; align-items: center;
            justify-content: space-between; padding: 0 7%;
            border-bottom: 1px solid rgba(148,163,184,.13);
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-mark {
            width: 39px; height: 39px; border-radius: 12px;
            display: grid; place-items: center;
            background: linear-gradient(135deg,#2563eb,#06b6d4);
            color: white; font-weight: 800; font-size: 19px;
        }
        .brand-name { font-size: 17px; font-weight: 750; }
        .brand-sub { color: #8493a9; font-size: 11px; margin-top: 2px; }

        .secure { color: #64748b; font-size: 12px; }
        .topbar-actions { display:flex; align-items:center; gap:18px; }
        .oxdes-theme-toggle {
            border:1px solid #dce8df; background:#f0f8f2; color:#245b3c;
            border-radius:10px; padding:9px 13px; cursor:pointer;
            font:600 12px inherit;
        }
        .oxdes-theme-toggle:hover { background:#e3f2e7; }
        html[data-theme="light"] body {
            color:#17251d;
            background:
                radial-gradient(ellipse at 15% 10%, rgba(187,225,196,.25), transparent 38%),
                radial-gradient(ellipse at 90% 85%, rgba(216,239,221,.35), transparent 35%),
                #ffffff;
        }
        html[data-theme="light"] .topbar,
        html[data-theme="light"] footer { border-color:#e5eee7; }
        html[data-theme="light"] .brand-mark {
            background:linear-gradient(135deg,#a9d9b4,#65ad7a);
        }
        html[data-theme="light"] .brand-sub,
        html[data-theme="light"] .intro,
        html[data-theme="light"] .login-card p { color:#647568; }
        html[data-theme="light"] .eyebrow { color:#398454; }
        html[data-theme="light"] h1 span { color:#4d9863; }
        html[data-theme="light"] .feature { color:#405448; }
        html[data-theme="light"] .feature-icon {
            background:#edf7ef; color:#398454;
        }
        html[data-theme="light"] .login-card {
            background:#ffffff; border:1px solid #e1ece3;
            box-shadow:0 20px 60px rgba(35,75,46,.09);
        }
        html[data-theme="light"] .login-button {
            background:linear-gradient(100deg,#69ad79,#398454);
        }
        html[data-theme="light"] .security-note {
            border-color:#e5eee7; color:#718276;
        }
        html[data-theme="light"] footer { color:#718276; }

        html[data-theme="dark"] body {
            color:#e8eef8;
            background:
                radial-gradient(ellipse at 15% 10%, rgba(37,99,235,.19), transparent 38%),
                radial-gradient(ellipse at 90% 85%, rgba(14,165,233,.12), transparent 35%),
                #0b1220;
        }
        html[data-theme="dark"] .secure { color:#9aabc1; }
        html[data-theme="dark"] .oxdes-theme-toggle {
            background:#1b2b22; border-color:#355b40; color:#c5e8ce;
        }
        html[data-theme="dark"] .brand-mark {
            background:linear-gradient(135deg,#2563eb,#06b6d4);
        }
        html[data-theme="dark"] .eyebrow { color:#67c7f4; }
        html[data-theme="dark"] h1 span { color:#60a5fa; }
        html[data-theme="dark"] .intro { color:#9aabc1; }
        html[data-theme="dark"] .feature { color:#c5d1e1; }
        html[data-theme="dark"] .feature-icon {
            background:rgba(59,130,246,.13); color:#7dd3fc;
        }
        html[data-theme="dark"] .login-card {
            background:rgba(20,31,49,.88);
            border-color:rgba(148,163,184,.17);
        }
        html[data-theme="dark"] .login-card p { color:#91a1b7; }
        html[data-theme="dark"] .login-button {
            background:linear-gradient(100deg,#2563eb,#0891b2);
        }
        html[data-theme="dark"] .security-note { color:#8493a9; }
        html[data-theme="dark"] footer { color:#718198; }

        main {
            width: min(1120px, 88%); margin: auto; padding: 75px 0;
            display: grid; grid-template-columns: 1.2fr .8fr;
            gap: 75px; align-items: center;
        }
        .eyebrow {
            color: #67c7f4; text-transform: uppercase;
            letter-spacing: 2px; font-size: 11px; font-weight: 750;
        }
        h1 {
            font-size: clamp(38px,5.2vw,62px); line-height: 1.08;
            letter-spacing: -2.5px; margin: 20px 0;
        }
        h1 span { color: #60a5fa; }
        .intro { color: #9aabc1; font-size: 16px; line-height: 1.8; max-width: 540px; }
        .features { display: grid; gap: 17px; margin-top: 38px; }
        .feature { display: flex; gap: 13px; align-items: center; color: #c5d1e1; font-size: 14px; }
        .feature-icon {
            width: 34px; height: 34px; display: grid; place-items: center;
            border-radius: 10px; background: rgba(59,130,246,.13); color: #7dd3fc;
        }
        .login-card {
            padding: 34px; border-radius: 22px;
            background: rgba(20,31,49,.88);
            border: 1px solid rgba(148,163,184,.17);
            box-shadow: 0 25px 80px rgba(0,0,0,.28);
        }
        .login-card h2 { font-size: 23px; margin: 0 0 9px; }
        .login-card p { color: #91a1b7; font-size: 13px; line-height: 1.7; margin-bottom: 27px; }
        .login-button {
            display: flex; align-items: center; justify-content: center;
            width: 100%; padding: 14px 18px; border-radius: 11px;
            background: linear-gradient(100deg,#2563eb,#0891b2);
            color: white; text-decoration: none; font-weight: 700; font-size: 14px;
            transition: filter .2s, transform .2s;
        }
        .login-button:hover { filter: brightness(1.12); transform: translateY(-1px); }
        .security-note {
            margin-top: 22px; padding-top: 19px;
            border-top: 1px solid rgba(148,163,184,.13);
            color: #8493a9; font-size: 12px; line-height: 1.7;
        }
        footer {
            padding: 22px 7%; border-top: 1px solid rgba(148,163,184,.12);
            color: #718198; font-size: 12px;
            display: flex; justify-content: space-between; gap: 15px;
        }
        @media(max-width:760px) {
            main { grid-template-columns: 1fr; gap: 40px; padding: 55px 0; }
            .topbar { padding: 0 6%; }
            .secure { display: none; }
            footer { flex-direction: column; }
        }

        /* OxDes brand accent */
        html[data-theme="light"] .eyebrow,
        html[data-theme="dark"] .eyebrow { color:#48a927; }
        html[data-theme="light"] h1 span,
        html[data-theme="dark"] h1 span { color:#6efc3f; }
        html[data-theme="light"] .feature-icon,
        html[data-theme="dark"] .feature-icon {
            background:rgba(110,252,63,.13); color:#6efc3f;
        }
        html[data-theme="light"] .login-button,
        html[data-theme="dark"] .login-button {
            background:#6efc3f; color:#17251d;
        }
        html[data-theme="light"] .oxdes-theme-toggle,
        html[data-theme="dark"] .oxdes-theme-toggle {
            border-color:#6efc3f;
        }

    </style>
</head>
<body>
<header class="topbar">
    <div class="brand">
        <div class="brand-mark">O</div>
        <div>
            <div class="brand-name">OxDes</div>
            <div class="brand-sub">DEPLOYMENT MANAGER</div>
        </div>
    </div>
    <div class="topbar-actions">
        <div class="secure">Private administration environment</div>
        <button class="oxdes-theme-toggle" id="oxdes-theme-toggle"
                type="button" aria-label="Switch colour theme">☾ Dark mode</button>
    </div>
</header>

<main>
    <section>
        <div class="eyebrow">Infrastructure management</div>
        <h1>Deploy with<br><span>confidence.</span></h1>
        <p class="intro">
            A centralised workspace for managing application deployments,
            environments and release operations across your infrastructure.
        </p>
        <div class="features">
            <div class="feature"><div class="feature-icon">↗</div><span>Centralised deployment management</span></div>
            <div class="feature"><div class="feature-icon">⌘</div><span>Environment and application oversight</span></div>
            <div class="feature"><div class="feature-icon">✓</div><span>Administrator access with two-factor security</span></div>
        </div>
    </section>

    <section class="login-card">
        <h2>Administrator access</h2>
        <p>
            This system is restricted to authorised administrators.
            Sign in using your registered administrator account.
        </p>
        <a class="login-button" href="{{ route('login') }}">
            Continue to secure sign in &nbsp; →
        </a>
        <div class="security-note">
            <strong>Protected workspace</strong><br>
            Authentication and two-factor verification are required
            before accessing deployment operations.
        </div>
    </section>
</main>

<footer>
    <span>© {{ date('Y') }} OxDes Deployment Manager</span>
    <span>Private system · Authorised access only</span>
</footer>

<script>
(function () {
    const root = document.documentElement;
    const button = document.getElementById('oxdes-theme-toggle');

    function updateTheme(theme) {
        root.dataset.theme = theme;
        try { localStorage.setItem('oxdes-theme', theme); } catch (_) {}
        if (button) {
            button.textContent = theme === 'dark' ? '☀ Light mode' : '☾ Dark mode';
            button.setAttribute('aria-label',
                theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
        }
    }

    updateTheme(root.dataset.theme === 'dark' ? 'dark' : 'light');
    if (button) {
        button.addEventListener('click', function () {
            updateTheme(root.dataset.theme === 'dark' ? 'light' : 'dark');
        });
    }
})();
</script>
</body>
</html>
