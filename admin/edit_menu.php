<?php
require_once 'partials/header.php';

$db = getDBConnection();
$menu_id = $_GET['id'] ?? null;

if (!$menu_id) {
    redirect('menus.php');
}

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// Menü bilgilerini ve öğelerini çek
try {
    $stmt = $db->prepare("SELECT * FROM menus WHERE id = ?");
    $stmt->execute([$menu_id]);
    $menu = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$menu) die("Menü bulunamadı!");

    $stmt = $db->prepare("SELECT * FROM menu_items WHERE menu_id = ? ORDER BY item_order ASC");
    $stmt->execute([$menu_id]);
    $menu_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Veritabanı hatası: " . $e->getMessage());
}

// Yeni menü öğesi ekleme işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
    if (!isset($_POST['csrf_token']) || !hash_equals($csrf_token, $_POST['csrf_token'])) {
        die("Geçersiz CSRF token!");
    }

    $title = $_POST['title'] ?? '';
    $url = $_POST['url'] ?? '#';
    $item_order = $_POST['item_order'] ?? 0;

    try {
        $stmt = $db->prepare("INSERT INTO menu_items (menu_id, title, url, item_order) VALUES (?, ?, ?, ?)");
        $stmt->execute([$menu_id, $title, $url, $item_order]);
        redirect("edit_menu.php?id={$menu_id}");
    } catch (PDOException $e) {
        $error_message = "Öğe eklenemedi: " . $e->getMessage();
    }
}

$page_title = "Menü Düzenle: " . htmlspecialchars($menu['name']);
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?php echo $page_title; ?></h1>
        <a href="menus.php" class="btn btn-secondary">Geri Dön</a>
    </div>

    <!-- Mevcut Menü Öğeleri -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Menü Linkleri</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Başlık</th>
                        <th>URL</th>
                        <th>Sıra</th>
                        <th style="width: 15%;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($menu_items) > 0): ?>
                        <?php foreach ($menu_items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['title']); ?></td>
                                <td><code><?php echo htmlspecialchars($item['url']); ?></code></td>
                                <td><?php echo htmlspecialchars($item['item_order']); ?></td>
                                <td>
                                    <a href="edit_menu_item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-warning">Düzenle</a>
                                    <a href="delete_menu_item.php?id=<?php echo $item['id']; ?>&token=<?php echo $csrf_token; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bu linki silmek istediğinizden emin misiniz?');">Sil</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">Bu menüde hiç link bulunmuyor.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Yeni Öğe Ekleme Formu -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Yeni Link Ekle</h5>
        </div>
        <div class="card-body">
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="hidden" name="add_item" value="1">
                <div class="row">
                    <div class="col-md-5">
                        <div class="mb-3">
                            <label for="title" class="form-label">Başlık</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="mb-3">
                            <label for="url" class="form-label">URL</label>
                            <input type="text" class="form-control" id="url" name="url" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="item_order" class="form-label">Sıra</label>
                            <input type="number" class="form-control" id="item_order" name="item_order" value="0">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Link Ekle</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
