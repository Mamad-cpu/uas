<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AromaFresh Laundry - Sistem manajemen layanan laundry profesional">
    <title><?= isset($title) ? $title . ' | ' : '' ?>AromaFresh Laundry</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #6366f1 50%, #8b5cf6 100%);
            --secondary-gradient: linear-gradient(135deg, #06b6d4 0%, #0db8a6 100%);
            --sidebar-bg: #090d16;
            --sidebar-border: rgba(255, 255, 255, 0.06);
            --card-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.02);
            --card-shadow-hover: 0 20px 40px -15px rgba(99, 102, 241, 0.12), 0 0 1px rgba(99, 102, 241, 0.2);
            --transition-smooth: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            --surface-bg: #f8fafc;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --border-color: rgba(226, 232, 240, 0.8);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html {
            overflow-y: scroll;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--surface-bg);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
        }

        /* Override teal icons and colors globally to fit new theme */
        i[style*="#0d9488"],
        i[style*="0d9488"],
        span[style*="#0d9488"],
        span[style*="0d9488"],
        a[style*="#0d9488"],
        a[style*="0d9488"],
        h6 i[style*="#0d9488"] {
            color: #6366f1 !important;
        }

        /* SIDEBAR */
        .sidebar {
            width: 280px;
            background: var(--sidebar-bg);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: var(--transition-smooth);
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--sidebar-border);
        }

        .sidebar-brand {
            padding: 30px 24px;
            border-bottom: 1px solid var(--sidebar-border);
        }

        .sidebar-brand h4 {
            color: #fff;
            font-weight: 800;
            font-size: 1.35rem;
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .sidebar-brand h4 .brand-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(139, 92, 246, 0.2) 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: #a5b4fc;
            transition: var(--transition-smooth);
        }

        .sidebar-brand:hover h4 .brand-icon {
            transform: rotate(15deg) scale(1.05);
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.3) 0%, rgba(139, 92, 246, 0.3) 100%);
            border-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.3);
        }

        .sidebar-brand small {
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 500;
            display: block;
            margin-top: 6px;
            padding-left: 54px;
            letter-spacing: 0.3px;
        }

        .sidebar-menu {
            padding: 24px 16px;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-menu .menu-label {
            color: #475569;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .sidebar-menu .nav-link {
            color: #94a3b8;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 0.88rem;
            transition: var(--transition-smooth);
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            border: 1px solid transparent;
        }

        .sidebar-menu .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.04);
            border-color: rgba(255, 255, 255, 0.02);
            transform: translateX(4px);
        }

        .sidebar-menu .nav-link.active {
            color: #fff;
            background: var(--primary-gradient);
            box-shadow: 0 4px 18px rgba(99, 102, 241, 0.3);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .sidebar-menu .nav-link i {
            font-size: 1.15rem;
            width: 24px;
            text-align: center;
            transition: var(--transition-smooth);
        }

        .sidebar-menu .nav-link:hover i {
            transform: scale(1.1);
        }

        .sidebar-footer {
            padding: 20px 24px;
            border-top: 1px solid var(--sidebar-border);
        }

        .sidebar-footer p {
            color: #475569;
            font-size: 0.72rem;
            text-align: center;
            margin: 0;
            font-weight: 500;
        }

        .main-content {
            margin-left: 280px;
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .top-navbar {
            background: rgba(255, 255, 255, 0.8);
            padding: 18px 32px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 500;
            backdrop-filter: blur(20px);
        }

        .page-title-area h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }

        .page-title-area .breadcrumb {
            margin: 0;
            font-size: 0.8rem;
        }

        .page-title-area .breadcrumb-item a {
            color: var(--text-secondary);
            text-decoration: none;
        }

        .page-title-area .breadcrumb-item.active {
            color: #6366f1;
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .navbar-actions .btn-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            transition: var(--transition-smooth);
            cursor: pointer;
            text-decoration: none;
        }

        .navbar-actions .btn-icon:hover {
            background: #f1f5f9;
            color: var(--text-primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .btn-logout {
            border-color: #fee2e2 !important;
            color: #dc2626 !important;
        }

        .btn-logout:hover {
            background: #fee2e2 !important;
            color: #dc2626 !important;
            box-shadow: 0 4px 10px rgba(220, 38, 38, 0.1) !important;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 8px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary-gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 0.85rem;
            box-shadow: 0 4px 10px rgba(99, 102, 241, 0.2);
            border: 2px solid #fff;
        }

        .user-info .user-name {
            font-weight: 700;
            font-size: 0.88rem;
            color: var(--text-primary);
            line-height: 1.2;
        }

        .user-info .user-role {
            font-size: 0.72rem;
            color: var(--text-secondary);
            text-transform: capitalize;
            font-weight: 600;
            margin-top: 2px;
        }

        .content-area {
            padding: 32px;
            flex: 1;
        }

        /* CARD STYLES */
        .card {
            border: none !important;
            border-radius: 16px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05), 0 0 0 1px rgba(0, 0, 0, 0.02);
            transition: var(--transition-smooth);
            overflow: hidden;
            background: #fff;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.08), 0 4px 12px -4px rgba(0, 0, 0, 0.03);
        }

        .card-header {
            background: transparent;
            border: none;
            padding: 24px 28px 12px 28px;
        }

        .card-header h5, .card-header h6 {
            font-size: 1.05rem;
            font-weight: 700 !important;
            color: var(--text-primary);
        }

        .card-body {
            padding: 28px;
        }

        /* BUTTONS */
        .btn-primary-gradient {
            background: var(--primary-gradient);
            border: none;
            color: #fff !important;
            padding: 11px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.88rem;
            transition: var(--transition-smooth);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.2);
        }

        .btn-primary-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(99, 102, 241, 0.35);
            color: #fff;
        }

        .btn-action {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition-smooth);
            font-size: 0.9rem;
        }

        .btn-action:hover {
            transform: translateY(-3px) scale(1.05);
        }

        .btn-edit { background: #e0f2fe; color: #0284c7; }
        .btn-edit:hover { background: #0284c7; color: #fff; box-shadow: 0 4px 15px rgba(2, 132, 199, 0.3); }

        .btn-delete { background: #fee2e2; color: #dc2626; }
        .btn-delete:hover { background: #dc2626; color: #fff; box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3); }

        .btn-view { background: #ede9fe; color: #6d28d9; }
        .btn-view:hover { background: #6d28d9; color: #fff; box-shadow: 0 4px 15px rgba(109, 40, 217, 0.3); }

        .btn-status { background: #fef3c7; color: #d97706; }
        .btn-status:hover { background: #d97706; color: #fff; box-shadow: 0 4px 15px rgba(217, 119, 6, 0.3); }

        /* TABLES */
        .table { margin: 0; }

        .table thead th {
            background: #f8fafc;
            border-bottom: 2px solid #f1f5f9;
            color: var(--text-secondary);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 16px 20px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 18px 20px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.88rem;
            color: var(--text-primary);
        }

        .table tbody tr {
            transition: var(--transition-smooth);
        }

        .table tbody tr:hover { background: #f8fafc; }

        /* STATUS BADGES */
        .badge-status {
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-status::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
            background: currentColor;
        }

        .badge-aktif, .badge-selesai, .badge-diambil { background: #dcfce7 !important; color: #15803d !important; }
        .badge-nonaktif { background: #fee2e2 !important; color: #b91c1c !important; }
        .badge-antrian { background: #fef3c7 !important; color: #b45309 !important; }
        .badge-proses { background: #e0f2fe !important; color: #0369a1 !important; }

        /* FORMS & INPUTS */
        .form-control, .form-select {
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            padding: 11px 16px;
            font-size: 0.88rem;
            transition: var(--transition-smooth);
            background-color: #fff;
        }

        .form-control:focus, .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
            outline: none;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.82rem;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        .form-text {
            font-size: 0.75rem;
            color: var(--text-secondary);
        }

        /* ALERTS */
        .alert {
            border-radius: 14px;
            border: 1px solid transparent;
            padding: 18px 24px;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
        }

        .alert-success { 
            background: #dcfce7; 
            border-color: #bbf7d0;
            color: #15803d; 
        }
        .alert-danger { 
            background: #fee2e2; 
            border-color: #fecaca;
            color: #b91c1c; 
        }

        /* STAT CARDS */
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05), 0 0 0 1px rgba(0, 0, 0, 0.02);
            transition: var(--transition-smooth);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.08), 0 4px 12px -4px rgba(0, 0, 0, 0.03);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 16px;
            transition: var(--transition-smooth);
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.05);
        }

        .stat-card .stat-value {
            font-size: 1.85rem;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1.1;
        }

        .stat-card .stat-label {
            font-size: 0.78rem;
            color: var(--text-secondary);
            font-weight: 600;
            margin-top: 6px;
        }

        /* Stat Card Colors */
        .stat-purple .stat-icon { background: rgba(99, 102, 241, 0.08) !important; color: #4f46e5 !important; }
        .stat-blue .stat-icon { background: rgba(59, 130, 246, 0.08) !important; color: #2563eb !important; }
        .stat-green .stat-icon { background: rgba(34, 197, 94, 0.08) !important; color: #16a34a !important; }
        .stat-orange .stat-icon { background: rgba(249, 115, 22, 0.08) !important; color: #ea580c !important; }

        /* EMPTY STATES */
        .empty-state {
            text-align: center;
            padding: 60px 24px;
        }

        .empty-state i { 
            font-size: 3.5rem; 
            color: #cbd5e1; 
            margin-bottom: 16px;
            display: inline-block; 
        }
        .empty-state h5 { color: var(--text-primary); font-weight: 700; }
        .empty-state p { color: var(--text-secondary); font-size: 0.88rem; max-width: 400px; margin: 8px auto 0; }

        .price-tag { font-weight: 700; color: #4f46e5; }

        .main-footer {
            padding: 24px 32px;
            border-top: 1px solid #e2e8f0;
            background: #fff;
            margin-top: auto;
        }

        .main-footer p { margin: 0; font-size: 0.78rem; color: var(--text-secondary); font-weight: 500; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fadeInUp { animation: fadeInUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animate-delay-1 { animation-delay: 0.05s; }
        .animate-delay-2 { animation-delay: 0.1s; }
        .animate-delay-3 { animation-delay: 0.15s; }
        .animate-delay-4 { animation-delay: 0.2s; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
            .content-area { padding: 20px 16px; }
            .top-navbar { padding: 14px 16px; }
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* DROPDOWN MENU CUSTOMIZATION */
        .dropdown-menu .dropdown-item {
            transition: var(--transition-smooth);
        }
        .dropdown-menu .dropdown-item:hover {
            background-color: #f1f5f9;
        }
        .dropdown-menu .dropdown-item.text-danger:hover {
            background-color: #fee2e2 !important;
        }
    </style>
</head>
<body>

    <?php
        $currentUrl = uri_string();
        $menuItems = [
            ['url' => 'dashboard', 'icon' => 'bi-speedometer2',              'label' => 'Dashboard'],
            ['url' => 'layanan',   'icon' => 'bi-clipboard2-check-fill',     'label' => 'Paket Layanan'],
            ['url' => 'member',    'icon' => 'bi-person-vcard-fill',        'label' => 'Data Member'],
            ['url' => 'pesanan',   'icon' => 'bi-receipt-cutoff',           'label' => 'Pesanan Laundry'],
            ['url' => 'cart',      'icon' => 'bi-basket-fill',              'label' => 'Keranjang Belanja'],
        ];

        // Only Admin can see Laporan and Pengaturan
        $otherItems = [];
        if (session()->get('user_role') === 'admin') {
            $otherItems = [
                ['url' => 'laporan',   'icon' => 'bi-pie-chart-fill',   'label' => 'Laporan'],
                ['url' => 'pengaturan','icon' => 'bi-sliders2',         'label' => 'Pengaturan'],
            ];
        }
        $cartLib   = new \App\Libraries\Cart();
        $cartCount = 0;
        if ($cartLib->contents()) {
            foreach ($cartLib->contents() as $item) {
                $cartCount += $item['qty'];
            }
        }
    ?>

    <aside class="sidebar">
        <div class="sidebar-brand">
            <h4>
                <span class="brand-icon">
                    <i class="bi bi-stars"></i>
                </span>
                AromaFresh
            </h4>
            <small>Laundry Management System</small>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-label">Menu Utama</div>
            <?php foreach ($menuItems as $item): ?>
                <a href="<?= base_url('/' . $item['url']) ?>"
                   class="nav-link <?= (strpos($currentUrl, $item['url']) === 0) ? 'active' : '' ?>"
                   style="position: relative;">
                    <i class="bi <?= $item['icon'] ?>"></i>
                    <?= $item['label'] ?>
                    <?php if ($item['url'] === 'cart' && $cartCount > 0) : ?>
                        <span style="margin-left:auto; background:#ef4444; color:#fff;
                                     border-radius:10px; padding:1px 7px;
                                     font-size:0.68rem; font-weight:700;">
                            <?= $cartCount ?>
                        </span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>

            <?php if (!empty($otherItems)) : ?>
                <div class="menu-label mt-4">Lainnya</div>
                <?php foreach ($otherItems as $item): ?>
                    <a href="<?= base_url('/' . $item['url']) ?>"
                       class="nav-link <?= (strpos($currentUrl, $item['url']) === 0) ? 'active' : '' ?>">
                        <i class="bi <?= $item['icon'] ?>"></i>
                        <?= $item['label'] ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <p>&copy; <?= date('Y') ?> AromaFresh Laundry</p>
        </div>
    </aside>

    <main class="main-content">
        <header class="top-navbar">
            <div class="page-title-area d-flex align-items-center">
                <h4 class="mb-0 fw-bold text-dark" style="font-size: 1.25rem;">Halo, <?= esc(session()->get('user_nama') ?? 'Admin') ?>!</h4>
            </div>
            <div class="navbar-actions">
                <a href="<?= base_url('/cart') ?>" class="btn-icon position-relative" title="Keranjang Belanja"
                   style="border-color: #ede9fe; color:#7c3aed; text-decoration:none;">
                    <i class="bi bi-cart3"></i>
                    <?php if ($cartCount > 0) : ?>
                        <span id="cartBadge"
                               style="position:absolute; top:-6px; right:-6px;
                                      background:#ef4444; color:#fff;
                                      border-radius:50%; width:18px; height:18px;
                                      font-size:0.65rem; font-weight:700;
                                      display:inline-flex; align-items:center; justify-content:center;
                                      line-height:1;">
                            <?= $cartCount ?>
                        </span>
                    <?php else : ?>
                        <span id="cartBadge"
                               style="position:absolute; top:-6px; right:-6px;
                                      background:#ef4444; color:#fff;
                                      border-radius:50%; width:18px; height:18px;
                                      font-size:0.65rem; font-weight:700;
                                      display:none; align-items:center; justify-content:center;
                                      line-height:1;">0</span>
                    <?php endif; ?>
                </a>
                <div class="dropdown">
                    <div class="user-info d-flex align-items-center gap-2" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer; user-select: none;">
                        <div class="user-avatar" style="padding: 0; background: none;">
                            <img src="https://i.pravatar.cc/150?u=<?= urlencode(session()->get('user_nama') ?? 'Admin') ?>&background=0d9488&color=fff" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                        </div>
                        <div>
                            <div class="user-name"><?= esc(session()->get('user_nama') ?? 'Admin') ?></div>
                            <div class="user-role"><?= esc(session()->get('user_role') ?? 'admin') ?></div>
                        </div>
                        <i class="bi bi-chevron-down ms-1 text-secondary" style="font-size: 0.8rem;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 py-2" style="border-radius: 14px; min-width: 200px; box-shadow: 0 15px 40px -10px rgba(15,23,42,0.12) !important; border: 1px solid rgba(0,0,0,0.01) !important;">
                        <li class="px-3 py-2">
                            <span class="d-block fw-bold text-dark" style="font-size: 0.88rem;"><?= esc(session()->get('user_nama') ?? 'Admin') ?></span>
                            <span class="d-block text-secondary" style="font-size: 0.72rem; text-transform: capitalize; font-weight:600;"><?= esc(session()->get('user_role') ?? 'admin') ?></span>
                        </li>
                        <li><hr class="dropdown-divider my-2" style="border-color: #f1f5f9;"></li>
                        <?php if (session()->get('user_role') === 'admin') : ?>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-3 mx-2" href="<?= base_url('/pengaturan') ?>" style="border-radius: 8px; font-size: 0.88rem; font-weight: 600; width: calc(100% - 16px); color: var(--text-primary);">
                                    <i class="bi bi-sliders2"></i> Pengaturan
                                </a>
                            </li>
                        <?php endif; ?>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 text-danger py-2 px-3 mx-2" href="<?= base_url('/auth/logout') ?>" style="border-radius: 8px; font-size: 0.88rem; font-weight: 600; width: calc(100% - 16px);">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <div class="content-area">
            <?= $this->renderSection('content') ?>
        </div>

        <footer class="main-footer">
            <p>AromaFresh Laundry &mdash; Sistem Manajemen Layanan Laundry &copy; <?= date('Y') ?></p>
        </footer>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <?= $this->renderSection('scripts') ?>

</body>
</html>
