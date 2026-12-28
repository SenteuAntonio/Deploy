<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Deploy servers | OxDes</title>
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
        main{padding:35px;max-width:1100px}
        h1{font-size:27px;margin:0 0 7px}
        .muted{color:#718276;font-size:13px}
        .button{display:inline-block;background:#6efc3f;color:#1f3525;padding:12px 17px;border-radius:9px;font-size:13px;font-weight:750}
        .top{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:25px}
        .panel{border:1px solid #e1ece3;border-radius:13px;padding:22px;background:#fff}
        table{width:100%;border-collapse:collapse;font-size:13px}
        th,td{text-align:left;padding:14px 10px;border-bottom:1px solid #edf1ed}
        th{color:#718276;font-size:11px}
        .status{display:inline-block;padding:5px 9px;border-radius:20px;background:#f0f3f0;font-size:11px}
        .success{padding:12px;background:#eff9ec;border:1px solid #d8edcf;border-radius:9px;margin-bottom:18px;font-size:13px}
        .empty{text-align:center;padding:45px 15px;color:#718276;font-size:13px}
        @media(max-width:700px){.main main{padding:20px}header{padding:15px}.top{align-items:flex-start;flex-direction:column}.panel{overflow-x:auto}}

        .mobile-menu-toggle{
            display:none;align-items:center;gap:8px;
            border:1px solid #d8e5da;border-radius:8px;
            background:#fff;color:#244b32;padding:9px 12px;
            font-size:13px;font-weight:700;cursor:pointer;
        }
        .sidebar-backdrop{display:none}
        @media(max-width:900px){
            .layout{display:block}
            #admin-sidebar{
                position:fixed;z-index:1002;left:0;top:0;bottom:0;
                width:270px;max-width:85vw;height:100vh;
                overflow-y:auto;padding:25px 17px;
                transform:translateX(-110%);
                transition:transform .25s ease;
            }
            .layout.sidebar-open #admin-sidebar{transform:translateX(0)}
            .mobile-menu-toggle{display:inline-flex}
            .sidebar-backdrop{
                display:block;position:fixed;inset:0;z-index:1001;
                background:rgba(0,0,0,.42);opacity:0;visibility:hidden;
                transition:opacity .25s ease,visibility .25s ease;
            }
            .layout.sidebar-open .sidebar-backdrop{opacity:1;visibility:visible}
            header{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
        }
        @media(prefers-reduced-motion:reduce){
            #admin-sidebar,.sidebar-backdrop{transition:none}
        }
        html[data-theme="dark"] body{background:#1f2324;color:#edf0ed}
        html[data-theme="dark"] aside,html[data-theme="dark"] .panel{background:#24292a;border-color:#3a4142;color:#edf0ed}
        html[data-theme="dark"] header,html[data-theme="dark"] td,html[data-theme="dark"] th{border-color:#3a4142}
        html[data-theme="dark"] .nav-item{color:#b6c7ba}
        html[data-theme="dark"] .nav-item.active{color:#6efc3f}
        html[data-theme="dark"] .muted,html[data-theme="dark"] th{color:#a1b2a5}

        .error {
            margin: 16px 0;
            padding: 12px 15px;
            border: 1px solid #dc7777;
            border-radius: 8px;
            background: #fff1f1;
            color: #8b2020;
        }

</style>
</head>
<body>
<div class="layout">
    <div class="sidebar-backdrop" id="sidebar-backdrop"></div>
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
            <button class="mobile-menu-toggle" id="mobile-menu-toggle"
                    type="button" aria-controls="admin-sidebar"
                    aria-expanded="false">☰ &nbsp; Menu</button>
            <span>OxDes / Management / Deploy servers</span>
        </header>
        <main>
            <div class="top">
                <div>
                    <h1>Deploy servers</h1>
                    <div class="muted">Register and manage servers that OxDes may deploy applications to.</div>
                </div>
                <a class="button" href="{{ route('admin.deployment-targets.create') }}">＋ Register target</a>
            </div>

            @if(session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="error">{{ session('error') }}</div>
            @endif

            <section class="panel">
                @if($targets->count())
                    <table>
                        <thead>
                        <tr><th>Name</th><th>Host</th><th>SSH user</th><th>Port</th><th>Status</th><th>Fingerprint</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        @foreach($targets as $target)
                            <tr>
                                <td>{{ $target->name }}</td>
                                <td>{{ $target->host }}</td>
                                <td>{{ $target->username }}</td>
                                <td>{{ $target->port }}</td>
                                <td><span class="status">{{ ucfirst($target->status) }}</span></td>
                                <td>
                                    @if($target->host_fingerprint && $target->host_fingerprint_confirmed_at)
                                        <strong>Approved</strong>
                                        <div>{{ $target->host_fingerprint }}</div>
                                    @elseif($target->discovered_host_fingerprint)
                                        <strong>Awaiting approval</strong>
                                        <div>{{ $target->discovered_host_fingerprint }}</div>

                                        @if($target->status !== \App\Models\DeploymentTarget::STATUS_DISABLED)
                                            <form method="POST"
                                                  action="{{ route('admin.deployment-targets.approve-fingerprint', $target) }}"
                                                  style="margin-top:10px"
                                                  onsubmit="return confirm('Have you independently verified this fingerprint against the target server?');">
                                                @csrf

                                                <label style="display:block;font-size:11px;margin-bottom:8px">
                                                    <input type="checkbox"
                                                           name="confirm_fingerprint"
                                                           value="1"
                                                           required>
                                                    I independently verified this fingerprint.
                                                </label>

                                                <button class="button" type="submit">
                                                    Approve fingerprint
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        Not discovered
                                    @endif
                                </td>
                                <td>
                                    @if($target->status !== \App\Models\DeploymentTarget::STATUS_DISABLED)
                                        <form method="POST"
                                              action="{{ route('admin.deployment-targets.discover-fingerprint', $target) }}"
                                              onsubmit="return confirm('Request SSH host fingerprint discovery for this target?');">
                                            @csrf
                                            <button class="button" type="submit">Discover fingerprint</button>
                                        </form>
                                    @else
                                        Disabled
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div style="margin-top:18px">{{ $targets->links() }}</div>
                @else
                    <div class="empty">
                        <h3>No deployment targets registered</h3>
                        <p>Register a server to begin the read-only verification workflow.</p>
                        <a class="button" href="{{ route('admin.deployment-targets.create') }}">Register first target</a>
                    </div>
                @endif
            </section>
        </main>
    </div>
</div>
<script>
    (() => {
        const layout = document.querySelector('.layout');
        const sidebar = document.getElementById('admin-sidebar');
        const toggle = document.getElementById('mobile-menu-toggle');
        const backdrop = document.getElementById('sidebar-backdrop');

        if (!layout || !sidebar || !toggle || !backdrop) return;

        function closeMenu() {
            layout.classList.remove('sidebar-open');
            toggle.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }

        toggle.addEventListener('click', () => {
            const isOpen = layout.classList.toggle('sidebar-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
            document.body.style.overflow = isOpen ? 'hidden' : '';
        });

        backdrop.addEventListener('click', closeMenu);
        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') closeMenu();
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 900) closeMenu();
        });
    })();
    </script>
</body>
</html>
