<?php
/**
 * Header/Navigation Layout
 */
$user = $_SESSION['user'] ?? null;
$is_auth_page = in_array($_GET['page'] ?? '', ['login', 'register', 'change-password']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_TITLE . ' - ' . ($title ?? 'Dashboard'); ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/SMARTFIX/public/css/variables.css">
    <link rel="stylesheet" href="/SMARTFIX/public/css/responsive.css">
    
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
            -webkit-touch-callout: none;
        }
        
        .main-wrapper {
            display: flex;
            flex: 1;
        }
        
        .sidebar-wrapper {
            width: 280px;
            background: var(--bg-primary);
            border-right: 1px solid var(--border-color);
            overflow-y: auto;
            transition: left 0.3s ease-in-out, opacity 0.3s ease-in-out;
        }
        
        .content-wrapper {
            flex: 1;
            padding: var(--spacing-xl);
            overflow-y: auto;
        }
        
        .auth-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: var(--spacing-xl);
        }
        
        .navbar {
            background: var(--bg-primary);
            border-bottom: 1px solid var(--border-color);
            padding: var(--spacing-md) var(--spacing-lg);
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
        }
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-primary);
            text-decoration: none;
            white-space: nowrap;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
        }
        
        .sidebar-menu {
            list-style: none;
            padding: var(--spacing-lg) 0;
        }
        
        .sidebar-menu .menu-item {
            margin: 0;
        }
        
        .sidebar-menu .menu-link {
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
            padding: var(--spacing-md) var(--spacing-lg);
            color: var(--text-secondary);
            text-decoration: none;
            transition: all var(--transition-fast);
        }
        
        .sidebar-menu .menu-link:hover,
        .sidebar-menu .menu-link.active {
            background: var(--color-primary-light);
            color: var(--color-primary);
            padding-left: calc(var(--spacing-lg) + var(--spacing-md));
        }
        
        .sidebar-menu .menu-link i {
            width: 20px;
            text-align: center;
        }
        
        footer {
            background: var(--bg-primary);
            border-top: 1px solid var(--border-color);
            padding: var(--spacing-lg);
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        /* Hamburger Menu */
        .hamburger-btn {
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem 0.75rem;
            transition: color var(--transition-fast);
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .hamburger-btn:hover {
            color: var(--color-primary);
        }

        /* Mobile Overlay */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease-in-out;
            z-index: 999;
        }

        .sidebar-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        /* Close Button Sidebar */
        .sidebar-close-btn {
            display: none;
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-size: 1.25rem;
            cursor: pointer;
            padding: 0.75rem;
            width: 100%;
            text-align: right;
            margin-bottom: 0.5rem;
            transition: color var(--transition-fast);
        }

        .sidebar-close-btn:hover {
            color: var(--color-primary);
        }

        /* Responsive Layout */
        @media (max-width: 991px) {
            .hamburger-btn {
                display: flex !important;
            }

            .sidebar-wrapper {
                position: fixed;
                left: -280px;
                top: 0;
                width: 260px;
                max-width: 80vw;
                height: 100vh;
                z-index: 1001;
                background: var(--bg-primary);
                border-right: 1px solid var(--border-color);
                display: flex;
                flex-direction: column;
                transition: left 0.3s ease-in-out;
            }

            .sidebar-wrapper.active {
                left: 0;
                box-shadow: var(--shadow-lg);
            }

            .sidebar-close-btn {
                display: block;
                flex-shrink: 0;
            }

            .sidebar-menu {
                flex: 1;
                overflow-y: auto;
                padding: var(--spacing-md) 0 var(--spacing-lg) 0;
                border-top: 1px solid var(--border-color);
            }

            .sidebar-menu::-webkit-scrollbar {
                width: 6px;
            }

            .sidebar-menu::-webkit-scrollbar-track {
                background: transparent;
            }

            .sidebar-menu::-webkit-scrollbar-thumb {
                background: var(--border-color);
                border-radius: 3px;
            }

            .sidebar-menu::-webkit-scrollbar-thumb:hover {
                background: var(--border-color-dark);
            }

            .main-wrapper {
                flex-direction: column;
            }

            .content-wrapper {
                padding: var(--spacing-md);
            }
        }

        @media (max-width: 767px) {
            .sidebar-wrapper {
                width: 240px;
                max-width: 75vw;
            }

            .sidebar-menu .menu-link {
                padding: 0.75rem var(--spacing-md);
                font-size: 0.9rem;
            }

            .sidebar-menu .menu-link i {
                width: 18px;
            }
        }

        @media (max-width: 480px) {
            .sidebar-wrapper {
                width: 220px;
                max-width: 70vw;
            }

            .sidebar-close-btn {
                padding: 0.5rem;
                font-size: 1.125rem;
            }

            .sidebar-menu .menu-link {
                padding: 0.65rem 0.75rem;
                font-size: 0.85rem;
                gap: 0.5rem;
            }

            .sidebar-menu .menu-link i {
                width: 16px;
                font-size: 0.9rem;
            }

            .sidebar-menu .menu-link span {
                display: block;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* Hamburger size adjustment */
            .hamburger-btn {
                font-size: 1.25rem;
            }
        }

        @media (max-width: 360px) {
            .sidebar-wrapper {
                width: 200px;
                max-width: 65vw;
            }

            .sidebar-close-btn {
                padding: 0.4rem;
            }

            .sidebar-menu .menu-link {
                padding: 0.5rem;
                font-size: 0.8rem;
            }

            .sidebar-menu .menu-link i {
                width: 14px;
            }
        }
        }

        @media (max-width: 576px) {
            .navbar {
                padding: var(--spacing-sm) var(--spacing-md);
            }

            .navbar-brand {
                font-size: 1.25rem;
            }

            .user-menu {
                gap: var(--spacing-sm);
            }

            .content-wrapper {
                padding: var(--spacing-md);
            }

            .sidebar-menu {
                padding: 2.5rem var(--spacing-sm) var(--spacing-sm) var(--spacing-sm);
            }
        }
    </style>
</head>
<body>
    <!-- CSRF Token -->
    <input type="hidden" name="csrf_token" value="<?php echo \Utils\Security::generateCSRFToken(); ?>">
    
    <!-- Sidebar Overlay (Mobile) -->
    <div id="sidebar-overlay" class="sidebar-overlay"></div>
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid" style="padding: 0 var(--spacing-md); display: flex; align-items: center; gap: var(--spacing-md);">
            <!-- Hamburger Menu Button (Mobile) -->
            <?php if ($user && !$is_auth_page): ?>
                <button id="hamburger-btn" class="hamburger-btn d-lg-none">
                    <i class="fas fa-bars"></i>
                </button>
            <?php endif; ?>

            <a class="navbar-brand" href="/SMARTFIX/public/index.php">
                <i class="fas fa-tools"></i> SMARTFIX
            </a>
            
            <div class="user-menu ms-auto">
                <button id="theme-toggle" class="btn btn-sm btn-outline-secondary" title="Toggle Dark Mode">
                    <i class="fas fa-moon"></i>
                </button>
                
                <?php if ($user): ?>
                    <span class="text-secondary d-none d-md-inline">
                        <i class="fas fa-user-circle"></i>
                        <?php echo htmlspecialchars($user['name']); ?>
                    </span>
                    
                    <a href="/SMARTFIX/public/index.php?page=logout" class="btn btn-sm btn-danger">
                        <i class="fas fa-sign-out-alt"></i> <span class="d-none d-md-inline">Logout</span>
                    </a>
                <?php else: ?>
                    <a href="/SMARTFIX/public/index.php?page=login" class="btn btn-sm btn-primary">
                        <i class="fas fa-sign-in-alt"></i> <span class="d-none d-md-inline">Login</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <?php if ($is_auth_page): ?>
        <!-- Auth Page Layout -->
        <div class="auth-container">
    <?php else: ?>
        <!-- Regular Page Layout -->
        <div class="main-wrapper">
    <?php endif; ?>
        <?php if ($user && !$is_auth_page): ?>
            <!-- Sidebar -->
            <div class="sidebar-wrapper" id="sidebar-wrapper">
                <button id="sidebar-close-btn" class="sidebar-close-btn" title="Tutup Menu">
                    <i class="fas fa-times"></i>
                </button>
                <ul class="sidebar-menu">
                    <?php if ($user['role'] === 'student'): ?>
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=dashboard" 
                               class="menu-link <?php echo $_GET['page'] === 'dashboard' ? 'active' : ''; ?>">
                                <i class="fas fa-chart-line"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=create-report" 
                               class="menu-link <?php echo $_GET['page'] === 'create-report' ? 'active' : ''; ?>">
                                <i class="fas fa-plus-circle"></i>
                                <span>Buat Laporan</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=my-reports" 
                               class="menu-link <?php echo $_GET['page'] === 'my-reports' ? 'active' : ''; ?>">
                                <i class="fas fa-list"></i>
                                <span>Laporan Saya</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=leaderboard" 
                               class="menu-link <?php echo $_GET['page'] === 'leaderboard' ? 'active' : ''; ?>">
                                <i class="fas fa-trophy"></i>
                                <span>Leaderboard</span>
                            </a>
                        </li>
                        <hr style="margin: var(--spacing-lg) 0; border-color: var(--border-color);">
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=change-password" 
                               class="menu-link <?php echo $_GET['page'] === 'change-password' ? 'active' : ''; ?>">
                                <i class="fas fa-lock"></i>
                                <span>Ganti Password</span>
                            </a>
                        </li>
                    <?php elseif ($user['role'] === 'admin'): ?>
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=admin-dashboard" 
                               class="menu-link <?php echo $_GET['page'] === 'admin-dashboard' ? 'active' : ''; ?>">
                                <i class="fas fa-chart-line"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=admin-reports" 
                               class="menu-link <?php echo $_GET['page'] === 'admin-reports' ? 'active' : ''; ?>">
                                <i class="fas fa-list"></i>
                                <span>Kelola Laporan</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=admin-heatmap" 
                               class="menu-link <?php echo $_GET['page'] === 'admin-heatmap' ? 'active' : ''; ?>">
                                <i class="fas fa-map"></i>
                                <span>Heatmap Kerusakan</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=admin-repeated" 
                               class="menu-link <?php echo $_GET['page'] === 'admin-repeated' ? 'active' : ''; ?>">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span>Kerusakan Berulang</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=admin-locations" 
                               class="menu-link <?php echo $_GET['page'] === 'admin-locations' ? 'active' : ''; ?>">
                                <i class="fas fa-building"></i>
                                <span>Lokasi</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=admin-categories" 
                               class="menu-link <?php echo $_GET['page'] === 'admin-categories' ? 'active' : ''; ?>">
                                <i class="fas fa-tags"></i>
                                <span>Kategori</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=admin-staff" 
                               class="menu-link <?php echo $_GET['page'] === 'admin-staff' ? 'active' : ''; ?>">
                                <i class="fas fa-users"></i>
                                <span>Staff</span>
                            </a>
                        </li>
                        <hr style="margin: var(--spacing-lg) 0; border-color: var(--border-color);">
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=change-password" 
                               class="menu-link <?php echo $_GET['page'] === 'change-password' ? 'active' : ''; ?>">
                                <i class="fas fa-lock"></i>
                                <span>Ganti Password</span>
                            </a>
                        </li>
                    <?php elseif ($user['role'] === 'maintenance'): ?>
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=maintenance-dashboard" 
                               class="menu-link <?php echo $_GET['page'] === 'maintenance-dashboard' ? 'active' : ''; ?>">
                                <i class="fas fa-chart-line"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=maintenance-tasks" 
                               class="menu-link <?php echo $_GET['page'] === 'maintenance-tasks' ? 'active' : ''; ?>">
                                <i class="fas fa-tasks"></i>
                                <span>Tugas Saya</span>
                            </a>
                        </li>
                        <hr style="margin: var(--spacing-lg) 0; border-color: var(--border-color);">
                        <li class="menu-item">
                            <a href="/SMARTFIX/public/index.php?page=change-password" 
                               class="menu-link <?php echo $_GET['page'] === 'change-password' ? 'active' : ''; ?>">
                                <i class="fas fa-lock"></i>
                                <span>Ganti Password</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <!-- Content -->
        <?php if (!$is_auth_page): ?>
        <div class="content-wrapper">
        <?php endif; ?>
            <?php if (!$is_auth_page && isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($success); ?>
                    <button type="button" class="btn-close" data-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($errors) && is_array($errors)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-dismiss="alert"></button>
                </div>
            <?php endif; ?>
