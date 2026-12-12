<?php
/**
 * Admin Header Include
 * Syrina Bee
 */

require_once dirname(dirname(__DIR__)) . '/vendor/autoload.php';
require_once dirname(dirname(__DIR__)) . '/config/config.php';

// Require admin login
requireAdminLogin();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Admin - <?php echo SITE_NAME; ?></title>
    <link href="<?php echo ASSETS_PATH; ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/font-awesome.min.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/admin/css/admin.css" rel="stylesheet">
</head>
<body class="admin-page">
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <nav class="admin-sidebar">
            <div class="sidebar-header">
                <a href="<?php echo SITE_URL; ?>/admin/">
                    <img src="<?php echo ASSETS_PATH; ?>images/annahl-logo.png" alt="Syrina Bee">
                </a>
            </div>
            
            <ul class="sidebar-menu">
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <a href="<?php echo SITE_URL; ?>/admin/">
                        <i class="fa fa-dashboard"></i> Tableau de bord
                    </a>
                </li>
                <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'orders') !== false ? 'active' : ''; ?>">
                    <a href="<?php echo SITE_URL; ?>/admin/orders.php">
                        <i class="fa fa-shopping-bag"></i> Commandes
                    </a>
                </li>
                <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'products') !== false ? 'active' : ''; ?>">
                    <a href="<?php echo SITE_URL; ?>/admin/products.php">
                        <i class="fa fa-cube"></i> Produits
                    </a>
                </li>
                <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'categories') !== false ? 'active' : ''; ?>">
                    <a href="<?php echo SITE_URL; ?>/admin/categories.php">
                        <i class="fa fa-folder"></i> Catégories
                    </a>
                </li>
                <li class="divider"></li>
                <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'settings') !== false ? 'active' : ''; ?>">
                    <a href="<?php echo SITE_URL; ?>/admin/settings.php">
                        <i class="fa fa-cog"></i> Paramètres
                    </a>
                </li>
                <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'profile') !== false ? 'active' : ''; ?>">
                    <a href="<?php echo SITE_URL; ?>/admin/profile.php">
                        <i class="fa fa-user"></i> Mon profil
                    </a>
                </li>
                <li class="divider"></li>
                <li>
                    <a href="<?php echo SITE_URL; ?>" target="_blank">
                        <i class="fa fa-external-link"></i> Voir le site
                    </a>
                </li>
            </ul>
        </nav>
        <!-- End Sidebar -->
        
        <!-- Main Content -->
        <div class="admin-content">
            <!-- Top Bar -->
            <header class="admin-topbar">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fa fa-bars"></i>
                </button>
                
                <div class="topbar-right">
                    <div class="admin-user dropdown">
                        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-user-circle"></i>
                            <span><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/profile.php">
                                <i class="fa fa-user"></i> Mon profil
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/logout.php">
                                <i class="fa fa-sign-out"></i> Déconnexion
                            </a></li>
                        </ul>
                    </div>
                </div>
            </header>
            <!-- End Top Bar -->
            
            <!-- Page Content -->
            <main class="admin-main">
