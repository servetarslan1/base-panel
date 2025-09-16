<?php
require_once 'partials/header.php';

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$db = getDBConnection();

$item_id = $_GET['id'] ?? null;
if (!$item_id) {
    redirect('menus.php');
}

// Menü öğesi bilgilerini çek
try {
    $stmt = $db->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$item) die("Menü öğesi bulunamadı!");
} catch (PDOException $e) {
    die("Veritabanı hatası: " . $e->getMessage());
}

// Form gönderildi mi?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($csrf_token, $_POST['csrf_token'])) {
        die("Geçersiz CSRF token!");
    }

    $title = $_POST['title'] ?? '';
    $url = $_POST['url'] ?? '#';
    $item_order = $_POST['item_order'] ?? 0;

    try {
        $stmt = $db->prepare("UPDATE menu_items SET title = ?, url = ?, item_order = ? WHERE id = ?");
        $stmt->execute([$title, $url, $item_order, $item_id]);
        // Geri dönülecek ana menü sayfasına yönlendir
        redirect('edit_menu.php?id=' . $item['menu_id']);
    } catch (PDOException $e) {
        $error_message = "Öğe güncellenemedi: " . $e->getMessage();
    }
}

$page_title = "Menü Linki Düzenle";
?>

<div class="container-fluid">
    <h1><?php echo $page_title; ?></h1>
    
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="mb-3">
                    <label for="title" class="form-label">Başlık</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($item['title']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="url" class="form-label">URL</label>
                    <input type="text" class="form-control" id="url" name="url" value="<?php echo htmlspecialchars($item['url']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="item_order" class="form-label">Sıra</label>
                    <input type="number" class="form-control" id="item_order" name="item_order" value="<?php echo htmlspecialchars($item['item_order']); ?>">
                </div>

                <button type="submit" class="btn btn-primary">Güncelle</button>
                <a href="edit_menu.php?id=<?php echo $item['menu_id']; ?>" class="btn btn-secondary">İptal</a>
            </form>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
