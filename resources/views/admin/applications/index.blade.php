<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>Applications | OxDes Deployment Manager</title>
    <script>
        (function () {
            try {
                document.documentElement.dataset.theme =
                    localStorage.getItem('oxdes-theme') === 'dark' ? 'dark' : 'light';
            } catch (_) {}
        })();
    </script>
    <style>
        * { box-sizing:border-box; }
        body { margin:0; background:#fff; color:#1f2922; font-family:Inter,ui-sans-serif,system-ui,sans-serif; }
        a { color:inherit; text-decoration:none; }
        .layout { min-height:100vh; display:flex; }
        aside { width:250px; flex-shrink:0; background:#edf7ef; border-right:1px solid #dfebe1; padding:25px 17px; display:flex; flex-direction:column; color:#244b32; }
        .brand { display:flex; align-items:center; gap:11px; padding:4px 9px 32px; }
        .brand-mark { width:38px; height:38px; border-radius:11px; display:grid; place-items:center; background:#6efc3f; color:#1f2324; font-weight:850; }
        .brand strong { display:block; font-size:16px; }
        .brand small { color:#789481; font-size:10px; letter-spacing:1px; }
        .nav-label { color:#789481; font-size:10px; font-weight:700; letter-spacing:1.5px; padding:14px 11px 9px; }
        .nav-item { display:block; padding:12px 13px; border-radius:9px; color:#526b59; font-size:13px; margin-bottom:5px; }
        .nav-item.active { color:#244b32; background:rgba(110,252,63,.2); border:1px solid rgba(110,252,63,.55); }
        .sidebar-bottom { margin-top:auto; border-top:1px solid #d5e5d9; padding-top:17px; }
        .admin-label { color:#526b59; font-size:12px; padding:8px 10px 13px; }
        .logout { width:100%; border:1px solid #c7ddcd; background:transparent; color:#315b3d; padding:11px; border-radius:9px; cursor:pointer; font-size:13px; }
        .main { min-width:0; flex:1; }
        header { min-height:70px; background:white; border-bottom:1px solid #e5eee7; display:flex; align-items:center; justify-content:space-between; gap:15px; padding:14px 35px; }
        .breadcrumb { color:#718276; font-size:12px; }
        .header-actions { display:flex; align-items:center; gap:12px; }
        .secure { color:#398454; font-size:12px; font-weight:650; }
        .theme-toggle { border:1px solid #dce8df; background:#f0f8f2; color:#245b3c; border-radius:10px; padding:9px 13px; cursor:pointer; font-size:12px; font-weight:650; }
        .content { max-width:1350px; margin:auto; padding:36px; }
        .heading { display:flex; justify-content:space-between; align-items:center; gap:20px; margin-bottom:27px; }
        h1 { margin:0; font-size:27px; letter-spacing:-.8px; }
        .subtitle { color:#718276; font-size:13px; margin-top:8px; line-height:1.6; }
        .primary { display:inline-flex; align-items:center; justify-content:center; gap:8px; border:0; border-radius:10px; background:#6efc3f; color:#1f3525; padding:12px 17px; font-size:13px; font-weight:750; cursor:pointer; }
        .primary:hover { filter:brightness(.96); }
        .stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:15px; margin-bottom:25px; }
        .stat,.panel { background:#fff; border:1px solid #e1ece3; border-radius:14px; }
        .stat { padding:19px; }
        .stat-label { color:#718276; font-size:12px; }
        .stat-value { margin-top:10px; font-size:25px; font-weight:750; }
        .panel { overflow:hidden; }
        .panel-head { display:flex; align-items:center; justify-content:space-between; gap:15px; padding:19px 21px; border-bottom:1px solid #edf1ed; }
        .panel-head strong { font-size:14px; }
        .search { width:min(300px,100%); border:1px solid #dce7de; border-radius:9px; padding:10px 12px; font:inherit; font-size:12px; outline:none; }
        .search:focus,.field:focus { border-color:#6ecb52; box-shadow:0 0 0 3px rgba(110,252,63,.12); }
        .empty { min-height:280px; display:grid; place-content:center; justify-items:center; text-align:center; padding:30px; }
        .empty-icon { width:58px; height:58px; display:grid; place-items:center; border-radius:17px; background:#eff9ed; color:#39851f; font-size:26px; margin-bottom:17px; }
        .empty strong { font-size:15px; }
        .empty p { max-width:390px; color:#718276; font-size:12px; line-height:1.7; margin:9px 0 20px; }
        .hint { color:#8b9b8e; font-size:11px; margin-top:17px; }
        @media(max-width:900px) { aside { width:205px; } .content { padding:25px 20px; } header { padding:14px 20px; } }
        @media(max-width:650px) { .layout { display:block; } aside { width:100%; padding:14px; } .brand { padding-bottom:10px; } aside nav,.nav-label { display:none; } .sidebar-bottom { border:0; padding-top:6px; } .admin-label { display:inline-block; } .logout { width:auto; float:right; } .heading { align-items:flex-start; flex-direction:column; } .stats { grid-template-columns:1fr 1fr; } header { align-items:flex-start; flex-direction:column; } }
        html[data-theme="dark"] body { background:#1f2324; color:#edf0ed; }
        html[data-theme="dark"] aside { background:#24292a; border-color:#343a3b; color:#edf0ed; }
        html[data-theme="dark"] .brand-mark { background:#6efc3f; color:#1f2324; }
        html[data-theme="dark"] .brand small,html[data-theme="dark"] .nav-label { color:#8ca394; }
        html[data-theme="dark"] .nav-item { color:#b6c7ba; }
        html[data-theme="dark"] .nav-item.active { color:#6efc3f; background:rgba(110,252,63,.12); border:1px solid rgba(110,252,63,.35); }
        html[data-theme="dark"] .sidebar-bottom { border-color:#34483a; }
        html[data-theme="dark"] .admin-label { color:#b6c7ba; }
        html[data-theme="dark"] .logout { color:#d9e8dc; border-color:#405746; }
        html[data-theme="dark"] header,html[data-theme="dark"] .stat,html[data-theme="dark"] .panel { background:#24292a; border-color:#3a4142; }
        html[data-theme="dark"] .panel-head { border-color:#3a4142; }
        html[data-theme="dark"] .breadcrumb,html[data-theme="dark"] .subtitle,html[data-theme="dark"] .stat-label { color:#a1b2a5; }
        html[data-theme="dark"] .empty p,html[data-theme="dark"] .hint { color:#9aada0; }
        html[data-theme="dark"] .empty-icon { background:#303a32; color:#6efc3f; }
        html[data-theme="dark"] .search { background:#1f2324; color:#edf0ed; border-color:#46504a; }
        html[data-theme="dark"] .theme-toggle { background:#292e2f; border-color:#6efc3f; color:#6efc3f; }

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
        <div class="brand"><div class="brand-mark">O</div><div><strong>OxDes</strong><small>DEPLOYMENT MANAGER</small></div></div>
        <nav>
            <div class="nav-label">WORKSPACE</div>
            <a class="nav-item" href="{{ route('admin.dashboard') }}">▦ &nbsp; Overview</a>
            <div class="nav-label">MANAGEMENT</div>
            <a class="nav-item active" href="{{ route('admin.applications.index') }}">◇ &nbsp; Applications</a>
            <a class="nav-item" href="{{ route('admin.deployment-targets.index') }}">▤ &nbsp; Deploy servers</a>
            <div class="nav-item">⇧ &nbsp; Deployments</div>
            <div class="nav-item">⌁ &nbsp; Activity logs</div>
            <div class="nav-label">SYSTEM</div>
            <div class="nav-item">⚙ &nbsp; Settings</div>
        </nav>
        <div class="sidebar-bottom">
            <div class="admin-label">Signed in as<br><strong>{{ auth()->user()->name }}</strong></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout" type="submit">↪ &nbsp; Sign out</button></form>
        </div>
    </aside>
    <div class="main">
        <header>
            <button class="mobile-menu-toggle" type="button" aria-controls="admin-sidebar" aria-expanded="false" aria-label="Open navigation menu"><span aria-hidden="true">☰</span><span>Menu</span></button>
            <div class="breadcrumb">OxDes / Management / Applications</div>
            <div class="header-actions"><div class="secure">● &nbsp; Secure administrator session</div><button class="theme-toggle" id="theme-toggle" type="button">☾ Dark mode</button></div>
        </header>
        <main class="content">
            <div class="heading">
                <div><h1>Applications</h1><div class="subtitle">Register and manage the codebases you want OxDes to deploy.</div></div>
                <a class="primary" href="{{ route('admin.applications.create') }}">＋ Add new application</a>
            </div>
            <div class="stats">
                <div class="stat"><div class="stat-label">Registered applications</div><div class="stat-value">—</div></div>
                <div class="stat"><div class="stat-label">Configured branches</div><div class="stat-value">—</div></div>
                <div class="stat"><div class="stat-label">Ready for deployment</div><div class="stat-value">—</div></div>
            </div>
            <section class="panel">
                <div class="panel-head"><strong>Registered applications</strong><input class="search" type="search" placeholder="Search applications…" aria-label="Search applications" disabled></div>
                <div class="empty">
                    <div class="empty-icon">⌘</div>
                    <strong>No applications registered yet</strong>
                    <p>Start by adding a GitHub repository and choosing the branch OxDes should use for deployments.</p>
                    <a class="primary" href="{{ route('admin.applications.create') }}">＋ Register your first application</a>
                    <div class="hint">Application records will appear here after registration is connected to the backend.</div>
                </div>
            </section>
        </main>
    </div>
</div>
<script>
(function () {
    const root = document.documentElement;
    const button = document.getElementById('theme-toggle');
    function apply(theme) {
        root.dataset.theme = theme;
        try { localStorage.setItem('oxdes-theme', theme); } catch (_) {}
        button.textContent = theme === 'dark' ? '☀ Light mode' : '☾ Dark mode';
    }
    apply(root.dataset.theme === 'dark' ? 'dark' : 'light');
    button.addEventListener('click', () => apply(root.dataset.theme === 'dark' ? 'light' : 'dark'));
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
