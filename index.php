<?php
require_once 'config.php';

// --- Veri Çekme İşlemleri ---
try {
    $db = getDBConnection();

    // 1. Ayarları Çek (Tüm gruplar)
    $settings_stmt = $db->query("SELECT setting_group, setting_key, setting_value FROM settings");
    $settings_raw = $settings_stmt->fetchAll(PDO::FETCH_ASSOC);
    $settings = [];
    foreach ($settings_raw as $setting) {
        $settings[$setting['setting_group']][$setting['setting_key']] = $setting['setting_value'];
    }

    // 2. Menüleri Çek
    $header_menu_stmt = $db->prepare("SELECT mi.title, mi.url FROM menu_items mi JOIN menus m ON mi.menu_id = m.id WHERE m.location = ? ORDER BY mi.item_order ASC");
    $header_menu_stmt->execute(['main_header']);
    $header_menu_items = $header_menu_stmt->fetchAll(PDO::FETCH_ASSOC);

    $footer_menu_stmt = $db->prepare("SELECT mi.title, mi.url FROM menu_items mi JOIN menus m ON mi.menu_id = m.id WHERE m.location = ? ORDER BY mi.item_order ASC");
    $footer_menu_stmt->execute(['footer']);
    $footer_menu_items = $footer_menu_stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Öne Çıkan Ürünleri Çek (Son 3 yayınlanmış ürün)
    $product_stmt = $db->query("SELECT name, description, price, image_path FROM products WHERE status = 'published' ORDER BY created_at DESC LIMIT 3");
    $products = $product_stmt->fetchAll(PDO::FETCH_ASSOC);

    // 4. Son Blog Yazılarını Çek (Son 3 yayınlanmış yazı)
    $blog_stmt = $db->query("SELECT title, content FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC LIMIT 3");
    $blog_posts = $blog_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    $error = 'Veritabanı hatası: ' . $e->getMessage();
    // Üretim ortamında kullanıcıya bu kadar detay gösterilmemelidir.
}

// Helper: Yazıdan kısa bir özet oluşturur
function get_excerpt($text, $length = 150) {
    $text = strip_tags($text);
    if (strlen($text) > $length) {
        $text = substr($text, 0, $length);
        $text = substr($text, 0, strrpos($text, ' '));
        $text .= "...";
    }
    return $text;
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['general']['site_title'] ?? 'Kurumsal Site'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($settings['seo']['meta_description'] ?? ''); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($settings['seo']['meta_keywords'] ?? ''); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="<?php echo htmlspecialchars($settings['general']['site_logo'] ?? 'src/assets/images/favicon.svg'); ?>" type="image/svg+xml">
    <style>
        .hero {
            background-color: #f8f9fa;
        }
        .section-title {
            text-align: center;
            margin-bottom: 4rem;
            font-weight: bold;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <!-- Header & Navigation -->
    <header class="py-3 mb-4 border-bottom">
        <div class="container d-flex flex-wrap justify-content-center">
            <a href="/" class="d-flex align-items-center mb-3 mb-lg-0 me-lg-auto text-dark text-decoration-none">
                <img src="<?php echo htmlspecialchars($settings['general']['site_logo'] ?? 'src/assets/images/logo.png'); ?>" alt="Logo" width="40" height="32" class="me-2">
                <span class="fs-4"><?php echo htmlspecialchars($settings['general']['site_title'] ?? 'Site Adı'); ?></span>
            </a>
            <ul class="nav nav-pills">
                <?php foreach($header_menu_items as $item): ?>
                    <li class="nav-item"><a href="<?php echo htmlspecialchars($item['url']); ?>" class="nav-link"><?php echo htmlspecialchars($item['title']); ?></a></li>
                <?php endforeach; ?>
                 <li class="nav-item"><a href="/admin/login.php" class="nav-link active">Admin</a></li>
            </ul>
        </div>
    </header>

    <main class="container">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Hero Section -->
        <div class="p-5 mb-4 rounded-3 hero">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold"><?php echo htmlspecialchars($settings['homepage']['hero_title'] ?? 'Başlık'); ?></h1>
                <p class="col-md-8 fs-4"><?php echo htmlspecialchars($settings['homepage']['hero_subtitle'] ?? 'Alt başlık metni buraya gelecek.'); ?></p>
                <a href="<?php echo htmlspecialchars($settings['homepage']['hero_button_url'] ?? '#'); ?>" class="btn btn-primary btn-lg" type="button"><?php echo htmlspecialchars($settings['homepage']['hero_button_text'] ?? 'Buton'); ?></a>
            </div>
        </div>

        <!-- Featured Products Section -->
        <?php if (!empty($products)): ?>
        <section class="py-5">
            <h2 class="section-title">Öne Çıkan Ürünlerimiz</h2>
            <div class="row gx-4 gx-lg-5 row-cols-1 row-cols-md-2 row-cols-xl-3 justify-content-center">
                <?php foreach($products as $product): ?>
                <div class="col mb-5">
                    <div class="card h-100">
                        <img class="card-img-top" src="<?php echo htmlspecialchars($product['image_path'] ?? 'https://dummyimage.com/450x200/dee2e6/6c757d.jpg'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" />
                        <div class="card-body p-4">
                            <div class="text-center">
                                <h5 class="fw-bolder"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <span><?php echo number_format($product['price'], 2, ',', '.'); ?> TL</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Latest Blog Posts Section -->
        <?php if (!empty($blog_posts)): ?>
        <section class="py-5 bg-light">
            <div class="container">
                <h2 class="section-title">Blog'dan Son Yazılar</h2>
                <div class="row">
                    <?php foreach($blog_posts as $post): ?>
                    <div class="col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars(get_excerpt($post['content'])); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

    </main>

    <!-- Footer -->
    <footer class="py-5 mt-5 bg-dark text-white">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p><?php echo htmlspecialchars($settings['general']['footer_text'] ?? '© Site Adı'); ?></p>
                </div>
                <div class="col-md-6 text-md-end">
                    <ul class="list-inline">
                        <?php foreach($footer_menu_items as $item): ?>
                            <li class="list-inline-item"><a href="<?php echo htmlspecialchars($item['url']); ?>" class="text-white text-decoration-none"><?php echo htmlspecialchars($item['title']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>