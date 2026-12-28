<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>Register application | OxDes Deployment Manager</title>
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
        .theme-toggle { border:1px solid #dce8df; background:#f0f8f2; color:#245b3c; border-radius:10px; padding:9px 13px; cursor:pointer; font-size:12px; font-weight:650; }
        .content { max-width:1000px; margin:auto; padding:36px; }
        h1 { margin:0; font-size:27px; letter-spacing:-.8px; }
        .subtitle { color:#718276; font-size:13px; margin-top:8px; line-height:1.6; }
        .back { display:inline-block; color:#4c7957; font-size:12px; font-weight:650; margin-bottom:22px; }
        .steps { display:flex; align-items:center; gap:10px; margin:25px 0; color:#718276; font-size:11px; }
        .step { display:flex; align-items:center; gap:7px; }
        .step-number { width:25px; height:25px; display:grid; place-items:center; border-radius:50%; background:#eaf4eb; color:#56765c; font-weight:750; }
        .step.current .step-number { background:#6efc3f; color:#1f3525; }
        .step.current { color:#315b3d; font-weight:750; }
        .line { height:1px; flex:1; background:#e1eae2; }
        .panel { background:#fff; border:1px solid #e1ece3; border-radius:14px; padding:24px; margin-bottom:17px; }
        .panel-title { font-size:15px; font-weight:750; margin-bottom:5px; }
        .panel-description { color:#718276; font-size:12px; line-height:1.6; margin-bottom:21px; }
        .field-grid { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
        .field-wrap { min-width:0; }
        .field-wrap.full { grid-column:1/-1; }
        label { display:block; font-size:12px; font-weight:700; margin-bottom:8px; }
        .optional { color:#8b9b8e; font-weight:400; }
        .field { width:100%; border:1px solid #dce7de; border-radius:9px; padding:12px 13px; font:inherit; font-size:13px; outline:none; background:#fff; color:#1f2922; }
        textarea.field { min-height:85px; resize:vertical; }
        .help { color:#87978b; font-size:11px; line-height:1.6; margin-top:7px; }
        .provider { display:flex; align-items:center; gap:12px; border:1px solid #dce7de; border-radius:10px; padding:13px; }
        .github-icon { width:36px; height:36px; display:grid; place-items:center; border-radius:9px; background:#24292e; color:#fff; font-size:18px; font-weight:800; }
        .provider strong { display:block; font-size:13px; }
        .provider small { display:block; color:#718276; font-size:11px; margin-top:3px; }
        .branch-placeholder { border:1px dashed #cbdccb; border-radius:10px; padding:14px; color:#718276; font-size:12px; line-height:1.6; background:#f8fbf8; }
        .notice { border:1px solid #dcebdc; background:#f1f8f0; color:#42634a; border-radius:10px; padding:13px 15px; font-size:11px; line-height:1.7; }
        .actions { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-top:22px; }
        .secondary { display:inline-flex; justify-content:center; padding:12px 17px; border:1px solid #dce7de; border-radius:10px; color:#526b59; font-size:12px; font-weight:650; }
        .primary { border:0; border-radius:10px; background:#6efc3f; color:#1f3525; padding:13px 18px; font-size:12px; font-weight:750; cursor:not-allowed; opacity:.75; }
        @media(max-width:900px) { aside { width:205px; } .content { padding:25px 20px; } header { padding:14px 20px; } }
        @media(max-width:650px) { .layout { display:block; } aside { width:100%; padding:14px; } .brand { padding-bottom:10px; } aside nav,.nav-label { display:none; } .sidebar-bottom { border:0; padding-top:6px; } .admin-label { display:inline-block; } .logout { width:auto; float:right; } .field-grid { grid-template-columns:1fr; } .field-wrap.full { grid-column:auto; } .steps { flex-wrap:wrap; } .line { display:none; } header { align-items:flex-start; } }
        html[data-theme="dark"] body { background:#1f2324; color:#edf0ed; }
        html[data-theme="dark"] aside { background:#24292a; border-color:#343a3b; color:#edf0ed; }
        html[data-theme="dark"] .brand-mark { background:#6efc3f; color:#1f2324; }
        html[data-theme="dark"] .brand small,html[data-theme="dark"] .nav-label { color:#8ca394; }
        html[data-theme="dark"] .nav-item { color:#b6c7ba; }
        html[data-theme="dark"] .nav-item.active { color:#6efc3f; background:rgba(110,252,63,.12); border:1px solid rgba(110,252,63,.35); }
        html[data-theme="dark"] .sidebar-bottom { border-color:#34483a; }
        html[data-theme="dark"] .admin-label { color:#b6c7ba; }
        html[data-theme="dark"] .logout { color:#d9e8dc; border-color:#405746; }
        html[data-theme="dark"] header,html[data-theme="dark"] .panel { background:#24292a; border-color:#3a4142; }
        html[data-theme="dark"] .breadcrumb,html[data-theme="dark"] .subtitle,html[data-theme="dark"] .panel-description,html[data-theme="dark"] .help { color:#a1b2a5; }
        html[data-theme="dark"] .back,html[data-theme="dark"] .step.current { color:#6efc3f; }
        html[data-theme="dark"] .step-number { background:#343c36; color:#c4d4c7; }
        html[data-theme="dark"] .step.current .step-number { background:#6efc3f; color:#1f2324; }
        html[data-theme="dark"] .line { background:#3a4142; }
        html[data-theme="dark"] .field { background:#1f2324; color:#edf0ed; border-color:#46504a; }
        html[data-theme="dark"] .branch-placeholder { background:#292e2f; border-color:#46504a; color:#a1b2a5; }
        html[data-theme="dark"] .notice { background:#29352b; border-color:#405a43; color:#c9e5c9; }
        html[data-theme="dark"] .provider { border-color:#46504a; }
        html[data-theme="dark"] .provider small { color:#a1b2a5; }
        html[data-theme="dark"] .secondary { border-color:#46504a; color:#c4d4c7; }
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
            <button class="mobile-menu-toggle" type="button" aria-controls="admin-sidebar" aria-expanded="false" aria-label="Open navigation menu"><span aria-hidden="true">☰</span><span>Menu</span></button><div class="breadcrumb">OxDes / Management / Applications / Register</div><button class="theme-toggle" id="theme-toggle" type="button">☾ Dark mode</button></header>
        <main class="content">
            <a class="back" href="{{ route('admin.applications.index') }}">← Back to applications</a>
            <h1>Register application</h1>
            <div class="subtitle">Connect a GitHub codebase and choose the branch OxDes will deploy.</div>

            <div class="steps">
                <div class="step current"><span class="step-number">1</span> Application details</div>
                <div class="line"></div>
                <div class="step"><span class="step-number">2</span> Source branch</div>
                <div class="line"></div>
                <div class="step"><span class="step-number">3</span> Review</div>
            </div>

            <section class="panel">
                <div class="panel-title">Application information</div>
                <div class="panel-description">Give this codebase a name that will be easy to identify when assigning it to deployment servers.</div>
                <div class="field-grid">
                    <div class="field-wrap">
                        <label for="app-name">Application name</label>
                        <input class="field" id="app-name" placeholder="e.g. OxNet">
                        <div class="help">A unique name within this deployment manager.</div>
                    </div>
                    <div class="field-wrap">
                        <label for="app-key">Application identifier</label>
                        <input class="field" id="app-key" placeholder="e.g. oxnet" autocomplete="off">
                        <div class="help">A short identifier used internally.</div>
                    </div>
                    <div class="field-wrap full">
                        <label for="app-description">Description <span class="optional">(optional)</span></label>
                        <textarea class="field" id="app-description" placeholder="What does this application do?"></textarea>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-title">Source repository</div>
                <div class="panel-description">GitHub is the initial source provider. Provider authentication and repository discovery will be connected in the next implementation stage.</div>
                <div class="provider"><div class="github-icon">GH</div><div><strong>GitHub</strong><small>Git repository provider · Initial integration</small></div></div>
                <div class="field-grid" style="margin-top:19px">
                    <div class="field-wrap full">
                        <label for="repo-url">Repository URL</label>
                        <input class="field" id="repo-url" type="url" placeholder="https://github.com/organization/repository">
                        <div class="help">Enter the HTTPS URL of the repository you want to register.</div>
                    </div>
                    <div class="field-wrap full">
                        <label>Deployment branch</label>
                        <div class="branch-placeholder">Connect GitHub to load the repository's available branches. You will select the deployment branch before registering the application.</div>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-title">Deployment defaults</div>
                <div class="panel-description">These settings provide defaults for target servers. They can be reviewed when registering each target.</div>
                <div class="field-grid">
                    <div class="field-wrap">
                        <label for="app-root">Application root <span class="optional">(optional)</span></label>
                        <input class="field" id="app-root" placeholder="e.g. /">
                        <div class="help">Directory inside the repository containing the application.</div>
                    </div>
                    <div class="field-wrap">
                        <label for="deploy-path">Default deployment path <span class="optional">(optional)</span></label>
                        <input class="field" id="deploy-path" placeholder="Configured per target server">
                        <div class="help">The destination directory on the target server.</div>
                    </div>
                </div>
            </section>

            <div class="notice"><strong>Registration is not connected yet.</strong> This is the frontend design stage. No repository has been accessed and no application data has been saved.</div>
            <div class="actions">
                <a class="secondary" href="{{ route('admin.applications.index') }}">Cancel</a>
                <button class="primary" type="button" disabled>Continue to branch selection →</button>
            </div>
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
