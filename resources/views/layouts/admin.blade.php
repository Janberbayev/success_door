<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Админ-панель') — AsphaltX</title>
    <link rel="icon" href="{{ asset('favicon-asphaltx.svg') }}" type="image/svg+xml">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{
            --bd-red:#E4363C;
            --bd-blue:#123E8F;
            --bd-navy:#0B1E3D;
            --bd-ink:#1B2430;
            --bd-muted:#6B7688;
            --bd-line:#E7EAF1;
            --bd-bg:#F5F7FB;
            --sidebar-w:260px;
        }
        *{box-sizing:border-box;}
        body{
            font-family:'Inter',sans-serif;
            background:var(--bd-bg);
            color:var(--bd-ink);
            min-height:100vh;
        }
        h1,h2,h3,h4,.brand-font{font-family:'Manrope',sans-serif;}

        .admin-sidebar{
            width:var(--sidebar-w);
            background:var(--bd-navy);
            color:#fff;
            position:fixed;
            inset:0 auto 0 0;
            z-index:1040;
            display:flex;
            flex-direction:column;
            transition:transform .25s ease;
        }
        .admin-sidebar .brand{
            display:flex;align-items:center;gap:.75rem;
            padding:1.25rem 1.25rem 1rem;
            border-bottom:1px solid rgba(255,255,255,.08);
            text-decoration:none;color:#fff;
        }
        .admin-sidebar .brand-mark{
            width:40px;height:40px;border-radius:10px;
            background:rgba(255,255,255,.1);
            display:grid;place-items:center;
            font-family:'Manrope',sans-serif;
            font-weight:800;
            font-size:.9rem;
            letter-spacing:-.04em;
            color:#fff;
            line-height:1;
        }
        .admin-sidebar .brand-title{font-weight:800;font-size:1rem;line-height:1.1;}
        .admin-sidebar .brand-title .ax-x{color:var(--bd-red);}
        .admin-sidebar .brand-sub{font-size:.65rem;letter-spacing:.12em;opacity:.65;font-weight:600;}
        .admin-nav{padding:1rem .75rem;flex:1;overflow:auto;}
        .admin-nav .nav-label{
            font-size:.68rem;letter-spacing:.1em;text-transform:uppercase;
            color:rgba(255,255,255,.45);padding:.5rem .75rem .35rem;font-weight:700;
        }
        .admin-nav .nav-link{
            color:rgba(255,255,255,.78);
            border-radius:10px;
            padding:.65rem .85rem;
            display:flex;align-items:center;gap:.65rem;
            font-weight:500;font-size:.92rem;
            margin-bottom:.2rem;
        }
        .admin-nav .nav-link i{font-size:1.05rem;width:1.25rem;text-align:center;}
        .admin-nav .nav-link:hover{background:rgba(255,255,255,.08);color:#fff;}
        .admin-nav .nav-link.active{
            background:var(--bd-blue);
            color:#fff;font-weight:600;
        }
        .admin-sidebar .sidebar-foot{
            padding:1rem 1.25rem;
            border-top:1px solid rgba(255,255,255,.08);
            font-size:.8rem;color:rgba(255,255,255,.55);
        }

        .admin-main{
            margin-left:var(--sidebar-w);
            min-height:100vh;
            display:flex;flex-direction:column;
        }
        .admin-topbar{
            background:#fff;
            border-bottom:1px solid var(--bd-line);
            padding:.85rem 1.5rem;
            display:flex;align-items:center;justify-content:space-between;gap:1rem;
            position:sticky;top:0;z-index:1020;
        }
        .admin-topbar .page-title{
            font-family:'Manrope',sans-serif;
            font-weight:800;font-size:1.15rem;color:var(--bd-navy);margin:0;
        }
        .admin-content{padding:1.5rem;}

        .stat-card{
            background:#fff;border:1px solid var(--bd-line);
            border-radius:14px;padding:1.15rem 1.25rem;
            height:100%;
        }
        .stat-card .stat-icon{
            width:44px;height:44px;border-radius:12px;
            display:grid;place-items:center;font-size:1.2rem;
        }
        .stat-card .stat-value{
            font-family:'Manrope',sans-serif;
            font-weight:800;font-size:1.65rem;color:var(--bd-navy);line-height:1.1;
        }
        .stat-card .stat-label{font-size:.82rem;color:var(--bd-muted);margin-top:.15rem;}

        .panel-card{
            background:#fff;border:1px solid var(--bd-line);
            border-radius:14px;overflow:hidden;
        }
        .panel-card .panel-head{
            padding:1rem 1.25rem;
            border-bottom:1px solid var(--bd-line);
            display:flex;align-items:center;justify-content:space-between;gap:1rem;
        }
        .panel-card .panel-head h2{
            font-size:1rem;font-weight:800;color:var(--bd-navy);margin:0;
        }
        .panel-card .panel-body{padding:1.25rem;}

        .btn-bd-red{
            background:var(--bd-red);border:1px solid var(--bd-red);color:#fff;font-weight:600;
        }
        .btn-bd-red:hover{background:#C22930;border-color:#C22930;color:#fff;}
        .btn-bd-navy{
            background:var(--bd-navy);border:1px solid var(--bd-navy);color:#fff;font-weight:600;
        }
        .btn-bd-navy:hover{background:#152A4E;border-color:#152A4E;color:#fff;}

        .badge-status{
            font-weight:600;font-size:.75rem;padding:.35rem .6rem;border-radius:999px;
        }
        .badge-new{background:#E7EEFB;color:var(--bd-blue);}
        .badge-progress{background:#FFF3CD;color:#8A6D00;}
        .badge-done{background:#D1F2E0;color:#0F7A45;}
        .badge-cancel{background:#FDE9E9;color:var(--bd-red);}

        .table-admin{margin:0;font-size:.9rem;}
        .table-admin thead th{
            background:var(--bd-bg);color:var(--bd-muted);font-weight:600;
            font-size:.75rem;text-transform:uppercase;letter-spacing:.04em;
            border-bottom:1px solid var(--bd-line);padding:.75rem 1rem;white-space:nowrap;
        }
        .table-admin td{
            padding:.85rem 1rem;vertical-align:middle;
            border-bottom:1px solid var(--bd-line);
        }
        .table-admin tbody tr:last-child td{border-bottom:0;}
        .table-admin tbody tr:hover{background:#FAFBFE;}

        .user-chip{
            display:flex;align-items:center;gap:.6rem;
        }
        .user-chip .avatar{
            width:36px;height:36px;border-radius:50%;
            background:var(--bd-blue);color:#fff;
            display:grid;place-items:center;font-weight:700;font-size:.85rem;
        }

        .sidebar-toggle{display:none;}

        @media (max-width:991.98px){
            .admin-sidebar{transform:translateX(-100%);}
            .admin-sidebar.show{transform:translateX(0);}
            .admin-main{margin-left:0;}
            .sidebar-toggle{display:inline-flex;}
            .sidebar-backdrop{
                display:none;position:fixed;inset:0;background:rgba(11,30,61,.45);z-index:1035;
            }
            .sidebar-backdrop.show{display:block;}
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<aside class="admin-sidebar" id="adminSidebar">
    <a href="{{ route('dashboard') }}" class="brand">
        <span class="brand-mark" aria-hidden="true">AX</span>
        <span>
            <span class="brand-title d-block">Asphalt<span class="ax-x">X</span></span>
            <span class="brand-sub">ADMIN PANEL</span>
        </span>
    </a>

    <nav class="admin-nav">
        <div class="nav-label">Меню</div>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i> Дашборд
        </a>
        <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
            <i class="bi bi-clipboard-check"></i> Заявки
        </a>
        <a class="nav-link" href="{{ url('/') }}" target="_blank">
            <i class="bi bi-globe2"></i> Сайт
        </a>

        <div class="nav-label mt-3">Аккаунт</div>
        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
            <i class="bi bi-person-gear"></i> Профиль
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-right"></i> Выйти
            </button>
        </form>
    </nav>

    <div class="sidebar-foot">
        © {{ date('Y') }} AsphaltX
    </div>
</aside>

<div class="admin-main">
    <header class="admin-topbar">
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-light border sidebar-toggle" id="sidebarToggle" aria-label="Меню">
                <i class="bi bi-list"></i>
            </button>
            <h1 class="page-title">@yield('page-title', 'Дашборд')</h1>
        </div>
        <div class="user-chip">
            <div class="d-none d-sm-block text-end">
                <div class="fw-semibold" style="font-size:.88rem;color:var(--bd-navy);">
                    {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                </div>
                <div style="font-size:.75rem;color:var(--bd-muted);">
                    {{ Auth::user()->getRoleNames()->first() ?? 'user' }}
                </div>
            </div>
            <span class="avatar">{{ mb_strtoupper(mb_substr(Auth::user()->first_name ?? 'A', 0, 1)) }}</span>
        </div>
    </header>

    <main class="admin-content">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        var sidebar = document.getElementById('adminSidebar');
        var backdrop = document.getElementById('sidebarBackdrop');
        var toggle = document.getElementById('sidebarToggle');
        function closeSidebar() {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        }
        if (toggle) {
            toggle.addEventListener('click', function () {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
            });
        }
        if (backdrop) backdrop.addEventListener('click', closeSidebar);
    })();
</script>
@stack('scripts')
</body>
</html>
