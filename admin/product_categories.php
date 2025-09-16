<?php
$page_title = "Product Categories";
require_once 'partials/header.php';

// Kategorileri veritabanından çek
try {
    $db = getDBConnection();
    $stmt = $db->query("SELECT id, name, slug, updated_at FROM product_categories ORDER BY updated_at DESC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Veritabanı hatası: " . $e->getMessage());
}

// CSRF token (silme işlemi için)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Ürün Kategorileri</h1>
        <a href="edit_product_category.php" class="btn btn-primary">Yeni Kategori Ekle</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Kategori Adı</th>
                        <th>URL (Slug)</th>
                        <th>Son Güncelleme</th>
                        <th style="width: 15%;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($categories) > 0): ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($category['name']); ?></td>
                                <td><?php echo htmlspecialchars($category['slug']); ?></td>
                                <td><?php echo date('d.m.Y H:i', strtotime($category['updated_at'])); ?></td>
                                <td>
                                    <a href="edit_product_category.php?id=<?php echo $category['id']; ?>" class="btn btn-sm btn-warning">Düzenle</a>
                                    <a href="delete_product_category.php?id=<?php echo $category['id']; ?>&token=<?php echo $csrf_token; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bu kategoriyi silmek istediğinizden emin misiniz? Kategoriyi silmek, içindeki ürünlerin kategorisiz kalmasına neden olur.');">Sil</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">Henüz hiç kategori oluşturulmamış.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
