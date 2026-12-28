<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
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
    <title>Dashboard | OxDes Deployment Manager</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; background: #f5f7fb; color: #172033;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, sans-serif;
        }
        .layout { min-height: 100vh; display: flex; }
        aside {
            width: 250px; flex-shrink: 0; background: #101a2c;
            color: #d8e2f0; padding: 25px 17px;
            display: flex; flex-direction: column;
        }
        .brand { display: flex; align-items: center; gap: 11px; padding: 4px 9px 32px; }
        .brand-mark {
            width: 38px; height: 38px; border-radius: 11px;
            display: grid; place-items: center;
            background: linear-gradient(135deg,#2563eb,#06b6d4);
            color: white; font-weight: 800;
        }
        .brand strong { display: block; font-size: 16px; }
        .brand small { color: #8191aa; font-size: 10px; letter-spacing: 1px; }
        .nav-label {
            color: #71819a; font-size: 10px; font-weight: 700;
            letter-spacing: 1.5px; padding: 14px 11px 9px;
        }
        .nav-item {
            padding: 12px 13px; border-radius: 9px;
            color: #aab8cb; font-size: 13px; margin-bottom: 5px;
        }
        .nav-item.active {
            color: white; background: rgba(59,130,246,.2);
            border: 1px solid rgba(96,165,250,.17);
        }
        .sidebar-bottom { margin-top: auto; border-top: 1px solid #26344a; padding-top: 17px; }
        .admin-label { color: #aab8cb; font-size: 12px; padding: 8px 10px 13px; }
        .logout {
            width: 100%; border: 1px solid #33445c; background: transparent;
            color: #d8e2f0; padding: 11px; border-radius: 9px;
            cursor: pointer; font-size: 13px;
        }
        .logout:hover { background: #24344d; }
        .main { min-width: 0; flex: 1; }
        header {
            height: 70px; background: white; border-bottom: 1px solid #e7ebf2;
            display: flex; align-items: center; justify-content: space-between; padding: 0 35px;
        }
        header span { color: #77849a; font-size: 12px; }
        .secure { color: #16845b; font-size: 12px; font-weight: 650; }
        .content { max-width: 1350px; padding: 34px; margin: auto; }
        .heading { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; }
        h1 { margin: 0; font-size: 27px; letter-spacing: -.8px; }
        .subtitle { color: #7b879a; font-size: 13px; margin-top: 8px; }
        .date { color: #77849a; font-size: 12px; }
        .notice {
            margin: 27px 0; padding: 16px 18px; border-radius: 12px;
            background: #eef5ff; border: 1px solid #d8e8ff;
            color: #315b91; font-size: 13px; line-height: 1.6;
        }
        .section-title { font-size: 15px; font-weight: 750; margin: 30px 0 14px; }
        .cards { display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); gap: 15px; }
        .card { background: white; border: 1px solid #e8ecf3; border-radius: 13px; padding: 19px; }
        .card-label { color: #7d899b; font-size: 12px; }
        .card-value { font-size: 23px; font-weight: 750; margin-top: 13px; }
        .card-note { color: #98a2b1; font-size: 11px; margin-top: 7px; }
        .workspace { background: white; border: 1px solid #e8ecf3; border-radius: 13px; padding: 23px; }
        .empty { min-height: 135px; display: grid; place-content: center; text-align: center; gap: 8px; }
        .empty strong { font-size: 13px; }
        .empty span { color: #8b96a7; font-size: 12px; }

        .oxdes-theme-toggle {
            border:1px solid #dce8df; background:#f0f8f2; color:#245b3c;
            border-radius:10px; padding:9px 13px; cursor:pointer;
            font:600 12px inherit;
        }
        .oxdes-theme-toggle:hover { background:#e3f2e7; }

        html[data-theme="light"] body { background:#ffffff; color:#17251d; }
        html[data-theme="light"] aside {
            background:#edf7ef; color:#244b32;
            border-right:1px solid #dfebe1;
        }
        html[data-theme="light"] .brand-mark {
            background:linear-gradient(135deg,#a9d9b4,#65ad7a);
        }
        html[data-theme="light"] .brand small,
        html[data-theme="light"] .nav-label { color:#789481; }
        html[data-theme="light"] .nav-item { color:#526b59; }
        html[data-theme="light"] .nav-item.active {
            color:#245b3c; background:#dcefe0;
            border:1px solid #c8e2ce;
        }
        html[data-theme="light"] .sidebar-bottom { border-color:#d5e5d9; }
        html[data-theme="light"] .admin-label { color:#526b59; }
        html[data-theme="light"] .logout {
            border-color:#c7ddcd; color:#315b3d;
        }
        html[data-theme="light"] .logout:hover { background:#dcefe0; }
        html[data-theme="light"] header {
            background:#ffffff; border-color:#e5eee7;
        }
        html[data-theme="light"] header span,
        html[data-theme="light"] .date { color:#718276; }
        html[data-theme="light"] .secure { color:#398454; }
        html[data-theme="light"] .subtitle { color:#718276; }
        html[data-theme="light"] .notice {
            background:#eff8f0; border-color:#d8eadb; color:#315b3d;
        }
        html[data-theme="light"] .card,
        html[data-theme="light"] .workspace {
            background:#ffffff; border-color:#e1ece3;
            box-shadow:0 5px 18px rgba(35,75,46,.035);
        }
        html[data-theme="light"] .card-label,
        html[data-theme="light"] .empty span { color:#718276; }
        html[data-theme="light"] .card-note { color:#91a096; }
        html[data-theme="light"] .card-value { color:#244b32; }
        html[data-theme="light"] .oxdes-theme-toggle {
            background:#f0f8f2; border-color:#dce8df; color:#245b3c;
        }

        html[data-theme="dark"] body { background:#101713; color:#e5eee7; }
        html[data-theme="dark"] aside {
            background:#17231b; color:#e0ebe2; border-color:#2a3b2e;
        }
        html[data-theme="dark"] .brand-mark {
            background:linear-gradient(135deg,#4d9863,#286b43);
        }
        html[data-theme="dark"] .brand small,
        html[data-theme="dark"] .nav-label { color:#8ca394; }
        html[data-theme="dark"] .nav-item { color:#b6c7ba; }
        html[data-theme="dark"] .nav-item.active {
            color:#d9f2df; background:#294633; border-color:#3b6548;
        }
        html[data-theme="dark"] .sidebar-bottom { border-color:#34483a; }
        html[data-theme="dark"] .admin-label { color:#b6c7ba; }
        html[data-theme="dark"] .logout {
            border-color:#405746; color:#d9e8dc;
        }
        html[data-theme="dark"] .logout:hover { background:#2a3e30; }
        html[data-theme="dark"] header {
            background:#17211a; border-color:#2b3b2e;
        }
        html[data-theme="dark"] header span,
        html[data-theme="dark"] .date,
        html[data-theme="dark"] .subtitle { color:#9aada0; }
        html[data-theme="dark"] .secure { color:#8bd19e; }
        html[data-theme="dark"] .notice {
            background:#203629; border-color:#34563e; color:#c6e4cd;
        }
        html[data-theme="dark"] .card,
        html[data-theme="dark"] .workspace {
            background:#17211a; border-color:#2b3b2e;
            box-shadow:none;
        }
        html[data-theme="dark"] .card-label,
        html[data-theme="dark"] .empty span { color:#a1b2a5; }
        html[data-theme="dark"] .card-note { color:#829487; }
        html[data-theme="dark"] .card-value { color:#e2eee4; }
        html[data-theme="dark"] .oxdes-theme-toggle {
            background:#24382a; border-color:#405e48; color:#d0ebd6;
        }

        @media(max-width:950px) {
            aside { width: 205px; }
            .cards { grid-template-columns: repeat(2,minmax(0,1fr)); }
            .content { padding: 25px 20px; }
            header { padding: 0 20px; }
        }
        @media(max-width:620px) {
            .layout { display: block; }
            aside { width: 100%; padding: 15px; }
            .brand { padding-bottom: 12px; }
            aside nav, .nav-label { display: none; }
            .sidebar-bottom { border: 0; padding-top: 8px; }
            .admin-label { display: inline-block; }
            .logout { width: auto; float: right; }
            .cards { grid-template-columns: 1fr 1fr; gap: 9px; }
            .card { padding: 14px; }
            .card-value { font-size: 20px; }
            .heading { display: block; }
            .date { margin-top: 12px; }
        }

        /* OxDes brand accent */
        html[data-theme="light"] .nav-item.active {
            background:rgba(110,252,63,.20);
            border-color:rgba(110,252,63,.55);
            color:#244b32;
        }
        html[data-theme="light"] .secure,
        html[data-theme="light"] .card-value[style] { color:#39851f !important; }
        html[data-theme="light"] .oxdes-theme-toggle {
            border-color:#6efc3f;
        }

        /* Dark theme: charcoal, not green */
        html[data-theme="dark"] body {
            background:#1f2324;
            color:#edf0ed;
        }
        html[data-theme="dark"] aside {
            background:#24292a;
            border-color:#343a3b;
            color:#edf0ed;
        }
        html[data-theme="dark"] header {
            background:#24292a;
            border-color:#383e3f;
        }
        html[data-theme="dark"] .card,
        html[data-theme="dark"] .workspace {
            background:#292e2f;
            border-color:#3a4142;
            box-shadow:none;
        }
        html[data-theme="dark"] .notice {
            background:#292e2f;
            border-color:#465044;
            color:#dce8d9;
        }
        html[data-theme="dark"] .nav-item.active {
            color:#6efc3f;
            background:rgba(110,252,63,.12);
            border:1px solid rgba(110,252,63,.35);
        }
        html[data-theme="dark"] .brand-mark {
            background:#6efc3f;
            color:#1f2324;
        }
        html[data-theme="dark"] .secure {
            color:#6efc3f;
        }
        html[data-theme="dark"] .card-value[style] {
            color:#6efc3f !important;
        }
        html[data-theme="dark"] .oxdes-theme-toggle {
            background:#292e2f;
            border-color:#6efc3f;
            color:#6efc3f;
        }
        html[data-theme="dark"] .oxdes-theme-toggle:hover {
            background:#343b35;
        }


/* Consistent sidebar links and responsive mobile drawer */
.nav-item {
    display: block;
    width: 100%;
    text-decoration: none;
    cursor: pointer;
    transition: background .18s ease, color .18s ease;
}
a.nav-item:hover {
    background: rgba(110,252,63,.10);
}
html[data-theme="dark"] a.nav-item:hover {
    background: rgba(110,252,63,.12);
}

.mobile-menu-toggle {
    display: none;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 1px solid #cbdccb;
    border-radius: 9px;
    background: #f0f8f2;
    color: #245b3c;
    padding: 9px 12px;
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

    .layout > aside {
        position: fixed;
        z-index: 1001;
        top: 0;
        bottom: 0;
        left: 0;
        width: min(300px, 86vw);
        height: 100dvh;
        max-height: 100dvh;
        overflow-y: auto;
        padding: 20px 17px;
        transform: translateX(-105%);
        transition: transform .25s ease;
        box-shadow: 12px 0 35px rgba(0,0,0,.18);
    }

    .layout.sidebar-open > aside {
        transform: translateX(0);
    }

    .layout > aside nav,
    .layout > aside .nav-label {
        display: block;
    }

    .layout > aside .brand {
        padding-bottom: 25px;
    }

    .layout > aside .sidebar-bottom {
        margin-top: auto;
        padding-top: 17px;
    }

    .layout > aside .admin-label {
        display: block;
    }

    .layout > aside .logout {
        width: 100%;
        float: none;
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
        gap: 12px;
    }

    .mobile-menu-toggle:focus-visible,
    .nav-item:focus-visible {
        outline: 3px solid #6efc3f;
        outline-offset: 2px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .layout > aside,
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
        <div class="brand">
            <div class="brand-mark">O</div>
            <div><strong>OxDes</strong><small>DEPLOYMENT MANAGER</small></div>
        </div>

        <nav>
            <div class="nav-label">WORKSPACE</div>
            <div class="nav-item active">▦ &nbsp; Overview</div>
            <div class="nav-label">MANAGEMENT</div>
            <a class="nav-item" href="{{ route('admin.applications.index') }}">◇ &nbsp; Applications</a>
            <a class="nav-item" href="{{ route('admin.deployment-targets.index') }}">▤ &nbsp; Deploy servers</a>
            <div class="nav-item">⇧ &nbsp; Deployments</div>
            <div class="nav-item">⌁ &nbsp; Activity logs</div>
            <div class="nav-label">SYSTEM</div>
            <div class="nav-item">⚙ &nbsp; Settings</div>
        </nav>

        <div class="sidebar-bottom">
            <div class="admin-label">
                Signed in as<br><strong>{{ auth()->user()->name }}</strong>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout" type="submit">↪ &nbsp; Sign out</button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header>
            <button class="mobile-menu-toggle" type="button" aria-controls="admin-sidebar" aria-expanded="false" aria-label="Open navigation menu"><span aria-hidden="true">☰</span><span>Menu</span></button>
            <span>OxDes / Overview</span>
            <div style="display:flex;align-items:center;gap:16px;">
                <div class="secure">● &nbsp; Secure administrator session</div>
                <button class="oxdes-theme-toggle" id="oxdes-theme-toggle"
                        type="button" aria-label="Switch colour theme">☾ Dark mode</button>
            </div>
        </header>

        <main class="content">
            <div class="heading">
                <div>
                    <h1>Deployment overview</h1>
                    <div class="subtitle">Manage applications and deployment infrastructure from one workspace.</div>
                </div>
                <div class="date">{{ now()->format('D, d M Y') }}</div>
            </div>

            <div class="notice">
                <strong>Welcome to OxDes.</strong>
                Your administrator workspace is ready. Application, server and deployment
                integrations will appear here as their management modules are implemented.
            </div>

            <div class="section-title">Infrastructure overview</div>
            <div class="cards">
                <div class="card">
                    <div class="card-label">Registered applications</div>
                    <div class="card-value">—</div>
                    <div class="card-note">Awaiting application module</div>
                </div>
                <div class="card">
                    <div class="card-label">Connected servers</div>
                    <div class="card-value">—</div>
                    <div class="card-note">Awaiting server integration</div>
                </div>
                <div class="card">
                    <div class="card-label">Deployments</div>
                    <div class="card-value">—</div>
                    <div class="card-note">Awaiting deployment engine</div>
                </div>
                <div class="card">
                    <div class="card-label">System status</div>
                    <div class="card-value" style="font-size:18px;color:#16845b">Workspace ready</div>
                    <div class="card-note">Deployment services not yet connected</div>
                </div>
            </div>

            <div class="section-title">Workspace activity</div>
            <div class="workspace">
                <div class="empty">
                    <strong>No deployment activity yet</strong>
                    <span>Deployment history will appear here when the deployment engine is connected.</span>
                </div>
            </div>
        </main>
    </div>
</div>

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
        toggle.setAttribute('aria-label',
            open ? 'Close navigation menu' : 'Open navigation menu');
        document.body.style.overflow =
            open && window.matchMedia('(max-width: 650px)').matches
                ? 'hidden' : '';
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
        if (!window.matchMedia('(max-width: 650px)').matches) {
            setOpen(false);
        }
    });
})();
</script>

</body>
</html>
