<?php
$page_title = "Products";
require_once 'partials/header.php';

// Ürünleri ve kategori adlarını veritabanından çek (LEFT JOIN ile)
try {
    $db = getDBConnection();
    $sql = "SELECT p.id, p.name, p.price, p.status, p.updated_at, c.name AS category_name 
            FROM products AS p 
            LEFT JOIN product_categories AS c ON p.category_id = c.id 
            ORDER BY p.updated_at DESC";
    $stmt = $db->query($sql);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        <h1>Ürünler</h1>
        <a href="edit_product.php" class="btn btn-primary">Yeni Ürün Ekle</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Ürün Adı</th>
                        <th>Kategori</th>
                        <th>Fiyat</th>
                        <th>Durum</th>
                        <th>Son Güncelleme</th>
                        <th style="width: 15%;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo htmlspecialchars($product['category_name'] ?? 'Kategorisiz'); ?></td>
                                <td><?php echo number_format($product['price'], 2, ',', '.'); ?> TL</td>
                                <td>
                                    <span class="badge bg-<?php echo ($product['status'] == 'published') ? 'success' : 'secondary'; ?>">
                                        <?php echo ucfirst($product['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d.m.Y H:i', strtotime($product['updated_at'])); ?></td>
                                <td>
                                    <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-warning">Düzenle</a>
                                    <a href="delete_product.php?id=<?php echo $product['id']; ?>&token=<?php echo $csrf_token; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bu ürünü silmek istediğinizden emin misiniz?');">Sil</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Henüz hiç ürün oluşturulmamış.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
