<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Admin Panel - Sevens Gold'; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <!-- Admin CSS -->
    <link href="<?php echo SITE_URL; ?>/public/css/admin.css" rel="stylesheet">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h3>Sevens Gold</h3>
                <span>Admin Panel</span>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>/admin/dashboard" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/dashboard') !== false ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/products" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/products') !== false ? 'active' : ''; ?>"><i class="fas fa-gem"></i> Products</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/banners" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/banners') !== false ? 'active' : ''; ?>"><i class="fas fa-images"></i> Banners</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/gold-rates" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/gold-rates') !== false ? 'active' : ''; ?>"><i class="fas fa-coins"></i> Gold Rates</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/enquiries" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/enquiries') !== false ? 'active' : ''; ?>"><i class="fas fa-envelope"></i> Enquiries</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/settings" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/settings') !== false ? 'active' : ''; ?>"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/seo" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/seo') !== false ? 'active' : ''; ?>"><i class="fas fa-search"></i> SEO Meta</a></li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <a href="<?php echo SITE_URL; ?>/" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a>
                <a href="<?php echo SITE_URL; ?>/admin/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <div class="header-left">
                    <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                </div>
                <div class="header-right">
                    <span class="admin-name">Welcome, <?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></span>
                </div>
            </header>
            
            <div class="admin-content">
                <?php if (isset($_SESSION['flash_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $_SESSION['flash_message']; unset($_SESSION['flash_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <?php echo $content; ?>
            </div>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?php echo SITE_URL; ?>/public/js/admin.js"></script>
</body>
</html>
