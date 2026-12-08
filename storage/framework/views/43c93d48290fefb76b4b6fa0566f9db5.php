<?php
    $user = auth()->user();
    $isAdmin = $user->role === 'admin';

    $menu = $isAdmin
        ? [
            ['route' => 'admin.dashboard', 'label' => 'Dashboard',             'icon' => '🏠', 'href' => route('admin.dashboard')],
            ['route' => 'admin.form',      'label' => 'Form Aspirasi',         'icon' => '📝', 'href' => route('admin.form')],
            ['route' => 'admin.status',    'label' => 'Status Penyelesaian',   'icon' => '📊', 'href' => route('admin.status')],
            ['route' => 'admin.histori',   'label' => 'Histori & Umpan Balik', 'icon' => '🕒', 'href' => route('admin.histori')],
            ['route' => 'admin.kategori',  'label' => 'Kategori',              'icon' => '🏷️', 'href' => route('admin.kategori')],
        ]
        : [
            ['route' => 'siswa.dashboard', 'label' => 'Dashboard',             'icon' => '🏠', 'href' => route('siswa.dashboard')],
            ['route' => 'siswa.buat',      'label' => 'Buat Aspirasi Baru',    'icon' => '📝', 'href' => route('siswa.buat')],
            ['route' => 'siswa.status',    'label' => 'Status Aspirasi Saya',  'icon' => '📊', 'href' => route('siswa.status')],
            ['route' => 'siswa.histori',   'label' => 'Histori & Umpan Balik', 'icon' => '🕒', 'href' => route('siswa.histori')],
        ];

    $initials = collect(explode(' ', trim($user->name)))
        ->filter()->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');

    $adaLogo = file_exists(public_path('images/logo.png'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Pengaduan Sarana Sekolah'); ?></title>
    <?php if($adaLogo): ?>
        <link rel="icon" href="<?php echo e(asset('images/logo.png')); ?>">
    <?php endif; ?>
    <style>
        :root {
            --green-dark: #0b4a45;
            --green: #0f6b60;
            --amber: #f5a623;
            --bg: #fafafa;
            --text: #1a2233;
            --muted: #6b7280;
            --line: #e5e7eb;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #e5e7eb;
            color: var(--text);
            padding: 6px;
            min-height: 100vh;
        }
        .app {
            display: flex;
            min-height: calc(100vh - 12px);
            background: var(--bg);
            border-radius: 22px;
            overflow: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: var(--green-dark);
            color: #fff;
            display: flex;
            flex-direction: column;
            padding: 22px 24px;
            flex-shrink: 0;
        }
        .brand { display: flex; align-items: center; gap: 14px; margin-bottom: 36px; }
        .brand-logo {
            width: 50px; height: 50px; border-radius: 14px;
            background: #fff; display: grid; place-items: center; font-size: 26px;
        }
        .brand-logo img { width: 36px; height: 36px; object-fit: contain; display: block; }
        .brand-name { font-weight: 700; font-size: 15px; line-height: 1.3; }

        .menu { display: flex; flex-direction: column; gap: 6px; flex: 1; }
        .menu a {
            display: flex; align-items: center; gap: 14px;
            padding: 13px 16px; border-radius: 12px;
            color: #cfe7e3; text-decoration: none; font-size: 15px;
            transition: background .15s;
        }
        .menu a:hover { background: rgba(255,255,255,.08); }
        .menu a.active { background: var(--amber); color: var(--green-dark); font-weight: 600; }
        .menu .ico { width: 22px; text-align: center; font-size: 17px; }

        .user-box {
            border-top: 1px solid rgba(255,255,255,.12);
            padding-top: 18px;
            display: flex; align-items: center; gap: 12px;
        }
        .avatar {
            width: 42px; height: 42px; border-radius: 50%;
            background: var(--amber); color: var(--green-dark);
            display: grid; place-items: center; font-weight: 700; font-size: 14px;
            flex-shrink: 0;
        }
        .user-info { flex: 1; min-width: 0; }
        .user-name { font-weight: 700; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-role { font-size: 11px; color: #a9cbc6; }
        .logout-btn {
            background: rgba(255,255,255,.1); color: #fff; border: 0;
            padding: 7px 11px; border-radius: 8px; font-size: 12px; cursor: pointer;
        }
        .logout-btn:hover { background: rgba(255,255,255,.2); }

        /* Content */
        .content { flex: 1; padding: 32px 36px; min-width: 0; }
        .page-head {
            display: flex; justify-content: space-between; align-items: flex-start;
            gap: 20px; margin-bottom: 26px;
        }
        .page-head h1 { font-size: 26px; font-weight: 800; }
        .page-head p { color: var(--muted); font-size: 14px; margin-top: 4px; }

        .btn-primary {
            background: var(--green); color: #fff; text-decoration: none;
            padding: 14px 26px; border-radius: 14px; font-weight: 700; font-size: 15px;
            box-shadow: 0 8px 20px rgba(15,107,96,.28); white-space: nowrap;
        }
        .search {
            display: flex; align-items: center; gap: 10px;
            background: #fff; border: 1px solid var(--line); border-radius: 999px;
            padding: 12px 20px; width: 340px; max-width: 100%; margin: 0;
        }
        .search input { border: 0; outline: 0; width: 100%; font-size: 14px; background: transparent; }

        /* Stat cards */
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; margin-bottom: 26px; }
        .stat {
            background: #fff; border-radius: 20px; padding: 24px 26px;
            display: flex; justify-content: space-between; align-items: center;
            border-left: 5px solid; box-shadow: 0 2px 10px rgba(0,0,0,.03);
        }
        .stat.menunggu { border-color: #d97706; }
        .stat.proses   { border-color: #0f766e; }
        .stat.selesai  { border-color: #059669; }
        .stat .num { font-size: 32px; font-weight: 800; }
        .stat .lbl { font-size: 14px; color: var(--muted); margin-top: 6px; }
        .stat .ico { font-size: 34px; }

        /* Panels */
        .panels { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; }
        .panel {
            background: #fff; border-radius: 20px; padding: 26px 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,.03); min-height: 300px;
        }
        .panel h3 { font-size: 16px; font-weight: 700; margin-bottom: 18px; }

        .list-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 14px 4px; border-bottom: 1px solid var(--line); font-size: 14px;
        }
        .feedback-row { padding: 14px 4px; border-bottom: 1px solid var(--line); }
        .feedback-row strong { display: block; font-size: 14px; margin-bottom: 4px; }
        .feedback-row span { font-size: 12px; color: var(--muted); }

        /* Badge */
        .badge {
            display: inline-block; padding: 5px 14px; border-radius: 999px;
            font-size: 12px; font-weight: 700;
        }
        .badge.selesai  { background: #dcfce7; color: #15803d; }
        .badge.proses   { background: #fef3c7; color: #b45309; }
        .badge.menunggu { background: #fee2e2; color: #b91c1c; }

        /* Table */
        table { width: 100%; border-collapse: collapse; }
        th {
            text-align: left; font-size: 12px; letter-spacing: .05em;
            color: var(--muted); text-transform: uppercase; padding: 12px 6px;
            border-bottom: 1px solid var(--line);
        }
        td { padding: 14px 6px; font-size: 14px; border-bottom: 1px solid var(--line); }

        /* Form, tombol, dan pesan */
        .alert { background: #dcfce7; color: #15803d; padding: 12px 18px; border-radius: 12px; margin-bottom: 18px; font-weight: 600; font-size: 14px; }
        label { display: block; font-size: 13px; font-weight: 600; margin: 14px 0 6px; }
        .inp { width: 100%; padding: 11px 13px; border: 1px solid var(--line); border-radius: 11px; font: inherit; background: #fff; outline: none; }
        .inp:focus { border-color: var(--green); }
        .fg { display: grid; grid-template-columns: 1fr 1fr; gap: 0 16px; }
        .err { color: #dc2626; font-size: 12px; margin-top: 4px; }
        button.btn-primary { border: 0; cursor: pointer; font: inherit; font-weight: 700; }
        .btn-sm { border: 0; cursor: pointer; background: var(--green); color: #fff; padding: 8px 14px; border-radius: 10px; font: inherit; font-size: 13px; font-weight: 600; }
        .btn-red { background: #dc2626; }

        /* Foto aspirasi */
        .thumb { width: 52px; height: 52px; object-fit: cover; border-radius: 10px; border: 1px solid var(--line); display: block; }
        .preview { display: none; max-width: 260px; max-height: 190px; border-radius: 12px; margin-top: 10px; border: 1px solid var(--line); }
        .hint { font-size: 12px; color: var(--muted); margin-top: 5px; }

        /* Nomor halaman */
        .pager { display: flex; gap: 6px; justify-content: center; margin-top: 22px; }
        .pg {
            min-width: 36px; height: 36px; padding: 0 10px; display: grid; place-items: center;
            border-radius: 10px; background: #fff; border: 1px solid var(--line);
            color: var(--text); text-decoration: none; font-size: 14px; font-weight: 600;
        }
        a.pg:hover { border-color: var(--green); color: var(--green); }
        .pg.on { background: var(--green); border-color: var(--green); color: #fff; }
        .pg.off { color: #c0c4cc; background: transparent; border-color: transparent; }

        @media (max-width: 900px) {
            .app { flex-direction: column; }
            .sidebar { width: 100%; }
            .stats, .panels, .fg { grid-template-columns: 1fr; }
            .page-head { flex-direction: column; }
            .content { padding: 22px 18px; }
        }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo">
                <?php if($adaLogo): ?>
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo">
                <?php else: ?>
                    🏫
                <?php endif; ?>
            </div>
            <div class="brand-name">Pengaduan Sarana<br>Sekolah</div>
        </div>

        <nav class="menu">
            <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($item['href']); ?>" class="<?php echo e($item['route'] && request()->routeIs($item['route']) ? 'active' : ''); ?>">
                    <span class="ico"><?php echo e($item['icon']); ?></span>
                    <?php echo e($item['label']); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        <div class="user-box">
            <div class="avatar"><?php echo e($initials); ?></div>
            <div class="user-info">
                <div class="user-name"><?php echo e($user->name); ?></div>
                <div class="user-role"><?php echo e($isAdmin ? 'Administrator' : 'Siswa'); ?></div>
            </div>
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button class="logout-btn">Logout</button>
            </form>
        </div>
    </aside>

    <main class="content">
        <?php if(session('success')): ?>
            <div class="alert">✅ <?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>
</body>
</html><?php /**PATH C:\sapras\relog\relog\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>