<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register target | OxDes</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;background:#fff;color:#1f2922;font-family:Inter,system-ui,sans-serif}
        a{color:inherit;text-decoration:none}
        .layout{min-height:100vh;display:flex}
        aside{width:250px;flex-shrink:0;background:#edf7ef;border-right:1px solid #dfebe1;padding:25px 17px;color:#244b32}
        .brand{padding:4px 9px 32px;font-weight:800}
        .brand small{display:block;color:#789481;font-size:10px;letter-spacing:1px}
        .nav-label{color:#789481;font-size:10px;font-weight:700;letter-spacing:1.5px;padding:14px 11px 9px}
        .nav-item{display:block;padding:12px 13px;border-radius:9px;color:#526b59;font-size:13px;margin-bottom:5px}
        .nav-item.active{background:rgba(110,252,63,.2);border:1px solid rgba(110,252,63,.55)}
        .main{flex:1;min-width:0}
        header{padding:20px 30px;border-bottom:1px solid #e1ece3;font-size:13px}
        main{padding:35px;max-width:850px}
        h1{font-size:27px;margin:0 0 7px}
        .muted{color:#718276;font-size:13px;line-height:1.6}
        .panel{border:1px solid #e1ece3;border-radius:13px;padding:24px;background:#fff;margin-top:24px}
        label{display:block;font-size:12px;font-weight:700;margin:17px 0 7px}
        input,textarea{width:100%;padding:12px;border:1px solid #dce7de;border-radius:8px;font:inherit;font-size:13px;background:#fff;color:#1f2922}
        textarea{min-height:150px;resize:vertical;font-family:monospace}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .error{color:#b42318;font-size:12px;margin-top:5px}
        .notice{padding:13px;background:#f1f8f0;border:1px solid #dcebdc;border-radius:9px;color:#42634a;font-size:12px;line-height:1.6;margin-top:20px}
        .actions{display:flex;justify-content:space-between;align-items:center;margin-top:23px;gap:12px}
        .button{border:0;display:inline-block;background:#6efc3f;color:#1f3525;padding:13px 18px;border-radius:9px;font-size:13px;font-weight:750;cursor:pointer}
        .back{font-size:13px;color:#526b59}
        @media(max-width:700px){.layout{display:block}aside{width:100%;padding:15px}.main main{padding:20px}header{padding:15px}.grid{grid-template-columns:1fr}}
        html[data-theme="dark"] body{background:#1f2324;color:#edf0ed}
        html[data-theme="dark"] aside,html[data-theme="dark"] .panel{background:#24292a;border-color:#3a4142;color:#edf0ed}
        html[data-theme="dark"] header{border-color:#3a4142}
        html[data-theme="dark"] .nav-item{color:#b6c7ba}
        html[data-theme="dark"] .nav-item.active{color:#6efc3f}
        html[data-theme="dark"] .muted{color:#a1b2a5}
        html[data-theme="dark"] input,html[data-theme="dark"] textarea{background:#1f2324;color:#edf0ed;border-color:#46504a}

        /* Mobile navigation drawer */
        .nav-item {
            text-decoration: none;
            cursor: pointer;
        }

        .mobile-menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1px solid #cbdccb;
            border-radius: 9px;
            background: #f0f8f2;
            color: #245b3c;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            flex-shrink: 0;
        }

        html[data-theme="dark"] .mobile-menu-toggle {
            background: #24382a;
            border-color: #405e48;
            color: #d0ebd6;
        }

        .sidebar-backdrop {
            display: none;
        }

        @media (max-width: 900px) {
            .layout {
                display: block;
            }

            .mobile-menu-toggle {
                display: inline-flex;
            }

            .layout > #admin-sidebar {
                position: fixed;
                z-index: 1001;
                top: 0;
                bottom: 0;
                left: 0;
                width: min(300px, 86vw);
                height: 100vh;
                height: 100dvh;
                max-height: 100dvh;
                overflow-y: auto;
                padding: 20px 17px;
                transform: translateX(-110%);
                transition: transform .25s ease;
                box-shadow: 12px 0 35px rgba(0,0,0,.18);
            }

            .layout.sidebar-open > #admin-sidebar {
                transform: translateX(0);
            }

            .layout > #admin-sidebar nav,
            .layout > #admin-sidebar .nav-label {
                display: block;
            }

            .sidebar-backdrop {
                display: block;
                position: fixed;
                z-index: 1000;
                inset: 0;
                background: rgba(8,15,12,.55);
                opacity: 0;
                visibility: hidden;
                transition: opacity .25s ease, visibility .25s ease;
            }

            .layout.sidebar-open .sidebar-backdrop {
                opacity: 1;
                visibility: visible;
            }

            header {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 12px;
            }

            .mobile-menu-toggle:focus-visible,
            .nav-item:focus-visible {
                outline: 3px solid #6efc3f;
                outline-offset: 2px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .layout > #admin-sidebar,
            .sidebar-backdrop {
                transition: none;
            }
        }

    </style>
</head>
<body>
<div class="layout">
    <div class="sidebar-backdrop" aria-hidden="true"></div>
    <aside id="admin-sidebar">
        <div class="brand">OxDes<small>DEPLOYMENT MANAGER</small></div>
        <nav>
            <div class="nav-label">WORKSPACE</div>
            <a class="nav-item" href="{{ route('admin.dashboard') }}">▦ &nbsp; Overview</a>
            <div class="nav-label">MANAGEMENT</div>
            <a class="nav-item" href="{{ route('admin.applications.index') }}">◇ &nbsp; Applications</a>
            <a class="nav-item active" href="{{ route('admin.deployment-targets.index') }}">▤ &nbsp; Deploy servers</a>
            <div class="nav-item">⇧ &nbsp; Deployments</div>
            <div class="nav-item">⌁ &nbsp; Activity logs</div>
            <div class="nav-label">SYSTEM</div>
            <div class="nav-item">⚙ &nbsp; Settings</div>
        </nav>
    </aside>
    <div class="main">
        <header>
            <button class="mobile-menu-toggle" type="button"
                aria-controls="admin-sidebar" aria-expanded="false"
                aria-label="Open navigation menu">
                <span aria-hidden="true">☰</span><span>Menu</span>
            </button>
            <span>OxDes / Management / Deploy servers / Register target</span>
        </header>
        <main>
            <a class="back" href="{{ route('admin.deployment-targets.index') }}">← Back to deploy servers</a>
            <h1 style="margin-top:20px">Register deployment target</h1>
            <div class="muted">Enter the SSH connection details for the server. Registration only stores the details; it does not connect to the server.</div>

            @if($errors->any())
                <div class="notice" style="background:#fff2f0;color:#9b2c22;border-color:#f3c7c2">
                    Please correct the highlighted fields. For security, the private key must be entered again if validation fails.
                </div>
            @endif

            <form method="POST" action="{{ route('admin.deployment-targets.store') }}" class="panel">
                @csrf
                <div class="grid">
                    <div>
                        <label for="name">Target name</label>
                        <input id="name" name="name" value="{{ old('name') }}" required maxlength="120" placeholder="e.g. Test deployment server">
                        @error('name')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label for="host">Server IP or hostname</label>
                        <input id="host" name="host" value="{{ old('host') }}" required maxlength="255" placeholder="e.g. 102.205.80.47">
                        @error('host')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label for="port">SSH port</label>
                        <input id="port" name="port" type="number" value="{{ old('port', 22) }}" min="1" max="65535" required>
                        @error('port')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label for="username">SSH username</label>
                        <input id="username" name="username" value="{{ old('username', 'root') }}" required maxlength="100" autocomplete="off">
                        @error('username')<div class="error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <label for="private_key">SSH private key</label>
                <textarea id="private_key" name="private_key" required autocomplete="off" spellcheck="false" placeholder="Paste the private key here"></textarea>
                @error('private_key')<div class="error">{{ $message }}</div>@enderror

                <label for="passphrase">Private-key passphrase (optional)</label>
                <input id="passphrase" name="passphrase" type="password" autocomplete="new-password">
                @error('passphrase')<div class="error">{{ $message }}</div>@enderror

                <div class="notice">
                    <strong>Security and verification:</strong> The private key and passphrase are encrypted by the application model when saved. The host fingerprint is not yet verified. No SSH login, shell command, or server change occurs during registration.
                </div>

                <div class="actions">
                    <a class="back" href="{{ route('admin.deployment-targets.index') }}">Cancel</a>
                    <button class="button" type="submit">Save target</button>
                </div>
            </form>
        </main>
    </div>
</div>

<script>
(function () {
    const layout = document.querySelector('.layout');
    const sidebar = document.getElementById('admin-sidebar');
    const toggle = document.querySelector('.mobile-menu-toggle');
    const backdrop = document.querySelector('.sidebar-backdrop');

    if (!layout || !sidebar || !toggle || !backdrop) return;

    function setOpen(open) {
        layout.classList.toggle('sidebar-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute(
            'aria-label',
            open ? 'Close navigation menu' : 'Open navigation menu'
        );

        document.body.style.overflow =
            open && window.matchMedia('(max-width: 900px)').matches
                ? 'hidden'
                : '';
    }

    toggle.addEventListener('click', function () {
        setOpen(!layout.classList.contains('sidebar-open'));
    });

    backdrop.addEventListener('click', function () {
        setOpen(false);
    });

    sidebar.querySelectorAll('nav a').forEach(function (link) {
        link.addEventListener('click', function () {
            setOpen(false);
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') setOpen(false);
    });

    window.addEventListener('resize', function () {
        if (!window.matchMedia('(max-width: 900px)').matches) {
            setOpen(false);
        }
    });
})();
</script>

</body>
</html>
