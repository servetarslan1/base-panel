<?php
require_once __DIR__ . '/../../config.php';

// Güvenlik: Kullanıcı giriş yapmamışsa login sayfasına yönlendir
if (!isLoggedIn()) {
    redirect('/admin/login.php');
}

// Aktif sayfayı belirlemek için
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }
        .main-wrapper {
            display: flex;
            flex: 1;
        }
        .sidebar {
            width: 280px;
            background-color: #343a40;
            color: white;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            padding-top: 20px;
            z-index: 100;
        }
        .sidebar .nav-link {
            color: #c2c7d0;
            padding: 10px 20px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #495057;
            color: #fff;
        }
        .sidebar .nav-link .bi {
            margin-right: 10px;
        }
        .sidebar .nav-item .collapse .nav-link {
            padding-left: 45px;
        }
        .content {
            margin-left: 280px;
            padding: 30px;
            width: calc(100% - 280px);
        }
        .navbar-top {
            margin-left: 280px;
            background-color: #fff;
            border-bottom: 1px solid #dee2e6;
        }
    </style>
</head>
<body>

<div class="main-wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center mb-4">Admin Paneli</h4>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php"><i class="bi bi-speedometer2"></i>Homepage</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'pages.php') ? 'active' : ''; ?>" href="pages.php"><i class="bi bi-file-earmark-text"></i>Pages</a>
            </li>
            
            <!-- Products Dropdown -->
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#products-menu" role="button" aria-expanded="false" aria-controls="products-menu">
                    <i class="bi bi-box-seam"></i>Product <i class="bi bi-chevron-down float-end"></i>
                </a>
                <div class="collapse" id="products-menu">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'product_categories.php') ? 'active' : ''; ?>" href="product_categories.php">Categories</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'products.php') ? 'active' : ''; ?>" href="products.php">Products</a></li>
                    </ul>
                </div>
            </li>

            <!-- Blog Dropdown -->
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#blog-menu" role="button" aria-expanded="false" aria-controls="blog-menu">
                    <i class="bi bi-pencil-square"></i>Blog <i class="bi bi-chevron-down float-end"></i>
                </a>
                <div class="collapse" id="blog-menu">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'blog_categories.php') ? 'active' : ''; ?>" href="blog_categories.php">Categories</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'blog_posts.php') ? 'active' : ''; ?>" href="blog_posts.php">Blogs</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'menus.php') ? 'active' : ''; ?>" href="menus.php"><i class="bi bi-list"></i>Menus</a>
            </li>

            <!-- Settings Dropdown -->
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#settings-menu" role="button" aria-expanded="false" aria-controls="settings-menu">
                    <i class="bi bi-gear"></i>Settings <i class="bi bi-chevron-down float-end"></i>
                </a>
                <div class="collapse" id="settings-menu">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'general_settings.php') ? 'active' : ''; ?>" href="general_settings.php">General</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo ($current_page == 'seo_settings.php') ? 'active' : ''; ?>" href="seo_settings.php">SEO</a></li>
                    </ul>
                </div>
            </li>
             <li class="nav-item mt-auto">
                <a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-left"></i>Logout</a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="../index.php" target="_blank">View Site</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <main class="container-fluid">
